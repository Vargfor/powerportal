<?php
declare(strict_types=1);
namespace gimle;

// Lager fire perioder med forventninger per dag og én rettelse uten nye tall.
function demomeldinger(): array
{
	$perioder = [
		['2026-12-07', '2026-12-09', [
			'demo-grenland' => ['hoyere', '10000', '11000'],
			'demo-fjellstrom' => ['normalt', '6000', '6000'],
			'demo-midtmark' => ['lavere', '4000', '3800'],
			'demo-dalstrom' => ['lavere', '15000', '13500'],
			'demo-bergdal' => ['normalt', '8000', '8000'],
		]],
		['2026-12-14', '2026-12-16', [
			'demo-grenland' => ['hoyere', '10000', '12000'],
			'demo-fjellstrom' => ['hoyere', '6000', '6600'],
			'demo-midtmark' => ['lavere', '4000', '3400'],
			'demo-dalstrom' => ['hoyere', '15000', '17250'],
			'demo-bergdal' => ['lavere', '8000', '7200'],
		]],
		['2026-12-21', '2026-12-23', [
			'demo-grenland' => ['normalt', '10000', '10000'],
			'demo-fjellstrom' => ['hoyere', '6000', '6900'],
			'demo-midtmark' => ['normalt', '4000', '4000'],
			'demo-dalstrom' => ['hoyere', '15000', '18000'],
			'demo-bergdal' => ['hoyere', '8000', '8400'],
		]],
		['2027-01-04', '2027-01-06', [
			'demo-grenland' => ['hoyere', '10000', '11500'],
			'demo-fjellstrom' => ['lavere', '', ''],
			'demo-midtmark' => ['hoyere', '4000', '4400'],
			'demo-dalstrom' => ['normalt', '', ''],
			'demo-bergdal' => ['lavere', '8000', '7600'],
		]],
	];

	$meldinger = [];
	foreach ($perioder as [$fra, $til, $anslag]) {
		foreach ($anslag as $id => [$nivaa, $normal, $forventet]) {
			$meldinger[] = [
				'leverandor_id' => $id, 'fylke' => DEMOLEVERANDORER[$id]['fylke'],
				'fra_dato' => $fra, 'til_dato' => $til, 'endring' => $nivaa,
				'normal_kwh' => $normal, 'forventet_kwh' => $forventet, 'korrigering' => '0',
			];
		}
	}
	$meldinger[] = [
		'leverandor_id' => 'demo-fjellstrom', 'fylke' => 'Telemark',
		'fra_dato' => '2026-12-22', 'til_dato' => '2026-12-22', 'endring' => 'lavere',
		'normal_kwh' => '', 'forventet_kwh' => '', 'korrigering' => '1',
	];
	return $meldinger;
}

// Skriver en komplett, separat demofil. En identisk fil kan gjenbrukes, andre filer blir aldri overskrevet.
function opprettDemomeldinger(): void
{
	$sti = STORAGE_DIR . 'demomeldinger.csv';
	$meldinger = demomeldinger();
	if (is_file($sti)) {
		if (lesMeldingsfil(true) !== $meldinger) {
			throw new \RuntimeException('Eksisterende demodata avviker fra eksemplet. Filen er beholdt.');
		}
		return;
	}

	$innhold = csvLinje(MELDINGSFELT);
	foreach ($meldinger as $melding) {
		if (!gyldigLagretMelding($melding)) {
			throw new \RuntimeException('Ugyldig demomelding.');
		}
		$innhold .= meldingsrad($melding);
	}
	$midlertidig = STORAGE_DIR . 'demo-' . bin2hex(random_bytes(12)) . '.tmp';
	$fil = aapneLagringsfil($midlertidig, 'xb');
	if (!$fil) {
		throw new \RuntimeException('Kan ikke opprette demofil.');
	}
	try {
		if (!flock($fil, LOCK_EX) || fwrite($fil, $innhold) !== strlen($innhold) || !fsync($fil)) {
			throw new \RuntimeException('Kan ikke skrive demomeldingene.');
		}
		// En hard lenke gjør filen synlig først når alle radene er skrevet.
		if (!link($midlertidig, $sti)) {
			throw new \RuntimeException('Kunne ikke opprette demofilen uten å overskrive en eksisterende fil.');
		}
	} finally {
		fclose($fil);
		unlink($midlertidig);
	}
}
