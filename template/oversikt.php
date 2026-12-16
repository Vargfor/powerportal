<?php
declare(strict_types=1);
namespace gimle;
[$verdier, $feil, $grupper, $lesefeil] = inc_get_args();
$aktivSide = 'oversikt';
require SITE_DIR . 'template/lesermeny.php';
?>
<link rel="stylesheet" href="<?=htmlspecialchars(BASE_PATH)?>leserkart.css">
<div class="overskrift">
	<h1>Meldingsoversikt</h1>
	<p>Innlogget som <strong><?=htmlspecialchars($_SESSION['konto'])?></strong></p>
</div>

<?php if ($feil): ?>
	<p class="feil" tabindex="-1" autofocus>Rett feltene som er merket med feil, og søk på nytt.</p>
<?php elseif ($lesefeil): ?>
	<p class="feil" tabindex="-1" autofocus>Meldingene kunne ikke leses. Prøv igjen senere.</p>
<?php endif; ?>

<form class="sok" method="get" action="<?=htmlspecialchars(BASE_PATH)?>oversikt" novalidate>
	<div>
		<label for="dato">Dato</label>
		<span id="datoformat">dd/mm/åååå</span>
		<?php if (isset($feil['dato'])): ?>
			<p class="feil" id="feil-dato"><?=$feil['dato']?></p>
		<?php endif; ?>
		<div class="dato">
			<input type="text" id="dato" name="dato" required value="<?=htmlspecialchars($verdier['dato'])?>"
				aria-describedby="datoformat<?=isset($feil['dato']) ? ' feil-dato' : ''?>"
				<?=isset($feil['dato']) ? 'aria-invalid="true"' : ''?>
				pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}">
		</div>
	</div>
	<div>
		<label for="fylke">Fylke</label>
		<?php if (isset($feil['fylke'])): ?>
			<p class="feil" id="feil-fylke"><?=$feil['fylke']?></p>
		<?php endif; ?>
		<select id="fylke" name="fylke"
			<?=isset($feil['fylke']) ? 'aria-invalid="true" aria-describedby="feil-fylke"' : ''?>>
			<option value="">Alle fylker</option>
			<?php foreach (FYLKER as $fylke): ?>
				<option<?=$verdier['fylke'] === $fylke ? ' selected' : ''?>><?=$fylke?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<button type="submit">Vis meldinger</button>
</form>

<?php if (!$feil && !$lesefeil): ?>
<div class="oversikt">
	<section class="treff" aria-labelledby="resultat">
		<h2 id="resultat">Meldinger for <?=htmlspecialchars($verdier['dato'])?></h2>
		<?php if (!$grupper): ?>
			<p><strong><?=htmlspecialchars($verdier['fylke'] ?: 'Alle fylker')?></strong></p>
			<p>Ingen meldinger for valgt dato.</p>
		<?php endif; ?>
		<?php foreach (FYLKER as $fylke): ?>
			<?php if (!isset($grupper[$fylke])) continue; ?>
			<h3><?=$fylke?></h3>
			<?php $siste = sisteKorrigeringer($grupper[$fylke]); ?>
			<?php foreach ($grupper[$fylke] as $nr => $melding): ?>
				<dl>
					<dt>Leverandør</dt>
					<?php $demo = DEMOLEVERANDORER[$melding['leverandor_id']] ?? null; ?>
					<?php if ($demo): ?>
						<dd><?=htmlspecialchars($demo['navn'])?> · <?=htmlspecialchars($demo['sted'])?> (demodata)</dd>
					<?php else: ?>
						<dd><?=htmlspecialchars($melding['leverandor_id'])?></dd>
					<?php endif; ?>
					<?php if (($siste[$melding['leverandor_id']] ?? -1) > $nr): ?>
						<dt>Status</dt>
						<dd>Erstattet for valgt dato</dd>
					<?php elseif ($melding['korrigering'] === '1'): ?>
						<dt>Status</dt>
						<dd>Korrigering</dd>
					<?php endif; ?>
					<dt>Periode</dt>
					<dd><?=norskDato($melding['fra_dato'])?> – <?=norskDato($melding['til_dato'])?></dd>
					<dt>Forventet forbruk</dt>
					<dd><?=ENDRINGER[$melding['endring']]?></dd>
					<?php if ($melding['normal_kwh'] !== ''): ?>
						<dt>Normalforbruk per dag</dt>
						<dd><?=htmlspecialchars($melding['normal_kwh'])?> kWh</dd>
						<dt>Forventet per dag</dt>
						<dd><?=htmlspecialchars($melding['forventet_kwh'])?> kWh</dd>
					<?php endif; ?>
				</dl>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</section>
	<?php require SITE_DIR . 'template/kart.php'; ?>
</div>
<?php endif; ?>
<script src="<?=htmlspecialchars(BASE_PATH)?>dato.js" defer></script>
<?php return true;
