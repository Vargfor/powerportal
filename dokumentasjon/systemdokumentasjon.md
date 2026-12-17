# Powerportal – systemdokumentasjon

Prosjektet bruker PHP 8.4 og Gimle. PHP i kommandolinjen er kontrollert med versjon 8.4.27. Arbeidsloggene dekker [innsending og lagring](arbeidslogg/dag-02.md), [meldingsoversikten](arbeidslogg/dag-03.md), [statistikk og kart](arbeidslogg/dag-04.md) og [gjennomkjøringen på dag 5](arbeidslogg/dag-05.md).

## Utviklingsmiljø

1. Kjør `git submodule update --init --recursive` fra prosjektroten for å hente Gimle i versjonen som prosjektet bruker.
2. Følg [Gimles oppsettsveiledning](../module/gimle/doc/setupsite.md). Opprett `cache/`, `temp/` og `storage/` med skrivetilgang for PHP-prosessen. Hold mappene utenfor webroten.
3. Opprett lokal `config.ini` med prosjektmappen som `jail` og riktig HTTPS-adresse i `[base.pc]`. Ta med eventuell undermappe i både adresse og rutemønster. Filen er utelatt fra Git.
4. La webserveren vise bare `public/` og sende ruter til `public/index.php` med riktig `PATH_INFO`. Bruk HTTPS. Gimle setter en sikker øktkapsel.
5. Ved nytt oppsett kjører du `php cli/opprett-testkontoer.php` én gang i en privat terminal. Programmet lager tre tilfeldige testpassord og viser dem én gang. Ta vare på dem i en passordbehandler. Programmet nekter å overskrive eksisterende kontoer.
6. Sjekk at PHP kan lese `storage/testkontoer.json`. Den inneholder rolle og passordhash per brukernavn. Manglende kontofil gir HTTP 503. Prøv deretter [innlogging og utlogging](brukerveiledning.md).

## Innlogging og tilgang

Alle ruter er relative til portalens grunnadresse. Gimles ruter i `public/index.php` bruker funksjonene i `lib/tilgang.php`. PHP henter rollen fra kontofilen for hver forespørsel. Økten inneholder bruker-ID og CSRF-token.

| Rute | Metode | Resultat |
|---|---|---|
| Startsiden | GET og POST | Viser innlogging eller sender innlogget bruker til riktig side |
| `leverandor` | GET og POST | Vis skjema eller valider og lagre en melding for innlogget leverandør |
| `oversikt` | GET og HEAD | Meldingsoversikt for `fornybar01` og `statlig01` |
| `statistikk` | GET og HEAD | Periode, fylke, oppsummering, kart, diagram og uketabell for de samme leserkontoene |
| `kart` | GET og HEAD | Eldre kartlenker åpner statistikk med samme dato og fylke |
| `logg-ut` | POST | Avslutter økten og sender brukeren tilbake til innlogging |

Beskyttede sider sender utloggede brukere til innlogging og gir HTTP 403 ved feil rolle. Bare leverandøren får sende inn meldinger. Begge leserkontoene har samme søkemuligheter.

## Meldingsskjema og validering

Gimle viser `template/melding.php` etter rollekontrollen. Skjemaet har fire obligatoriske felt og et skjult CSRF-token. Kontoen vises som tekst. Fylke, periode og endring er tomme ved første visning, slik at leverandøren velger verdiene selv.

Begge datofeltene bruker `dd/mm/åååå` uavhengig av nettleserens språk. Med JavaScript setter `public/dato.js` inn skråstreker ved inntasting av sifre og viser en kalenderknapp i nettlesere som støtter det. Uten JavaScript kan brukeren skrive datoen med skråstreker selv.

Ved **Send inn melding** sjekker serveren rolle og CSRF-token før `lib/melding.php` kontrollerer feltene. Skjemaet bruker `novalidate` slik at serveren kan vise alle feil på norsk samlet. PHP kontrollerer datoformat, kalenderdatoer og rekkefølge. Ugyldige felt gir HTTP 422. Ved gyldige felt bygger PHP en rad med datoene i formatet `Y-m-d`.

Kjør `php tester/melding.php` fra prosjektroten for å gjenta feltkontrollene uten nettleser eller skriving til fil. Rolle og CSRF må testes separat via HTTPS.

### Datoer for meldinger

Innmelding og søk bruker samme datoformat og kalenderkontroll i `lesDato()`. Datoene kan ligge fritt i fortid og framtid innenfor formatet med fire årssifre (0001–9999). Kalenderen har ingen grenser knyttet til dagens dato. Sluttdatoen må være lik eller senere enn startdatoen.

### Daglig forbruk og korrigering

`validerForbruk()` i `lib/melding.php` godtar to tomme felt eller to ikke-negative kWh-tall. Ved «Som vanlig» må oppgitte tall være nøyaktig like. De to andre valgene krever henholdsvis høyere og lavere forventet forbruk enn normalforbruket. Hvert tall kan ha opptil ti heltallssifre og tre desimaler med komma eller punktum. `lesWattimer()` gjør om til hele Wh før sammenligning og summering. Korrigering er av som standard.

Alle gyldige meldinger går gjennom samme lagring med og uten JavaScript. `public/index.php` bruker en ny nøkkel for engangskoden i økten slik at et skjema fra utprøvingsfasen blir avvist med HTTP 409.

## Statistikksiden

`public/index.php` kontrollerer leserrollen før validering og lesing. `lib/statistikkside.php` bruker `lesDato()` for `fra_dato` og `til_dato` og godtar ett av de tre fylkene eller tomt valg for alle. Uten datoer velges mandag til søndag i inneværende uke i Europe/Oslo. Ugyldige verdier gir HTTP 422. Lesefeil gir 503 uten delresultater. Ved et gyldig søk uten treff vises en egen beskjed.

`template/lesermeny.php` lenker mellom de to sidene. Ved eksplisitt søk på én dato følger dato og fylke med. `template/statistikk.php` viser hele utvalget eller de valgte fylkessummene og tilhørende ukerader. `public/uketabell.css` viser hver rad med egne etiketter på smale skjermer.

### Beregning av meldt forbruk

`beregnStatistikk()` i `lib/statistikk.php` tar validerte meldinger fra `lesMeldinger()`, to datoer i formatet `Y-m-d` og et valgfritt sidenummer. Nettsiden sender alltid et sidenummer. Uten sidenummer returnerer funksjonen alle ukene til testene. Kjør `php tester/statistikk.php` for å prøve beregningene i minnet.

- Perioden deles ved starten av en melding, dagen etter en melding slutter og grensene for de synlige ukene. Mellom to slike grenser gjelder de samme meldingene. Kandidatens `filtrerDato()` og `grupperEtterFylke()` brukes på første dato i hver del. Antall dager i delen brukes ved opptelling og summering. Datoene representeres ved midnatt i UTC under tellingen for å unngå variasjoner i døgnlengde ved sommertid.
- Oppsummeringen og fylkessummene gjelder hele perioden. Ukene avgrenses til valgte datoer og vises tolv om gangen med ISO-ukeår og ukenummer. [T58](testlogg.md#statistikksiden) sammenligner opptellingen med den tidligere beregningen dag for dag.
- En innsending teller én gang i hver periode den berører. Hvert av de tre forbruksnivåene telles én gang per dato i hver gruppe. Samme dato kan derfor telles under flere nivåer. Bare en melding med «Som vanlig» gir utslag i `normalt`. Et samlet kWh-avvik på null eller en dag uten meldinger gir i seg selv ingen slike dager. Rader uten tall bidrar med meldt nivå.
- For samme leverandør, fylke og dag gjelder siste oppgitte kWh-par. En ordinær melding uten tall beholder tidligere tall. En rad med `korrigering=1` fjerner tidligere retninger og tall fra beregningen for akkurat denne kombinasjonen før den nye raden tas med. Historikken beholdes.
- Normalforbruk og forventet forbruk summeres for de samme bidragene. Avvik i prosent regnes av samlet normalforbruk og avrundes til to desimaler. Manglende tall gir `null` for forbruk og avvik. Normalforbruk på null gir `null` bare for prosent. Resultatet teller unike leverandører, leverandører med tall og dager med tall.

### Regneeksempel for Telemark 16. desember 2026

På utviklingsserveren ga [T67](testlogg.md#dag-5--utviklingsserveren) fem meldinger fra fire leverandører. To meldinger fra samme leverandør manglet kWh. De teller i meldingshistorikken, og leverandøren teller én gang i datagrunnlaget. De tre andre leverandørene oppga disse dagstallene i [demodataene](../cli/demodata.php).

| Leverandør | Normalt (kWh) | Forventet (kWh) | Avvik (kWh) |
|---|---:|---:|---:|
| Grenland Energi | 10 000 | 12 000 | +2 000 |
| Fjellstrøm | 6 000 | 6 600 | +600 |
| Midtmark Kraft | 4 000 | 3 400 | −600 |
| **Sum** | **20 000** | **22 000** | **+2 000** |

Avviket er (22 000 − 20 000) / 20 000 × 100 = **+10 %**. To leverandører melder økning og én melder nedgang blant dem som har tall. Datoen teller én gang under «Høyere» og én gang under «Lavere». Kartet viser én dag med økning.

## Dataflyt og lagring

Leverandøren fyller ut fire obligatoriske felt og kan oppgi to dagstall og merke en korrigering. Serveren henter leverandør-ID fra den innloggede kontoen, kontrollerer tilgang og validerer feltene. Hver innsending, også en korrigering, gir én ny rad i `storage/meldinger.csv`. Leseren kan finne meldingen på fylke og dato.

CSV passer her fordi prototypen har få meldinger med faste felt. Filen bruker UTF-8, komma og én overskriftsrad. En rad beskriver hele perioden for leverandørens egne kunder. En tom oversikt sier ingenting om det faktiske forbruket.

PHP-prosessen må kunne opprette filer i `storage/` og lese og skrive den eksisterende filen. `lib/lagring.php` låser først `meldinger.lock` og åpner så CSV-filen uten å tømme den. Den faste låsfilen samordner skrivere også når selve CSV-filen byttes. Deretter tas eksklusiv lås på CSV-filen. Alle rader valideres før skriving, så kostnaden per innsending vokser med filen. Dette passer prototypens små datamengder.

### Overgang fra fem til åtte felt

De fem opprinnelige feltene beskriver avsender, fylke, periode og forventet endring. Statistikken trenger også normalforbruk, forventet forbruk og et valg for korrigering. En eldre rad uten kWh gir fortsatt informasjon om retningen. Tomme felt betyr at forbruket er ukjent. Et oppgitt null er en tallverdi.

1. Lesing av en gammel fil gir tomme kWh-felt og `korrigering=0` i minnet. Ingen fil endres ved oppslag. Ulike radlengder, ukjent overskrift og ugyldige verdier stopper både lesing og lagring.
2. Ved første gyldige innsending mot en fil med fem kolonner skriver `oppgraderCsv()` ny overskrift, tidligere rader i opprinnelig rekkefølge og ny melding i en unik midlertidig fil i samme mappe. `fsync()` synkroniserer filen før byttet.
3. `link()` gir den gamle filen et eget navn, `meldinger-fem-felt-<id>.bak`. Deretter bytter `rename()` den nye filen inn på `meldinger.csv`. Originalen blir liggende som en separat sikkerhetskopi. Filene må ligge på samme lokale filsystem med støtte for harde lenker. Ved feil før byttet blir originalen stående og koden forsøker å rydde opp.
4. Nye og tomme filer får åtte kolonner direkte. Ved senere innsendinger bygges én ny rad med `fputcsv()`. Ved skrivefeil forsøker koden å gjenopprette tidligere fillengde før låsene frigis.

`lagreMelding()` venter på låsen uten egen tidsgrense. Så lenge kallet venter, får brukeren ingen feilmelding fra lagringskoden. Ved vanlig retur eller unntak lukker `finally` filen med `fclose()`, slik at låsen frigis. Se [testen med opptatt lås](testlogg.md#opptatt-fillås).

Etter vellykket skriving bruker serveren opp innsendingens engangskode og sender HTTP 303 til skjemasiden. Bekreftelsen vises én gang. Oppdatering av siden gjentar bare GET. Gamle skjemaer eller gjenbruk av koden gir HTTP 409. Lagringsfeil gir HTTP 503 og en generell feilmelding. Kontroller filrettigheter, ledig plass, overskrift og siste linje før ny innsending.

Kjør `php tester/lagring.php` for å gjenta testen av første og neste rad og avvisning ved feil filformat. Testen oppretter og rydder bort en egen midlertidig mappe. Den bruker ingen data fra portalen.

| Kolonne | Kilde og regel |
|---|---|
| `leverandor_id` | Fiktiv ID fra innlogget konto. Kan ikke velges i skjemaet. |
| `fylke` | Telemark, Vestfold eller Buskerud |
| `fra_dato` | Første gyldige kalenderdato i formatet ÅÅÅÅ-MM-DD |
| `til_dato` | Siste dato, tidligst samme dag som startdatoen |
| `endring` | `hoyere`, `normalt` eller `lavere`. Skjema og oversikt bruker etikettene fra `ENDRINGER`. |
| `normal_kwh` | Normalt antall kWh per dag eller tomt felt. |
| `forventet_kwh` | Forventet antall kWh per dag. Begge kWh-feltene fylles ut eller utelates sammen. |
| `korrigering` | `0` for ordinær melding og `1` for korrigering. |

## Lesing av meldinger

`lesMeldinger()` i `lib/lagring.php` kombinerer innsendte meldinger og eventuelle demomeldinger. Rekkefølgen i hver fil beholdes. Hver rad har de åtte kolonnenavnene som nøkler. Periodene beholder CSV-formatet.

Meldingsoversikten viser innrapporterte dagstall når de finnes. `sisteKorrigeringer()` finner siste korrigering per leverandør etter avgrensning til én dato og ett fylke. Tidligere meldinger fra samme leverandør får teksten «Erstattet for valgt dato». De vises fortsatt som historikk.

Før første innsending, ved tom fil eller ved bare korrekt overskrift er listen tom. Funksjonen åpner en eksisterende fil i lesemodus og tar delt lås uten venting. Den kontrollerer overskrift, avsluttende linjeskift, felter og at lesingen nådde hele filens lengde. Ved feil forkastes alle radene. Låsen frigis når filen lukkes.

Ruten kontrollerer rollen før lesing. Den håndterer både `RuntimeException` og `ErrorException` med HTTP 503 og en generell beskjed. Ved gjentatte feil kontrolleres lås, lesetilgang og filformat. Kjør `php tester/lagring.php` for å prøve lesing og skriving i en isolert mappe.

### Fiktive leverandører og demodata

`lib/leverandorer.php` gir hver demoleverandør en egen ID, navn, fylke, sted og et omtrentlig punkt i kartet. Innlogging er uavhengig av dette registeret. `cli/demodata.php` definerer fem meldinger i hver av periodene 7.–9., 14.–16. og 21.–23. desember 2026 og 4.–6. januar 2027. Fjellstrøm korrigerer 22. desember uten kWh. Til sammen blir det 21 meldinger.

Kjør `php cli/opprett-demomeldinger.php` fra prosjektroten på en ny testinstallasjon. Programmet kontrollerer radene og skriver en låst midlertidig fil i `storage/`. Etter synkronisering gjør en hard lenke den komplette filen tilgjengelig som `storage/demomeldinger.csv`. Kjøring på nytt godtar samme meldinger og stopper ved avvik. Programmet endrer verken `meldinger.csv` eller kontofil. PHP-prosessen må ha lesetilgang til demofilen. På portalserveren har brukeren `www-data` en egen lesetillatelse på den opprettede filen.

`lesMeldingsfil()` bruker de samme kontrollene for begge filene. Demomeldinger sjekkes i tillegg mot ID og fylke i registeret. En ugyldig fil gir lesefeil. Uten demofil brukes bare vanlige meldinger. Det er bare `meldinger.csv` som skrives ved innsending fra en leverandør. Kjør `php tester/demodata.php` for en isolert kontroll av opprettelse, filskille og statistikk.

## Søke etter meldinger

GET-skjemaet sender `dato` i formatet `dd/mm/åååå` og `fylke` til `oversikt`. Manglende dato gir dagens dato i `Europe/Oslo`. Manglende eller tomt fylke velger alle. Tom dato, ugyldig kalenderdato, ukjent fylke eller listeverdier gir HTTP 422 med feltfeil før lesing.

`validerSok()` bruker `lesDato()` til å konvertere søkedatoen til CSV-format. Kandidatens `filtrerDato()` beholder alle perioder som dekker dagen, inkludert begge grensedatoene. `grupperEtterFylke()` avgrenser deretter til valgt fylke og beholder filrekkefølgen innad i hver gruppe.

`template/oversikt.php` viser gruppene i alfabetisk rekkefølge fra `FYLKER`. Et gyldig søk uten treff viser dato, fylkesvalg og en tommelding med HTTP 200. Kjør `php tester/oversikt.php` for å kontrollere datofilter, norsk midnatt, feltkontroll og fylkesutvalg.

## Funksjonskommentarer

Skriv en kort kommentar på bokmål rett over hver funksjon i prosjektets PHP- og JavaScript-kode, også i testene. Forklar hva funksjonen gjør og hva resultatet blir. For anonyme funksjoner står kommentaren over linjen som registrerer eller bruker funksjonen.

## Kartside

Etter endringsbestillingen valgte kandidaten å samle geografisk analyse og statistikk på samme side. [Revidert plan](planer/2026-12-16-dag-04-statistikk-v2.md) beskriver tellereglene. Meldingsoversikten viser enkeltmeldinger og laster bare det lokale stilarket `meldingsliste.css` i tillegg til felles utforming. Eldre lenker til `kart` går gjennom samme rollekontroll og visning som `statistikk`. Parameteren `dato` brukes da som både start og slutt.

Et gyldig søk med vellykket lesing viser fire nøkkeltall, dekning, kart og diagram. Uketabellen vises ved treff. `template/diagram.php` lager fylkeslenker med `statistikkLenke()`, validerte datoer og første tabellside. Kartet bruker de samme lenkene og dagstallene. Et fylkesvalg oppdaterer hele utvalget på serveren. Fylkene i kartet beholder fargene for samme periode for å gjøre det mulig å sammenligne og bytte. Ved nytt søk regnes alle tall på nytt. Søylenes bredde bygger på den største synlige verdien. Alle starter på null, også ved normalforbruk lik null. Tomme verdier tegnes uten søyle.

`public/leserkart.js` leser [15 fylkesgrenser](../public/fylkesgrenser.geojson) og kontrollerer antall, unike navn, Polygon eller MultiPolygon, utstrekning og at de tre valgbare fylkene finnes. Kartet bruker Leaflet 1.9.4 med lokale vektorflater. Startutsnittet er rapporteringsområdet eller valgt fylke. «Hele Norge» endrer bare utsnittet. Tallene skjules under zoomnivå 5,5 og erstattes av leverandørpunkter etter fylkesvalg. Tomt fylke får strek, meldt forbruk uten økning får 0. Fargene følger avrundet prosent med skille ved −10 %, 0 % og +10 %. Se [kilde og lisens](kilder.md#fylkesgrenser).

`beregnStatistikk()` gjenbruker bidragene etter korrigering for hver delperiode i `kartpunkter`. Fylkets punkter inneholder bare registrerte demoleverandører med treff. Antall meldinger inkluderer erstattede meldinger. Forbruket i boblen og tekstlisten er summert for dager med kWh. Lenken til meldinger gjelder fylket på første treffdato i utvalget. Koordinatene for leverandører i `lib/leverandorer.php` er omtrentlige. Følgende punkter viser fylkestallene i Leaflets rekkefølge.

| Fylke | Nummer | Breddegrad | Lengdegrad |
|---|---|---:|---:|
| Buskerud | 33 | 60,25 | 9,15 |
| Telemark | 40 | 59,50 | 8,60 |
| Vestfold | 39 | 59,30 | 10,16 |

Bare valgt fylke har en gruppe med leverandørpunkter. PinSearch får titlene til alle punktene i gruppen. Med `focusOnMarker: false` kan `zoomToShowLayer` åpne en lukket gruppe før boblen vises. Tilpasningen til PinSearch 1.0.5 bruker `markerLabels` og `_onDocumentKeyup` for å begrense tastaturhåndteringen til søket. Kontroller dette ved oppgradering. Uten utvidelser vises enkeltpunkter. Uten kart brukes diagram, lenker, leverandørdetaljer og uketabell. Ved bredde under 61 rem legges diagrammet under kartet.

Unngå offentlige filer med samme grunnnavn som en rute. Apache med MultiViews kunne velge `kart.css` før Gimle behandlet forespørselen. Se [T42](testlogg.md#t42--kart-og-meldinger-på-samme-side) og [T62–T66](testlogg.md#kart-og-diagram-på-statistikksiden).

## Forventet fil etter første gyldige innsending

```csv
leverandor_id,fylke,fra_dato,til_dato,endring,normal_kwh,forventet_kwh,korrigering
leverandor01,Telemark,2026-12-14,2026-12-16,hoyere,,,0
```

Eksemplet viser en ordinær melding uten tall. Se [T52–T54](testlogg.md#lagring-av-kwh-og-korrigeringer) for overgang, samtidighet og innsending via skjema.
