<?php
declare(strict_types=1);
namespace gimle;

require_once __DIR__ . '/leverandorer.php';

const OPPRINNELIGE_FELT = ['leverandor_id', 'fylke', 'fra_dato', 'til_dato', 'endring'];
const UTEN_FORBRUKSTALL = ['normal_kwh' => '', 'forventet_kwh' => '', 'korrigering' => '0'];
const MELDINGSFELT = [...OPPRINNELIGE_FELT, 'normal_kwh', 'forventet_kwh', 'korrigering'];

// Kontrollerer de åtte feltene og bruker samme regler for dagstall og korrigering som skjemaet.
function gyldigLagretMelding(array $melding): bool
{
	foreach (MELDINGSFELT as $felt) {
		if (!is_string($melding[$felt] ?? null)) {
			return false;
		}
	}
	if (!preg_match('/\A[^\x00-\x1F]+\z/u', $melding['leverandor_id'])
		|| !in_array($melding['fylke'], FYLKER, true)
		|| !isset(ENDRINGER[$melding['endring']])) {
		return false;
	}

	foreach (['fra_dato', 'til_dato'] as $felt) {
		if (!preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $melding[$felt], $deler)
			|| !checkdate((int) $deler[2], (int) $deler[3], (int) $deler[1])) {
			return false;
		}
	}
	[, $feil] = validerForbruk($melding, $melding['endring']);
	return !$feil && $melding['fra_dato'] <= $melding['til_dato'];
}

// Leser en låst fil i ett av de to formatene. Eldre meldinger får tomme tallfelt i minnet.
function lesLaastCsv($fil): array
{
	$feil = 'Meldingene kunne ikke leses. Prøv igjen senere.';
	if (fseek($fil, 0, SEEK_END) !== 0) {
		throw new \RuntimeException($feil);
	}
	$lengde = ftell($fil);
	if ($lengde === 0) {
		return [[], MELDINGSFELT, 0];
	}
	if ($lengde === false || fseek($fil, -1, SEEK_END) !== 0 || fgetc($fil) !== "\n" || !rewind($fil)) {
		throw new \RuntimeException($feil);
	}
	$felt = fgetcsv($fil, 0, ',', '"', '');
	if ($felt !== OPPRINNELIGE_FELT && $felt !== MELDINGSFELT) {
		throw new \RuntimeException($feil);
	}

	$meldinger = [];
	while (($rad = fgetcsv($fil, 0, ',', '"', '')) !== false) {
		if (count($rad) !== count($felt)) {
			throw new \RuntimeException($feil);
		}
		$melding = array_combine($felt, $rad) + UTEN_FORBRUKSTALL;
		if (!gyldigLagretMelding($melding)) {
			throw new \RuntimeException($feil);
		}
		$meldinger[] = $melding;
	}
	// En avbrutt lesing skal aldri gi en delvis oversikt.
	if (ftell($fil) !== $lengde) {
		throw new \RuntimeException($feil);
	}
	return [$meldinger, $felt, $lengde];
}

// Kombinerer innsendinger og eventuelle demomeldinger før dato og fylke filtreres.
function lesMeldinger(): array
{
	$meldinger = lesMeldingsfil(false);
	foreach (lesMeldingsfil(true) as $melding) {
		$leverandor = DEMOLEVERANDORER[$melding['leverandor_id']] ?? null;
		if ($leverandor === null || $melding['fylke'] !== $leverandor['fylke']) {
			throw new \RuntimeException('Ugyldig leverandør eller fylke i demomeldingene.');
		}
		$meldinger[] = $melding;
	}
	return $meldinger;
}

// Leser én av portalens to faste filer med delt lås. En manglende fil gir ingen meldinger.
function lesMeldingsfil(bool $demo): array
{
	$navn = $demo ? 'demomeldinger.csv' : 'meldinger.csv';
	$sti = STORAGE_DIR . $navn;
	$feil = 'Meldingene kunne ikke leses. Prøv igjen senere.';
	if (!is_file($sti)) {
		// Skill en manglende fil fra en mappe vi ikke har tilgang til.
		$filer = scandir(STORAGE_DIR);
		if ($filer !== false && !in_array($navn, $filer, true)) {
			return [];
		}
		throw new \RuntimeException($feil);
	}
	if (!is_readable($sti) || !($fil = fopen($sti, 'rb'))) {
		throw new \RuntimeException($feil);
	}

	try {
		if (!flock($fil, LOCK_SH | LOCK_NB)) {
			throw new \RuntimeException($feil);
		}
		[$meldinger] = lesLaastCsv($fil);
		return $meldinger;
	} finally {
		fclose($fil);
	}
}

// Lager én CSV-rad i minnet slik at vi kan sjekke om hele raden ble skrevet til filen.
function csvLinje(array $felt): string
{
	$buffer = fopen('php://memory', 'w+b');
	try {
		if (fputcsv($buffer, $felt, ',', '"', '', "\n") === false || !rewind($buffer)) {
			throw new \RuntimeException('Kunne ikke lage CSV-rad.');
		}
		$linje = stream_get_contents($buffer);
		if ($linje === false || $linje === '') {
			throw new \RuntimeException('Kunne ikke lese CSV-rad.');
		}
		return $linje;
	} finally {
		fclose($buffer);
	}
}

// Setter feltene i samme rekkefølge som overskriften, uavhengig av rekkefølgen i skjemaet.
function meldingsrad(array $melding): string
{
	$rad = [];
	foreach (MELDINGSFELT as $felt) {
		$rad[] = $melding[$felt];
	}
	return csvLinje($rad);
}

// Åpner en lokal fil med begrenset tilgang og gjenoppretter filmasken umiddelbart.
function aapneLagringsfil(string $sti, string $modus)
{
	$maske = umask(0027);
	try {
		return fopen($sti, $modus);
	} finally {
		umask($maske);
	}
}

// Skriver alle radene i ny fil. Beholder den gamle som sikkerhetskopi før vi bytter filnavn.
function oppgraderCsv(string $sti, array $meldinger, string $nyRad): bool
{
	$id = bin2hex(random_bytes(12));
	$midlertidig = STORAGE_DIR . "meldinger-$id.tmp";
	$kopi = STORAGE_DIR . "meldinger-fem-felt-$id.bak";
	$ny = aapneLagringsfil($midlertidig, 'xb');
	if (!$ny) {
		return false;
	}
	$kopiOpprettet = false;
	$byttet = false;
	try {
		try {
			$overskrift = csvLinje(MELDINGSFELT);
			if (fwrite($ny, $overskrift) !== strlen($overskrift)) {
				return false;
			}
			foreach ($meldinger as $melding) {
				$rad = meldingsrad($melding);
				if (fwrite($ny, $rad) !== strlen($rad)) {
					return false;
				}
			}
			if (fwrite($ny, $nyRad) !== strlen($nyRad) || !fsync($ny)) {
				return false;
			}
		} finally {
			fclose($ny);
		}
		// Den gamle filen får et eget navn. Etter byttet er nye skriv uavhengige av kopien.
		$kopiOpprettet = link($sti, $kopi);
		if (!$kopiOpprettet) {
			return false;
		}
		$byttet = rename($midlertidig, $sti);
		return $byttet;
	} finally {
		if (!$byttet) {
			unlink($midlertidig);
			// Ved avbrutt bytte peker begge navn fortsatt til originalen.
			if ($kopiOpprettet) {
				unlink($kopi);
			}
		}
	}
}

// Kontrollerer hele filen under lås før oppgradering eller tilføying av én rad.
function leggTilMeldingsrad($fil, string $sti, string $rad): bool
{
	if (!flock($fil, LOCK_EX)) {
		return false;
	}
	try {
		[$meldinger, $felt, $lengde] = lesLaastCsv($fil);
	} catch (\RuntimeException $feil) {
		return false;
	}
	if ($felt === OPPRINNELIGE_FELT) {
		return oppgraderCsv($sti, $meldinger, $rad);
	}
	if ($lengde === 0) {
		$rad = csvLinje(MELDINGSFELT) . $rad;
	}
	if (fseek($fil, 0, SEEK_END) !== 0) {
		return false;
	}

	$skrevet = false;
	try {
		$skrevet = fwrite($fil, $rad) === strlen($rad) && fflush($fil);
		return $skrevet;
	} finally {
		if (!$skrevet) {
			ftruncate($fil, $lengde);
		}
	}
}

// Låser før CSV-filen åpnes, slik at ingen skrivere venter på den gamle filen ved filbytte.
function lagreMelding(array $melding): bool
{
	$melding += UTEN_FORBRUKSTALL;
	if (!gyldigLagretMelding($melding)) {
		return false;
	}
	$sti = STORAGE_DIR . 'meldinger.csv';
	$laas = aapneLagringsfil(STORAGE_DIR . 'meldinger.lock', 'cb');
	if (!$laas) {
		return false;
	}
	try {
		if (!flock($laas, LOCK_EX)) {
			return false;
		}
		$fil = aapneLagringsfil($sti, 'c+b');
		if (!$fil) {
			return false;
		}
		try {
			return leggTilMeldingsrad($fil, $sti, meldingsrad($melding));
		} finally {
			fclose($fil);
		}
	} finally {
		fclose($laas);
	}
}
