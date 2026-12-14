<?php
declare(strict_types=1);
namespace gimle;

function kontoer(): array
{
	$fil = STORAGE_DIR . 'testkontoer.json';
	if (!is_readable($fil)) {
		return [];
	}
	$data = json_decode(file_get_contents($fil), true);
	return is_array($data) ? $data : [];
}

function gyldigToken(): bool
{
	$token = $_POST['csrf'] ?? null;
	return is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function loggInn(array $kontoer, string $id, string $passord): bool
{
	// Bruk en eksisterende hash også ved ukjent brukernavn for å gjøre samme passordkontroll.
	$konto = $kontoer[$id] ?? null;
	$hash = $konto['hash'] ?? $kontoer['leverandor01']['hash'] ?? '';
	if (!password_verify($passord, $hash) || !$konto || !in_array($konto['rolle'], ['leverandor', 'leser'], true)) {
		return false;
	}

	if (!session_regenerate_id(true)) {
		return false;
	}
	$_SESSION = ['konto' => $id, 'csrf' => bin2hex(random_bytes(32))];
	return true;
}

function loggUt(): void
{
	$_SESSION = [];
	$cookie = session_get_cookie_params();
	setcookie(session_name(), '', [
		'expires' => time() - 3600,
		'path' => $cookie['path'],
		'domain' => $cookie['domain'],
		'secure' => $cookie['secure'],
		'httponly' => $cookie['httponly'],
		'samesite' => $cookie['samesite'],
	]);
	session_destroy();
}

function omdiriger(string $sti = ''): never
{
	header('Location: ' . BASE_PATH . $sti, true, 303);
	exit;
}
