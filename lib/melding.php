<?php
declare(strict_types=1);
namespace gimle;

const FYLKER = ['Buskerud', 'Telemark', 'Vestfold'];
const ENDRINGER = [
	'hoyere' => 'Høyere enn vanlig',
	'normalt' => 'Som vanlig',
	'lavere' => 'Lavere enn vanlig',
];

// Gjør om en gyldig dato fra dd/mm/åååå til åååå-mm-dd. Gir null hvis datoen er ugyldig.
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

// Gjør om kWh med komma eller punktum til hele wattimer, slik at summeringen blir nøyaktig.
function lesWattimer(string $kwh): ?int
{
	if (!preg_match('/\A([0-9]{1,10})(?:[,.]([0-9]{1,3}))?\z/', $kwh, $deler)) {
		return null;
	}
	return (int) $deler[1] * 1000 + (int) str_pad($deler[2] ?? '', 3, '0');
}

// Kontrollerer at begge dagstall er oppgitt sammen og stemmer med valgt forbruksnivå.
function validerForbruk(array $data, string $endring): array
{
	$verdier = [];
	$feil = [];
	$wh = [];
	foreach (['normal_kwh', 'forventet_kwh'] as $felt) {
		$verdi = $data[$felt] ?? '';
		$verdier[$felt] = is_string($verdi) ? $verdi : '';
		if ($verdi === '') {
			continue;
		}
		$wh[$felt] = lesWattimer($verdier[$felt]);
		if ($wh[$felt] === null) {
			$feil[$felt] = 'Skriv et tall fra 0 og oppover med maks 10 heltallssifre og 3 desimaler.';
		}
	}
	if (!$feil && $wh) {
		if (!isset($wh['normal_kwh'])) {
			$feil['normal_kwh'] = 'Oppgi også normalforbruket per dag.';
		} elseif (!isset($wh['forventet_kwh'])) {
			$feil['forventet_kwh'] = 'Oppgi også forventet forbruk per dag.';
		} elseif ($endring === 'hoyere' && $wh['forventet_kwh'] <= $wh['normal_kwh']) {
			$feil['forventet_kwh'] = 'Forventet forbruk må være høyere enn normalforbruket.';
		} elseif ($endring === 'normalt' && $wh['forventet_kwh'] !== $wh['normal_kwh']) {
			$feil['forventet_kwh'] = 'Når du velger «Som vanlig», må forventet forbruk være likt normalforbruket.';
		} elseif ($endring === 'lavere' && $wh['forventet_kwh'] >= $wh['normal_kwh']) {
			$feil['forventet_kwh'] = 'Forventet forbruk må være lavere enn normalforbruket.';
		}
	}
	$rettelse = $data['korrigering'] ?? '0';
	$verdier['korrigering'] = $rettelse === '1' ? '1' : '0';
	if ($rettelse !== '0' && $rettelse !== '1') {
		$feil['korrigering'] = 'Velg om meldingen er en korrigering.';
	}
	return [$verdier, $feil];
}

// Sjekker fylke, periode og forventet forbruk. Lager meldingen bare hvis alle feltene er gyldige.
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
	foreach (['fra_dato' => $fra, 'til_dato' => $til] as $felt => $dato) {
		if ($dato === null) {
			$feil[$felt] = 'Skriv en gyldig dato i formatet dd/mm/åååå.';
		}
	}
	if (!isset($feil['fra_dato']) && !isset($feil['til_dato']) && $til < $fra) {
		$feil['til_dato'] = 'Sluttdatoen kan ikke være før startdatoen.';
	}
	if (!isset(ENDRINGER[$verdier['endring']])) {
		$feil['endring'] = 'Velg «Høyere enn vanlig», «Som vanlig» eller «Lavere enn vanlig».';
	}
	[$forbruk, $forbruksfeil] = validerForbruk($data, $verdier['endring']);
	$verdier += $forbruk;
	$feil += $forbruksfeil;

	// Behold norsk dato i skjemaet. Bare en gyldig melding får datoer i CSV-format.
	$melding = $feil ? null : [
		'leverandor_id' => $leverandorId,
		'fylke' => $verdier['fylke'],
		'fra_dato' => $fra,
		'til_dato' => $til,
		'endring' => $verdier['endring'],
	];
	if ($melding !== null && ($forbruk['normal_kwh'] !== '' || $forbruk['korrigering'] === '1')) {
		$melding += $forbruk;
	}
	return [$verdier, $feil, $melding];
}
