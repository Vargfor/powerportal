<?php
declare(strict_types=1);
namespace gimle;
[$verdier, $feil, $lagret, $grenser, $lagringsfeil] = inc_get_args();
?>
<h1>Meld inn forventet strømforbruk</h1>
<p>Innlogget som <strong><?=htmlspecialchars($_SESSION['konto'])?></strong></p>
<p>Velg fylke og periode for kundene dine. Alle feltene er obligatoriske.</p>

<?php if ($feil): ?>
	<p class="feil" tabindex="-1" autofocus>Rett feltene som er merket med feil, og send inn meldingen på nytt.</p>
<?php elseif ($lagringsfeil): ?>
	<p class="feil" tabindex="-1" autofocus><?=htmlspecialchars($lagringsfeil)?></p>
<?php elseif ($lagret): ?>
	<p role="status" tabindex="-1" autofocus><strong>Meldingen er lagret.</strong></p>
<?php endif; ?>

<form class="melding" method="post" action="<?=htmlspecialchars(BASE_PATH)?>leverandor" novalidate>
	<input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>">
	<input type="hidden" name="innsending" value="<?=$_SESSION['innsending']?>">
	<label for="fylke">Fylke</label>
	<?php if (isset($feil['fylke'])): ?>
		<p class="feil" id="feil-fylke"><?=$feil['fylke']?></p>
	<?php endif; ?>
	<select id="fylke" name="fylke" required
		<?=isset($feil['fylke']) ? 'aria-invalid="true" aria-describedby="feil-fylke"' : ''?>>
		<option value="">Velg fylke</option>
		<?php foreach (FYLKER as $fylke): ?>
			<option<?=($verdier['fylke'] ?? '') === $fylke ? ' selected' : ''?>><?=$fylke?></option>
		<?php endforeach; ?>
	</select>

	<p id="datoformat">Velg datoer <?=$grenser['intervall']?>. Skriv dag, måned og år (dd/mm/åååå).</p>
	<?php foreach (['fra_dato' => 'Fra og med', 'til_dato' => 'Til og med'] as $felt => $etikett): ?>
		<label for="<?=$felt?>"><?=$etikett?></label>
		<?php if (isset($feil[$felt])): ?>
			<p class="feil" id="feil-<?=$felt?>"><?=$feil[$felt]?></p>
		<?php endif; ?>
		<div class="dato">
			<input type="text" id="<?=$felt?>" name="<?=$felt?>" required
				data-min="<?=$grenser['min']?>" data-max="<?=$grenser['maks']?>"
				value="<?=htmlspecialchars($verdier[$felt] ?? '')?>" placeholder="dd/mm/åååå"
				aria-describedby="datoformat<?=isset($feil[$felt]) ? ' feil-' . $felt : ''?>"
				<?=isset($feil[$felt]) ? 'aria-invalid="true"' : ''?>
				pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}">
		</div>
	<?php endforeach; ?>

	<fieldset>
		<legend>Forventet strømforbruk</legend>
		<?php if (isset($feil['endring'])): ?>
			<p class="feil" id="feil-endring"><?=$feil['endring']?></p>
		<?php endif; ?>
		<?php foreach (ENDRINGER as $verdi => $etikett): ?>
			<label>
				<input type="radio" name="endring" value="<?=$verdi?>" required
					<?=($verdier['endring'] ?? '') === $verdi ? 'checked' : ''?>
					<?=isset($feil['endring']) ? 'aria-invalid="true" aria-describedby="feil-endring"' : ''?>>
				<?=$etikett?>
			</label>
		<?php endforeach; ?>
	</fieldset>

	<button type="submit">Send inn melding</button>
</form>
<script src="<?=htmlspecialchars(BASE_PATH)?>dato.js" defer></script>
<?php return true;
