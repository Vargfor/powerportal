<?php
declare(strict_types=1);
namespace gimle;

if (PHP_SAPI !== 'cli') {
	exit;
}

const STORAGE_DIR = __DIR__ . '/../storage/';
require __DIR__ . '/../lib/melding.php';
require __DIR__ . '/../lib/lagring.php';
require __DIR__ . '/demodata.php';

try {
	opprettDemomeldinger();
	echo count(DEMOLEVERANDORER), ' fiktive leverandører og ', count(lesMeldingsfil(true)), " demomeldinger er klare.\n";
} catch (\RuntimeException $feil) {
	fwrite(STDERR, $feil->getMessage() . "\n");
	exit(1);
}
