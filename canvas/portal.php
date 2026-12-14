<?php
declare(strict_types=1);
namespace gimle;
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="nb">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>%title%</title>
	<link rel="stylesheet" href="<?=htmlspecialchars(BASE_PATH)?>portal.css">
</head>
<body>
	<header>
		<strong>Powerportal</strong>
		<?php if (isset($_SESSION['konto'])): ?>
			<form method="post" action="<?=htmlspecialchars(BASE_PATH)?>logg-ut">
				<input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>">
				<button type="submit">Logg ut</button>
			</form>
		<?php endif; ?>
	</header>
	<main>%content%</main>
</body>
</html>
<?php return true;
