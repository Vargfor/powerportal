# Kilder og bidrag

## Grunnlag for dag 2

- Kandidatens prosjektbeskrivelse og [dagsplan](planer/2026-12-14-dag-02-innsending-og-csv.md) gir avgrensning, testkontoer, datafelt og arbeidsdeling.
- [Gimles oppsett](../module/gimle/doc/setupsite.md), [ruter](../module/gimle/lib/gimle/router/routerbase.php) og [øktfunksjoner](../module/gimle/autoload/functions.php) viser hvordan prosjektets rammeverk er bygget opp.
- PHP-manualen beskriver [skriving av CSV-rader](https://www.php.net/manual/en/function.fputcsv.php), [fillås](https://www.php.net/manual/en/function.flock.php) og [kontroll av passord mot en hash](https://www.php.net/manual/en/function.password-verify.php).
- OWASP gir faglig støtte til planlagt [tilgangskontroll](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html) og [CSRF-beskyttelse](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html).
- W3C WAI beskriver [tilgjengelige feilmeldinger og bekreftelser i skjemaer](https://www.w3.org/WAI/tutorials/forms/notifications/).

## Fillås og minnemangel

14. desember 2026 sammenlignet Codex [PHP-manualen for `flock()`](https://www.php.net/manual/en/function.flock.php) og [`fclose()`](https://www.php.net/manual/en/function.fclose.php) med «User Contributed Notes». Under `flock()` beskriver jlh en Apache-prosess som beholdt låsen etter minnemangel. Kommentaren oppgir ingen sikker versjon for hendelsen. Henvisningen til PHP 5.3.2 gjelder endret opprydding.

[Linux-manualen for `flock(2)`](https://man7.org/linux/man-pages/man2/flock.2.html) forklarer at en lås kan frigis eksplisitt eller når siste filbeskriver for samme åpning lukkes. En avsluttet HTTP-forespørsel betyr i seg selv ikke at serverprosessen er avsluttet.

## Bidrag

OpenAI Codex har undersøkt prosjektet, laget utkast til planer og dokumentasjon, implementert testkontoer, innlogging, utlogging og rollesider og testet disse. Codex har også laget skjemaet, servervalideringen, CSV-lagringen og PHP-tester av felt og lagring. [Arbeidsloggen](arbeidslogg/dag-02.md) skiller kandidatens valg fra det Codex har utført. Kartdata er ennå ikke valgt. Oppgi utgiver, datasett, lisens og påkrevd kreditering før bruk.
