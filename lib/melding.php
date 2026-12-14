<?php
declare(strict_types=1);
namespace gimle;

const FYLKER = ['Buskerud', 'Telemark', 'Vestfold'];
const ENDRINGER = ['hoyere' => 'Høyere enn vanlig', 'lavere' => 'Lavere enn vanlig'];

function lesDato(string $dato): ?string
{
	if (!preg_match('~^([0-9]{2})/([0-9]{2})/([0-9]{4})$~D', $dato, $deler)) {
		return null;
	}
	[, $dag, $maaned, $aar] = $deler;
	if (!checkdate((int) $maaned, (int) $dag, (int) $aar)) {
		return null;
	}
	return "$aar-$maaned-$dag";
}

function validerMelding(array $data, string $leverandorId): array
{
	$verdier = [];
	foreach (['fylke', 'fra_dato', 'til_dato', 'endring'] as $felt) {
		$verdier[$felt] = is_string($data[$felt] ?? null) ? $data[$felt] : '';
	}

	$feil = [];
	if (!in_array($verdier['fylke'], FYLKER, true)) {
		$feil['fylke'] = 'Velg et fylke fra listen.';
	}
	$fra = lesDato($verdier['fra_dato']);
	$til = lesDato($verdier['til_dato']);
	if ($fra === null) {
		$feil['fra_dato'] = 'Oppgi en gyldig startdato, for eksempel 14/12/2026.';
	}
	if ($til === null) {
		$feil['til_dato'] = 'Oppgi en gyldig sluttdato, for eksempel 16/12/2026.';
	} elseif ($fra !== null && $til < $fra) {
		$feil['til_dato'] = 'Sluttdatoen kan ikke være før startdatoen.';
	}
	if (!isset(ENDRINGER[$verdier['endring']])) {
		$feil['endring'] = 'Velg om strømforbruket ventes å bli høyere eller lavere enn vanlig.';
	}

	// Behold norsk dato i skjemaet. Bare en gyldig melding får datoer i CSV-format.
	$melding = $feil ? null : [
		'leverandor_id' => $leverandorId,
		'fylke' => $verdier['fylke'],
		'fra_dato' => $fra,
		'til_dato' => $til,
		'endring' => $verdier['endring'],
	];
	return [$verdier, $feil, $melding];
}
