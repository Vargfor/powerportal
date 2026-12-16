<?php
declare(strict_types=1);
namespace gimle;
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
	integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"
	integrity="sha256-YU3qCpj/P06tdPBJGPax0bm6Q1wltfwjsho5TR4+TYc=" crossorigin="anonymous">
<link rel="stylesheet" href="<?=htmlspecialchars(BASE_PATH)?>leserkart.css">
<section aria-labelledby="karttittel">
	<h2 id="karttittel">Geografisk oversikt</h2>
	<p id="kartstatus" role="status">Kartet krever JavaScript. Bruk fylkesvalget eller lenkene i diagrammet.</p>
	<div id="kartvisning" hidden>
		<?php if ($valgt): ?>
			<p>Kartet viser <?=$valgt?>. Velg en annen fylkesflate for å bytte fylke. Grupper viser antall kartpunkter.</p>
		<?php else: ?>
			<p>Velg et fylke for å filtrere. Tallet viser dager med meldt økning. En strek betyr ingen meldinger.</p>
		<?php endif; ?>
		<div id="kart" class="leaflet-container" role="region" aria-label="Fylkeskart over Norge" data-valgt="<?=htmlspecialchars($valgt)?>"></div>
		<div class="kartvalg">
			<button type="button" id="utsnitt"><?=$valgt ?: 'Rapporteringsområdet'?></button>
			<button type="button" id="norge">Hele Norge</button>
		</div>
		<ul class="tegnforklaring" aria-label="Prosentvis avvik">
			<li class="stor-nedgang">−10 % eller lavere</li>
			<li class="lavere">Mellom −10 og 0 %</li>
			<li class="likt">0 %</li>
			<li class="hoyere">Mellom 0 og +10 %</li>
			<li class="stor-okning">+10 % eller høyere</li>
			<li class="ukjent">Mangler prosent</li>
			<li class="tomt">Ingen meldinger</li>
			<li class="utenfor">Utenfor rapporteringsområdet</li>
		</ul>
		<p id="kartkilde">© Kartverket via <a href="https://github.com/robhop/fylker-og-kommuner">robhop</a> ·
			<a href="https://creativecommons.org/licenses/by/4.0/deed.no">CC BY 4.0</a></p>
	</div>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer
	integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
<?php if ($valgt && $sum['kartpunkter']): ?>
	<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" defer
		integrity="sha256-Hk4dIpcqOSb0hZjgyvFOP+cEmDXUKKNE/tT542ZbNQg=" crossorigin="anonymous"></script>
	<script src="https://unpkg.com/leaflet.pinsearch@1.0.5/src/Leaflet.PinSearch.js" defer
		integrity="sha256-P+62Vjvl6o+74zSpLWwH51LXkNIqWn6awkGuHzwKQNY=" crossorigin="anonymous"></script>
<?php endif; ?>
<script src="<?=htmlspecialchars(BASE_PATH)?>leserkart.js" defer></script>
