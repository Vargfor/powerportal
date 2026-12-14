<?php
declare(strict_types=1);
namespace gimle;

require dirname(__DIR__) . '/lib/melding.php';

// Bruk en fast testdato slik at ukens eksempel også kan testes senere.
$grenser = datogrenser(new \DateTimeImmutable('2026-12-14 12:00:00 Europe/Oslo'));
foreach ([
	['2026-12-14 12:00:00 Europe/Oslo', '2024-12-14', '2028-12-14'],
	['2028-02-29 12:00:00 Europe/Oslo', '2026-02-28', '2030-02-28'],
	['2026-12-31 22:59:59 UTC', '2024-12-31', '2028-12-31'],
	['2026-12-31 23:00:00 UTC', '2025-01-01', '2029-01-01'],
	['2026-06-30 22:00:00 UTC', '2024-07-01', '2028-07-01'],
] as [$tid, $min, $maks]) {
	$vindu = datogrenser(new \DateTimeImmutable($tid));
	if ($vindu['min'] !== $min || $vindu['maks'] !== $maks) {
		throw new \RuntimeException("Feil datogrenser for $tid.");
	}
}

$eksempel = [
	'fylke' => 'Telemark',
	'fra_dato' => '14/12/2026',
	'til_dato' => '16/12/2026',
	'endring' => 'hoyere',
	'leverandor_id' => 'skal-ignoreres',
];

[, $feil, $melding] = validerMelding($eksempel, 'leverandor01', $grenser);
if ($feil || array_values($melding) !== ['leverandor01', 'Telemark', '2026-12-14', '2026-12-16', 'hoyere']) {
	throw new \RuntimeException('Feil i eksempelmeldingen eller avsenderen.');
}

foreach (['14/12/2026', '29/02/2028', '14/12/2024', '14/12/2028'] as $dato) {
	[, $feil, $melding] = validerMelding(['fra_dato' => $dato, 'til_dato' => $dato] + $eksempel, 'leverandor01', $grenser);
	if ($feil || $melding === null) {
		throw new \RuntimeException("Gyldig éndagsperiode ble avvist for $dato.");
	}
}

foreach (['13/12/2024', '15/12/2028'] as $dato) {
	foreach (['fra_dato', 'til_dato'] as $felt) {
		[, $feil, $melding] = validerMelding([$felt => $dato] + $eksempel, 'leverandor01', $grenser);
		if ($melding !== null || array_keys($feil) !== [$felt]
			|| !str_contains($feil[$felt], '14/12/2024') || !str_contains($feil[$felt], '14/12/2028')) {
			throw new \RuntimeException("Feil grensekontroll for $felt med $dato.");
		}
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
		[, $feil, $melding] = validerMelding([$felt => $verdi] + $eksempel, 'leverandor01', $grenser);
		if (!isset($feil[$felt]) || $melding !== null) {
			throw new \RuntimeException("Mangler avvisning av ugyldig verdi i $felt.");
		}
	}
}
echo "Alle kontrollene av meldingsfeltene besto.\n";
