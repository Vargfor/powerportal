<?php
declare(strict_types=1);
namespace gimle;
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
	integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
<section aria-labelledby="karttittel">
	<h2 id="karttittel">Kart</h2>
	<p id="kartstatus" role="status">Kartet krever JavaScript. Du kan fortsatt lese meldingene på siden.</p>
	<div id="kart" class="leaflet-container" role="region" aria-label="Kart over Buskerud, Telemark og Vestfold" hidden></div>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer
	integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
<script src="<?=htmlspecialchars(BASE_PATH)?>leserkart.js" defer></script>
