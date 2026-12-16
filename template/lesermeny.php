<?php
declare(strict_types=1);
namespace gimle;

// Ta med fylke og dato når leseren veksler mellom to visninger av samme dag.
$oversikt = BASE_PATH . 'oversikt';
$statistikk = BASE_PATH . 'statistikk';
if (!$feil && $aktivSide === 'statistikk' && $verdier['fra_dato'] === $verdier['til_dato']) {
	$oversikt .= '?' . http_build_query(['dato' => $verdier['fra_dato'], 'fylke' => $verdier['fylke']], '', '&');
}
if (!$feil && $aktivSide === 'oversikt' && isset($_GET['dato'])) {
	$statistikk .= '?' . http_build_query([
		'fra_dato' => $verdier['dato'], 'til_dato' => $verdier['dato'], 'fylke' => $verdier['fylke'],
	], '', '&');
}
?>
<nav class="lesermeny" aria-label="Lesersider">
	<a href="<?=htmlspecialchars($oversikt)?>"<?=$aktivSide === 'oversikt' ? ' aria-current="page"' : ''?>>Meldingsoversikt</a>
	<a href="<?=htmlspecialchars($statistikk)?>"<?=$aktivSide === 'statistikk' ? ' aria-current="page"' : ''?>>Statistikk</a>
</nav>
