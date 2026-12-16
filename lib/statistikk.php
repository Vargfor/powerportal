<?php
declare(strict_types=1);
namespace gimle;

require_once __DIR__ . '/leverandorer.php';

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

// Teller like dager samlet. Første dato er nøkkelen, så flere leverandører kan melde samme nivå uten dobbelttelling.
function leggTilStatistikk(array &$sum, string $dato, array $meldinger, array $leverandorer, int $dager): void
{
	foreach ($meldinger as $melding) {
		$sum['meldinger'][$melding['rad']] = true;
		if (isset(DEMOLEVERANDORER[$melding['leverandor_id']])) {
			$sum['demomeldinger'][$melding['rad']] = true;
		}
	}
	foreach ($leverandorer as $id => $bidrag) {
		$sum['leverandorer'][$id] = true;
		foreach (ENDRINGER as $retning => $tekst) {
			if (isset($bidrag[$retning])) {
				$sum[$retning][$dato] = $dager;
			}
		}
		if (isset($bidrag['normal_wh'])) {
			$sum['leverandorer_med_kwh'][$id] = true;
			$sum['dager_med_kwh'][$dato] = $dager;
			$sum['normal_wh'] = ($sum['normal_wh'] ?? 0) + $bidrag['normal_wh'] * $dager;
			$sum['forventet_wh'] = ($sum['forventet_wh'] ?? 0) + $bidrag['forventet_wh'] * $dager;
		}
	}
}

// Teller unike bidrag og regner ut avviket. Manglende måltall og udefinert prosent får verdien null.
function oppsummerStatistikk(array $sum): array
{
	$resultat = [];
	foreach (['meldinger', 'demomeldinger', 'leverandorer', 'leverandorer_med_kwh'] as $felt) {
		$resultat[$felt] = count($sum[$felt] ?? []);
	}
	$resultat['dager_med_kwh'] = array_sum($sum['dager_med_kwh'] ?? []);
	foreach (ENDRINGER as $nivaa => $tekst) {
		$resultat[$nivaa] = array_sum($sum[$nivaa] ?? []);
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

const UKER_PER_SIDE = 12;

// Finner starten på hver delperiode der de samme meldingene gjelder, samt grensene for ukene vi viser.
function delperioder(array $meldinger, \DateTimeImmutable $start, \DateTimeImmutable $slutt, array $uker): array
{
	$fra = $start->format('Y-m-d');
	$til = $slutt->format('Y-m-d');
	$grenser = [$fra => $start];
	foreach ([$meldinger, $uker] as $perioder) {
		foreach ($perioder as $periode) {
			$forste = $periode['fra_dato'];
			$siste = $periode['til_dato'];
			if ($forste > $fra && $forste <= $til) {
				$grenser[$forste] = new \DateTimeImmutable($forste . ' UTC');
			}
			if ($siste >= $fra && $siste < $til) {
				$etter = (new \DateTimeImmutable($siste . ' UTC'))->modify('+1 day');
				$grenser[$etter->format('Y-m-d')] = $etter;
			}
		}
	}
	ksort($grenser, SORT_STRING);
	$grenser[] = $slutt->modify('+1 day');
	return array_values($grenser);
}

// Lager én radgruppe per synlig ISO-uke og avgrenser første og siste uke til søkeperioden.
function uketabell(\DateTimeImmutable $start, \DateTimeImmutable $slutt, ?int $side): array
{
	$mandag = $start->modify('monday this week');
	$sider = intdiv($mandag->diff($slutt)->days, 7 * UKER_PER_SIDE) + 1;
	if ($side !== null && ($side < 1 || $side > $sider)) {
		throw new \InvalidArgumentException('Ugyldig sidenummer.');
	}
	$hopp = (($side ?? 1) - 1) * UKER_PER_SIDE;
	$mandag = $mandag->modify("+$hopp weeks");
	$uker = [];
	while ($mandag <= $slutt && ($side === null || count($uker) < UKER_PER_SIDE)) {
		$sondag = $mandag->modify('+6 days');
		$uker[$mandag->format('o-W')] = [
			'fra_dato' => ($mandag < $start ? $start : $mandag)->format('Y-m-d'),
			'til_dato' => ($sondag > $slutt ? $slutt : $sondag)->format('Y-m-d'),
		];
		$mandag = $mandag->modify('+7 days');
	}
	return [$uker, $sider];
}

// Beregner hele perioden og ønsket side i uketabellen. Uten sidenummer får vi alle ukene.
function beregnStatistikk(array $meldinger, string $fra, string $til, ?int $side = null): array
{
	// Datoene er allerede norske kalenderdager. Bruk samme faste tidssone for å telle hele døgn.
	$start = new \DateTimeImmutable($fra . ' UTC');
	$slutt = new \DateTimeImmutable($til . ' UTC');
	if ($start > $slutt || $start->format('Y-m-d') !== $fra || $slutt->format('Y-m-d') !== $til) {
		throw new \InvalidArgumentException('Ugyldig periode.');
	}

	// To like innsendinger er to meldinger, også når de gjelder flere dager.
	foreach ($meldinger as $nr => $melding) {
		$meldinger[$nr]['rad'] = $nr;
	}
	$total = [];
	$fylker = [];
	$punkter = [];
	[$uker, $sider] = uketabell($start, $slutt, $side);
	$grenser = delperioder($meldinger, $start, $slutt, $uker);
	for ($i = 0; isset($grenser[$i + 1]); $i++) {
		$dag = $grenser[$i];
		$dager = $dag->diff($grenser[$i + 1])->days;
		$dato = $dag->format('Y-m-d');
		$uke = $dag->format('o-W');
		$grupper = grupperEtterFylke(filtrerDato($meldinger, $dato), '');
		foreach ($grupper as $fylke => $rader) {
			$bidrag = forbrukPerLeverandor($rader);
			$fylker[$fylke] ??= [];
			leggTilStatistikk($total, $dato, $rader, $bidrag, $dager);
			leggTilStatistikk($fylker[$fylke], $dato, $rader, $bidrag, $dager);
			// Bruk samme korrigerte bidrag i kartboblen som i fylkessummen.
			$demorader = [];
			foreach ($rader as $rad) {
				$id = $rad['leverandor_id'];
				if (isset(DEMOLEVERANDORER[$id]) && DEMOLEVERANDORER[$id]['fylke'] === $fylke) {
					$demorader[$id][] = $rad;
				}
			}
			foreach ($demorader as $id => $grunnlag) {
				$punkter[$id] ??= ['forste_dato' => $dato];
				leggTilStatistikk($punkter[$id], $dato, $grunnlag, [$id => $bidrag[$id]], $dager);
			}
			if (isset($uker[$uke])) {
				$uker[$uke]['fylker'][$fylke] ??= [];
				leggTilStatistikk($uker[$uke]['fylker'][$fylke], $dato, $rader, $bidrag, $dager);
			}
		}
	}

	// Ta med tomme fylker også i uker uten meldinger.
	$resultat = [
		'totalt' => oppsummerStatistikk($total), 'sider' => $sider,
		'dager' => $start->diff($slutt)->days + 1,
	];
	foreach (FYLKER as $fylke) {
		$resultat['fylker'][$fylke] = oppsummerStatistikk($fylker[$fylke] ?? []);
		// Bare fiktive leverandører som har meldt i perioden, har kjente kartpunkter.
		$resultat['fylker'][$fylke]['kartpunkter'] = [];
		foreach (DEMOLEVERANDORER as $id => $punkt) {
			if ($punkt['fylke'] === $fylke && isset($punkter[$id])) {
				$punkt['forste_dato'] = $punkter[$id]['forste_dato'];
				$resultat['fylker'][$fylke]['kartpunkter'][] = $punkt + oppsummerStatistikk($punkter[$id]);
			}
		}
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
