<?php
declare(strict_types=1);
namespace gimle;

// Velger norsk kalenderuke ved første besøk og kontrollerer begge datoer, fylke og sidenummer.
function validerStatistikkSok(array $data, ?\DateTimeImmutable $naa = null): array
{
	if (!isset($data['fra_dato']) && !isset($data['til_dato'])) {
		$idag = ($naa ?? new \DateTimeImmutable())->setTimezone(new \DateTimeZone('Europe/Oslo'));
		$data['fra_dato'] = $idag->modify('monday this week')->format('d/m/Y');
		$data['til_dato'] = $idag->modify('sunday this week')->format('d/m/Y');
	}
	$feil = [];
	$verdier = [];
	$datoer = [];
	foreach (['fra_dato', 'til_dato'] as $felt) {
		$verdier[$felt] = is_string($data[$felt] ?? null) ? $data[$felt] : '';
		$datoer[$felt] = lesDato($verdier[$felt]);
		if ($datoer[$felt] === null) {
			$feil[$felt] = 'Skriv en gyldig dato i formatet dd/mm/åååå.';
		}
	}
	if (!$feil && $datoer['fra_dato'] > $datoer['til_dato']) {
		$feil['til_dato'] = 'Sluttdatoen kan ikke være før startdatoen.';
	}
	$fylke = $data['fylke'] ?? '';
	if ($fylke !== '' && !in_array($fylke, FYLKER, true)) {
		$feil['fylke'] = 'Velg et fylke fra listen.';
	}
	$verdier['fylke'] = isset($feil['fylke']) ? '' : $fylke;
	$side = $data['side'] ?? '1';
	if (!is_string($side) || !preg_match('/\A[1-9][0-9]{0,4}\z/', $side)) {
		$feil['side'] = 'Ugyldig sidenummer. Velg «Vis statistikk» for å gå til første side.';
		$side = '1';
	}
	return [$verdier, $feil, $datoer['fra_dato'], $datoer['til_dato'], (int) $side];
}

// Beholder perioden når leseren velger fylke. Den nye uketabellen starter på første side.
function statistikkLenke(array $verdier, string $fylke): string
{
	$verdier['fylke'] = $fylke;
	return BASE_PATH . 'statistikk?' . http_build_query($verdier, '', '&') . '#periode';
}

// Viser tall med norsk desimalkomma og mellomrom. En strek betyr at forbrukstall mangler.
function visTall(int|float|null $tall, string $enhet = '', bool $fortegn = false): string
{
	if ($tall === null) {
		return '–';
	}
	$tekst = rtrim(rtrim(number_format($tall, 3, ',', ' '), '0'), ',');
	return ($fortegn && $tall > 0 ? '+' : '') . $tekst . ($enhet === '' ? '' : ' ' . $enhet);
}

// Skiller manglende forbrukstall fra en prosent som ikke kan beregnes ved null i normalforbruk.
function visProsent(array $rad): string
{
	if ($rad['normal_kwh'] !== null && $rad['prosent'] === null) {
		return 'Kan ikke beregnes';
	}
	return visTall($rad['prosent'], '%', true);
}

// Viser datoen én gang ved enkeltdagssøk og begge datoene ved lengre perioder.
function visPeriode(string $fra, string $til): string
{
	return $fra === $til ? $fra : $fra . ' – ' . $til;
}
