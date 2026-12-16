<?php
declare(strict_types=1);
namespace gimle;

const MELDINGSFELT = ['leverandor_id', 'fylke', 'fra_dato', 'til_dato', 'endring'];

// Sjekker at en lagret rad har gyldig leverandør-ID, fylke, periode og forventet endring.
function gyldigLagretMelding(array $melding): bool
{
	if (!preg_match('/\A[^\x00-\x1F]+\z/u', $melding['leverandor_id'])
		|| !in_array($melding['fylke'], FYLKER, true)
		|| !isset(ENDRINGER[$melding['endring']])) {
		return false;
	}

	// Toårsgrensen gjelder ved innsending. Historiske perioder er fortsatt gyldige.
	foreach (['fra_dato', 'til_dato'] as $felt) {
		if (!preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $melding[$felt], $deler)
			|| !checkdate((int) $deler[2], (int) $deler[3], (int) $deler[1])) {
			return false;
		}
	}
	return $melding['fra_dato'] <= $melding['til_dato'];
}

// Leser alle meldingene fra CSV-filen. Hvis én rad er ugyldig, avvises hele oversikten.
function lesMeldinger(): array
{
	$sti = STORAGE_DIR . 'meldinger.csv';
	$feil = 'Meldingene kunne ikke leses. Prøv igjen senere.';
	if (!is_file($sti)) {
		// Bare en bekreftet manglende fil betyr at ingen har sendt inn ennå.
		$filer = scandir(STORAGE_DIR);
		if ($filer !== false && !in_array('meldinger.csv', $filer, true)) {
			return [];
		}
		throw new \RuntimeException($feil);
	}
	if (!is_readable($sti) || !($fil = fopen($sti, 'rb'))) {
		throw new \RuntimeException($feil);
	}

	try {
		if (!flock($fil, LOCK_SH | LOCK_NB) || fseek($fil, 0, SEEK_END) !== 0) {
			throw new \RuntimeException($feil);
		}
		$lengde = ftell($fil);
		if ($lengde === 0) {
			return [];
		}
		if ($lengde === false || fseek($fil, -1, SEEK_END) !== 0 || fgetc($fil) !== "\n"
			|| !rewind($fil) || fgetcsv($fil, 0, ',', '"', '') !== MELDINGSFELT) {
			throw new \RuntimeException($feil);
		}

		$meldinger = [];
		while (($rad = fgetcsv($fil, 0, ',', '"', '')) !== false) {
			if (count($rad) !== count(MELDINGSFELT)) {
				throw new \RuntimeException($feil);
			}
			$melding = array_combine(MELDINGSFELT, $rad);
			if (!gyldigLagretMelding($melding)) {
				throw new \RuntimeException($feil);
			}
			$meldinger[] = $melding;
		}
		// En avbrutt lesing skal aldri gi en delvis oversikt.
		if (ftell($fil) !== $lengde) {
			throw new \RuntimeException($feil);
		}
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

// Låser CSV-filen og legger til meldingen. Hvis filen er tom, skrives overskriften først.
function lagreMelding(array $melding): bool
{
	$overskrift = csvLinje(MELDINGSFELT);
	// Henter hver feltverdi i samme rekkefølge som kolonnene i overskriften.
	$rad = csvLinje(array_map(static fn($felt) => $melding[$felt], MELDINGSFELT));
	$maske = umask(0027);
	try {
		$fil = fopen(STORAGE_DIR . 'meldinger.csv', 'c+b');
	} finally {
		umask($maske);
	}
	if (!$fil) {
		return false;
	}

	try {
		// Lås før vi undersøker om filen trenger overskrift.
		if (!flock($fil, LOCK_EX) || fseek($fil, 0, SEEK_END) !== 0) {
			return false;
		}
		$lengde = ftell($fil);
		if ($lengde === false) {
			return false;
		}
		if ($lengde === 0) {
			$rad = $overskrift . $rad;
		} else {
			// Stopp hvis filen har feil format eller siste rad er ufullstendig.
			if (!rewind($fil) || fgetcsv($fil, 0, ',', '"', '') !== MELDINGSFELT
				|| fseek($fil, -1, SEEK_END) !== 0 || fgetc($fil) !== "\n"
				|| fseek($fil, 0, SEEK_END) !== 0) {
				return false;
			}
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
	} finally {
		fclose($fil); // Frigir også fillåsen.
	}
}
