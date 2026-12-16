<?php
declare(strict_types=1);
namespace gimle;
[$verdier, $feil, $lagret, $grenser, $lagringsfeil, $kontrollert] = inc_get_args();
?>
<h1>Meld inn forventet strømforbruk</h1>
<p>Innlogget som <strong><?=htmlspecialchars($_SESSION['konto'])?></strong></p>
<p>Velg fylke, periode og forventet endring for kundene dine.</p>

<?php if ($feil): ?>
	<p class="feil" tabindex="-1" autofocus>Rett feltene som er merket med feil, og send inn meldingen på nytt.</p>
<?php elseif ($lagringsfeil): ?>
	<p class="feil" tabindex="-1" autofocus><?=htmlspecialchars($lagringsfeil)?></p>
<?php elseif ($lagret): ?>
	<p role="status" tabindex="-1" autofocus><strong>Meldingen er lagret.</strong></p>
<?php elseif ($kontrollert): ?>
	<p role="status" tabindex="-1" autofocus><strong>Opplysningene er gyldige.</strong> Meldingen er bare kontrollert og er ikke lagret.</p>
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
			<label class="valg">
				<input type="radio" name="endring" value="<?=$verdi?>" required
					<?=($verdier['endring'] ?? '') === $verdi ? 'checked' : ''?>
					<?=isset($feil['endring']) ? 'aria-invalid="true" aria-describedby="feil-endring"' : ''?>>
				<?=$etikett?>
			</label>
		<?php endforeach; ?>
	</fieldset>

	<fieldset class="forbruk">
		<legend>Forbruk per dag (valgfritt)</legend>
		<p id="kwh-hjelp">Tallene gjelder hver dag i perioden. Fyll ut begge felt eller la begge stå tomme. Bruk inntil tre desimaler.</p>
		<?php foreach (['normal_kwh' => 'Normalforbruk (kWh)', 'forventet_kwh' => 'Forventet forbruk (kWh)'] as $felt => $etikett): ?>
			<label for="<?=$felt?>"><?=$etikett?></label>
			<?php if (isset($feil[$felt])): ?>
				<p class="feil" id="feil-<?=$felt?>"><?=$feil[$felt]?></p>
			<?php endif; ?>
			<input type="text" id="<?=$felt?>" name="<?=$felt?>" inputmode="decimal"
				value="<?=htmlspecialchars($verdier[$felt] ?? '')?>"
				aria-describedby="kwh-hjelp<?=isset($feil[$felt]) ? ' feil-' . $felt : ''?>"
				<?=isset($feil[$felt]) ? 'aria-invalid="true"' : ''?>>
		<?php endforeach; ?>
	</fieldset>

	<label class="valg">
		<input type="checkbox" id="korrigering" name="korrigering" value="1"
			<?=($verdier['korrigering'] ?? '0') === '1' ? 'checked' : ''?>
			aria-describedby="rettelse-hjelp<?=isset($feil['korrigering']) ? ' feil-korrigering' : ''?>"
			<?=isset($feil['korrigering']) ? 'aria-invalid="true"' : ''?>>
		Dette er en korrigering av tidligere melding
	</label>
	<p id="rettelse-hjelp">En korrigering erstatter dine tidligere opplysninger i samme fylke på dagene som overlapper. Lar du kWh-feltene stå tomme, faller også tidligere tall bort for disse dagene.</p>
	<?php if (isset($feil['korrigering'])): ?>
		<p class="feil" id="feil-korrigering"><?=$feil['korrigering']?></p>
	<?php endif; ?>

	<p id="lagringsvalg"><strong>Under utprøving.</strong> Meldinger med kWh eller korrigering blir bare kontrollert. Vanlige meldinger uten kWh lagres som før.</p>
	<button type="submit" id="send-melding" aria-describedby="lagringsvalg">Send inn melding</button>
</form>
<script src="<?=htmlspecialchars(BASE_PATH)?>dato.js" defer></script>
<script src="<?=htmlspecialchars(BASE_PATH)?>meldingsskjema.js" defer></script>
<?php return true;
