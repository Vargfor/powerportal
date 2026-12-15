<?php
declare(strict_types=1);
namespace gimle;

// Kandidatens oppgave
// function filtrerDato(array $meldinger, string $dato): array
//
// $meldinger er listen fra lesMeldinger(). Hver melding har fem felt:
// leverandor_id, fylke, fra_dato, til_dato og endring.
// $dato, fra_dato og til_dato er gyldige datoer i formatet YYYY-MM-DD.
// Returner alle meldinger som gjelder denne dagen, i opprinnelig rekkefølge.
// Ta med begge grensedagene og behold alle feltene. Fylke velges etterpå.
// Kjør php tester/oversikt.php fra prosjektroten for å kontrollere resultatet.
