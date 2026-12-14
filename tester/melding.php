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
if ($feil || array_values($melding) !== ['leverandor01', 'Telemark', '2026-12-14', '2026-12-16', 'hoyere']) {
	throw new \RuntimeException('Feil i eksempelmeldingen eller avsenderen.');
}

foreach (['14/12/2026', '29/02/2024'] as $dato) {
	[, $feil, $melding] = validerMelding(['fra_dato' => $dato, 'til_dato' => $dato] + $eksempel, 'leverandor01');
	if ($feil || $melding === null) {
		throw new \RuntimeException("Gyldig éndagsperiode ble avvist for $dato.");
	}
}

$ugyldige = [
	'fylke' => ['Ukjent'],
	'fra_dato' => ['31/02/2026', '29/02/2025', '2026-12-14', '12/14/2026', '01/01/0000'],
	'til_dato' => ['13/12/2026', '31/04/2026'],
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
echo "Alle kontrollene av meldingsfeltene besto.\n";
