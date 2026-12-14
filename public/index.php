<?php
declare(strict_types=1);
namespace gimle;

use \gimle\router\Router;
use \gimle\canvas\Canvas;

/**
 * The local absolute location of the site.
 *
 * @var string
 */
define('gimle\\SITE_DIR', substr(__DIR__, 0, strrpos(__DIR__, DIRECTORY_SEPARATOR) + 1));

require SITE_DIR . 'module/gimle/init.php';

require SITE_DIR . 'lib/tilgang.php';
require SITE_DIR . 'lib/melding.php';

ini_set('session.use_strict_mode', '1');
session_start();
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$kontoer = kontoer();
$rolle = $kontoer[$_SESSION['konto'] ?? '']['rolle'] ?? null;
if ($rolle === null) {
	unset($_SESSION['konto']);
}

$router = Router::getInstance();
$router->setCanvas('portal');

$visSide = static function (string $tittel, string $beskjed, int $status = 200) use ($router): void {
	http_response_code($status);
	Canvas::title($tittel . ' – Powerportal');
	$router->setTemplate('start', $tittel, $beskjed);
};

$router->bind('pc', '', static function () use ($router, $rolle, $kontoer, $visSide): void {
	if (!$kontoer) {
		$visSide('Innlogging er utilgjengelig', 'Kontakt den som har satt opp testkontoene.', 503);
		return;
	}
	$feil = '';
	$id = '';
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		if (!gyldigToken()) {
			$visSide('Økten er utløpt', 'Åpne startsiden og prøv igjen.', 403);
			return;
		}
		$id = is_string($_POST['brukernavn'] ?? null) ? trim($_POST['brukernavn']) : '';
		$passord = $_POST['passord'] ?? null;
		if ($rolle === null && is_string($passord) && loggInn($kontoer, $id, $passord)) {
			$rolle = $kontoer[$id]['rolle'];
		} else {
			$feil = 'Feil brukernavn eller passord. Prøv igjen.';
		}
	}
	if ($rolle !== null) {
		omdiriger($rolle === 'leverandor' ? 'leverandor' : 'oversikt');
	}
	Canvas::title('Logg inn – Powerportal');
	$router->setTemplate('innlogging', $feil, $id);
}, [], Router::R_GET | Router::R_HEAD | Router::R_POST);

$router->bind('pc', 'logg-ut', static function () use ($visSide): void {
	if (!gyldigToken()) {
		$visSide('Økten er utløpt', 'Åpne startsiden og prøv igjen.', 403);
		return;
	}
	loggUt();
	omdiriger();
}, [], Router::R_POST);

foreach (['leverandor' => 'leverandor', 'oversikt' => 'leser'] as $sti => $krav) {
	$metoder = Router::R_GET | Router::R_HEAD;
	if ($krav === 'leverandor') {
		$metoder |= Router::R_POST;
	}
	$router->bind('pc', $sti, static function () use ($router, $rolle, $krav, $visSide): void {
		if ($rolle === null) {
			omdiriger();
		}
		if ($rolle !== $krav) {
			$visSide('Ingen tilgang', 'Kontoen din har ikke tilgang til denne siden.', 403);
			return;
		}
		if ($rolle === 'leser') {
			$visSide('Meldingsoversikt', 'Kartet og tekstoversikten er under utvikling.');
			return;
		}

		$verdier = $feil = [];
		$melding = null;
		$grenser = datogrenser();
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			if (!gyldigToken()) {
				$visSide('Økten er utløpt', 'Åpne startsiden og prøv igjen.', 403);
				return;
			}
			[$verdier, $feil, $melding] = validerMelding($_POST, $_SESSION['konto'], $grenser);
			if ($feil) {
				http_response_code(422);
			}
		}
		Canvas::title(($feil ? 'Rett feil – ' : '') . 'Meld inn forventet strømforbruk – Powerportal');
		$router->setTemplate('melding', $verdier, $feil, $melding !== null, $grenser);
	}, [], $metoder);
}

$router->dispatch();

return true;
