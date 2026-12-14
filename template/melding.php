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

	<p id="datoformat">Skriv dag, måned og år, for eksempel 14/12/2026.</p>
	<?php foreach (['fra_dato' => 'Fra og med', 'til_dato' => 'Til og med'] as $felt => $etikett): ?>
		<label for="<?=$felt?>"><?=$etikett?></label>
		<div class="dato">
			<input type="text" id="<?=$felt?>" name="<?=$felt?>" required
				aria-describedby="datoformat" placeholder="dd/mm/åååå"
				pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}">
		</div>
	<?php endforeach; ?>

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
<script src="<?=htmlspecialchars(BASE_PATH)?>dato.js" defer></script>
<?php return true;
