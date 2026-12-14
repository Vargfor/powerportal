<?php
declare(strict_types=1);
namespace gimle;

const MELDINGSFELT = ['leverandor_id', 'fylke', 'fra_dato', 'til_dato', 'endring'];

// Bygg raden i minnet slik at vi kan sjekke antall byte skrevet til filen.
function csvLinje(array $felt): string
{
	$buffer = fopen('php://memory', 'w+b');
	try {
		if (fputcsv($buffer, $felt, ',', '"', '', "\n") === false || !rewind($buffer)) {
			throw new \RuntimeException('Kunne ikke lage CSV-rad.');
		}
		$linje = stream_get_contents($buffer);
		if ($linje === false || $linje === '') {
			throw new \RuntimeException('Kunne ikke lese CSV-rad.');
		}
		return $linje;
	} finally {
		fclose($buffer);
	}
}

function lagreMelding(array $melding): bool
{
	$overskrift = csvLinje(MELDINGSFELT);
	$rad = csvLinje(array_map(static fn($felt) => $melding[$felt], MELDINGSFELT));
	$maske = umask(0027);
	try {
		$fil = fopen(STORAGE_DIR . 'meldinger.csv', 'c+b');
	} finally {
		umask($maske);
	}
	if (!$fil) {
		return false;
	}

	try {
		// Lås før vi undersøker om filen trenger overskrift.
		if (!flock($fil, LOCK_EX) || fseek($fil, 0, SEEK_END) !== 0) {
			return false;
		}
		$lengde = ftell($fil);
		if ($lengde === false) {
			return false;
		}
		if ($lengde === 0) {
			$rad = $overskrift . $rad;
		} else {
			// Stopp hvis filen har feil format eller siste rad er ufullstendig.
			if (!rewind($fil) || fgetcsv($fil, 0, ',', '"', '') !== MELDINGSFELT
				|| fseek($fil, -1, SEEK_END) !== 0 || fgetc($fil) !== "\n"
				|| fseek($fil, 0, SEEK_END) !== 0) {
				return false;
			}
		}

		$skrevet = false;
		try {
			$skrevet = fwrite($fil, $rad) === strlen($rad) && fflush($fil);
			return $skrevet;
		} finally {
			if (!$skrevet) {
				ftruncate($fil, $lengde);
			}
		}
	} finally {
		fclose($fil); // Frigir også fillåsen.
	}
}
