<?php
declare(strict_types=1);
namespace gimle;

// Fiktive leverandører uten innlogging. Punktene er omtrentlige plasseringer i de valgte byene og tettstedene.
const DEMOLEVERANDORER = [
	'demo-grenland' => [
		'navn' => 'Grenland Energi', 'fylke' => 'Telemark', 'sted' => 'Skien',
		'breddegrad' => 59.21, 'lengdegrad' => 9.60,
	],
	'demo-fjellstrom' => [
		'navn' => 'Fjellstrøm', 'fylke' => 'Telemark', 'sted' => 'Rjukan',
		'breddegrad' => 59.88, 'lengdegrad' => 8.59,
	],
	'demo-midtmark' => [
		'navn' => 'Midtmark Kraft', 'fylke' => 'Telemark', 'sted' => 'Bø',
		'breddegrad' => 59.41, 'lengdegrad' => 9.07,
	],
	'demo-dalstrom' => [
		'navn' => 'Dalstrøm', 'fylke' => 'Buskerud', 'sted' => 'Drammen',
		'breddegrad' => 59.75, 'lengdegrad' => 10.19,
	],
	'demo-bergdal' => [
		'navn' => 'Bergdal Energi', 'fylke' => 'Buskerud', 'sted' => 'Kongsberg',
		'breddegrad' => 59.67, 'lengdegrad' => 9.65,
	],
];
