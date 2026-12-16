<?php
declare(strict_types=1);
namespace gimle;

require dirname(__DIR__) . '/lib/melding.php';
require dirname(__DIR__) . '/lib/oversikt.php';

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

foreach ([
	['2026-12-14 22:59:59 UTC', '2026-12-14'],
	['2026-12-14 23:00:00 UTC', '2026-12-15'],
	['2026-06-30 22:00:00 UTC', '2026-07-01'],
] as [$tid, $forventetDato]) {
	[$verdier, $feil, $dato] = validerSok([], new \DateTimeImmutable($tid));
	if ($feil || $dato !== $forventetDato || $verdier !== ['dato' => norskDato($dato), 'fylke' => '']) {
		throw new \RuntimeException("Feil startvisning for $tid.");
	}
}
foreach (['', '31/02/2026', '01/01/0000', '2026-12-15', []] as $ugyldig) {
	[, $feil] = validerSok(['dato' => $ugyldig, 'fylke' => 'Telemark']);
	if (!isset($feil['dato']) || isset($feil['fylke'])) {
		throw new \RuntimeException('Ugyldig søkedato må gi feltfeil.');
	}
}
foreach (['Ukjent', ['Telemark']] as $ugyldig) {
	[, $feil] = validerSok(['dato' => '15/12/2026', 'fylke' => $ugyldig]);
	if (!isset($feil['fylke']) || isset($feil['dato'])) {
		throw new \RuntimeException('Ugyldig fylke må gi feltfeil.');
	}
}
[, $feil, $dato] = validerSok(['dato' => '29/02/2000', 'fylke' => '']);
if ($feil || $dato !== '2000-02-29' || norskDato($dato) !== '29/02/2000') {
	throw new \RuntimeException('Historisk søk eller datoformat feilet.');
}
$treff = filtrerDato($meldinger, '2026-12-17');
if (grupperEtterFylke($treff, 'Telemark') !== []
	|| grupperEtterFylke($treff, '') !== ['Vestfold' => [$vestfold]]
	|| grupperEtterFylke([$eksempel, $vestfold, $enDag], 'Telemark') !== ['Telemark' => [$eksempel, $enDag]]) {
	throw new \RuntimeException('Feil i fylkesutvalg eller rekkefølge.');
}
$rettelse = ['leverandor_id' => 'A', 'korrigering' => '1'] + $enDag;
$andre = ['leverandor_id' => 'B'] + $rettelse;
$vanlig = ['korrigering' => '0'] + $rettelse;
if (sisteKorrigeringer([$eksempel, $rettelse, $andre, $rettelse, $vanlig]) !== ['A' => 3, 'B' => 2]) {
	throw new \RuntimeException('Oversikten må finne siste korrigering fra hver leverandør.');
}
echo "Alle kontrollene av søk og fylkesutvalg besto.\n";
