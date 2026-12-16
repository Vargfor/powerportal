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
require SITE_DIR . 'lib/lagring.php';
require SITE_DIR . 'lib/oversikt.php';
require SITE_DIR . 'lib/statistikk.php';
require SITE_DIR . 'lib/statistikkside.php';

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

// Viser en side med tittel og beskjed og sender den valgte HTTP-statuskoden.
$visSide = static function (string $tittel, string $beskjed, int $status = 200) use ($router): void {
	http_response_code($status);
	Canvas::title($tittel . ' – Powerportal');
	$router->setTemplate('start', $tittel, $beskjed);
};

// Viser innloggingsskjemaet, sjekker innloggingen og sender brukeren til siden for sin rolle.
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

// Sjekker sikkerhetskoden før brukeren logges ut og sendes tilbake til startsiden.
$router->bind('pc', 'logg-ut', static function () use ($visSide): void {
	if (!gyldigToken()) {
		$visSide('Økten er utløpt', 'Åpne startsiden og prøv igjen.', 403);
		return;
	}
	loggUt();
	omdiriger();
}, [], Router::R_POST);

foreach (['leverandor' => 'leverandor', 'oversikt' => 'leser', 'kart' => 'leser', 'statistikk' => 'leser'] as $sti => $krav) {
	$metoder = Router::R_GET | Router::R_HEAD;
	if ($krav === 'leverandor') {
		$metoder |= Router::R_POST;
	}
	// Sjekker tilgangen før brukeren får se lesersidene eller sende inn en melding.
	$router->bind('pc', $sti, static function () use ($router, $sti, $rolle, $krav, $visSide): void {
		if ($rolle === null) {
			omdiriger();
		}
		if ($rolle !== $krav) {
			$visSide('Ingen tilgang', 'Kontoen din har ikke tilgang til denne siden.', 403);
			return;
		}
		if ($sti === 'statistikk' || $sti === 'kart') {
			header('Referrer-Policy: no-referrer');
			$sok = $_GET;
			// Eldre kartlenker med én dato åpner samme dag på statistikksiden.
			if ($sti === 'kart' && isset($sok['dato'])) {
				$sok['fra_dato'] = $sok['til_dato'] = $sok['dato'];
			}
			[$verdier, $feil, $fra, $til, $side] = validerStatistikkSok($sok);
			$resultat = null;
			$lesefeil = false;
			if (!$feil) {
				try {
					$resultat = beregnStatistikk(lesMeldinger(), $fra, $til, $side);
				} catch (\InvalidArgumentException $e) {
					$feil['side'] = 'Siden finnes ikke. Velg «Vis statistikk» for å gå til første side.';
				} catch (\ErrorException | \RuntimeException $e) {
					error_log('Powerportal kunne ikke hente statistikk.');
					http_response_code(503);
					$lesefeil = true;
				}
			}
			if ($feil) {
				http_response_code(422);
			}
			Canvas::title(($feil || $lesefeil ? 'Feil – ' : '') . 'Statistikk for meldt strømforbruk – Powerportal');
			$router->setTemplate('statistikk', $verdier, $feil, $resultat, $side, $lesefeil);
			return;
		}
		if ($rolle === 'leser') {
			[$verdier, $feil, $dato] = validerSok($_GET);
			$grupper = [];
			$lesefeil = false;
			if ($feil) {
				http_response_code(422);
			} else {
				try {
					$treff = filtrerDato(lesMeldinger(), $dato);
					$grupper = grupperEtterFylke($treff, $verdier['fylke']);
				} catch (\ErrorException | \RuntimeException $e) {
					error_log('Powerportal kunne ikke lese meldingene.');
					http_response_code(503);
					$lesefeil = true;
				}
			}
			Canvas::title(($feil || $lesefeil ? 'Feil – ' : '') . 'Meldingsoversikt – Powerportal');
			$router->setTemplate('oversikt', $verdier, $feil, $grupper, $lesefeil);
			return;
		}

		$verdier = $feil = [];
		$lagret = false;
		$lagringsfeil = '';
		// Skjemaer fra utprøvingen skal ikke kunne lagre ved en gammel innsending.
		$_SESSION['innsending_v2'] ??= bin2hex(random_bytes(16));
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			if (!gyldigToken()) {
				$visSide('Økten er utløpt', 'Åpne startsiden og prøv igjen.', 403);
				return;
			}
			[$verdier, $feil, $melding] = validerMelding($_POST, $_SESSION['konto']);
			if ($feil) {
				http_response_code(422);
			} elseif (($_POST['innsending'] ?? null) !== $_SESSION['innsending_v2']) {
				http_response_code(409);
				$lagringsfeil = 'Skjemaet er utdatert eller allerede brukt. Sjekk om meldingen er sendt før du prøver igjen.';
			} else {
				try {
					$lagret = lagreMelding($melding);
				} catch (\ErrorException | \RuntimeException $e) {
					$lagret = false;
				}
				if ($lagret) {
					unset($_SESSION['innsending_v2']);
					$_SESSION['melding_lagret'] = true;
					omdiriger('leverandor');
				}
				error_log('Powerportal kunne ikke lagre en melding i CSV-filen.');
				http_response_code(503);
				$lagringsfeil = 'Meldingen kunne ikke lagres. Prøv igjen senere. Kontakt systemansvarlig hvis feilen fortsetter.';
			}
		} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
			$lagret = $_SESSION['melding_lagret'] ?? false;
			unset($_SESSION['melding_lagret']);
		}
		Canvas::title(($feil || $lagringsfeil ? 'Feil – ' : '') . 'Meld inn forventet strømforbruk – Powerportal');
		$router->setTemplate('melding', $verdier, $feil, $lagret, $lagringsfeil);
	}, [], $metoder);
}

$router->dispatch();

return true;
