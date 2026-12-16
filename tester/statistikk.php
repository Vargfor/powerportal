<?php
declare(strict_types=1);
namespace gimle;

require __DIR__ . '/../lib/melding.php';
require __DIR__ . '/../lib/oversikt.php';
if (!is_file(__DIR__ . '/../lib/statistikk.php')) {
	echo "Statistikkberegningen mangler. Ingen tester er kjørt.\n";
	exit(2);
}
require __DIR__ . '/../lib/statistikk.php';
require __DIR__ . '/../lib/statistikkside.php';

// Sammenligner de oppgitte feltene, også når forventet verdi er null.
function sjekkStatistikk(string $test, array $rad, array $forventet): void
{
	foreach ($forventet as $felt => $verdi) {
		if (!array_key_exists($felt, $rad) || $rad[$felt] !== $verdi) {
			throw new \RuntimeException("$test feilet for $felt.");
		}
	}
}

// Fiktive meldinger i registreringsrekkefølge. De fem første feltene er det opprinnelige CSV-formatet.
$fra = '2026-12-14';
$midt = '2026-12-15';
$til = '2026-12-16';
$a = [
	'leverandor_id' => 'A', 'fylke' => 'Telemark',
	'fra_dato' => $fra, 'til_dato' => $til, 'endring' => 'hoyere',
];
$vestfold = [
	'fylke' => 'Vestfold', 'fra_dato' => '2026-12-01', 'til_dato' => '2026-12-31',
	'endring' => 'lavere',
] + $a;
$tall = beregnStatistikk([$a, $vestfold], $fra, '2026-12-20');
$uke = $tall['uker']['2026-51']['fylker'];
sjekkStatistikk('Gammel melding', $uke['Telemark'], [
	'hoyere' => 3, 'lavere' => 0, 'meldinger' => 1, 'dager_med_kwh' => 0,
	'normal_kwh' => null, 'forventet_kwh' => null, 'avvik_kwh' => null, 'prosent' => null,
]);
sjekkStatistikk('Avgrenset uke', $uke['Vestfold'], ['hoyere' => 0, 'lavere' => 7, 'meldinger' => 1]);
sjekkStatistikk('Ingen meldinger', $uke['Buskerud'], ['meldinger' => 0, 'leverandorer' => 0, 'normalt' => 0]);
sjekkStatistikk('Tom periode', beregnStatistikk([$a], '2027-01-01', '2027-01-01')['totalt'],
	['meldinger' => 0, 'normal_kwh' => null]);

$medTall = ['normal_kwh' => '10000', 'forventet_kwh' => '12000'] + $a;
$somVanlig = ['endring' => 'normalt', 'fra_dato' => $midt, 'til_dato' => $midt] + $a;
$tall = beregnStatistikk([$somVanlig, ['leverandor_id' => 'B'] + $somVanlig], $fra, $til);
sjekkStatistikk('To meldinger om normalt forbruk samme dag', $tall['uker']['2026-51']['fylker']['Telemark'], [
	'meldinger' => 2, 'leverandorer' => 2, 'hoyere' => 0, 'normalt' => 1, 'lavere' => 0,
	'dager_med_kwh' => 0, 'normal_kwh' => null,
]);
$likeTall = ['normal_kwh' => '10000', 'forventet_kwh' => '10000,000'] + $somVanlig;
sjekkStatistikk('Normalt med tall', beregnStatistikk([$likeTall], $midt, $midt)['totalt'], [
	'normalt' => 1, 'normal_kwh' => 10000, 'forventet_kwh' => 10000, 'avvik_kwh' => 0, 'prosent' => 0.0,
]);
$rettetTilNormalt = ['korrigering' => '1'] + $somVanlig;
$tall = beregnStatistikk([$medTall, $rettetTilNormalt], $fra, $til);
sjekkStatistikk('Bare midtdagen korrigert til normalt', $tall['fylker']['Telemark'], [
	'hoyere' => 2, 'normalt' => 1, 'lavere' => 0, 'dager_med_kwh' => 2, 'forventet_kwh' => 24000,
]);
$b = ['leverandor_id' => 'B', 'normal_kwh' => '6000', 'forventet_kwh' => '6600'] + $a;
$c = ['leverandor_id' => 'C', 'normal_kwh' => '4000', 'forventet_kwh' => '3400', 'endring' => 'lavere'] + $a;
$d = ['leverandor_id' => 'D'] + $a;
$e = ['leverandor_id' => 'E'] + $a;
$tall = beregnStatistikk([$medTall, $b, $c, $d, $e], $til, $til);
sjekkStatistikk('Tre av fem og begge retninger', $tall['fylker']['Telemark'], [
	'meldinger' => 5, 'leverandorer' => 5, 'leverandorer_med_kwh' => 3, 'dager_med_kwh' => 1,
	'hoyere' => 1, 'lavere' => 1, 'normal_kwh' => 20000, 'forventet_kwh' => 22000,
	'avvik_kwh' => 2000, 'prosent' => 10.0,
]);
sjekkStatistikk('Fem innsendinger samme dag', beregnStatistikk([$a, $a, $a, $a, $a], $midt, $midt)['totalt'],
	['meldinger' => 5, 'hoyere' => 1, 'leverandorer' => 1]);

$lavere = ['fra_dato' => $midt, 'til_dato' => $midt, 'endring' => 'lavere'] + $a;
$motvekt = ['leverandor_id' => 'B', 'normal_kwh' => '10000', 'forventet_kwh' => '8000'] + $lavere;
sjekkStatistikk('Netto null uten melding om normalt nivå', beregnStatistikk([$medTall, $motvekt], $midt, $midt)['totalt'],
	['hoyere' => 1, 'normalt' => 0, 'lavere' => 1, 'avvik_kwh' => 0]);
sjekkStatistikk('Tre nivåer samme dag', beregnStatistikk([$medTall, $somVanlig, $lavere], $midt, $midt)['totalt'],
	['hoyere' => 1, 'normalt' => 1, 'lavere' => 1, 'meldinger' => 3, 'forventet_kwh' => 12000]);
$rettelse = ['korrigering' => '1'] + $lavere;
$tall = beregnStatistikk([$medTall, $lavere], $fra, $til);
sjekkStatistikk('Vanlig overlapp beholder tidligere kWh', $tall['totalt'], [
	'hoyere' => 3, 'lavere' => 1, 'dager_med_kwh' => 3, 'normal_kwh' => 30000, 'forventet_kwh' => 36000,
]);
$tall = beregnStatistikk([$medTall, $rettelse], $fra, $til);
sjekkStatistikk('Korrigering bare 15. desember', $tall['fylker']['Telemark'], [
	'meldinger' => 2, 'hoyere' => 2, 'lavere' => 1, 'dager_med_kwh' => 2,
	'normal_kwh' => 20000, 'forventet_kwh' => 24000, 'avvik_kwh' => 4000, 'prosent' => 20.0,
]);
sjekkStatistikk('Korrigert dag uten tall', beregnStatistikk([$medTall, $rettelse], $midt, $midt)['totalt'],
	['hoyere' => 0, 'lavere' => 1, 'leverandorer_med_kwh' => 0, 'normal_kwh' => null]);
$annen = ['fylke' => 'Buskerud'] + $medTall;
$tall = beregnStatistikk([$medTall, $b, $annen, $rettelse], $midt, $midt);
sjekkStatistikk('Annen leverandør', $tall['fylker']['Telemark'], [
	'hoyere' => 1, 'lavere' => 1, 'normal_kwh' => 6000, 'forventet_kwh' => 6600,
]);
sjekkStatistikk('Annet fylke', $tall['fylker']['Buskerud'], ['hoyere' => 1, 'normal_kwh' => 10000]);
sjekkStatistikk('Samme leverandør i to fylker', $tall['totalt'], [
	'leverandorer' => 2, 'hoyere' => 1, 'normal_kwh' => 16000, 'forventet_kwh' => 18600,
	'prosent' => 16.25,
]);
$ny = ['normal_kwh' => '4000', 'forventet_kwh' => '3600'] + $lavere;
sjekkStatistikk('Siste kWh per dato', beregnStatistikk([$medTall, $ny], $midt, $til)['totalt'],
	['normal_kwh' => 14000, 'forventet_kwh' => 15600, 'hoyere' => 2, 'lavere' => 1]);
sjekkStatistikk('Korrigering med tall', beregnStatistikk([$medTall, ['korrigering' => '1'] + $ny], $midt, $midt)['totalt'],
	['hoyere' => 0, 'lavere' => 1, 'avvik_kwh' => -400, 'prosent' => -10.0]);
$fraNull = ['normal_kwh' => '0', 'forventet_kwh' => '500'] + $a;
sjekkStatistikk('Null i normalforbruk', beregnStatistikk([$fraNull], $til, $til)['totalt'],
	['normal_kwh' => 0, 'avvik_kwh' => 500, 'prosent' => null, 'leverandorer_med_kwh' => 1]);
// Kontroller selve prosentberegningen også når begge summer er null.
sjekkStatistikk('To nullverdier', oppsummerStatistikk(['normal_wh' => 0, 'forventet_wh' => 0]),
	['normal_kwh' => 0, 'forventet_kwh' => 0, 'avvik_kwh' => 0, 'prosent' => null]);
$etterRettelse = beregnStatistikk([$medTall, $rettelse, $lavere], $midt, $midt);
sjekkStatistikk('Gamle tall kommer ikke tilbake', $etterRettelse['totalt'],
	['meldinger' => 3, 'hoyere' => 0, 'lavere' => 1, 'normal_kwh' => null]);
$desimal = ['normal_kwh' => '0.1', 'forventet_kwh' => '0.201'] + $a;
sjekkStatistikk('Desimaler', beregnStatistikk([$desimal], $fra, $til)['totalt'],
	['normal_kwh' => 0.3, 'forventet_kwh' => 0.603, 'avvik_kwh' => 0.303]);

$nyttaar = ['fra_dato' => '2026-12-20', 'til_dato' => '2027-01-20'] + $medTall;
$tall = beregnStatistikk([$nyttaar], '2026-12-31', '2027-01-04');
sjekkStatistikk('Første deluke', $tall['uker']['2026-53'], ['fra_dato' => '2026-12-31', 'til_dato' => '2027-01-03']);
sjekkStatistikk('ISO-uke 53', $tall['uker']['2026-53']['fylker']['Telemark'], ['hoyere' => 4, 'meldinger' => 1]);
sjekkStatistikk('ISO-uke 1', $tall['uker']['2027-01']['fylker']['Telemark'], ['hoyere' => 1, 'meldinger' => 1]);
sjekkStatistikk('Samme melding i to uker', $tall['totalt'], ['hoyere' => 5, 'meldinger' => 1, 'normal_kwh' => 50000]);
$sommertid = ['fra_dato' => '2027-03-27', 'til_dato' => '2027-03-29'] + $medTall;
sjekkStatistikk('Tre kalenderdager ved sommertid', beregnStatistikk([$sommertid], '2027-03-27', '2027-03-29')['totalt'],
	['hoyere' => 3, 'forventet_kwh' => 36000]);
foreach ([[$til, $fra], ['2026-02-29', $til]] as [$start, $slutt]) {
	try {
		beregnStatistikk([], $start, $slutt);
	} catch (\InvalidArgumentException) {
		continue;
	}
	throw new \RuntimeException('Ugyldig periode ble godtatt.');
}
// Valgt periode skal beholde alle tall når bare uketabellen skifter side.
$lang = ['fra_dato' => '2026-10-18', 'til_dato' => '2027-01-13'] + $medTall;
$rader = [$lang, $rettelse, $b, $c, $vestfold];
$hele = beregnStatistikk($rader, '2026-10-18', '2027-01-13');
$en = beregnStatistikk($rader, '2026-10-18', '2027-01-13', 1);
$to = beregnStatistikk($rader, '2026-10-18', '2027-01-13', 2);
if ($en['sider'] !== 2 || count($en['uker']) !== 12 || $en['uker'] + $to['uker'] !== $hele['uker']
	|| $en['totalt'] !== $hele['totalt'] || $to['fylker'] !== $hele['fylker']) {
	throw new \RuntimeException('Feil ved oppdeling av uketabellen.');
}
sjekkStatistikk('Høst og årsskifte', $to['fylker']['Telemark'], [
	'hoyere' => 88, 'lavere' => 3, 'meldinger' => 4, 'dager_med_kwh' => 88,
	'normal_kwh' => 900000, 'forventet_kwh' => 1074000,
]);
$lang = ['fra_dato' => '0001-01-01', 'til_dato' => '9999-12-31'] + $a;
$stor = beregnStatistikk([$lang], '0001-01-01', '9999-12-31', 1);
$siste = beregnStatistikk([$lang], '0001-01-01', '9999-12-31', $stor['sider']);
if ($stor['dager'] !== 3652059 || $siste['totalt']['hoyere'] !== 3652059
	|| $siste['uker']['9999-52']['til_dato'] !== '9999-12-31') {
	throw new \RuntimeException('Feil ved yttergrensene for firesifrede år.');
}
[$valg, $feil, $start, $slutt, $side] = validerStatistikkSok([], new \DateTimeImmutable('2026-12-13 23:30 UTC'));
if ($feil || $start !== '2026-12-14' || $slutt !== '2026-12-20' || $valg['fylke'] !== '' || $side !== 1) {
	throw new \RuntimeException('Første visning skal bruke inneværende norske uke.');
}
$sok = ['fra_dato' => '16/12/2026', 'til_dato' => '16/12/2026', 'fylke' => 'Telemark'];
[, $feil, $start, $slutt] = validerStatistikkSok($sok);
if ($feil || $start !== $til || $slutt !== $til) {
	throw new \RuntimeException('Statistikksøk på én dag feilet.');
}
foreach (['fra_dato' => ['29/02/2026', '', []], 'til_dato' => ['15/12/2026', []],
	'fylke' => ['Oslo', []], 'side' => ['0', '-1', '1.2', []]] as $felt => $verdier) {
	foreach ($verdier as $verdi) {
		[, $feil] = validerStatistikkSok([$felt => $verdi] + $sok);
		if (!isset($feil[$felt])) {
			throw new \RuntimeException("Ugyldig $felt i statistikken ble godtatt.");
		}
	}
}
if (visTall(10000.125, 'kWh') !== '10 000,125 kWh' || visTall(0, 'kWh') !== '0 kWh'
	|| visTall(null, 'kWh') !== '–' || visProsent(['normal_kwh' => 0, 'prosent' => null]) !== 'Kan ikke beregnes'
	|| visProsent(['normal_kwh' => 500, 'prosent' => 10.0]) !== '+10 %') {
	throw new \RuntimeException('Feil ved visning av kWh eller prosent.');
}
echo "Alle kontrollene av statistikken besto.\n";
