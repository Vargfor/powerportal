# Testlogg for Powerportal

Bruk isolerte testdata. Noter dato, hvem som testet og Git-versjon ved hver gjennomføring. Ta vare på tidligere resultater ved ny test. Hold passord, økt-ID og CSRF-token utenfor loggen.

## Kandidatens tre kontroller

1. **T01** – Noter om filen finnes og antall rader før innsending. Følg [brukerveiledningen](brukerveiledning.md). Sammenlign den nye raden med [CSV-eksemplet](systemdokumentasjon.md).
2. **T02** – Behold samme fylke og endring. Velg 16. desember som start og 14. desember som slutt. Kontroller feilmeldingen og sammenlign hele CSV-filen før og etter.
3. **T03** – Prøv innsending direkte med en aktiv leserøkt og gyldig CSRF-token for økten. Kontroller at det er rollen som gir avslag. En skjult knapp eller avvist CSRF-token alene dokumenterer ikke rollekontroll.

Ved avvist innsending skal filen være uendret. Hvis den manglet på forhånd, skal den fortsatt mangle. Kontroller ugyldige felt på serveren selv når nettleseren stopper vanlig innsending.

## Innlogging og roller – 14. desember 2026

Codex testet PHP 8.4.27 i en isolert kopi og gjennomførte deretter en HTTPS-kontroll på prosjektets adresse. Git-referansen står i [arbeidsloggen](arbeidslogg/dag-02.md). Kandidaten bekreftet i etterkant egen gjennomgang og testing av del 2 uten merknader. Tabellen viser kontrollene Codex utførte.

| Test | Forventet | Faktisk resultat | Status |
|---|---|---|---|
| Oppstart uten kontofil og forsøk på å opprette kontoer to ganger | Tjenesten gir beskjed ved manglende fil og bevarer eksisterende kontoer | HTTP 503 uten fil. Ny kjøring avbrutt ved eksisterende fil. | Bestått i isolert kopi |
| Ukjent konto, feil passord og HTML i brukernavnet | Samme feilbeskjed og trygg tekstvisning | Feilbeskjed ved begge feil. HTML-tegn ble kodet. | Bestått i isolert kopi |
| Innlogging uten token og utlogging med gammelt token | Begge avvises | HTTP 403 i begge tilfeller. Aktiv økt fortsatt gyldig etter avvist utlogging. | Bestått i isolert kopi |
| Økt og informasjonskapsel | Ny økt-ID og nytt token ved innlogging. Gammel økt skal være ugyldig etter utlogging. | Første kjøring avdekket manglende SameSite ved sletting. Etter retting besto kontroll av informasjonskapsel, fornyelse og avvist gammel økt. | Rettet og testet på nytt |
| Logg inn med hver konto og åpne begge rollesidene | Egen side tillatt, annen rolle avvist | Alle tre fikk HTTP 303 etter innlogging, 200 på egen side og 403 på motsatt rolle. | Bestått i kopi og via HTTPS |
| Logg ut og åpne rollesiden igjen | Ny innlogging kreves | Alle tre ble sendt til innlogging. | Bestått i kopi og via HTTPS |
| Sjekk webtilgang til stilark og private kontofiler med HEAD | Stilarket tilgjengelig, begge private filer utilgjengelige | HTTP 200 for CSS og 404 for begge private filer. | Bestått via HTTPS |

## Meldingsskjema – 14. desember 2026

Codex åpnet `leverandor` over HTTPS. Leverandøren fikk HTTP 200 og skjemaet. Begge lesere fikk HTTP 403 uten skjemafeltene. Kontrollen omfatter visning. Innsending med leserrolle må fortsatt prøves i T03.

Codex brukte Playwright og Chromium. Tab flyttet fokus til fylke, begge datofelt og radiogruppen. Tastaturvalget av Telemark og bytte mellom høyere og lavere med piltastene fungerte. Fokusmarkøren på radioknappen var synlig. Playwright fylte inn datoene automatisk. Nettleseren viste måned først, mens skjemaverdiene var `2026-12-14` og `2026-12-16`. Skjemaet hadde ingen vannrett rulling ved 320 eller 1100 pikslers bredde.

## Ny kontroll etter endring av datoformat – 14. desember 2026

Codex testet i Chromium med norsk og amerikansk språk ved 320 og 1100 pikslers bredde. Tastaturinntasting av `14/12/2026` og `16122026` ga henholdsvis `14/12/2026` og `16/12/2026`. En simulert endring i kalenderfeltet ga `03/02/2026` for 3. februar. Selve kalendervinduet ble ikke testet manuelt.

Nettleseren godtok 29/02/2024 og avviste 29/02/2025, 31/02/2026, 12/14/2026, 2026-12-14 og tomt felt. Etter justering av bredden fikk både datoer og knappetekst plass. Serverkontrollen i T06 gjenstår.

## Servervalidering før lagring – 14. desember 2026

Kandidaten bekreftet at datotesten fungerte etter formatendringen. Codex gjennomførte kontrollene nedenfor separat. De gjelder validering uten lagring. T01–T11 må gjentas med CSV-lagring aktivert før hele flyten kan godkjennes.

| Kontroll | Forventet | Faktisk resultat |
|---|---|---|
| Telemark 14.–16. desember og periode på én dag | Gyldig melding | HTTP 200 for begge. PHP ga forventet rad med ID fra økten. |
| Omvendt periode og 31. februar | Datofeil ved riktig felt | HTTP 422. I Chromium ble fylke, datoer og endring beholdt. Retting ga godkjent melding. |
| Ukjent fylke, ukjent endring og alle feltene tomme | Feltfeil | HTTP 422 og fire feltfeil ved tomt skjema |
| POST med gyldig token fra hver leser og POST uten innlogging | Ingen tilgang | HTTP 403 for begge lesere. Utlogget bruker ble sendt til innlogging. |
| Manglende eller feil token hos leverandør | Avvist | HTTP 403 for begge |
| Tastatur og mobilbredde | Kontroller med Enter og les feilen uten vannrett rulling | Bekreftet i Chromium med feilvisning ved 320 piksler |

Ingen CSV-fil fantes før eller etter testene. Kjør `php tester/melding.php` for å gjenta PHP-kontrollene av felt og avsender.

## Grensetester for meldingsdatoer

**Historikk.** Disse testene gjelder den tidligere toårsgrensen. Se [T48 og T49](#datoer-uten-toårsgrense) for gjeldende regler fra 16. desember 2026.

Codex kjørte testene 14. desember 2026. Kjør `php tester/melding.php` fra prosjektroten for å gjenta PHP-testene. De bruker faste tidspunkter slik at resultatene kan gjentas etter at kalenderen har gått videre. Ved manuell test i portalen brukes intervallet som står over datofeltene.

| Kontroll | Forventet resultat | Faktisk resultat |
|---|---|---|
| Start 14/12/2024 og slutt 14/12/2028 | Begge grenser er tillatt | HTTP 200. Begge kalenderne hadde riktige grenser. |
| Start 13/12/2024 og slutt 15/12/2028 | Feil ved begge feltene med tillatt intervall | HTTP 422 og to feltfeil i Chromium ved 320 pikslers bredde |
| Direkte POST uten JavaScript med start etter øvre grense og slutt før nedre grense | Serveren bruker egne grenser | HTTP 422 og to grensefeil selv med andre grenser i POST |
| Éndagsperioder på begge grensene og 29/02/2028 | Alle tre godtas | Bestått i PHP |
| Referansedato 29/02/2028 | Grenser 28/02/2026 og 28/02/2030 | Bestått i PHP |
| Norsk midnatt ved årsskifte og om sommeren | Datoen skifter etter norsk vintertid og sommertid | Bestått i PHP, også med Honolulu som standardtidssone |

## Tester av meldingsflyten med lagring

Codex testet 14. desember 2026 i en midlertidig prosjektkopi med fiktive kontoer og egen CSV-fil. Testene ovenfor beskriver tidligere versjoner. Kandidatens tilbakemelding og etterkontrollen i portalen står nedenfor.

| ID | Test | Forventet resultat | Faktisk resultat | Status | Retting eller merknad |
|---|---|---|---|---|---|
| T01 | Send inn Telemark-meldingen som leverandør | Én korrekt CSV-rad | Én overskrift og nøyaktig forventet rad | Bestått av Codex | ID fra innloggingen ble brukt selv med annen ID i POST. |
| T02 | Velg sluttdato før startdato | Feilmelding og uendret CSV | HTTP 422 og uendret fil | Bestått av Codex | Ingen fil ble opprettet ved forsøk før første gyldige melding. |
| T03 | Forsøk direkte innsending som leser | HTTP 403 og uendret CSV | HTTP 403 for begge lesere og uendret fil | Bestått av Codex | Gyldig CSRF-token for hver leserøkt. |
| T04 | Forsøk innsending uten innlogging | Ingen lagring | HTTP 303 til innlogging uten fil | Bestått av Codex | Direkte POST uten innlogging. |
| T05 | Send inn ugyldig fylke | Avvist | HTTP 422 og uendret fil | Bestått av Codex | Ukjent endring ble også avvist. |
| T06 | Oppgi 31. februar | Avvist | HTTP 422 og uendret fil | Bestått av Codex | Dato utenfor toårsgrensen ble også avvist. |
| T07 | Bruk samme start- og sluttdato | Godkjent | Én ny rad med samme fra- og til-dato | Bestått av Codex | Første rad bevart, ingen ny overskrift. |
| T08 | Oppdater siden etter innsending | Ingen duplikat | Kun én rad etter oppdatering | Bestått av Codex | Gjentatt POST med samme kode ga HTTP 409. |
| T09 | Forsøk å åpne CSV-filen direkte via nettleseren | Ingen tilgang til innholdet | HTTP 404 for anonym forespørsel til en eksisterende CSV i testkopien | Bestått i testkopi | Portalens HTTPS-adresse ga også 404 før filen var opprettet der. |
| T10 | Gjennomfør skjemaet med tastatur | Alle kontroller er tilgjengelige | Sendte inn med Tab, piltaster og Enter. Bekreftelsen var synlig ved 320 piksler. | Bestått av Codex | Chromium. CSV kontrollert etterpå. |
| T11 | Send inn uten gyldig CSRF-token | Avvist | HTTP 403 og uendret fil | Bestått av Codex | Testet både manglende og feil token. |
| T12 | Logg ut og forsøk å åpne skjemaet igjen | Krever innlogging | Direkte åpning etter utlogging førte til innlogging | Bestått av Codex | Gjentatt etter lagring i Chromium. |

### Feilsituasjoner og samtidige innsendinger

- Skrivebeskyttet fil skulle gi avslag. HTTP 503 ble vist med utfylte felt, uten intern filsti eller falsk bekreftelse. Filen var uendret. Ny innsending fungerte etter at skrivetilgangen ble gjenopprettet.
- Tolv meldinger fra parallelle PHP-prosesser skulle gi én overskrift og tolv unike rader. Alle radene var med én gang.
- Kjør `php tester/lagring.php` fra prosjektroten. Testen bekreftet korrekt første og neste rad. Filer med feil overskrift eller manglende avsluttende linjeskift ble avvist uten endring.

### Etterkontroll i portalen

14. desember 2026

**Kandidatens egen testing.** Kandidaten meldte at testene fungerte som forventet etter gjennomgangen av T01–T03 (gyldig innsending, omvendt periode og leserrolle). Tilbakemeldingen var samlet. HTTP-kodene i tabellen over kommer fra testene Codex utførte.

**Codex, T01 og T09.** Forventningen var at eksempelmeldingen finnes én gang, og at besøkende ikke kan hente CSV-filen. Filen hadde én overskrift og tre meldinger med fem felt hver. Telemark 14.–16. desember 2026 med høyere forbruk forekom én gang. En anonym GET til CSV-stien over HTTPS ga HTTP 404 uten CSV-innhold. Filen var uendret etter kontrollen.

**Testgrunnlag for dag 3.** Bruk Telemark som valgt fylke når du tester tomt treff 17. desember. Vestfold har en melding for hele desember 2026. En oversikt for alle fylker skal derfor fortsatt vise en melding denne dagen.

### Opptatt fillås

14. desember 2026 kjørte Codex `php tester/lagring.php` på nytt med PHP 8.4.27 CLI. Alle kontrollene besto. I en separat test holdt en Python-prosess en eksklusiv lås på en tom, midlertidig CSV-fil mens en PHP-prosess kalte `lagreMelding()` med fiktive data.

| Forventet resultat | Faktisk resultat |
|---|---|
| Lagringen venter uten å skrive mens låsen er opptatt. | Etter ett sekund kjørte PHP fortsatt og filen var tom. |
| Lagringen fullføres når den andre prosessen lukker filen. | PHP returnerte suksess. Filen hadde én overskrift og én korrekt rad. En ny eksklusiv lås lyktes uten venting. |

Testen dekker vanlig venting og frigivelse. Minnefeil i en gjenbrukt Apache-prosess er ikke testet.

## Dag 3 – Meldingsoversikt

15. desember 2026 · [Arbeidslogg](arbeidslogg/dag-03.md) · [Plan og testgrunnlag](planer/2026-12-15-dag-03-meldingsoversikt.md)

Datoene i tabellen gjelder desember 2026. Bruk en isolert kopi for nye innsendinger og feil i CSV-filen. Tabellen viser resultatene fra Codex. [Kandidatens egne kontroller](#kandidatens-kontroller-15-desember-2026) er ført separat.

| ID | Test | Forventet resultat | Faktisk resultat | Status |
|---|---|---|---|---|
| T13 | Les eksisterende CSV | Tre korrekte meldinger | To perioder i Telemark og én i Vestfold. Alle fem felt stemte med planen. Filen var identisk før og etter. | Bestått av Codex |
| T14 | Logg inn som `fornybar01` | Oversikt med dagens dato og alle fylker | Startet 15/12/2026 med alle fylker | Bestått av Codex i testkopi |
| T15 | Logg inn som `statlig01` | Samme meldinger og søkemuligheter | Samme start og treff uten JavaScript | Bestått av Codex i testkopi |
| T16 | Telemark 13. desember | Bare den eldre Telemark-meldingen | Kun perioden som slutter 13/12/2026 | Bestått av Codex i testkopi |
| T17 | Telemark 14. desember | Eksempelmeldingen vises på startdatoen | Én melding, 14.–16. desember | Bestått av Codex i testkopi |
| T18 | Telemark 15. desember | Eksempelmeldingen vises | Én melding om høyere forbruk | Bestått av Codex i testkopi |
| T19 | Telemark 16. desember | Eksempelmeldingen vises på sluttdatoen | Fortsatt én melding om høyere forbruk | Bestått av Codex i testkopi |
| T20 | Telemark 17. desember | Ingen meldinger for valgt dato | Tomt treff med Telemark og valgt dato | Bestått av Codex i testkopi |
| T21 | Alle fylker 17. desember | Vestfold-meldingen vises | Bare Vestfold ble vist | Bestått av Codex i testkopi |
| T22 | Buskerud 15. desember | Tydelig beskjed om tomt treff | Tomt treff med Buskerud og dato | Bestått av Codex i testkopi |
| T23 | Melding som varer én dag | Vises bare den aktuelle dagen | Éndagsmeldingen ble vist 15. desember og uteble 14. og 16. desember. | Bestått av Codex i testkopi |
| T24 | Ugyldig dato eller fylke | Feltfeil og HTTP 422 | HTTP 422 og feltfeil ved 31. februar, ukjent fylke og listeverdier | Bestått av Codex i testkopi |
| T25 | Gyldig dato utenfor toårsgrensen | Søket godtas | 29/02/2000 ga HTTP 200 med tomt treff | Bestått av Codex i testkopi |
| T26 | Åpne oversikten som leverandør | HTTP 403 | HTTP 403 ved GET og HEAD | Bestått av Codex i testkopi |
| T27 | Åpne oversikten uten innlogging | Omdirigering til innlogging | HTTP 303 før innlogging og etter utlogging | Bestått av Codex i testkopi |
| T28 | Manglende, tom eller skadet CSV | Tom oversikt eller korrekt teknisk feilmelding | Manglende, tom og kun overskrift ga tomt treff. Feil overskrift ga HTTP 503 uten filsti eller treff. | Bestått av Codex i testkopi |
| T29 | Flere meldinger i samme fylke | Alle relevante meldinger vises separat | Begge meldingene sto i filrekkefølge. Spesialtegn i ID ble vist som tekst. | Bestått av Codex i testkopi |
| T30 | Tastatur, liten skjerm og forstørring | Hele oversikten kan brukes | Tastatur, 320 og 1100 piksler samt 200 % CSS-forstørring ved 640 piksler fungerte etter justering | Bestått av Codex i testkopi |
| T31 | Ny innsending og oppslag med begge lesere | Begge finner den nye meldingen | Én ny CSV-rad. Begge fant samme periode, leverandør og endring. | Bestått av Codex i testkopi |
| T32 | Samtidig lesing og skriving | Ingen ufullstendige meldinger vises | Delt lås tillot en annen leser. Eksklusiv lås ga avslag. Begge meldingene kunne leses etterpå. | Bestått i PHP av Codex |

### CSV-lesing 15. desember 2026

Codex kjørte `php tester/melding.php` og `php tester/lagring.php` med PHP 8.4.27 CLI. Begge besto. Git-referansen føres i arbeidsloggen. En éndagsperiode på skudddagen i 2000 ble lest korrekt. T28 omfattet feil overskrift, UTF-8-signatur, blank rad, manglende linjeskift, feil antall felt, tom ID, ukjent fylke, ugyldig dato, feil datoformat, omvendt periode og ukjent endring. Ingen av de skadede filene ble endret.

I en separat T32 med midlertidig fil holdt en Python-prosess låsen mens nye PHP-prosesser leste. Forventet én rad med delt lås, avslag under skriving og to rader etter lukking. Fikk én rad, avslag både midt i og etter skriving mens låsen var holdt, deretter to rader. Fjerning av lesetilgang til testfilen ga også forventet avslag.

### Datofilter 15. desember 2026

Kjør `php tester/oversikt.php` fra prosjektroten. De elleve eksemplene tester bare dato og bevaring av meldingene. Den 17. desember forventes Vestfold ved datofiltrering. T20 krever i tillegg at leseren velger Telemark i oversikten.

Codex forventet at testen skulle stoppe før eksemplene når funksjonen manglet. PHP 8.4.27 CLI ga beskjed om å skrive funksjonen og avsluttet med kode 2 som forventet. Selve datofilteret og T16–T25 i portalen gjenstår.

**Ny kontroll etter at kandidaten skrev funksjonen.** Codex kjørte `php -l lib/oversikt.php` og `php tester/oversikt.php` på kandidatens lokale endring etter `898f261`. Forventet gyldig syntaks og elleve korrekte utvalg. Begge kontrollene besto. Blant annet ga 14.–16. desember både eksempelmeldingen og Vestfold, mens 17. desember bare ga Vestfold. Testen dekker datofilteret alene. Fylkesvalg og visning i portalen gjenstår.

### Sammenhengende kontroll i Chromium 15. desember 2026

Codex testet `afa8629` og gjentok hele nettlesertesten med endringene i `ac275e3`. En midlertidig prosjektkopi med lokal HTTPS, PHP 8.4.27, Gimle og nye testkontoer fikk først Vestfold og den eldre Telemark-perioden. Leverandøren sendte deretter inn eksemplet for 14.–16. desember. Begge lesere gjennomførte T16–T22, den ene med og den andre uten JavaScript. Begge fikk HTTP 403 ved forsøk på innsending. Søking lot CSV-filen stå uendret.

T23 og T29 brukte i tillegg en fiktiv éndagsmelding for Telemark 15. desember. Forventet én, to og én melding 14., 15. og 16. desember. Antallet stemte alle tre dager.

Første T30 med bokstavtasten T beholdt «Alle fylker». Med piltaster valgte testen Telemark og bekreftet synlig fokus og innsending med Enter. Første skjermbilde ved 200 % CSS-forstørring viste delte årstall selv om siden ikke rullet vannrett. Etter endringen brukte resultatet én kolonne ved liten plass og to ved 1100 piksler. Ny kontroll viste hele datoer uten vannrett rulling. Nettleserens egen zoom og skjermleser ble ikke testet.

### Kandidatens kontroller 15. desember 2026

**Forventet resultat for T17–T21 og T31.** Telemark-meldingen vises 14.–16. desember. Den 17. desember gir Telemark tomt treff, mens alle fylker viser Vestfold. Begge leserne finner en ny innsending på riktig dato og i riktig fylke.

**Faktisk resultat og status.** Kandidaten bekreftet samlet at alle testene besto. Tilbakemeldingen inneholdt ingen separate målinger per test. HTTP-kodene og nettleserobservasjonene i tabellen kommer fra Codex.

Ved ny test kan du følge [veiledningen](brukerveiledning.md#finn-meldinger-som-leser) for oppslagene. For T31 kan du sende inn en éndagsmelding for Buskerud i en separat kopi og kontrollere samme melding med begge leserkontoene.

## Dag 4 – Kartgrunnlag

16. desember 2026 kontrollerte Codex [kildene](kilder.md#kartgrunnlag-og-lisenser-16-desember-2026) i minnet. Ingen av bibliotekene ble kjørt. Kandidatens gjennomgang gjenstår.

| Test | Forventet resultat | Faktisk resultat | Status |
|---|---|---|---|
| T33 Fylkesutvalg | Én MultiPolygon per fylke med riktig nummer og lukkede ringer | Buskerud 33, Telemark 40 og Vestfold 39 forekom én gang hver med henholdsvis 1, 9 og 10 polygoner. Alle ringer var lukket med minst fire koordinatpar. | Bestått av Codex |
| T34 Visningspunkter | Hvert punkt ligger i eget fylke, utenfor eventuelle hull | Alle tre [punktene](systemdokumentasjon.md#kartside) lå innenfor ved kontroll med strålekryssing. | Bestått av Codex |
| T35 Bibliotekfiler | Versjonsfestede skript, stilark og lisenser er tilgjengelige | HTTP 200 for tre skript, fire stilark og tre lisensfiler. Sjekksummer beregnet. | Bestått av Codex |
| T36 Fylkesvalg på samme side | Kart og liste skal gi begge lesere samme meldinger. Telemark har treff 14.–16. desember, bare Vestfold har treff den 17. Buskerud er tomt. | [T42](#t42--kart-og-meldinger-på-samme-side) dekker liste og bakgrunnskart. Markører gjenstår. | Delvis testet |
| T37 Grupper og søk | Finn og åpne to like meldinger hver for seg med mus og tastatur, også fra en lukket gruppe utenfor utsnittet. Ett valg åpner én boble. | Ikke kjørt | Gjenstår |
| T38 Tilgjengelighet og bortfall | Synlig fokus og kreditering ved 320 piksler og 200 % zoom. Tekstsøk fungerer uten kartressurser. | Se [T41](#t41--bakgrunnskart) for del 2 | Delvis testet |
| T39 Tilgang og personvern | Avvis feil rolle, håndter utlogging og ugyldige søk. Vis spesialtegn som tekst. Ingen meldingsdata eller søkeverdier til tredjeparter. | Se [T41](#t41--bakgrunnskart) for del 2 | Delvis testet |

### T40 – Funksjonskommentarer 16. desember 2026

**Forventet.** Hver funksjon i prosjektets PHP og JavaScript har en forklaring rett over seg. Kjørbar kode skal være uendret.

**Faktisk.** Første tekstsøk mistolket kall til `function_exists()` som definisjoner. Etter at søket ble avgrenset til hele nøkkelord, fant Codex kommentarer ved alle 22 PHP-funksjonene og 4 JavaScript-funksjonene. Sammenligning med `2746d09` viste identiske filer når linjer med bare kommentarer ble utelatt.

**Bestått av Codex.** `php -l` for de seks endrede PHP-filene, `node --check public/dato.js`, `php tester/melding.php`, `php tester/oversikt.php`, `php tester/lagring.php` og `git diff --check` besto. Ingen ny nettlesertest ble kjørt.

### T41 – Bakgrunnskart

16. desember 2026 testet Codex del 2 i en isolert HTTPS-kopi med PHP 8.4.27, Gimle, Playwright og Chromium. Kopien hadde egne fiktive kontoer og ingen meldinger. Ingen endringer ble gjort i portalens lagringsmappe.

| Kontroll | Forventet | Faktisk |
|---|---|---|
| GET og HEAD på kartet | Begge lesere får 200, leverandør 403 og utlogget bruker omdirigeres | Begge metoder ga 200, 403 og 303 som forventet. Også 303 etter utlogging. |
| Dato og fylke | Bevar valgene ved retur, vis feltfeil ved ugyldige verdier | Telemark 16/12/2026 ble beholdt. Ugyldig kalenderdato, fylke som liste og dato med HTML ga 422 uten Leaflet. Anførselstegn og vinkelparenteser ble kodet og «før» bevart. |
| Kart og henvisning | Vis kartfliser, uten søkevalg i eksterne henvisninger | 12 kartfliser, stilark og skript ga 200 ved 1100 × 800. Alle eksterne Referer-hoder inneholdt bare opprinnelsen. |
| Tastatur og plass | Flytt og zoom kartet. Behold synlig kreditering uten vannrett rulling. | Høyre piltast flyttet kartet. Enter på «Zoom inn» endret nivå fra 7 til 8. Bredde og kreditering besto ved 320 × 640 og ved 200 % CSS-forstørring på 1100 × 800. |
| Feil og tekstoversikt | Gi beskjed og la leseren gå tilbake | Etter retting ga blokkert Leaflet-skript, stilark og kartfliser hver sin kontroll med synlig beskjed og fungerende retur. Uten JavaScript ble Vestfold 17/12/2026 beholdt. |

**Problem og løsning.** Første kjøring med blokkert Leaflet-stilark ga ingen feilmelding. En sjekk av stilarkobjektet var utilstrekkelig. Etter endring sjekkes det at stilarket faktisk avgrenser kartflisene i kartfeltet. Hele testen besto ved ny kjøring.

**Status.** T41 bestått av Codex. Syntakskontroll av de tre endrede PHP-filene og `public/kart.js`, alle tre PHP-testprogrammene og Git-kontrollen besto. T36, T38 og T39 er delvis dekket. Kart med meldinger, markørsøk, full tastaturkontroll, skjermleser, nettleserens egen zoom og kandidatens gjennomgang gjenstår.

### T42 – Kart og meldinger på samme side

16. desember 2026 meldte kandidaten at kartsiden viste tekst. T41 brukte PHPs testserver og fanget ikke opp filvalget på portalserveren.

| Kontroll | Forventet | Faktisk |
|---|---|---|
| Utlogget på portalserveren | Både `oversikt` og `kart` skal sende leseren til innlogging | Før retting ga `kart` HTTP 200 med `text/css`, `Content-Location: kart.css` og identisk SHA-256 som stilarket. Etter retting ga begge ruter 303, også `kart` med dato og fylke. Begge nye ressursfiler ga 200 og var identiske med de lokale filene. |
| GET og HEAD i isolert HTTPS-kopi | Bare lesere får se kart og meldinger | Begge ruter ga 200 for begge lesere, 403 for leverandør og 303 uten innlogging og etter utlogging. Ugyldige søk ga 422 uten Leaflet. |
| Fiktive meldinger i Chromium | Samme skjerm viser kart og søkeresultat, også ved null treff | Telemark ga ett treff 14/12. Begge fylker hadde treff 16/12. Gammel kartlenke for Telemark 17/12 ga tomt treff med kart. Nytt søk for Vestfold ga én melding. |
| Størrelse og plassering | Kart til høyre på stor skjerm, under på smal skjerm, synlig kreditering | Ved 1100 piksler var kartet ca. 449 × 402 piksler. Ved 320 piksler var det 288 × 290. Første test ga vannrett rulling ved 200 % CSS-forstørring. Etter overgang til måling av innholdsbredden besto 320, 480, 799, 800, 900 og 1100 piksler og 200 % CSS-forstørring. |
| Betjening og bortfall | Piltast og zoom virker. Meldinger er lesbare uten kart. | Panorering og zoom med tastatur besto. Ved blokkert skript, stilark eller kartfliser viste siden en beskjed og beholdt meldingen. Uten JavaScript var Vestfold-meldingen synlig. Eksterne henvisninger i den kontrollerte søkeflyten inneholdt bare nettstedets opprinnelse. |

**Status.** Bestått av Codex. Innlogget visning ble kontrollert i testkopien. Kandidatens kontroll på portalserveren gjenstår.

### T43 – Fylkesgrenser

16. desember 2026 kontrollerte Codex filene på portalserveren uten innlogging. Innlogget visning ble prøvd med Playwright og Chromium i en isolert HTTPS-kopi under `/powerportal/` med egne kontoer og fiktive meldinger.

| Kontroll | Forventet | Faktisk |
|---|---|---|
| Lokalt utvalg | Bare fylkene 33, 39 og 40, med uendrede koordinater | Sjekksummen for kilden stemte med del 1. Buskerud hadde 1 polygon, Telemark 9 og Vestfold 10. Alle ringene var lukket. |
| Portalserver | Lokale filer leveres uendret og leserrutene krever innlogging | GeoJSON ga HTTP 200, typen `application/geo+json` og 26 695 byte. GeoJSON, CSS og JavaScript var identiske med de lokale filene. Begge leserruter ga 303 uten innlogging. |
| Begge lesere | Tre tydelige fylker og navn, også ved null treff | Tre separate, ikke-klikkbare flater med navn og kreditering. Også synlige for Telemark 17/12 med tom liste. Begge leserne fikk 200, leverandøren fikk 403. |
| Bevegelse og plass | Grensene følger kartet ved panorering og zoom. Navnene skal kunne leses hver for seg. | Piltast flyttet grensen og zoom endret størrelsen. Tre navn uten overlapp i startutsnittet på PC og mobil. Ved utzooming på mobil forsvant navnene mens grensene ble stående. Navnene kom tilbake ved innzooming. Ingen vannrett rulling ved 320–1100 piksler eller 200 % CSS-forstørring. |
| Feil i fylkesfilen | Gi beskjed og behold meldingene og bakgrunnskartet uten delvise grenser | Blokkert forespørsel, tom geometri, tom samling og HTML i stedet for GeoJSON ga forventet beskjed. Bakgrunnskart og melding var fortsatt synlige. |

**Status.** Bestått av Codex. Syntakskontroll av kartmalen og JavaScript, tre PHP-testprogrammer og Git-kontrollen besto. Kandidatens visuelle kontroll på portalserveren gjenstår. T43 dekker visning av grenser. Klikk og markører testes i senere deler.

## Dag 4 – Statistikk

Codex kjørte T44–T47 16. desember 2026. PHP 8.4.27, fiktive meldinger i minnet og Chromium mot en isolert HTTPS-kopi med egne midlertidige kontoer og egen lagring. Kontroller på portalserveren er merket særskilt.

| Test | Forventet | Faktisk |
|---|---|---|
| T44 · Dager og periode i `php tester/statistikk.php` | For 14.–20. desember skal Telemark ha tre dager med økning, Vestfold sju med nedgang og Buskerud ingen meldinger. Avgrens deluker og tell hver melding én gang i hele perioden. | 3, 7 og ingen meldinger. Fem like meldinger ga én dag med økning. 31/12–04/01 ga fire dager i 2026-53 og én i 2027-01, én melding totalt. Tre dager over skiftet til sommertid. Tom periode, ugyldig dato og omvendt rekkefølge besto. |
| T45 · kWh og korrigering i samme test | Tre av fem leverandører med tall skal gi 20 000 og 22 000 kWh 16/12. I en egen prøve skal korrigering av 15/12 fjerne bare den dagens tidligere retning og tall. | 3 av 5, +2 000 kWh og +10 %. Ordinær overlapp uten tall ga 30 000 og 36 000 kWh. Korrigering uten tall ga 20 000 og 24 000 kWh, +20 %, to dager med økning og én med nedgang. Andre leverandører og fylker var uendret. Siste tallpar, korrigering med tall, desimaler, manglende tall og null i nevneren besto. |
| T46 · Feltkontroll i `php tester/melding.php` og skjemaet | Godta gyldige par og korrigering uten tall. Avvis manglende tall i et par, feil retning, like tall, negative tall, for mange sifre, feil datatype og ugyldig korrigering. | Alle feltprøvene besto. I nettleseren ga ett utfylt felt 422, feilen var knyttet til feltet som manglet, og innskrevet verdi ble beholdt. |
| T47 · Skjema i nettleser | Ingen CSV-endring ved utprøving. Vanlig melding lagres med fem felt. Bare leverandøren har tilgang. | Med og uten JavaScript ga gyldige tall 200 og beskjed om at meldingen ikke var lagret. Korrigering uten tall ga heller ingen skriving, både før og etter en vanlig melding. Vanlig melding ga 303 og én rad med fem felt. Manglende CSRF ga 403 og manglende engangskode 409. Begge leserne fikk 403 ved GET og POST. |

Tab flyttet fokus til korrigering med synlig omriss. Mellomrom endret valget. Ingen vannrett rulling ved 1100 eller 320 piksler eller ved 200 % CSS-forstørring i et vindu på 640 piksler. Ingen JavaScript-feil. På portalserveren stemte CSS og det nye skriptet byte for byte med arbeidskopien. Skjemaet ga 303 uten innlogging.

**Status.** T44–T47 besto. Kandidatens egen gjennomgang av skjemaet gjenstår. Ny CSV, fiktive datakilder, statistikkside med lesertilgang og kart på statistikksiden er ikke testet.

## Datoer uten toårsgrense

Codex gjennomførte disse kontrollene 16. desember 2026 med PHP 8.4.27 og Chromium i en isolert HTTPS-kopi med egne testkontoer og egen CSV.

| Test | Forventet | Faktisk |
|---|---|---|
| T48 · `php tester/melding.php` | Tillat gamle og framtidige datoer, enkeltdager og lange perioder. Avvis ugyldige datoer og omvendt rekkefølge. | 01/01/0001, 31/12/9999 og perioden 29/02/2000–29/02/2040 ble godtatt. År 0000, 29/02/2100 og omvendt rekkefølge ble avvist. |
| T49 · Innmelding og leseroppslag | Kalender og tekstfelt skal godta perioden i T48. Begge lesere skal finne meldingen på begge ender av perioden og få tomt treff dagen etter. | Ingen nedre eller øvre grense i kalenderfeltene. Automatisk datoformat og endring i kalenderfeltet virket. kWh-prøven ga 200 uten lagring. Vanlig innsending ga 303 og korrekt CSV-rad. Begge lesere fant meldingen på start- og sluttdatoen. 01/03/2040 ga ingen treff. |

Uten JavaScript ga 29/02/2100 og omvendt rekkefølge HTTP 422 og uendret fil. Én dag 01/01/2050 ga 303 og treff for begge lesere. Ingen vannrett rulling ved 320 piksler eller 200 % CSS-forstørring i et vindu på 640 piksler. T48 og T49 besto.

## Som vanlig

Codex gjennomførte kontrollene 16. desember 2026. Nettleserprøven brukte Chromium mot en isolert HTTPS-kopi med midlertidige kontoer og egen CSV.

| Test | Forventet | Faktisk |
|---|---|---|
| T50 · Felter, CSV og statistikk | Godta like tall og to tomme felt. Tell unike dager med meldt normalt nivå. Skill dette fra null meldinger og fra null i samlet avvik. | Like tall med ulik skrivemåte og to nuller ble godtatt. Avvik på én Wh i begge retninger ble avvist. Alle tre nivåene ble lagret og lest fra samme femkolonners testfil. To normale meldinger på samme dato ga én dag. Tomt fylke og to motsatte avvik som utlignet hverandre ga begge null dager med meldt normalt forbruk. Korrigering av midtdagen ga to dager med økning og én som vanlig. |
| T51 · Skjema og oversikt | La leverandøren velge med tastatur og oppgi valgfrie tall. Vis «Som vanlig» for begge lesere i perioden og tomt treff dagen etter. | Piltast valgte «Som vanlig» med synlig fokus. Med og uten JavaScript ble ulike tall avvist med 422 og like tall kontrollert med 200 uten skriving. Uten kWh eller korrigering ga innsending 303 og én rad med `normalt`. Begge leserne så «Som vanlig» i Telemark 14/12 og 16/12 og ingen melding 17/12. |

T50 og T51 besto. Ingen vannrett rulling ved 320 piksler eller med 200 % CSS-forstørring i et vindu på 640 piksler. Statistikkberegningen er kontrollert i minnet. Visning i uketabell gjenstår.

## Lagring av kWh og korrigeringer

Codex gjennomførte disse kontrollene 16. desember 2026 i midlertidige mapper og en isolert HTTPS-kopi. Prøvene med «Kontroller uten å lagre» ovenfor beskriver en tidligere versjon. Ingen prøve skrev i portalens egen CSV.

| Test | Forventet | Faktisk |
|---|---|---|
| T52 · `php tester/lagring.php` | Les gamle rader uten endring. Bevar innhold og rekkefølge ved første skriving. Avvis skadde filer. Beregn statistikk fra nye tall og en korrigering. | Fem og åtte felt ble lest korrekt. To gamle rader ble bevart og én identisk sikkerhetskopi opprettet. Ugyldige felt og blandede radlengder stoppet lesing og skriving. Med 10 000,5 og 12 000,5 kWh per dag og en rettelse uten tall for 15/12 gjensto to dager med tall, 20 001 og 24 001 kWh. |
| T53 · Samtidighet og feil ved filbytte | Bevar opprinnelig rad, ta én kopi og lagre alle tolv samtidige innsendinger én gang hver. Feil før byttet skal bevare originalen. | Tolv separate PHP-prosesser ga tretten rader, én overskrift og én byteidentisk kopi. Komma i leverandørnavn og gamle CRLF-linjeskift ble håndtert. Aktiv fil fikk modus 0640. Simulert feilretur fra henholdsvis `fsync`, `link` og `rename` ga uendret original uten ekstra kopier eller midlertidige filer. |
| T54 · Chromium, skjema og begge lesere | Lagre kWh, rette én dag uten JavaScript, vise tall og historikk og avvise uautoriserte og gjentatte innsendinger. | Tall med desimalkomma og korrigering uten tall ga 303. Begge lesere så tallene 14.–16/12, status for erstattet melding og korrigering bare 15/12, tomt Telemark og en eldre Vestfold-melding 17/12. Buskerud viste «Som vanlig» med 0 kWh. Begge leserne fikk 403 ved POST. |

Manglende CSRF ga 403. Manglende eller brukt engangskode ga 409. Ufullstendig tallpar ga 422 uten konvertering. En skadet testfil ga 503 med bevarte skjemaverdier. Ny innsending etter reparasjon lyktes. Oversikten hadde ingen vannrett rulling ved 320 piksler eller 200 % CSS-forstørring ved 640 piksler.

**Bytte fra åpent prøveskjema.** Forventet 409 når en gammel innsending nådde ny kode. Første forsøk ga fortsatt visningen fra utprøvingen med 200 og uendret fil. Etter omstart av den isolerte PHP-prosessen med ny kode, samme økt og samme åpne skjema ga innsendingen 409 og uendret fil. Ny innsending med kWh og korrigering ga 303 og riktig rad. Årsaken til at den gamle visningen først ble levert, er ikke fastslått.

**Status.** T52–T54 besto i testmiljøet. Overgang på portalens egen fil og kandidatens egen test gjenstår.

## Fem fiktive leverandører

Codex testet del 6 den 16. desember 2026. T55 brukte midlertidige filer, T56 en isolert HTTPS-kopi med Chromium og T57 portalens filer på serveren.

| Test | Forventet | Faktisk |
|---|---|---|
| T55 · `php tester/demodata.php` | Tre leverandører i Telemark og to i Buskerud i fire uker. Ingen duplikater. Avvis feil fylke uten å overskrive filer. | 21 rader inkludert én korrigering. Telemark ga 20 000 og 22 000 kWh (+10 %) 16/12. Buskerud ga 23 000 og 24 450 kWh. Telemark hadde to dager med økning og én med nedgang i uke 52. Tre av fem oppga tall 04/01. Endret fylke ble avvist og begge filer var uendret. |
| T56 · Begge leserkontoene | Vis demonavn, sted, dagstall og korrigering sammen med innsendte meldinger. Behold tre kontoer og separat lagring. | Begge leserne så alle fem navn med «(demodata)», også norske tegn. Korrigeringen 22/12 viste gammel og ny melding. Januar viste fem leverandører og tre tallpar. Ingen vannrett rulling ved 320 piksler eller 200 % CSS-forstørring på 640 piksler. To kjøringer bevarte både kontofil og opprinnelig CSV. Leverandøren fikk 403 ved leseroppslag og kunne sende inn uten å endre demofilen. |
| T57 · Portalserveren | Fem punkter innenfor riktig fylke. Bevar hovedfilen, gi lesetilgang til demofilen og kombiner resultatene riktig. | Alle fem punkter lå innenfor rett fylkesflate i den lokale GeoJSON-filen. To kjøringer ga 21 demomeldinger og uendret sjekksum for de fire opprinnelige radene. Verifisert lesetillatelse for www-data på demofilen. Samlet lesing i PHP ga 25 rader. Telemark 16/12 ga fem meldinger fra fire leverandører, tre med kWh og +10 %. |

**Status.** T55–T57 besto. På portalserveren gjelder en eksisterende Telemark-melding 15.–26. desember. Derfor er det ett treff 17/12. I den isolerte prøven uten denne raden var Telemark tomt 17/12. Innlogget visning på selve portalserveren og kandidatens egen gjennomgang gjenstår.

## Statistikksiden

Codex testet 16. desember 2026 med PHP 8.4.27 og Chromium. Innloggede nettleserprøver brukte en isolert HTTPS-kopi med fiktive kontoer, to ordinære meldinger og de 21 demomeldingene. T61 gjelder portalserveren.

| Test | Forventet | Faktisk |
|---|---|---|
| T58 · Beregning og ukegrenser | Samme resultater som daglig beregning. Sideskift skal bevare summene. | 30 perioder med 45 overlappende meldinger ga samme tidligere resultatfelt som `0a8b5f2` for totalsummer, fylker og hver uke. Testprogrammet bekreftet deluker, årsskifte, sommertid og 3 652 059 dager fra 01/01/0001 til 31/12/9999. Første side viste tolv uker. |
| T59 · Begge lesere | Bevar dato og fylke mellom visninger ved enkeltdagssøk. Vis riktig dekning, avvik, korrigering og tomt treff. | Begge fikk 20 000 mot 22 000 kWh, +10 % og tre av fire med tall i Telemark 16/12. Lenken viste de fire meldingene i kopien. 17/12 var tomt der. 21.–23/12 ga 54 000 mot 55 800 kWh. Vestfold viste sju dager med nedgang uten kWh. 04/01 viste tre av fem med kWh. |
| T60 · Tilgang, feil og bruk | Avvis feil rolle og ugyldige felt. Støtt tastatur, smale skjermer og søk uten JavaScript. | GET og HEAD ga 303 uten innlogging og 403 for leverandør. Begge lesere fikk 200. Ugyldige datoer, tabellverdier, omvendt periode, ukjent fylke, ugyldig side og HTML i datofelt ga 422. Skade i hver CSV ga 503 uten delsummer. Null i normalforbruk ga +500,125 kWh og «Kan ikke beregnes». Meny med tastatur, sideskift, søk uten JavaScript og bredder fra 320 til 1280 piksler besto. Ingen vannrett siderulling ved 200 % CSS-forstørring fra 640 piksler. |
| T61 · Portalserver | Beskyttet rute og riktig stilark. Beregningen skal også telle de ekstra ordinære meldingene på serveren. | Ruten ga 303 uten innlogging og stilarket var identisk med den lokale filen. Lesing av serverens CSV-filer i PHP ga fem meldinger for Telemark 16/12, hvorav tre fra demoleverandører. 14.–20/12 ga sju dager med økning, tre dager med tall og 60 000 mot 66 000 kWh. For alle fylker 04.–06/01 ble det +6,82 %. |

**Status.** T58–T61 og de fem PHP-testprogrammene besto. Innlogget gjennomgang på selve portalserveren og kandidatens egen testing gjenstår.

## Kart og diagram på statistikksiden

Codex testet 16. desember 2026 med PHP 8.4.27 og Chromium i den isolerte HTTPS-kopien fra T59. Kartet er nå et analyseverktøy. T62–T65 erstatter de tidligere målene for T36–T38 om et kart med enkeltmeldinger. T66 gjelder portalserveren.

| Test | Forventet | Faktisk |
|---|---|---|
| T62 · Periode og fylkesvalg | Uke 51 skal gi skissens summer. Klikk på flate eller tall og Enter på fylkestall skal beholde datoene. | 14.–20/12 viste 129 000 og 139 350 kWh, +10 350 kWh og +8,02 %. 15 fylkesflater ble tegnet. Sirklene viste 3, 3 og 0 for Buskerud, Telemark og Vestfold. Valg av Telemark beholdt datoene og viste bare Telemark i diagram og tabell med 60 000 og 66 000 kWh. Buskerud ga 69 000 og 73 350 kWh. Begge lesere åpnet Telemark fra kartet i januar. |
| T63 · Punkter og søk | Tre og to separate punkter i de respektive fylkene. En gruppe skal kunne åpnes med søk. Korrigering uten kWh skal fjerne tidligere tall den dagen. | Telemark viste tre og Buskerud to. «Hele Norge» samlet punktene i valgt fylke. Enter åpnet Fjellstrøm fra gruppen. Musevalg av Grenland Energi viste 30 000 og 36 000 kWh og +20 %. Lenken åpnet Telemark 14/12. PHP-testen fant to meldinger og ingen kWh for Fjellstrøm 22/12. |
| T64 · Datamangler og avvik | Skille mellom ingen meldinger, ingen økning, 0 % og manglende prosent. | 17/12 viste strek i Telemark og Buskerud, 0 i Vestfold. Telemark manglet punkter og uketabell. Vestfold viste nedgang uten kWh. Telemark fikk fargen for 0 % den 22/12. 04/01 fikk Buskerud blå og Telemark mørk oransje flate. Normalforbruk 0 og forventet 500,125 kWh ga «Kan ikke beregnes». |
| T65 · Tilgang og reservevisning | Begge lesere skal kunne veksle mellom én dag og meldinger. Ugyldige søk og andre roller skal avvises. Tekst og diagram skal fungere uten kart. | Begge lesere fikk 20 000 og 22 000 kWh i Telemark 16/12 og fire meldinger uten kart i kopien. Eldre kartlenke beholdt dagen. Uinnlogget fikk 303, leverandør 403, ugyldige søk 422 og skadet CSV 503. Skjema uten JavaScript, blokkert UNPKG, manglende GeoJSON og enkeltpunkter uten tilleggsbiblioteker fungerte. Eksterne kall gikk bare til UNPKG uten henvisningsadresse. Ingen vannrett siderulling ved 320–1280 piksler eller 200 % CSS-forstørring fra 640 piksler. |
| T66 · Portalserver | Beskytt tre ruter, lever oppdaterte filer og behold eksisterende meldinger i analysen. | Alle tre rutene ga 303 uten innlogging. Begge berørte stilark, kartfil og lokalt skript var identiske med prosjektfilene. PHP-lesing av portalens data for 14.–20/12 ga åtte meldinger og samme kWh-summer som T62. Telemark hadde fem meldinger, sju dager med økning og tre med kWh på grunn av den ekstra meldingen i T61. |

**Status.** T62–T66 og fem PHP-testprogrammer besto. Skjermleser, nettleserens egen zoom, innlogget visning på portalserveren og kandidatens egen gjennomgang gjenstår.

## Dag 5 – Utviklingsserveren

17. desember 2026 brukte Codex Chromium via Playwright over HTTPS på selve utviklingsserveren. Først `fornybar01`, så `statlig01`, i separate nettleserøkter. Resultatene gjelder begge kontoene. Se [arbeidsloggen](arbeidslogg/dag-05.md).

| Test | Forventet | Faktisk |
|---|---|---|
| T67 · Telemark 16/12/2026 | Fem meldinger, tre av fire leverandører med kWh, 20 000 normalt og 22 000 forventet | Begge fant fem meldinger. Dato og fylke fulgte med til statistikken. Tallene stemte, med +2 000 kWh og +10 %. Returlenken ga samme fem meldinger. |
| T68 · Kartvalg 14.–20/12/2026 | Behold perioden og vis bare Telemark i diagram og uketabell | Alle fylker ga 129 000 mot 139 350 kWh. Kartet tegnet 15 fylker. Klikk med første konto og Enter på karttallet med andre beholdt datoene. Begge visninger viste bare Telemark, sju dager med økning og 60 000 mot 66 000 kWh. |
| T69 · Alle fylker 01.–07/02/2027 | Beskjed om manglende meldinger uten tall i søyler og tabell | «Ingen meldinger for valgt periode og fylke.» Ingen søyler eller uketabell. |

**Status.** T67–T69 besto. Begge øktene ble avsluttet med «Logg ut». Sjekksummene for de to CSV-filene var uendret.

## Dag 5 – Testkopien

17. desember 2026 brukte Codex Chromium og en lokal HTTPS-kopi med tre nye testkontoer, egen lagring og 21 demomeldinger. Ingen innsendinger ble gjort på utviklingsserveren.

| Test | Forventet | Faktisk |
|---|---|---|
| T70 · Ugyldig periode før innsending | HTTP 422, feil ved riktig felt og ingen lagring | 31/02/2027 ga feil på startdato. 03/03 til 01/03 ga feil på sluttdato. Begge ga 422, markert felt og ingen meldingsfil. |
| T71 · Telemark 01.–03/03/2027 | Én rad med høyere forbruk, 1 000 normalt og 1 100 kWh forventet per dag. Begge grensedatoene er med. | Leverandøren fikk kvittering. Begge leserne fant meldingen 1. og 3. mars. 28. februar og 4. mars ga tomt treff. Søk på 31. februar ga 422 og feltfeil. |
| T72 · Tilgang | Feil rolle og innsending uten sikkerhetskode gir 403. Utlogget bruker omdirigeres. | Leverandøren fikk 403 på oversikt, kart, statistikk og POST uten sikkerhetskode. Begge leserne fikk 403 på GET og POST til leverandørsiden. Statistikk før innlogging, leverandørside og oversikt etter utlogging ga 303. Bare én datarad var lagret. |
| T73 · Fra melding til kart med tastatur | 3. mars gir 1 000 mot 1 100 kWh. Tre dager gir 3 000 mot 3 300 kWh og +10 %. | Begge leserne fikk dagstallene. Tab nådde Telemark på kartet med en mørk, 3 piksler bred fokusramme. Enter beholdt perioden 1.–3. mars. Sammendrag og uketabell viste riktige summer. |

**Status.** T70–T73 besto. Sjekksummene for serverens to CSV-filer var uendret. Med PHP 8.4.27 besto også `tester/demodata.php`, `tester/lagring.php`, `tester/melding.php`, `tester/oversikt.php` og `tester/statistikk.php`.

### Nettleserzoom og skjermleser

Codex brukte en ny testkopi med demomeldinger, Chromium 134 i et vanlig nettleservindu på en virtuell skjerm og leserkontoen `fornybar01`.

| Test | Forventet | Faktisk |
|---|---|---|
| T74 · Nettleserens egen zoom | Statistikksiden kan brukes ved 200 % uten vannrett siderulling. Fylkesvalget beholder perioden. | Ctrl og pluss økte zoom fra 100 til 200 %. Visningsbredden gikk fra 1 300 til 650 CSS-piksler. Innholdet målte 642 piksler både før og etter Enter på Telemark. Alle tre fylkeslenkene var tilgjengelige før valget. 14.–20. desember ble beholdt. |
| T75 · Kort prøve med Orca 46.1 | Ved Tab skal skjermleseren identifisere datofelt, valgt fylke, søkeknapp og kartområde. | Etter tilbakestilling av zoom ga Orca blant annet «Fra og med», 14/12/2026, «dd/mm/åååå», «Fylke», «Telemark», «Vis statistikk» og «Fylkeskart over Norge». Chromium viste også «Ukestatistikk» som tabell i tilgjengelighetstreet. |

**Status.** T74 og den avgrensede prøven T75 besto. Codex kontrollerte teksten Orca genererte for opplesning. Lydkvalitet, uttale og full navigasjon i tabellen med skjermleser er ikke kontrollert.
