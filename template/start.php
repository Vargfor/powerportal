<?php
declare(strict_types=1);
namespace gimle;
[$tittel, $beskjed] = inc_get_args();
?>
<h1><?=htmlspecialchars($tittel)?></h1>
<?php if (isset($_SESSION['konto'])): ?>
	<p>Innlogget som <strong><?=htmlspecialchars($_SESSION['konto'])?></strong></p>
<?php endif; ?>
<p><?=htmlspecialchars($beskjed)?></p>
<a href="<?=htmlspecialchars(BASE_PATH)?>">Til startsiden</a>
<?php return true;
