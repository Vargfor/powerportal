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

## Testgrunnlag for datofilteret 15. desember 2026

Codex leste funksjonsbeskrivelsene og brukerkommentarene for [function_exists](https://www.php.net/manual/en/function.function-exists.php), [array_values](https://www.php.net/manual/en/function.array-values.php) og [exit](https://www.php.net/manual/en/function.exit.php). Testen sjekker funksjonens fulle navn i Gimle. Som påpekt i en brukerkommentar nummererer `array_values` listen på nytt. Det lar testen godta beholdte radnumre og kontrollere innhold og rekkefølge. Avslutning med kode 2 skjer før datotestene og krever ingen opprydding i filer.

## Meldingsoversikten 15. desember 2026

Kandidaten skrev datofilteret og bestemte søkeflyten. Codex koblet filteret til lesersiden, laget fylkesvalget og testet i PHP 8.4.27 og Chromium. Se [arbeidsloggen](arbeidslogg/dag-03.md).

- [DateTimeImmutable](https://www.php.net/manual/en/datetimeimmutable.construct.php), [DateTimeZone](https://www.php.net/manual/en/datetimezone.construct.php), [setTimezone](https://www.php.net/manual/en/datetimeimmutable.settimezone.php) og [format](https://www.php.net/manual/en/datetime.format.php) beskriver håndteringen av tidssoner og kalenderår. En brukerkommentar påpeker at en fast tidsforskjell ikke følger endringer i lokal tid. Testene dekker norsk vinter- og sommertid.
- [is_string](https://www.php.net/manual/en/function.is-string.php), [explode](https://www.php.net/manual/en/function.explode.php) og [htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php) brukes for å kontrollere felttyper, dele validerte datoer og kode tekst for HTML. En kommentar om tom streng ved oppdeling er relevant før validering. Her deles bare gyldige CSV-datoer. T24 og T29 dekker listeverdier og spesialtegn.
- [http_response_code](https://www.php.net/manual/en/function.http-response-code.php) og [error_log](https://www.php.net/manual/en/function.error-log.php) ble kontrollert med brukerkommentarer. Eldre forslag om egne erstatninger for statuskoder trengs ikke her. HTTP 422 og 503 ble kontrollert over HTTPS. Lesefeil logges med fast tekst.

## Bidrag

OpenAI Codex har undersøkt prosjektet, laget utkast til planer og dokumentasjon, implementert testkontoer, innlogging, utlogging og rollesider og testet disse. Codex har også laget skjemaet, servervalideringen, CSV-lagringen og PHP-tester av felt og lagring. [Arbeidsloggen](arbeidslogg/dag-02.md) skiller kandidatens valg fra det Codex har utført.

## CSV-lesing 15. desember 2026

Codex sammenholdt PHP-manualen og «User Contributed Notes» med PHP 8.4.27 CLI på Linux. Se [arbeidsloggen](arbeidslogg/dag-03.md) og [testene](testlogg.md#dag-3--meldingsoversikt).

- [fgetcsv](https://www.php.net/manual/en/function.fgetcsv.php) beskriver blanke rader og UTF-8-signatur i første felt. En brukerkommentar foreslår å hoppe over signaturen. Portalen krever samme overskrift som ved skriving og avviser begge tilfeller. Escape-parameteren er eksplisitt tom.
- [fopen](https://www.php.net/manual/en/function.fopen.php), [flock](https://www.php.net/manual/en/function.flock.php) og [fclose](https://www.php.net/manual/en/function.fclose.php) beskriver åpning, låsing og lukking. Brukeradvarsler om tømming ved skrivemodus og dobbel lukking er ivaretatt ved lesemodus og ett lukkepunkt. T32 gjelder vanlige lokale filer. Minnefeilen fra dag 2 er fortsatt uavklart.
- [is_file](https://www.php.net/manual/en/function.is-file.php), [is_readable](https://www.php.net/manual/en/function.is-readable.php) og [scandir](https://www.php.net/manual/en/function.scandir.php) brukes til å skille fravær fra feil. En bruker påpeker at manglende tilgang til mappen kan skjule en eksisterende fil. Derfor kontrolleres mappens innhold ved negativ filtest.
- [fseek](https://www.php.net/manual/en/function.fseek.php), [ftell](https://www.php.net/manual/en/function.ftell.php), [fgetc](https://www.php.net/manual/en/function.fgetc.php) og [rewind](https://www.php.net/manual/en/function.rewind.php) gjelder her en søkbar fil i lesemodus. Kommentarer om posisjon i tilføyningsmodus gjelder andre åpnemåter.
- [count](https://www.php.net/manual/en/function.count.php) og [array_combine](https://www.php.net/manual/en/function.array-combine.php) brukes med fem faste, unike nøkler. Feil antall felt avvises før kobling. [preg_match](https://www.php.net/manual/en/function.preg-match.php), [checkdate](https://www.php.net/manual/en/function.checkdate.php) og [in_array](https://www.php.net/manual/en/function.in-array.php) kontrollerer format, kalender og fylke. Brukerkommentarer om løs sammenligning er relevante ved fylkeskontrollen, som bruker streng sammenligning.

## Kartgrunnlag og lisenser 16. desember 2026

Kildene gjelder [plan 3](planer/2026-12-16-dag-04-fylkeskart-v3.md). Codex kontrollerte filene før bruk. Del 2 bruker Leaflet 1.9.4 og standardflisene fra OpenStreetMap. Startutsnittet er beregnet fra yttergrensene til de tre fylkene i Fylker-S. I del 3 tegner [Leaflet GeoJSON](https://leafletjs.com/reference-1.9.4.html#geojson) fylkesflatene. PinSearch og MarkerCluster gjenstår.

### Fylkesgrenser

Kandidaten foreslo [robhop/fylker-og-kommuner](https://github.com/robhop/fylker-og-kommuner). Utgiveren beskriver dataene som oppdatert i 2024, klippet etter kystlinjen og basert på Kartverkets data under [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/deed.no). Kilden identifiserer ikke den nøyaktige originalfilen hos Kartverket. Grensene er til oversiktsvisning.

16. desember hentet Codex [Fylker-S.geojson](https://github.com/robhop/fylker-og-kommuner/blob/main/Fylker-S.geojson). [Råfilen](https://raw.githubusercontent.com/robhop/fylker-og-kommuner/main/Fylker-S.geojson) hadde samme SHA-256 som i del 1, `3f5c0219f5813e064eb937d11477f27b91107dc2969ac724ce0728522f7f3af5`.

Det tidligere utvalget i del 3 beholdt objektene med fylkesnummer 33, 39 og 40 med uendrede koordinater. Kilde og lisens ble lagt til i samlingen. Lokal SHA-256 var `24a0741f7eb2debe1fc31dcaa630aabe4bf486f311219b09266c920621980f53`. Under kartet sto «© Kartverket via [robhop](https://github.com/robhop/fylker-og-kommuner) · Utvalg av tre fylker · [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/deed.no)».

### Bakgrunnskart

Bakgrunnskartet i del 2 og 3 viste [© OpenStreetMap contributors](https://www.openstreetmap.org/copyright) med lenke til opplysningene om ODbL. Krediteringen ble kontrollert ved forstørring og på mobilbredde.

[Vilkårene for standardflisene](https://operations.osmfoundation.org/policies/tiles/) gjelder i tillegg til datalisensen. Bruk `https://tile.openstreetmap.org/{z}/{x}/{y}.png` for det synlige utsnittet, gyldig Referer og vanlig nettleserlagring etter HTTP-hodene. Unngå forhåndshenting og massenedlasting. Tjenesten gir ingen tilgjengelighetsgaranti.

### Programvare

| Bibliotek | Valg og bruksområde | Lisens og rettighetshavere |
|---|---|---|
| [Leaflet 1.9.4](https://leafletjs.com/reference-1.9.4.html) | Kandidatens valg for kart, GeoJSON og markører | [BSD-2-Clause](https://unpkg.com/leaflet@1.9.4/LICENSE), Volodymyr Agafonkin og CloudMade |
| [Leaflet.PinSearch 1.0.5](https://github.com/MokahalA/Leaflet.PinSearch) | Kandidatens valg for søk. Codex låser versjonen som den oppgitte lenken leverte. | [MIT](https://unpkg.com/leaflet.pinsearch@1.0.5/LICENSE), Ahmad El Mokahal |
| [Leaflet.markercluster 1.5.3](https://github.com/Leaflet/Leaflet.markercluster/tree/v1.5.3) | Grupperer nærliggende punkter i valgt fylke | [MIT](https://unpkg.com/leaflet.markercluster@1.5.3/MIT-LICENCE.txt), David Leaver |

Behold opphavsrettsmerknader, fullstendige lisensvilkår og ansvarsfraskrivelser ved distribusjon av bibliotekene. Tabellen viser de kontrollerte filene på UNPKG. Sjekksummene gjelder de eksakte filene og kan brukes med `integrity` og `crossorigin="anonymous"`.

| Ressurs | SHA-256 i SRI-format |
|---|---|
| [Leaflet JS](https://unpkg.com/leaflet@1.9.4/dist/leaflet.js) | `sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=` |
| [Leaflet CSS](https://unpkg.com/leaflet@1.9.4/dist/leaflet.css) | `sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=` |
| [PinSearch JS](https://unpkg.com/leaflet.pinsearch@1.0.5/src/Leaflet.PinSearch.js) | `sha256-P+62Vjvl6o+74zSpLWwH51LXkNIqWn6awkGuHzwKQNY=` |
| [PinSearch CSS](https://unpkg.com/leaflet.pinsearch@1.0.5/src/Leaflet.PinSearch.css) | `sha256-a53OnxFrHpK6TxHlGu7Eq4kt13K/vBD3+LKLNtmF2pk=` |
| [MarkerCluster JS](https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js) | `sha256-Hk4dIpcqOSb0hZjgyvFOP+cEmDXUKKNE/tT542ZbNQg=` |
| [MarkerCluster CSS](https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css) | `sha256-YU3qCpj/P06tdPBJGPax0bm6Q1wltfwjsho5TR4+TYc=` |
| [MarkerCluster standardstil](https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css) | `sha256-YSWCMtmNZNwqex4CEw1nQhvFub2lmU7vcCKP+XVwwXA=` |

### Kartsiden i del 2

[Leaflet 1.9.4](https://leafletjs.com/reference-1.9.4.html) beskriver startutsnitt med `fitBounds`, zoomkontroller og hendelsene `tileerror` og `tileunload`. [T41](testlogg.md#t41--bakgrunnskart) dekker blant annet feil ved lasting.

Codex leste PHP-manualen og «User Contributed Notes» for [header](https://www.php.net/manual/en/function.header.php) og [htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php). Manualen krever at HTTP-hoder settes før utskrift. Kartsiden setter en fast henvisningsregel før malen vises. En bruker beskriver problemer med en hardkodet HTTP-versjon ved statusendring. Denne regelen endrer ingen statuslinje.

Eldre brukerkommentarer advarer om feil tegnsett og anførselstegn. PHP 8.4.27 her bruker UTF-8 og standardflaggene koder begge typer anførselstegn. Malen bruker doble anførselstegn rundt feltverdiene. T41 kontrollerte norsk tekst, anførselstegn og vinkelparenteser ved ugyldig dato.

### Kart og meldinger på samme side

[Apache HTTP Server om MultiViews](https://httpd.apache.org/docs/2.4/content-negotiation.html#multiviews) beskriver hvordan serveren kan velge en fil med samme grunnnavn som den forespurte adressen. I [T42](testlogg.md#t42--kart-og-meldinger-på-samme-side) bekreftet både `Content-Location` og sjekksummen hvilken fil portalserveren leverte.

## Statistikksiden 16. desember 2026

Codex brukte [revidert plan](planer/2026-12-16-dag-04-statistikk-v2.md), eksisterende CSV-lesing og kandidatens datofilter. PHP-manualens funksjonsbeskrivelser og «User Contributed Notes» ble gjennomgått for PHP 8.4.27. Se [T58–T61](testlogg.md#statistikksiden).

- [DateTimeZone](https://www.php.net/manual/en/datetimezone.construct.php), [setTimezone](https://www.php.net/manual/en/datetimeimmutable.settimezone.php), [modify](https://www.php.net/manual/en/datetimeimmutable.modify.php) og [diff](https://www.php.net/manual/en/datetime.diff.php) brukes til å finne norsk uke og lengden på delperioder. Sidene hadde ingen brukerkommentarer. Manualen omtaler sommertid ved beregning av differanser. Beregningene starter med kalenderdatoer og teller dager i UTC. Brukermerknaden om ISO-ukeår under [format](https://www.php.net/manual/en/datetime.format.php) ble kontrollert ved nyttår.
- [ksort](https://www.php.net/manual/en/function.ksort.php) sorterer datoer i formatet ÅÅÅÅ-MM-DD som tekst. [array_values](https://www.php.net/manual/en/function.array-values.php) gir nye nummererte nøkler, slik en bruker påpeker. [array_sum](https://www.php.net/manual/en/function.array-sum.php) summerer bare heltall for antall dager. Kommentarene om ikke-numeriske verdier gjelder andre typer innhold. [intdiv](https://www.php.net/manual/en/function.intdiv.php) brukes med ikke-negativt dagantall og positiv sidestørrelse.
- [number_format](https://www.php.net/manual/en/function.number-format.php) avrunder ved formatering, også omtalt av brukere. [rtrim](https://www.php.net/manual/en/function.rtrim.php) fjerner enkelttegn. Nuller i desimaldelen fjernes før kommaet for å bevare heltall. [http_build_query](https://www.php.net/manual/en/function.http-build-query.php) brukes med eksplisitt skilletegn og validerte strenger. Brukere bemerker at nullverdier utelates. Tomt fylkesvalg sendes som tom streng. [htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php) koder ferdige lenker og innskrevne verdier.

## Fiktive leverandører 16. desember 2026

Navn, steder og tallene for 16. desember kommer fra [statistikkplanen](planer/2026-12-16-dag-04-statistikk.md). Codex laget resten av de fiktive anslagene, ID-ene og de omtrentlige visningspunktene. Ingen virkelige måledata eller kontoradresser ble hentet. Punktene ble kontrollert mot [det lokale fylkesutvalget fra Kartverket via robhop under CC BY 4.0](#fylkesgrenser). Se [T55–T57](testlogg.md#fem-fiktive-leverandører).

Codex gjennomgikk PHP-manualen og brukerkommentarene for oppretting og lesing. Samme prinsipper for [filskriving og harde lenker](#lagring-av-kwh-og-korrigeringer-16-desember-2026) gjelder her. Registrene bruker faste stier. [is_file](https://www.php.net/manual/en/function.is-file.php) kan ifølge brukerkommentarer gi negativt svar ved manglende mappetilgang. [scandir](https://www.php.net/manual/en/function.scandir.php) brukes derfor til å bekrefte fravær. [htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php) brukes ved visning av navn og sted. Brukerkommentarer peker på tegnsett. T56 kontrollerte norske tegn i navn og sted.

Testen følger prosjektets mønster med [sys_get_temp_dir](https://www.php.net/manual/en/function.sys-get-temp-dir.php), [mkdir](https://www.php.net/manual/en/function.mkdir.php), [define](https://www.php.net/manual/en/function.define.php) og [rmdir](https://www.php.net/manual/en/function.rmdir.php). Brukerkommentarene om skilletegn, navnerom og rydding er relevante. Testen angir mappeskillet selv, setter konstanten i Gimles navnerom og rydder bare sine to kjente filer. [file_put_contents](https://www.php.net/manual/en/function.file-put-contents.php) og [file_get_contents](https://www.php.net/manual/en/function.file-get-contents.php) brukes bare i testmappen for å lage og sammenligne filer.

## Lagring av kWh og korrigeringer 16. desember 2026

Codex gjennomgikk PHP-manualen og «User Contributed Notes» for overgangen fra fem til åtte felt. Tidligere gjennomgang av CSV-lesing og fillåser gjelder også her. Utgangspunktet var PHP 8.4.27 på Linux. Se [T52–T54](testlogg.md#lagring-av-kwh-og-korrigeringer).

- [fopen](https://www.php.net/manual/en/function.fopen.php), [flock](https://www.php.net/manual/en/function.flock.php) og [umask](https://www.php.net/manual/en/function.umask.php) beskriver åpning, samarbeidende låser og filmasken. Brukere advarer mot å tømme filen før låsing. Portalen åpner med `c+b`, og den nye midlertidige filen opprettes eksklusivt med `xb`. Filmasken gjenopprettes etter åpning. PHP advarer mot å endre masken i flertrådede serverprosesser. CLI-testene bruker separate prosesser.
- [fputcsv](https://www.php.net/manual/en/function.fputcsv.php), [fwrite](https://www.php.net/manual/en/function.fwrite.php), [strlen](https://www.php.net/manual/en/function.strlen.php), [fflush](https://www.php.net/manual/en/function.fflush.php) og [ftruncate](https://www.php.net/manual/en/function.ftruncate.php) beskriver CSV, antall byte, mellomlagring og forkorting. Kommentarer om delvise skriv og uendret filposisjon etter forkorting er relevante. Koden sammenligner antall skrevne byte med forventet lengde og avslutter etter forsøk på å tilbakeføre en avbrutt tilføying.
- [fsync](https://www.php.net/manual/en/function.fsync.php) ber operativsystemet synkronisere den nye filen før byttet. En bruker fremhever kostnaden ved hyppige kall. Her brukes funksjonen ved konvertering. Testene simulerte feilretur. Strømbrudd er ikke testet.
- [link](https://www.php.net/manual/en/function.link.php), [rename](https://www.php.net/manual/en/function.rename.php) og [unlink](https://www.php.net/manual/en/function.unlink.php) beskriver harde lenker, filbytte og fjerning av et filnavn. Brukerkommentarer omtaler forskjeller mellom Linux og Windows og begrensninger på tvers av filsystemer. Alle filene ligger i samme mappe. T53 gjelder lokal lagring på Linux.
- [random_bytes](https://www.php.net/manual/en/function.random-bytes.php) og [bin2hex](https://www.php.net/manual/en/function.bin2hex.php) gir tilfeldige filnavn med skrivbare tegn. Førstnevnte hadde ingen brukerkommentarer. Kommentarer til sistnevnte skiller mellom binærdata og tekst. Filnavnet bygger på 12 tilfeldige byte.

## Statistikk og innmeldingsskjema 16. desember 2026

**Som vanlig.** Kandidaten foreslo et eget valg for normalt forbruk. Etter skjemagjennomgangen ble regelen om nøyaktig like dagstall valgt. Det er en regel for denne prototypen. Det finnes ingen prosentvis toleranse i beregningen. [T50 og T51](testlogg.md#som-vanlig) dekker validering, opptelling, lagring og visning.

**Datokontroll etter fjerning av toårsgrensen.** [PHP-manualen om checkdate](https://www.php.net/manual/en/function.checkdate.php) beskriver kontroll av kalenderdager og skuddår og godtar år fra 1 til 32767. Portalens firesifrede format gir år 0001–9999. Brukerkommentaren foreslår en alternativ kontroll med DateTime for flere formater. Eksisterende `lesDato()` dekker portalens ene format. [T48 og T49](testlogg.md#datoer-uten-toårsgrense) bekreftet blant annet skuddår i 2000 og avvisning av 29. februar 2100 på PHP 8.4.27.

Tellereglene kommer fra [kandidatens reviderte plan](planer/2026-12-16-dag-04-statistikk-v2.md). Codex gjennomgikk beskrivelsene og «User Contributed Notes» i PHP-manualen. Brukerkommentarene gir mulige feilkilder. [T44–T47](testlogg.md#dag-4--statistikk) viser hva som ble prøvd med PHP 8.4.27.

- [DateTimeImmutable](https://www.php.net/manual/en/datetimeimmutable.construct.php), [modify](https://www.php.net/manual/en/datetimeimmutable.modify.php) og [format](https://www.php.net/manual/en/datetime.format.php) beskriver tidssone, nytt datoobjekt og ISO-ukeår. Brukere peker på tidssone i datostrengen og feil år ved bruk av kalenderår med ukenummer. Koden angir Europe/Oslo og bruker `o-W`. Årsskifte og sommertid besto. Siden for `modify` hadde ingen brukerkommentarer.
- [preg_match](https://www.php.net/manual/en/function.preg-match.php), [str_pad](https://www.php.net/manual/en/function.str-pad.php) og [is_string](https://www.php.net/manual/en/function.is-string.php) brukes til kontroll og omregning. Kommentarer om flerbyte-tegn og objekter som kan gjøres om til tekst har liten betydning her. Bare tekst med ASCII-sifre og eventuelt ett desimalskilletegn godtas. Desimalene fylles ut med nuller til høyre. Tabeller og linjeskift ble avvist.
- [count](https://www.php.net/manual/en/function.count.php) teller elementer i flate tabeller med unike nøkler. Vi unngår rekursiv telling og sender tom tabell ved manglende verdier. [round](https://www.php.net/manual/en/function.round.php) avrunder bare prosent. Brukere omtaler presisjon og negativ null. Hele Wh reduserer avrundingsfeil ved summering. Svært store datasett og visning av svært små negative prosenter er ikke testet.
- [isset](https://www.php.net/manual/en/function.isset.php) og [array_key_exists](https://www.php.net/manual/en/function.array-key-exists.php) skiller mellom null og manglende nøkkel på ulik måte. Dette trekkes også frem i brukerkommentarene. Testene krever at resultatnøkkelen finnes selv når prosent er `null`. Tallet 0 er en gyldig mengde.
- [is_file](https://www.php.net/manual/en/function.is-file.php) og [exit](https://www.php.net/manual/en/function.exit.php) brukes i testprogrammet før beregningsfilen lastes. Kommentarer om tilgang til overordnet mappe og avslutning før opprydding er relevante ved feilsøking. Testen bruker en lokal filsti og avslutter før noen filer åpnes for skriving. Manglende tilgang kan også gi negativ filsjekk.

### Kart og diagram i del 8

Den [lokale filen](../public/fylkesgrenser.geojson) bruker nå alle 15 objektene fra [Fylker-S](https://github.com/robhop/fylker-og-kommuner/blob/main/Fylker-S.geojson) med samme råfilkontroll som over. Codex kontrollerte at alle objekter og koordinater var identiske etter komprimering av mellomrom og tillegg av kilde og lisens. Ny lokal SHA-256 er `b4bf8cb1a03d1e55226fd29b9ef525c0a7cf43c36c7570aba77f40932ae6ca21`. Kartet krediterer Kartverket via robhop under CC BY 4.0. Ingen bakgrunnsfliser hentes i del 8.

[Leaflet](https://leafletjs.com/reference-1.9.4.html) viser fylkesflater og punkter. [MarkerCluster](https://github.com/Leaflet/Leaflet.markercluster/blob/v1.5.3/src/MarkerClusterGroup.js) åpner en gruppe ved søk. [PinSearch 1.0.5](https://unpkg.com/leaflet.pinsearch@1.0.5/src/Leaflet.PinSearch.js) leser titler ved oppstart og lytter etter tastetrykk i hele dokumentet. Prosjektet oppgir alle titlene i fylket, begrenser tastene til søkefeltet og bruker egen stil. Se [programvare og lisenser](#programvare).

Codex leste beskrivelse og «User Contributed Notes» for [max](https://www.php.net/manual/en/function.max.php). Manualen beskriver hvordan ulike typer sammenlignes. Brukere peker på overraskende resultater ved nullverdier og tekst. Diagrammet sammenligner bare tall og hopper over manglende par. Når største verdi er null, brukes null bredde uten divisjon. [T62–T65](testlogg.md#kart-og-diagram-på-statistikksiden) omfatter manglende verdier, null normalforbruk og norsk tallvisning i PHP 8.4.27.
