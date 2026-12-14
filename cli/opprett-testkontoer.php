<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
	exit;
}

$kontoer = [];
$passord = [];
foreach (['leverandor01' => 'leverandor', 'fornybar01' => 'leser', 'statlig01' => 'leser'] as $id => $rolle) {
	$passord[$id] = bin2hex(random_bytes(12));
	$kontoer[$id] = ['rolle' => $rolle, 'hash' => password_hash($passord[$id], PASSWORD_DEFAULT)];
}

$fil = dirname(__DIR__) . '/storage/testkontoer.json';
umask(0027);
$handle = @fopen($fil, 'x');
if (!$handle) {
	fwrite(STDERR, "Kan ikke opprette kontofil. Kontroller om filen finnes eller om skrivetilgang mangler.\n");
	exit(1);
}
$json = json_encode($kontoer, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT) . "\n";
if (fwrite($handle, $json) !== strlen($json) || !fclose($handle)) {
	fwrite(STDERR, "Kunne ikke lagre alle kontoene. Kontroller kontofilen.\n");
	exit(1);
}

foreach ($passord as $id => $verdi) {
	echo $id, "\t", $verdi, "\n";
}
