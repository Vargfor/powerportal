<?php
declare(strict_types=1);
namespace gimle;
[$verdier] = inc_get_args();
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
	integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
<link rel="stylesheet" href="<?=htmlspecialchars(BASE_PATH)?>kart.css">
<div class="kartmeny">
	<h1>Kart</h1>
	<form method="get" action="<?=htmlspecialchars(BASE_PATH)?>oversikt">
		<input type="hidden" name="dato" value="<?=htmlspecialchars($verdier['dato'])?>">
		<input type="hidden" name="fylke" value="<?=htmlspecialchars($verdier['fylke'])?>">
		<button type="submit">Meldingsoversikt</button>
	</form>
</div>
<p>Bakgrunnskart over Buskerud, Telemark og Vestfold. Meldingene finner du i meldingsoversikten.</p>
<p id="kartstatus" role="status">Hvis kartet ikke vises, kan du bruke meldingsoversikten.</p>
<div id="kart" class="leaflet-container" role="region" aria-label="Kart over Buskerud, Telemark og Vestfold" hidden></div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer
	integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
<script src="<?=htmlspecialchars(BASE_PATH)?>kart.js" defer></script>
<?php return true;
