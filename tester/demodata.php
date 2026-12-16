<?php
declare(strict_types=1);
namespace gimle;

require __DIR__ . '/../lib/melding.php';
require __DIR__ . '/../lib/lagring.php';
require __DIR__ . '/../lib/oversikt.php';
require __DIR__ . '/../lib/statistikk.php';
require __DIR__ . '/../cli/demodata.php';

// Sammenligner kontrolltallene med de lagrede demomeldingene for én dato.
function sjekkDemotall(string $dato, array $rad, array $forventet): void
{
	foreach ($forventet as $felt => $verdi) {
		if ($rad[$felt] !== $verdi) {
			throw new \RuntimeException("Feil i $felt for $dato.");
		}
	}
}

$mappe = sys_get_temp_dir() . '/powerportal-demo-' . bin2hex(random_bytes(12));
if (!mkdir($mappe, 0700)) {
	throw new \RuntimeException('Kunne ikke opprette testmappe.');
}
define(__NAMESPACE__ . '\\STORAGE_DIR', $mappe . '/');
$demo = STORAGE_DIR . 'demomeldinger.csv';
$fil = STORAGE_DIR . 'meldinger.csv';
try {
	opprettDemomeldinger();
	$innhold = file_get_contents($demo);
	opprettDemomeldinger();
	$meldinger = lesMeldinger();
	if (is_file($fil) || is_file(STORAGE_DIR . 'testkontoer.json') || count($meldinger) !== 21
		|| count(DEMOLEVERANDORER) !== 5 || file_get_contents($demo) !== $innhold) {
		throw new \RuntimeException('Demodata må kunne opprettes to ganger uten duplikater eller andre filer.');
	}

	$dag = beregnStatistikk($meldinger, '2026-12-16', '2026-12-16');
	sjekkDemotall('16/12 Telemark', $dag['fylker']['Telemark'], [
		'leverandorer' => 3, 'leverandorer_med_kwh' => 3, 'hoyere' => 1, 'lavere' => 1,
		'normal_kwh' => 20000, 'forventet_kwh' => 22000, 'avvik_kwh' => 2000, 'prosent' => 10.0,
	]);
	sjekkDemotall('16/12 Buskerud', $dag['fylker']['Buskerud'], [
		'leverandorer' => 2, 'normal_kwh' => 23000, 'forventet_kwh' => 24450,
	]);
	sjekkDemotall('16/12 Vestfold', $dag['fylker']['Vestfold'], ['meldinger' => 0]);
	foreach (['Telemark' => 3, 'Buskerud' => 2, 'Vestfold' => 0] as $fylke => $antall) {
		$punkter = $dag['fylker'][$fylke]['kartpunkter'];
		if (count($punkter) !== $antall) {
			throw new \RuntimeException("Feil antall kartpunkter i $fylke.");
		}
		foreach ($punkter as $punkt) {
			if ($punkt['fylke'] !== $fylke) {
				throw new \RuntimeException('Kartpunktet tilhører feil fylke.');
			}
		}
	}
	$tom = beregnStatistikk($meldinger, '2026-12-17', '2026-12-17');
	sjekkDemotall('17/12', $tom['fylker']['Telemark'], ['kartpunkter' => []]);
	sjekkDemotall('Grenland Energi', $dag['fylker']['Telemark']['kartpunkter'][0], [
		'meldinger' => 1, 'normal_kwh' => 10000, 'forventet_kwh' => 12000, 'prosent' => 20.0,
	]);
	$rettet = beregnStatistikk($meldinger, '2026-12-22', '2026-12-22');
	sjekkDemotall('Fjellstrøm', $rettet['fylker']['Telemark']['kartpunkter'][1], [
		'meldinger' => 2, 'normal_kwh' => null, 'forventet_kwh' => null, 'forste_dato' => '2026-12-22',
	]);
	$periode = beregnStatistikk($meldinger, '2026-12-07', '2027-01-06');
	foreach (['2026-50', '2026-51', '2026-52', '2027-01'] as $uke) {
		$fylker = $periode['uker'][$uke]['fylker'];
		sjekkDemotall($uke, $fylker['Telemark'], ['leverandorer' => 3]);
		sjekkDemotall($uke, $fylker['Buskerud'], ['leverandorer' => 2]);
	}
	sjekkDemotall('uke 52', $periode['uker']['2026-52']['fylker']['Telemark'], [
		'hoyere' => 2, 'lavere' => 1, 'normalt' => 3, 'normal_kwh' => 54000, 'forventet_kwh' => 55800,
	]);
	$januar = beregnStatistikk($meldinger, '2027-01-04', '2027-01-04');
	sjekkDemotall('04/01', $januar['totalt'], ['leverandorer' => 5, 'leverandorer_med_kwh' => 3]);

	$gammel = csvLinje(OPPRINNELIGE_FELT) . "leverandor01,Vestfold,2026-12-01,2026-12-31,lavere\n";
	file_put_contents($fil, $gammel);
	if (count(lesMeldinger()) !== 22 || file_get_contents($fil) !== $gammel) {
		throw new \RuntimeException('Lesing skal beholde tidligere meldinger.');
	}
	$avvik = csvLinje(MELDINGSFELT) . "demo-grenland,Buskerud,2026-12-16,2026-12-16,normalt,,,0\n";
	file_put_contents($demo, $avvik);
	foreach (['opprett', 'les'] as $handling) {
		try {
			if ($handling === 'opprett') {
				opprettDemomeldinger();
			} else {
				lesMeldinger();
			}
		} catch (\RuntimeException $feil) {
			if (file_get_contents($demo) === $avvik && file_get_contents($fil) === $gammel) {
				continue;
			}
		}
		throw new \RuntimeException('Feil fylke skal avvises uten overskriving.');
	}
	echo "Alle kontrollene av demodata besto.\n";
} finally {
	foreach ([$demo, $fil] as $sti) {
		if (is_file($sti)) {
			unlink($sti);
		}
	}
	rmdir($mappe);
}
