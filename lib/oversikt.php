<?php
declare(strict_types=1);
namespace gimle;

// Beholder meldinger som gjelder på valgt dato, også på første og siste dag i perioden.
// Alle datoene er validert og har formatet YYYY-MM-DD.
function filtrerDato(array $meldinger, string $dato): array
{
	$resultat = [];

	foreach ($meldinger as $melding) {
		if ($dato >= $melding['fra_dato'] && $dato <= $melding['til_dato']) {
			$resultat[] = $melding;
		}
	}

	return $resultat;
}

// Sjekker dato og fylke. Uten søkevalg brukes dagens dato i Norge og alle fylker.
function validerSok(array $data, ?\DateTimeImmutable $naa = null): array
{
	$idag = ($naa ?? new \DateTimeImmutable())->setTimezone(new \DateTimeZone('Europe/Oslo'));
	$dato = $data['dato'] ?? $idag->format('d/m/Y');
	$fylke = $data['fylke'] ?? '';
	$verdier = [
		'dato' => is_string($dato) ? $dato : '',
		'fylke' => is_string($fylke) ? $fylke : '',
	];
	$feil = [];
	$sokedato = lesDato($verdier['dato']);
	if ($sokedato === null) {
		$feil['dato'] = 'Skriv en gyldig dato i formatet dd/mm/åååå.';
	}
	if ($fylke !== '' && !in_array($fylke, FYLKER, true)) {
		$feil['fylke'] = 'Velg et fylke fra listen eller alle fylker.';
	}
	return [$verdier, $feil, $sokedato];
}

// Samler meldingene etter fylke. Har leseren valgt ett fylke, tas bare det fylket med.
function grupperEtterFylke(array $meldinger, string $valgtFylke): array
{
	$grupper = [];
	foreach ($meldinger as $melding) {
		$fylke = $melding['fylke'];
		if ($valgtFylke === '' || $fylke === $valgtFylke) {
			$grupper[$fylke][] = $melding;
		}
	}
	return $grupper;
}

// Finner siste korrigering per leverandør blant meldingene for én valgt dato i ett fylke.
function sisteKorrigeringer(array $meldinger): array
{
	$siste = [];
	foreach ($meldinger as $nr => $melding) {
		if (($melding['korrigering'] ?? '0') === '1') {
			$siste[$melding['leverandor_id']] = $nr;
		}
	}
	return $siste;
}

// Gjør om datoen fra åååå-mm-dd i CSV-filen til dd/mm/åååå i oversikten.
function norskDato(string $dato): string
{
	[$aar, $maaned, $dag] = explode('-', $dato);
	return "$dag/$maaned/$aar";
}
