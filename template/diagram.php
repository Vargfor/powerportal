<?php
declare(strict_types=1);
namespace gimle;

// Beregn én felles skala for alle synlige søyler. Tomme fylker skal ikke påvirke den.
$skala = 0;
foreach ($resultat['fylker'] as $navn => $rad) {
	if (($valgt === '' || $valgt === $navn) && $rad['normal_kwh'] !== null) {
		$skala = max($skala, $rad['normal_kwh'], $rad['forventet_kwh']);
	}
}
?>
<section class="diagram" aria-labelledby="diagramtittel">
	<h2 id="diagramtittel">Forventet strømforbruk</h2>
	<p>Normalforbruk og forventet forbruk gjelder de samme leverandørene og dagene med oppgitte kWh.</p>
	<?php if ($valgt): ?>
		<a href="<?=htmlspecialchars(statistikkLenke($verdier, ''))?>">Vis alle fylker</a>
	<?php endif; ?>
	<?php foreach ($resultat['fylker'] as $navn => $rad): ?>
		<?php
		$avvik = visProsent($rad);
		if (!$rad['meldinger']) {
			$avvik = 'Ingen meldinger';
		} elseif ($rad['normal_kwh'] === null) {
			$avvik = 'Mangler kWh';
		}
		?>
		<div class="fylkerad" <?=$valgt && $valgt !== $navn ? 'hidden' : ''?>>
			<h3>
				<a href="<?=htmlspecialchars(statistikkLenke($verdier, $navn))?>" data-fylke="<?=$navn?>"
					data-dager="<?=$rad['meldinger'] ? visTall($rad['hoyere']) : '–'?>"
					data-prosent="<?=$rad['prosent'] ?? ''?>"><?=$navn?></a>
				<span><?=$avvik?></span>
			</h3>
			<?php if ($valgt === '' || $valgt === $navn): ?>
				<?php if ($rad['normal_kwh'] !== null): ?>
					<?php foreach (['normal_kwh' => 'Normalforbruk', 'forventet_kwh' => 'Forventet'] as $felt => $etikett): ?>
						<div class="soyle">
							<span><?=$etikett?></span>
							<div aria-hidden="true"><div class="<?=$felt?>" style="width: <?=$skala > 0 ? 100 * $rad[$felt] / $skala : 0?>%"></div></div>
							<strong><?=visTall($rad[$felt], 'kWh')?></strong>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
				<?php if ($rad['meldinger']): ?>
					<p>Dager med økning <strong><?=visTall($rad['hoyere'])?></strong> ·
						Som vanlig <strong><?=visTall($rad['normalt'])?></strong> ·
						Med nedgang <strong><?=visTall($rad['lavere'])?></strong></p>
					<p><?=visTall($rad['leverandorer_med_kwh'])?> av <?=visTall($rad['leverandorer'])?> <?=$rad['leverandorer'] === 1 ? 'leverandør' : 'leverandører'?> oppga kWh.</p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
	<?php if ($valgt && $sum['meldinger']): ?>
		<h3>Leverandører på kartet</h3>
		<p><?=visTall(count($sum['kartpunkter']))?> av <?=visTall($sum['leverandorer'])?> har kartpunkt. Bare demoleverandører har en omtrentlig plassering.</p>
		<?php if ($sum['kartpunkter']): ?>
			<ul class="punkter">
				<?php foreach ($sum['kartpunkter'] as $punkt): ?>
					<?php
					$dato = norskDato($punkt['forste_dato']);
					$meldinger = BASE_PATH . 'oversikt?' . http_build_query(['dato' => $dato, 'fylke' => $valgt], '', '&');
					?>
					<li data-bredde="<?=$punkt['breddegrad']?>" data-lengde="<?=$punkt['lengdegrad']?>">
						<details>
							<summary><?=htmlspecialchars($punkt['navn'] . ' · ' . $punkt['sted'])?></summary>
							<div>
								<?=visTall($punkt['meldinger'])?> <?=$punkt['meldinger'] === 1 ? 'melding' : 'meldinger'?> i perioden<br>
								<?php if ($punkt['normal_kwh'] === null): ?>
									Mangler kWh<br>
								<?php else: ?>
									Normalt <?=visTall($punkt['normal_kwh'], 'kWh')?><br>
									Forventet <?=visTall($punkt['forventet_kwh'], 'kWh')?><br>
									Avvik <?=visProsent($punkt)?><br>
									<?=visTall($punkt['dager_med_kwh'])?> av <?=visTall($resultat['dager'])?> <?=$resultat['dager'] === 1 ? 'dag' : 'dager'?> med kWh<br>
								<?php endif; ?>
								<a href="<?=htmlspecialchars($meldinger)?>">Alle meldinger i <?=$valgt?> <?=$dato?></a>
							</div>
						</details>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	<?php endif; ?>
</section>
