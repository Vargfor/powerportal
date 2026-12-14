<?php
declare(strict_types=1);
namespace gimle;
[$feil, $brukernavn] = inc_get_args();
?>
<h1>Logg inn</h1>
<p>Bruk testkontoen din for å åpne Powerportal.</p>
<?php if ($feil !== ''): ?>
	<p class="feil" id="feil" role="alert"><?=htmlspecialchars($feil)?></p>
<?php endif; ?>
<form method="post" action="<?=htmlspecialchars(BASE_PATH)?>" class="innlogging">
	<input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>">
	<label for="brukernavn">Brukernavn</label>
	<input id="brukernavn" name="brukernavn" autocomplete="username" required
		value="<?=htmlspecialchars($brukernavn)?>"<?=$feil !== '' ? ' aria-describedby="feil"' : ''?>>
	<label for="passord">Passord</label>
	<input type="password" id="passord" name="passord" autocomplete="current-password" required>
	<button type="submit">Logg inn</button>
</form>
<?php return true;
