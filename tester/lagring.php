<?php
declare(strict_types=1);
namespace gimle;

require dirname(__DIR__) . '/lib/lagring.php';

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
	$forventet = "leverandor_id,fylke,fra_dato,til_dato,endring\n";
	$forventet .= "leverandor01,Telemark,2026-12-14,2026-12-16,hoyere\n";
	if (!lagreMelding($melding) || file_get_contents($fil) !== $forventet) {
		throw new \RuntimeException('Første melding eller overskriften er feil.');
	}
	$melding['endring'] = 'lavere';
	$forventet .= "leverandor01,Telemark,2026-12-14,2026-12-16,lavere\n";
	if (!lagreMelding($melding) || file_get_contents($fil) !== $forventet) {
		throw new \RuntimeException('Andre melding ble ikke lagt til som forventet.');
	}
	foreach (["feil,overskrift\n", $forventet . 'ufullstendig'] as $skadet) {
		file_put_contents($fil, $skadet);
		if (lagreMelding($melding) || file_get_contents($fil) !== $skadet) {
			throw new \RuntimeException('Skadet fil skulle vært avvist uten endring.');
		}
	}
	echo "Alle kontrollene av CSV-lagring besto.\n";
} finally {
	if (is_file($fil)) {
		unlink($fil);
	}
	rmdir($mappe);
}
