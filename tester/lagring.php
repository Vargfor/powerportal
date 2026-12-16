<?php
declare(strict_types=1);
namespace gimle;

require dirname(__DIR__) . '/lib/melding.php';
require dirname(__DIR__) . '/lib/lagring.php';
require dirname(__DIR__) . '/lib/oversikt.php';
require dirname(__DIR__) . '/lib/statistikk.php';

// Bruk alltid en ny testmappe. Testen skal aldri skrive i portalens storage/.
$mappe = sys_get_temp_dir() . '/powerportal-' . bin2hex(random_bytes(12));
if (!mkdir($mappe, 0700)) {
	throw new \RuntimeException('Kunne ikke opprette testmappe.');
}
define(__NAMESPACE__ . '\\STORAGE_DIR', $mappe . '/');
$fil = STORAGE_DIR . 'meldinger.csv';
$melding = [
	'fylke' => 'Telemark',
	'leverandor_id' => 'leverandor01',
	'fra_dato' => '2026-12-14',
	'til_dato' => '2026-12-16',
	'endring' => 'hoyere',
];

try {
	if (lesMeldinger() !== [] || is_file($fil)) {
		throw new \RuntimeException('Lesing før første melding skal ikke opprette en fil.');
	}
	$overskrift = "leverandor_id,fylke,fra_dato,til_dato,endring\n";
	$utvidet = "leverandor_id,fylke,fra_dato,til_dato,endring,normal_kwh,forventet_kwh,korrigering\n";
	$utenTall = ['normal_kwh' => '', 'forventet_kwh' => '', 'korrigering' => '0'];
	$forventet = $utvidet;
	$forventet .= "leverandor01,Telemark,2026-12-14,2026-12-16,hoyere,,,0\n";
	if (!lagreMelding($melding) || file_get_contents($fil) !== $forventet) {
		throw new \RuntimeException('Første melding eller overskriften er feil.');
	}
	$melding['endring'] = 'lavere';
	$forventet .= "leverandor01,Telemark,2026-12-14,2026-12-16,lavere,,,0\n";
	if (!lagreMelding($melding) || file_get_contents($fil) !== $forventet) {
		throw new \RuntimeException('Andre melding ble ikke lagt til som forventet.');
	}
	$normal = ['endring' => 'normalt'] + $melding;
	$forventet .= "leverandor01,Telemark,2026-12-14,2026-12-16,normalt,,,0\n";
	if (!lagreMelding($normal) || file_get_contents($fil) !== $forventet
		|| lesMeldinger() != [['endring' => 'hoyere'] + $melding + $utenTall, $melding + $utenTall, $normal + $utenTall]) {
		throw new \RuntimeException('Som vanlig må kunne lagres og leses sammen med de to andre valgene.');
	}
	foreach (["feil,overskrift\n", $forventet . 'ufullstendig'] as $skadet) {
		file_put_contents($fil, $skadet);
		if (lagreMelding($melding) || file_get_contents($fil) !== $skadet) {
			throw new \RuntimeException('Skadet fil skulle vært avvist uten endring.');
		}
	}
	foreach (['', $overskrift, $utvidet] as $tom) {
		if (file_put_contents($fil, $tom) === false || lesMeldinger() !== []) {
			throw new \RuntimeException('Forventet en tom oversikt.');
		}
	}

	$historisk = ['fra_dato' => '2000-02-29', 'til_dato' => '2000-02-29'] + $melding;
	$gyldig = $overskrift . "leverandor01,Telemark,2000-02-29,2000-02-29,lavere\n";
	$gyldig .= "leverandor01,Telemark,2026-12-14,2026-12-16,hoyere\n";
	if (file_put_contents($fil, $gyldig) === false
		|| lesMeldinger() != [$historisk + $utenTall, ['endring' => 'hoyere'] + $melding + $utenTall]
		|| file_get_contents($fil) !== $gyldig) {
		throw new \RuntimeException('Feil ved lesing av perioder eller felt.');
	}

	// Sjekker at lesingen blir avvist og at innholdet i testfilen er uendret.
	$avvis = static function () use ($fil): void {
		$innhold = file_get_contents($fil);
		try {
			lesMeldinger();
		} catch (\RuntimeException $feil) {
			if (file_get_contents($fil) === $innhold) {
				return;
			}
		}
		throw new \RuntimeException('Skulle avvist hele lesingen uten å endre filen.');
	};
	foreach ([
		"feil,overskrift\n", "\xEF\xBB\xBF" . $gyldig, $gyldig . "\n",
		$gyldig . "a,Telemark,2026-12-14,2026-12-16,hoyere",
		$gyldig . "a,Telemark,2026-12-14,2026-12-16\n",
		$gyldig . "a,Telemark,2026-12-14,2026-12-16,hoyere,ekstra\n",
		$gyldig . ",Telemark,2026-12-14,2026-12-16,hoyere\n",
		$gyldig . "a,Ukjent,2026-12-14,2026-12-16,hoyere\n",
		$gyldig . "a,Telemark,2026-02-29,2026-12-16,hoyere\n",
		$gyldig . "a,Telemark,2026-12-14,16/12/2026,hoyere\n",
		$gyldig . "a,Telemark,2026-12-16,2026-12-14,hoyere\n",
		$gyldig . "a,Telemark,2026-12-14,2026-12-16,ukjent\n",
		$gyldig . "a,Telemark,2026-12-14,2026-12-16,hoyere,1,2,0\n",
		$utvidet . "a,Telemark,2026-12-14,2026-12-16,hoyere\n",
		$utvidet . "a,Telemark,2026-12-14,2026-12-16,hoyere,1,,0\n",
		$utvidet . "a,Telemark,2026-12-14,2026-12-16,hoyere,2,1,0\n",
		$utvidet . "a,Telemark,2026-12-14,2026-12-16,normalt,0,1,0\n",
		$utvidet . "a,Telemark,2026-12-14,2026-12-16,lavere,,,ja\n",
	] as $skadet) {
		if (file_put_contents($fil, $skadet) === false) {
			throw new \RuntimeException('Kunne ikke lage testfil.');
		}
		$avvis();
		if (lagreMelding($melding) || file_get_contents($fil) !== $skadet) {
			throw new \RuntimeException('Ugyldige rader må stoppe skriving uten å endre filen.');
		}
	}

	file_put_contents($fil, $gyldig);
	$skriver = fopen($fil, 'r+b');
	try {
		if (!flock($skriver, LOCK_EX | LOCK_NB)) {
			throw new \RuntimeException('Kunne ikke låse testfilen.');
		}
		$avvis();
	} finally {
		fclose($skriver);
	}
	if (count(lesMeldinger()) !== 2) {
		throw new \RuntimeException('Lesing feilet etter frigitt lås.');
	}
	$gamle = lesMeldinger();
	$medTall = [
		'leverandor_id' => 'testB', 'endring' => 'hoyere',
		'normal_kwh' => '10000,5', 'forventet_kwh' => '12000.5', 'korrigering' => '0',
	] + $melding;
	$rettelse = [
		'leverandor_id' => 'testB', 'fra_dato' => '2026-12-15', 'til_dato' => '2026-12-15',
		'korrigering' => '1',
	] + $melding + $utenTall;
	if (lagreMelding(['korrigering' => '2'] + $medTall) || file_get_contents($fil) !== $gyldig) {
		throw new \RuntimeException('Ugyldig innsending skal ikke starte oppgradering.');
	}
	if (!lagreMelding($medTall) || !lagreMelding($rettelse)
		|| lesMeldinger() != [...$gamle, $medTall, $rettelse]) {
		throw new \RuntimeException('Feil ved oppgradering eller påfølgende innsending.');
	}
	$kopier = [];
	foreach (scandir($mappe) as $navn) {
		if (preg_match('/^meldinger-fem-felt-[0-9a-f]+\.bak$/', $navn)) {
			$kopier[] = file_get_contents(STORAGE_DIR . $navn);
		}
	}
	if ($kopier !== [$gyldig]) {
		throw new \RuntimeException('Forventet én uendret sikkerhetskopi av den opprinnelige filen.');
	}
	$tall = beregnStatistikk(lesMeldinger(), '2026-12-14', '2026-12-16')['fylker']['Telemark'];
	if ($tall['meldinger'] !== 3 || $tall['dager_med_kwh'] !== 2 || $tall['lavere'] !== 1
		|| $tall['normal_kwh'] !== 20001 || $tall['forventet_kwh'] !== 24001) {
		throw new \RuntimeException('Lagring og statistikk er uenige om korrigeringen.');
	}
	echo "Alle kontrollene av CSV-lagring og lesing besto.\n";
} finally {
	foreach (scandir($mappe) as $navn) {
		if (is_file(STORAGE_DIR . $navn)) {
			unlink(STORAGE_DIR . $navn);
		}
	}
	rmdir($mappe);
}
