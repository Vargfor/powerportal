<?php
declare(strict_types=1);
namespace gimle;
[$verdier, $feil, $resultat, $side, $lesefeil] = inc_get_args();
$aktivSide = 'statistikk';
require SITE_DIR . 'template/lesermeny.php';
?>
<link rel="stylesheet" href="<?=htmlspecialchars(BASE_PATH)?>uketabell.css">
<div class="overskrift">
	<h1>Statistikk for meldt strømforbruk</h1>
	<p>Innlogget som <strong><?=htmlspecialchars($_SESSION['konto'])?></strong></p>
</div>
<p>Tallene viser hvor mye strøm leverandørene forventer at kundene vil bruke. Faktisk forbruk kan avvike.</p>

<?php if ($feil): ?>
	<p class="feil" tabindex="-1" autofocus><?=$feil['side'] ?? 'Rett feltene som er merket med feil, og søk på nytt.'?></p>
<?php elseif ($lesefeil): ?>
	<p class="feil" tabindex="-1" autofocus>Statistikken kunne ikke hentes. Prøv igjen senere.</p>
<?php endif; ?>

<form class="periodesok" method="get" action="<?=htmlspecialchars(BASE_PATH)?>statistikk" novalidate>
	<?php foreach (['fra_dato' => 'Fra og med', 'til_dato' => 'Til og med'] as $felt => $etikett): ?>
		<div>
			<label for="<?=$felt?>"><?=$etikett?></label>
			<span id="format-<?=$felt?>">dd/mm/åååå</span>
			<?php if (isset($feil[$felt])): ?>
				<p class="feil" id="feil-<?=$felt?>"><?=$feil[$felt]?></p>
			<?php endif; ?>
			<div class="dato">
				<input type="text" id="<?=$felt?>" name="<?=$felt?>" required
					value="<?=htmlspecialchars($verdier[$felt])?>" placeholder="dd/mm/åååå"
					aria-describedby="format-<?=$felt?><?=isset($feil[$felt]) ? ' feil-' . $felt : ''?>"
					<?=isset($feil[$felt]) ? 'aria-invalid="true"' : ''?>
					pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}">
			</div>
		</div>
	<?php endforeach; ?>
	<div>
		<label for="fylke">Fylke</label>
		<?php if (isset($feil['fylke'])): ?>
			<p class="feil" id="feil-fylke"><?=$feil['fylke']?></p>
		<?php endif; ?>
		<select id="fylke" name="fylke" <?=isset($feil['fylke']) ? 'aria-invalid="true" aria-describedby="feil-fylke"' : ''?>>
			<option value="">Alle fylker</option>
			<?php foreach (FYLKER as $fylke): ?>
				<option<?=$verdier['fylke'] === $fylke ? ' selected' : ''?>><?=$fylke?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<button type="submit">Vis statistikk</button>
</form>

<?php if ($resultat !== null): ?>
	<?php
	$valgt = $verdier['fylke'];
	$sum = $valgt === '' ? $resultat['totalt'] : $resultat['fylker'][$valgt];
	?>
	<section aria-labelledby="periode">
		<h2 id="periode" tabindex="-1"><?=$valgt ?: 'Alle fylker'?> · <?=visPeriode($verdier['fra_dato'], $verdier['til_dato'])?></h2>
		<dl class="summer">
			<div><dt>Normalforbruk</dt><dd><?=visTall($sum['normal_kwh'], 'kWh')?></dd></div>
			<div><dt>Forventet forbruk</dt><dd><?=visTall($sum['forventet_kwh'], 'kWh')?></dd></div>
			<div><dt>Forventet avvik</dt><dd><?=visTall($sum['avvik_kwh'], 'kWh', true)?></dd></div>
			<div><dt>Prosentvis avvik</dt><dd><?=visProsent($sum)?></dd></div>
		</dl>
		<h3>Datagrunnlag og rapporteringsdekning</h3>
		<?php if (!$sum['meldinger']): ?>
			<p role="status">Ingen meldinger for valgt periode og fylke.</p>
		<?php else: ?>
			<p class="okning">Høyere forbruk er meldt på <strong><?=visTall($sum['hoyere'])?> av <?=visTall($resultat['dager'])?> <?=$resultat['dager'] === 1 ? 'dag' : 'dager'?></strong>.</p>
			<p class="grunnlag">
				<span><strong><?=visTall($sum['meldinger'])?> <?=$sum['meldinger'] === 1 ? 'melding' : 'meldinger'?></strong><?php if ($sum['demomeldinger']): ?> (<?=visTall($sum['demomeldinger'])?> fra demoleverandører)<?php endif; ?></span>
				<span><?=visTall($sum['leverandorer_med_kwh'])?> av <?=visTall($sum['leverandorer'])?> <?=$sum['leverandorer'] === 1 ? 'leverandør' : 'leverandører'?> oppga kWh</span>
				<span><?=visTall($sum['dager_med_kwh'])?> av <?=visTall($resultat['dager'])?> <?=$resultat['dager'] === 1 ? 'dag' : 'dager'?> med kWh</span>
			</p>
			<?php if ($sum['normal_kwh'] === null): ?>
				<p>Ingen leverandører har oppgitt kWh i dette utvalget.</p>
			<?php elseif ($sum['normal_kwh'] == 0): ?>
				<p>Normalforbruket er 0 kWh. Prosentvis avvik kan derfor ikke beregnes.</p>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ($resultat['dager'] === 1): ?>
			<a href="<?=htmlspecialchars($oversikt)?>">Vis meldingene for valgt dato</a>
		<?php endif; ?>
	</section>
	<div class="analyse">
		<?php require SITE_DIR . 'template/kart.php'; ?>
		<?php require SITE_DIR . 'template/diagram.php'; ?>
	</div>
	<?php if ($sum['meldinger']): ?>
		<section aria-labelledby="uker">
			<h2 id="uker">Ukestatistikk</h2>
			<p id="telleregel">Hver dato telles én gang per meldt nivå i fylket. Samme dag kan derfor telle i flere kolonner.
				Summene bygger på leverandørene og dagene med oppgitte kWh. En strek betyr at tall mangler.</p>
			<table aria-labelledby="uker" aria-describedby="telleregel">
				<thead>
					<tr>
						<th scope="col">Uke og periode</th>
						<th scope="col">Fylke</th>
						<th scope="col">Høyere<br> (dager)</th>
						<th scope="col">Som vanlig<br> (dager)</th>
						<th scope="col">Lavere<br> (dager)</th>
						<th scope="col">Normalt<br> (kWh)</th>
						<th scope="col">Forventet<br> (kWh)</th>
						<th scope="col">Avvik<br> (kWh)</th>
						<th scope="col">Avvik<br> (%)</th>
						<th scope="col">Leverandører<br> med kWh</th>
					</tr>
				</thead>
				<?php foreach ($resultat['uker'] as $ukenokkel => $uke): ?>
					<?php [$aar, $nummer] = explode('-', $ukenokkel); ?>
					<tbody>
						<?php foreach ($uke['fylker'] as $fylke => $rad): ?>
							<?php if ($valgt !== '' && $valgt !== $fylke) continue; ?>
							<tr>
								<th scope="row">Uke <?=$nummer?>, <?=$aar?>
									<small><?=visPeriode(norskDato($uke['fra_dato']), norskDato($uke['til_dato']))?></small>
								</th>
								<th scope="row"><?=$fylke?></th>
								<?php if (!$rad['meldinger']): ?>
									<td colspan="8">Ingen meldinger</td>
								<?php else: ?>
									<?php foreach (ENDRINGER as $nivaa => $tekst): ?>
										<td><span><?=$tekst?> (dager)</span><?=visTall($rad[$nivaa])?></td>
									<?php endforeach; ?>
									<td><span>Normalt (kWh)</span><?=visTall($rad['normal_kwh'])?></td>
									<td><span>Forventet (kWh)</span><?=visTall($rad['forventet_kwh'])?></td>
									<td><span>Avvik (kWh)</span><?=visTall($rad['avvik_kwh'], '', true)?></td>
									<td><span>Prosentvis avvik</span><?=visProsent($rad)?></td>
									<td><span>Leverandører med kWh</span><?=visTall($rad['leverandorer_med_kwh'])?> av <?=visTall($rad['leverandorer'])?></td>
								<?php endif; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				<?php endforeach; ?>
			</table>
			<?php if ($resultat['sider'] > 1): ?>
				<nav class="ukesider" aria-label="Bla i uketabellen">
					<?php $lenke = BASE_PATH . 'statistikk?' . http_build_query($verdier, '', '&'); ?>
					<?php if ($side > 1): ?>
						<a href="<?=htmlspecialchars($lenke)?>&amp;side=<?=$side - 1?>#uker">Forrige uker</a>
					<?php endif; ?>
					<span>Side <?=visTall($side)?> av <?=visTall($resultat['sider'])?></span>
					<?php if ($side < $resultat['sider']): ?>
						<a href="<?=htmlspecialchars($lenke)?>&amp;side=<?=$side + 1?>#uker">Neste uker</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
		</section>
	<?php endif; ?>
<?php endif; ?>
<script src="<?=htmlspecialchars(BASE_PATH)?>dato.js" defer></script>
<?php return true;
