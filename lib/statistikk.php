<?php
declare(strict_types=1);
namespace gimle;

// Samler én dags meldinger i ett fylke. Filrekkefølgen avgjør hvilken melding som kom sist.
function forbrukPerLeverandor(array $meldinger): array
{
	$leverandorer = [];
	foreach ($meldinger as $melding) {
		$id = $melding['leverandor_id'];
		if (($melding['korrigering'] ?? '0') === '1') {
			// En rettelse fjerner også eldre kWh når leverandøren bare oppgir ny retning.
			$leverandorer[$id] = [];
		}
		$leverandorer[$id][$melding['endring']] = true;
		$normal = $melding['normal_kwh'] ?? '';
		$forventet = $melding['forventet_kwh'] ?? '';
		if ($normal === '' && $forventet === '') {
			continue;
		}
		$normalWh = lesWattimer($normal);
		$forventetWh = lesWattimer($forventet);
		if ($normalWh === null || $forventetWh === null) {
			throw new \InvalidArgumentException('Ugyldig eller ufullstendig kWh-par.');
		}
		$leverandorer[$id]['normal_wh'] = $normalWh;
		$leverandorer[$id]['forventet_wh'] = $forventetWh;
	}
	return $leverandorer;
}

// Legger til dagens bidrag. Nøklene gjør at hver rad, leverandør og dato bare telles én gang.
function leggTilStatistikk(array &$sum, string $dato, array $meldinger, array $leverandorer): void
{
	foreach ($meldinger as $melding) {
		$sum['meldinger'][$melding['rad']] = true;
	}
	foreach ($leverandorer as $id => $bidrag) {
		$sum['leverandorer'][$id] = true;
		foreach (ENDRINGER as $retning => $tekst) {
			if (isset($bidrag[$retning])) {
				$sum[$retning][$dato] = true;
			}
		}
		if (isset($bidrag['normal_wh'])) {
			$sum['leverandorer_med_kwh'][$id] = true;
			$sum['dager_med_kwh'][$dato] = true;
			$sum['normal_wh'] = ($sum['normal_wh'] ?? 0) + $bidrag['normal_wh'];
			$sum['forventet_wh'] = ($sum['forventet_wh'] ?? 0) + $bidrag['forventet_wh'];
		}
	}
}

// Teller unike bidrag og regner ut avviket. Manglende måltall og udefinert prosent får verdien null.
function oppsummerStatistikk(array $sum): array
{
	$resultat = [];
	foreach (['meldinger', 'leverandorer', 'leverandorer_med_kwh', 'dager_med_kwh'] as $felt) {
		$resultat[$felt] = count($sum[$felt] ?? []);
	}
	foreach (ENDRINGER as $nivaa => $tekst) {
		$resultat[$nivaa] = count($sum[$nivaa] ?? []);
	}
	$normal = $sum['normal_wh'] ?? null;
	$forventet = $sum['forventet_wh'] ?? null;
	$avvik = $normal === null ? null : $forventet - $normal;
	$resultat['normal_kwh'] = $normal === null ? null : $normal / 1000;
	$resultat['forventet_kwh'] = $forventet === null ? null : $forventet / 1000;
	$resultat['avvik_kwh'] = $avvik === null ? null : $avvik / 1000;
	$resultat['prosent'] = $normal > 0 ? round(100 * $avvik / $normal, 2) : null;
	return $resultat;
}

// Beregner hele perioden og hver ISO-uke per fylke for validerte datoer i formatet åååå-mm-dd.
function beregnStatistikk(array $meldinger, string $fra, string $til): array
{
	$dag = new \DateTimeImmutable($fra . ' Europe/Oslo');
	$slutt = new \DateTimeImmutable($til . ' Europe/Oslo');
	if ($dag > $slutt || $dag->format('Y-m-d') !== $fra || $slutt->format('Y-m-d') !== $til) {
		throw new \InvalidArgumentException('Ugyldig periode.');
	}

	// To like innsendinger er to meldinger, også når de gjelder flere dager.
	foreach ($meldinger as $nr => $melding) {
		$meldinger[$nr]['rad'] = $nr;
	}
	$total = [];
	$fylker = [];
	$uker = [];
	for (; $dag <= $slutt; $dag = $dag->modify('+1 day')) {
		$dato = $dag->format('Y-m-d');
		$uke = $dag->format('o-W');
		$uker[$uke]['fra_dato'] ??= $dato;
		$uker[$uke]['til_dato'] = $dato;
		$grupper = grupperEtterFylke(filtrerDato($meldinger, $dato), '');
		foreach ($grupper as $fylke => $rader) {
			$bidrag = forbrukPerLeverandor($rader);
			$fylker[$fylke] ??= [];
			$uker[$uke]['fylker'][$fylke] ??= [];
			leggTilStatistikk($total, $dato, $rader, $bidrag);
			leggTilStatistikk($fylker[$fylke], $dato, $rader, $bidrag);
			leggTilStatistikk($uker[$uke]['fylker'][$fylke], $dato, $rader, $bidrag);
		}
	}

	// Ta med tomme fylker også i uker uten meldinger.
	$resultat = ['totalt' => oppsummerStatistikk($total)];
	foreach (FYLKER as $fylke) {
		$resultat['fylker'][$fylke] = oppsummerStatistikk($fylker[$fylke] ?? []);
	}
	foreach ($uker as $uke => $data) {
		$resultat['uker'][$uke]['fra_dato'] = $data['fra_dato'];
		$resultat['uker'][$uke]['til_dato'] = $data['til_dato'];
		foreach (FYLKER as $fylke) {
			$resultat['uker'][$uke]['fylker'][$fylke] = oppsummerStatistikk($data['fylker'][$fylke] ?? []);
		}
	}
	return $resultat;
}
