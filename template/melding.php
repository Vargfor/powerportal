<?php
declare(strict_types=1);
namespace gimle;
?>
<h1>Meld inn forventet strømforbruk</h1>
<p>Innlogget som <strong><?=htmlspecialchars($_SESSION['konto'])?></strong></p>
<p>Velg fylke og periode for kundene dine. Alle feltene er obligatoriske.</p>

<form class="melding" method="post" action="<?=htmlspecialchars(BASE_PATH)?>leverandor">
	<input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>">
	<label for="fylke">Fylke</label>
	<select id="fylke" name="fylke" required>
		<option value="">Velg fylke</option>
		<option>Buskerud</option>
		<option>Telemark</option>
		<option>Vestfold</option>
	</select>

	<label for="fra_dato">Fra og med</label>
	<input type="date" id="fra_dato" name="fra_dato" required>

	<label for="til_dato">Til og med</label>
	<input type="date" id="til_dato" name="til_dato" required>

	<fieldset>
		<legend>Forventet strømforbruk</legend>
		<label>
			<input type="radio" name="endring" value="hoyere" required>
			Høyere enn vanlig
		</label>
		<label>
			<input type="radio" name="endring" value="lavere" required>
			Lavere enn vanlig
		</label>
	</fieldset>

	<p id="skjemastatus">Du kan prøve skjemaet. Innsending er foreløpig slått av, og ingen opplysninger blir lagret.</p>
	<button type="submit" disabled aria-describedby="skjemastatus">Send inn melding</button>
</form>
<?php return true;
