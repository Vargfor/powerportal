<?php
declare(strict_types=1);
namespace gimle;

require dirname(__DIR__) . '/lib/oversikt.php';

if (!function_exists(__NAMESPACE__ . '\\filtrerDato')) {
	echo "Gjenstår: Skriv filtrerDato i lib/oversikt.php før du kjører testen.\n";
	exit(2);
}

// Faste eksempler gjør at testen kan kjøres uten portalens CSV-fil.
$eldre = [
	'leverandor_id' => 'leverandor01',
	'fylke' => 'Telemark',
	'fra_dato' => '2024-12-14',
	'til_dato' => '2026-12-13',
	'endring' => 'hoyere',
];
$eksempel = ['fra_dato' => '2026-12-14', 'til_dato' => '2026-12-16'] + $eldre;
$vestfold = [
	'leverandor_id' => 'leverandor01',
	'fylke' => 'Vestfold',
	'fra_dato' => '2026-12-01',
	'til_dato' => '2026-12-31',
	'endring' => 'lavere',
];
$enDag = ['fra_dato' => '2026-12-15', 'til_dato' => '2026-12-15', 'endring' => 'lavere'] + $eldre;
$meldinger = [$eldre, $eksempel, $vestfold];

$feil = 0;
foreach ([
	['Tom liste', [], '2026-12-15', []],
	['Historisk dato', $meldinger, '2024-12-14', [$eldre]],
	['Siste dag i eldre periode', $meldinger, '2026-12-13', [$eldre, $vestfold]],
	['Første dag', $meldinger, '2026-12-14', [$eksempel, $vestfold]],
	['Midt i perioden', $meldinger, '2026-12-15', [$eksempel, $vestfold]],
	['Siste dag', $meldinger, '2026-12-16', [$eksempel, $vestfold]],
	['Etter perioden', $meldinger, '2026-12-17', [$vestfold]],
	['Ingen treff', $meldinger, '2027-01-01', []],
	['Dagen før éndagsperioden', [$enDag], '2026-12-14', []],
	['To meldinger i samme fylke', [$eksempel, $enDag], '2026-12-15', [$eksempel, $enDag]],
	['Dagen etter éndagsperioden', [$enDag], '2026-12-16', []],
] as [$navn, $liste, $dato, $forventet]) {
	$treff = filtrerDato($liste, $dato);
	if (array_values($treff) !== $forventet) {
		echo "Feil: $navn ($dato). Forventet ", count($forventet), " treff, fikk ", count($treff),
			". Sjekk også innholdet og rekkefølgen.\n";
		$feil++;
	}
}
if ($feil) {
	echo "$feil kontroller feilet.\n";
	exit(1);
}
echo "Alle kontrollene av datofilteret besto.\n";
