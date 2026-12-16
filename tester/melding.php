<?php
declare(strict_types=1);
namespace gimle;

require dirname(__DIR__) . '/lib/melding.php';

$eksempel = [
	'fylke' => 'Telemark',
	'fra_dato' => '14/12/2026',
	'til_dato' => '16/12/2026',
	'endring' => 'hoyere',
	'leverandor_id' => 'skal-ignoreres',
];

[, $feil, $melding] = validerMelding($eksempel, 'leverandor01');
if ($feil || array_values($melding) !== ['leverandor01', 'Telemark', '2026-12-14', '2026-12-16', 'hoyere', '', '', '0']) {
	throw new \RuntimeException('Feil i eksempelmeldingen eller avsenderen.');
}

foreach (['14/12/2026', '29/02/2028', '29/02/2000', '29/02/2040', '01/01/0001', '31/12/9999'] as $dato) {
	[, $feil, $melding] = validerMelding(['fra_dato' => $dato, 'til_dato' => $dato] + $eksempel, 'leverandor01');
	if ($feil || $melding === null) {
		throw new \RuntimeException("Gyldig éndagsperiode ble avvist for $dato.");
	}
}

// Begge endene av en lang periode skal kunne ligge utenfor det tidligere toårsvinduet.
$langPeriode = ['fra_dato' => '29/02/2000', 'til_dato' => '29/02/2040'];
[, $feil, $melding] = validerMelding($langPeriode + $eksempel, 'leverandor01');
if ($feil || $melding['fra_dato'] !== '2000-02-29' || $melding['til_dato'] !== '2040-02-29') {
	throw new \RuntimeException('Feil ved registrering av en lang periode.');
}

$ugyldige = [
	'fylke' => ['Ukjent'],
	'fra_dato' => ['31/02/2026', '29/02/2025', '2026-12-14', '12/14/2026', '01/01/0000'],
	'til_dato' => ['13/12/2026', '31/04/2026', '29/02/2100'],
	'endring' => ['uendret'],
];
foreach ($ugyldige as $felt => $verdier) {
	foreach (array_merge($verdier, [null, '', []]) as $verdi) {
		[, $feil, $melding] = validerMelding([$felt => $verdi] + $eksempel, 'leverandor01');
		if (!isset($feil[$felt]) || $melding !== null) {
			throw new \RuntimeException("Mangler avvisning av ugyldig verdi i $felt.");
		}
	}
}
[, $feil, $melding] = validerMelding(['endring' => 'normalt'] + $eksempel, 'A');
if ($feil || array_values($melding) !== ['A', 'Telemark', '2026-12-14', '2026-12-16', 'normalt', '', '', '0']) {
	throw new \RuntimeException('Som vanlig uten tall skal gi to tomme tallfelt og ingen korrigering.');
}
foreach ([
	['0', '0,001', 'hoyere', '0'],
	['10000', '10000,000', 'normalt', '0'],
	['10.125', '10,125', 'normalt', '1'],
	['0', '0', 'normalt', '0'],
	['10000', '12000', 'hoyere', '1'],
	['4000.125', '0', 'lavere', '0'],
	['', '', 'lavere', '1'],
] as [$normal, $forventet, $retning, $rettelse]) {
	$nye = ['normal_kwh' => $normal, 'forventet_kwh' => $forventet, 'korrigering' => $rettelse];
	[$verdier, $feil, $melding] = validerMelding($nye + ['endring' => $retning] + $eksempel, 'A');
	if ($feil || $melding === null || $melding['leverandor_id'] !== 'A' || $melding['endring'] !== $retning) {
		throw new \RuntimeException('Gyldig forbruk eller korrigering ble avvist.');
	}
	foreach ($nye as $felt => $verdi) {
		if ($melding[$felt] !== $verdi || $verdier[$felt] !== $verdi) {
			throw new \RuntimeException("Feil verdi i $felt.");
		}
	}
}
foreach (['9,999', '10.001'] as $forventet) {
	$nye = ['endring' => 'normalt', 'normal_kwh' => '10', 'forventet_kwh' => $forventet];
	[, $feil, $melding] = validerMelding($nye + $eksempel, 'A');
	if ($melding !== null || !isset($feil['forventet_kwh'])) {
		throw new \RuntimeException('Som vanlig må avvise selv én Wh i avvik.');
	}
}
foreach ([
	['', '12', '0', 'normal_kwh'],
	['10', '', '0', 'forventet_kwh'],
	['10', '10', '0', 'forventet_kwh'],
	['10', '9', '0', 'forventet_kwh'],
	['-1', '0', '0', 'normal_kwh'],
	['0', '1.2345', '0', 'forventet_kwh'],
	['0', '1e5', '0', 'forventet_kwh'],
	['0', '10000000000', '0', 'forventet_kwh'],
	['0', "2\n", '0', 'forventet_kwh'],
	[[], '', '0', 'normal_kwh'],
	['', [], '0', 'forventet_kwh'],
	['', '', [], 'korrigering'],
	['', '', 'ja', 'korrigering'],
] as [$normal, $forventet, $rettelse, $felt]) {
	$nye = ['normal_kwh' => $normal, 'forventet_kwh' => $forventet, 'korrigering' => $rettelse];
	[, $feil, $melding] = validerMelding($nye + $eksempel, 'A');
	if ($melding !== null || !isset($feil[$felt])) {
		throw new \RuntimeException("Manglende feil i $felt.");
	}
}
echo "Alle kontrollene av meldingsfeltene besto.\n";
