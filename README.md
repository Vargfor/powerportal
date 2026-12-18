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

# ----------------------------------------------------------------------

# Brukerveiledning for Powerportal

## Logg inn og ut

Åpne Powerportal, skriv inn brukernavn og passord og velg **Logg inn**. Du kan bruke Tab til å flytte mellom feltene og Enter til å sende inn skjemaet.

| Brukernavn | Side etter innlogging |
|---|---|
| `leverandor01` | Meld inn forventet strømforbruk |
| `fornybar01` eller `statlig01` | Meldingsoversikt |

Ved feil passord kan du rette brukernavnet eller skrive passordet på nytt. Hvis du får «Ingen tilgang», velg **Til startsiden** for å gå tilbake til siden din. Bruk **Logg ut** før du bytter konto.

## Send inn en melding som strømleverandør

Du kan velge både tidligere og framtidige datoer. Skriv årstallet med fire sifre. Kontroller årstallene før du sender inn.

1. Logg inn med testkontoen `leverandor01`.
2. Velg **Telemark**. Skriv **14/12/2026** i «Fra og med» og **16/12/2026** i «Til og med». Begge dagene er med i perioden. Du kan også taste åtte sifre, for eksempel `14122026`, så setter skjemaet inn skråstrekene. Hvis knappen **Kalender** vises, kan du velge dato der.
3. Velg **Høyere enn vanlig** i dette eksempelet. Du kan også velge **Som vanlig** når kundene ventes å bruke like mye strøm som normalt, eller **Lavere enn vanlig** ved nedgang.
4. Bruk Tab for å gå mellom feltene og piltastene for å skifte mellom de tre valgene. Kontroller at du ser hvilket felt som har fokus.
5. La begge kWh-feltene stå tomme eller fyll ut begge som beskrevet nedenfor. La korrigering være av ved en ny melding. Velg **Send inn melding**. Hvis en dato er feil, les beskjeden ved feltet og rett datoen. Sluttdatoen kan være samme dag som startdatoen eller senere. Send inn på nytt etter retting.
6. Se etter **Meldingen er lagret.** Skjemaet tømmes slik at du kan sende inn en ny melding. Logg ut når du er ferdig.

Ved lagringsfeil beholdes feltene. Prøv igjen senere. Hvis du får beskjed om at skjemaet er utdatert eller brukt, sjekk om du allerede har sendt meldingen fra en annen fane før du prøver på nytt.

## Meld inn forbrukstall og korriger en melding

**Send inn melding** lagrer også kWh og korrigeringer. Last inn siden på nytt hvis du fortsatt ser «Kontroller uten å lagre».

1. Velg Telemark, 14.–16. desember 2026 og **Høyere enn vanlig**. Skriv `10000` i normalforbruk og `12000` i forventet forbruk. Tallene gjelder hver dag i perioden. Du kan bruke komma eller punktum og inntil tre desimaler. Ved **Som vanlig** må tallene være like.
2. Velg **Send inn melding**. Se etter **Meldingen er lagret.**
3. Hvis anslaget for 15. desember må endres, velger du Telemark på nytt og setter begge datoene til 15. desember. Velg for eksempel **Lavere enn vanlig** og kryss av for **Dette er en korrigering av tidligere melding**.
4. Oppgi begge de nye tallene eller la begge stå tomme. Ved korrigering uten tall faller også tidligere kWh bort for den dagen. Se over opplysningene og velg **Send inn melding**.

En korrigering erstatter bare dine egne tidligere opplysninger i samme fylke på de valgte dagene. I eksemplet beholder 14. og 16. desember de opprinnelige tallene. En vanlig melding uten tall fjerner ingen tidligere tall.

## Finn meldinger som leser

«Som vanlig» betyr at en leverandør har meldt normalt forbruk. Har leverandøren oppgitt tall, ser du normalforbruk og forventet forbruk i kWh per dag. Ved en korrigering vises også historikken. Se etter «Erstattet for valgt dato» på tidligere meldinger og «Korrigering» på rettelsen.

1. Logg inn med `fornybar01` eller `statlig01`. Oversikten viser dagens dato i Norge og alle fylker.
2. Skriv **15/12/2026** i feltet **Dato**. Du kan også bruke **Kalender** når knappen vises. Uten JavaScript skriver du skråstrekene selv. Du kan søke på både tidligere og framtidige datoer.
3. Velg **Telemark** i **Fylke**, og trykk **Vis meldinger**. Med tastatur bruker du Tab mellom feltene, piltaster i listen og Enter på knappen.
4. Se etter meldingen fra `leverandor01` for 14.–16. desember med høyere forbruk enn vanlig. Både første og siste dag er med. Hver melding vises separat under fylkesnavnet.
5. Endre dato til **17/12/2026** og søk på nytt. Meldingen for 14.–16. desember er ute av perioden. Andre meldinger kan fortsatt gjelde. Velg **Alle fylker** og søk igjen for å finne Vestfold.

«Ingen meldinger for valgt dato» betyr at det mangler meldinger for utvalget. Forbruket kan likevel avvike fra det vanlige. Hvis datoen er ugyldig, rett feltet og søk igjen. Hvis meldingene ikke kan leses, prøv igjen senere. Logg ut før du bytter konto.

### Finn demomeldingene

Demomeldinger vises med navn, sted og «(demodata)». De fem leverandørene har ingen egen innlogging. Du kan se dem med begge leserkontoene.

| Dato | Fylke | Hva du kan se |
|---|---|---|
| 16/12/2026 | Telemark | Grenland Energi i Skien og Fjellstrøm på Rjukan forventer høyere forbruk. Midtmark Kraft i Bø forventer lavere. De tre har til sammen 20 000 kWh normalt og 22 000 kWh forventet den dagen. |
| 16/12/2026 | Buskerud | Dalstrøm i Drammen og Bergdal Energi i Kongsberg har til sammen 23 000 kWh normalt og 24 450 kWh forventet. |
| 22/12/2026 | Telemark | Fjellstrøm har korrigert meldingen for denne dagen. Sammenlign med 21. og 23. desember. |
| 04/01/2027 | Alle fylker | Tre av de fem demoleverandørene har oppgitt kWh. De to andre har bare oppgitt forventet nivå. |

Tallene i tabellen gjelder bare demomeldingene. Oversikten viser også meldinger som er sendt inn via skjemaet.

## Se statistikk for meldt strømforbruk

1. Logg inn med en leserkonto og velg **Statistikk** i menyen. Første visning gjelder inneværende uke. Har du søkt på en bestemt dato i meldingsoversikten, følger datoen og fylket med.
2. Skriv **16/12/2026** i begge datofeltene, velg **Telemark** og trykk **Vis statistikk**. Du kan også velge en lengre periode i fortid eller framtid. Både første og siste dato er med.
3. Les av normalforbruk, forventet forbruk og avvik. Under **Datagrunnlag og rapporteringsdekning** ser du hvor mange leverandører og dager tallene dekker.
4. Velg **Vis meldingene for valgt dato** for å se grunnlaget. Lenken vises når perioden er én dag. Velg **Statistikk** i menyen for å komme tilbake til samme dato og fylke.
5. Prøv **14/12/2026** til **20/12/2026** i Telemark. I testgrunnlaget på serveren er det meldt høyere forbruk på sju dager, men bare tre dager har kWh-tall. En melding uten tall gjelder også etter 16. desember.
6. Velg **Alle fylker** for å sammenligne ukene i Buskerud, Telemark og Vestfold. Hvis du velger mer enn tolv uker, kan du bla under tabellen. Oppsummeringen gjelder alltid hele perioden.

Hver dato telles én gang per meldt nivå. To meldinger om økning samme dato gir én dag med økning. Hvis en annen leverandør melder nedgang samme dato, telles dagen også under «Lavere». En strek betyr at forbrukstall mangler. Når samlet normalforbruk er null, står det «Kan ikke beregnes» i prosentfeltet.

### Sammenlign meldingene med statistikken

1. Åpne **Meldingsoversikt**, søk på **16/12/2026** og **Telemark** og velg **Vis meldinger**. Med demogrunnlaget på utviklingsserveren får du fem meldinger fra fire leverandører. To meldinger er fra samme leverandør og mangler kWh.
2. Velg **Statistikk**. Kontroller at begge datofeltene viser 16/12/2026 og at fylket fortsatt er Telemark. Under **Datagrunnlag og rapporteringsdekning** ser du at tre av fire leverandører oppga kWh.
3. Sammenlign forventet forbruk med normalforbruket. Forskjellen er 22 000 − 20 000 = 2 000 kWh. Det er 10 % av 20 000 kWh. Prosenten gjelder de tre leverandørene som oppga tall.

For å prøve et tomt søk, velg **Alle fylker**, skriv **01/02/2027** og **07/02/2027** og velg **Vis statistikk**. Med samme testgrunnlag får du «Ingen meldinger for valgt periode og fylke». Da vet vi ingenting om forventet forbruk i perioden.

## Åpne kartet

På **Statistikk** finner du kartet ved siden av diagrammet. På smale skjermer står diagrammet under kartet. Begge gjelder perioden du sist hentet med **Vis statistikk**.

1. Velg **Alle fylker** og hent perioden 14.–20. desember 2026. Tallene i sirklene viser antall dager med meldt økning. I Vestfold betyr 0 at det finnes meldinger, men ingen dager med økning. En strek betyr ingen meldinger.
2. Klikk på Telemark eller tallet i fylket. Med tastatur kan du bruke Tab og Enter på tallet eller fylkesnavnet i diagrammet. Kartet zoomer inn. Perioden beholdes mens sammendrag, diagram og uketabell avgrenses til Telemark.
3. Velg et punkt eller søk etter **Grenland** og trykk Enter. Du får antall meldinger, forbruk og avvik for den fiktive leverandøren. En gruppe merket «stk.» samler flere punkter. Lenken i detaljene åpner alle fylkets meldinger den første dagen leverandøren har en melding i perioden.
4. Velg **Hele Norge** for å se alle 15 fylker. Knappen endrer bare utsnittet. Bruk **Vis alle fylker** i diagrammet for å fjerne fylkesfilteret. Buskerud, Telemark og Vestfold er de tre fylkene med rapportering.

Blått betyr lavere forventet forbruk, grønt 0 % avvik og oransje høyere. Den mørkere nyansen betyr minst 10 % avvik i den retningen. Hvitt med stiplet grense betyr at prosenten mangler. Les årsaken og de nøyaktige tallene i diagrammet. Grått skiller områder uten meldinger fra områdene utenfor rapporteringen.

Søylene starter på null og bruker samme skala i hele diagrammet. Manglende kWh vises uten søyler. Du kan bruke skjemaet, diagrammet, leverandørlisten og uketabellen selv om kartet ikke lastes. Bare de fem demoleverandørene har kartpunkter. Andre meldinger inngår fortsatt i statistikken.



# ----------------------------------------------------------------------




# Sikkerhetsvurdering for prototypen

Prototypen bruker fiktive kontoer og meldinger. Hver melding trenger én leverandør-ID, fylke, to datoer og en forventet endring. Navn på privatkunder, målernummer, adresser og målte forbruksverdier er unødvendige.

## Innlogging i prototypen

Serveren kontrollerer passord med `password_verify()`. Ukjent konto og feil passord gir samme beskjed. Økt-ID og CSRF-token fornyes ved innlogging. Serveren krever riktig token ved innlogging og utlogging. Utlogging fjerner både økten på serveren og informasjonskapselen i nettleseren. Se [gjennomførte kontroller](testlogg.md).

På utviklingsmaskinen har den midlertidige passordfilen bare lesing og skriving for eieren (0600). Flytt testpassordene til en passordbehandler og fjern den midlertidige kopien før deling. Ta verken passordfil eller kontofil med i leveransen. Opprett heller nye kontoer etter [oppsettsveiledningen](systemdokumentasjon.md).

Tilgang til kontofilen avhenger også av hvem som er medlem av filens gruppe. Før større bruk må teamet vurdere egen gruppe for PHP, begrensning av gjentatte innloggingsforsøk og tidsgrense for inaktive økter.

## Risiko og kontroller for meldinger

Ved kontroll av meldinger henter serveren avsender fra økten og leser fire obligatoriske felt, to valgfrie kWh-felt og et valg for korrigering. Feltverdier må være tekst. Fylke og endring må finnes i de samme listene som brukes i skjemaet. Datoer må finnes i kalenderen. Datoer og kWh kodes med `htmlspecialchars()` når de vises igjen. Kontrollen kan fange feil format og omvendte perioder, men kan ikke avgjøre om en leverandørs anslag er riktig.

| Risiko og konsekvens | Tiltak | Kontroll |
|---|---|---|
| Ufullstendige eller selvmotsigende tall gir feil summer | Kontroller begge tall sammen på serveren. Krev ikke-negative verdier, maksimalt ti heltallssifre og tre desimaler og samsvar med valgt nivå. Ved «Som vanlig» må oppgitte tall være like etter omregning til Wh. | T45, T46, T50, T51 |
| En rettelse endrer en annen leverandørs tall eller feil dato | Behold avsender fra økten. Beregn rettelser bare ved uttrykkelig valg for samme avsender, fylke og dato. | T45, T52, T54 |
| Et åpent skjema fra utprøvingen blir sendt etter overgangen | Bruk ny engangskode for lagring av utvidede meldinger. Kontroller rolle og CSRF før skriving. | T54 |
| Historikk går tapt ved filbytte | Valider alle rader, lås skriving før åpning, synkroniser den nye filen og bevar den gamle under eget navn før byttet. | T52, T53 |
| Demodata forveksles med innsendte anslag eller gir utilsiktet tilgang | Hold demomeldinger i egen CSV utenfor webroten. Kontroller ID og fylke, merk hver demoleverandør og behold separat kontofil. | T55–T57 |
| En leser sender inn en falsk melding | Kontroller leverandørrollen på serveren og hent avsender fra økten. | T03, T04, T72 |
| Uvedkommende får se rapporter | Krev leserrolle ved hvert oppslag, også direkte GET og HEAD. Hold CSV-filen utenfor webroten. | T09, T26, T27, T72 |
| Ugyldige søkeverdier gir misvisende resultater eller tolkes som HTML | Kontroller dato, fylke og datatype før lesing. Kod fritekst, også leverandør-ID, ved visning. | T24, T29 |
| Et feiltastet årstall kan være en gyldig dato og likevel gi en misvisende oversikt | Kontroller firesifret årstall, kalenderdatoer og rekkefølge på serveren. Alle gyldige årstall i formatet tillates. Be leverandøren se over årstallene før innsending. | T48, T49 |
| Et annet nettsted utløser en handling i en aktiv økt | Kontroller CSRF-token på serveren. | T11 |
| Neste bruker på samme maskin får tilgang | Avslutt økten og kontroller tilgang på nytt. | T12 |
| Samtidige innsendinger eller sideoppdatering skader datagrunnlaget | Lås filen mens den skrives og omdiriger etter lagring. | T08 og separat kontroll med samtidige innsendinger |

**Kontroll 17. desember 2026.** På [utviklingsserveren](testlogg.md#dag-5--utviklingsserveren) fikk begge leserne samme tall. Avslagene ble prøvd i [testkopien](testlogg.md#dag-5--testkopien). Der fikk begge lesere HTTP 403 ved både åpning og innsending på leverandørsiden. Leverandøren fikk 403 på de tre leserrutene og ved innsending uten CSRF-token. Feil dato med riktig rolle og gyldig skjemaøkt ga 422. Bare den gyldige meldingen ble lagret.

Se [testloggen](testlogg.md) for faktisk resultat. At Git ignorerer en fil, sier ikke om webserveren kan levere filen.

Engangskoden til skjemaet hindrer ny lagring ved dobbeltklikk eller gjentatt POST i samme økt. En ny, bevisst innsending med de samme verdiene er fortsatt mulig. Fillås beskytter mot samtidige skrivere som respekterer låsen. Ved strømbrudd under skriving kan filen fortsatt bli skadet.

**Lesing av meldinger.** En delt lås uten venting gir raskt avslag mens skriving pågår. Dette kan kreve et nytt søk. Lesefunksjonen avviser hele filen ved ugyldige rader for å unngå misvisende rapporter. Før første innsending må mappen kunne listes for å bekrefte at filen mangler. En slettet fil kan ikke skilles fra en fil som aldri er opprettet. Se [T28 og T32](testlogg.md#dag-3--meldingsoversikt).

**Tilgjengelighet ved langvarig fillås.** Dersom en prosess beholder låsen, kan nye innsendinger bli stående i kø og binde opp PHP-prosesser. En [brukerkommentar om minnemangel i Apache](kilder.md#fillås-og-minnemangel) beskriver én mulig årsak. Det er uavklart om den gjelder her. Et mulig tiltak er å bruke `LOCK_EX | LOCK_NB`, prøve igjen kortvarig bare når låsen er opptatt og returnere lagringsfeil uten å skrive når fristen utløper. Dette er ikke implementert.

CSV-filen, sikkerhetskopien, låsfilen og midlertidige filer ligger i `storage/` utenfor `public/` og utelates fra Git. Ved opprettelse bruker PHP en filmaske som normalt gir eieren lese- og skrivetilgang og gruppen lesetilgang (0640). Begrens gruppen til dem som trenger tilgang. CSRF-token og engangskode lagres ikke i CSV. Sikkerhetskopien beholder originalens tilgangsrettigheter. Den beskytter ved formatbytte. Ved diskhavari kan begge filer gå tapt.

**Søk.** Søk endrer ingen meldinger. Dato og fylke inngår i nettadressen og kan bli stående i nettleserhistorikken. Opplysninger om konto og økt sendes ikke som søkefelt. Leverandør-ID vises bare i resultatene etter rollekontroll. Portalen sender `Cache-Control: no-store`.

**Demodata.** Opprettingsprogrammet er bare tilgjengelig fra kommandolinjen. Det skriver aldri over eksisterende filer. Demofilen ligger i `storage/`, er utelatt fra Git og har lesetilgang for webserveren. Testinstallasjonen kombinerer begge datakilder. Bruk en installasjon uten demofil ved analyse av bare innsendte meldinger. De oppgitte posisjonene er fiktive og skal ikke tolkes som kontoradresser.

## Statistikk

- Leserruten krever innlogging og riktig rolle for både GET og HEAD. Søk endrer ingen data. Lenker med datoer, fylke og sidenummer bygges med URL-koding og HTML-koding. Ugyldige felt avvises på serveren.
- Lange perioder kan ellers kreve millioner av dagsberegninger. Nettsiden viser maksimalt tolv uker på hver side og behandler dager med uendret meldingsgrunnlag samlet. Kostnaden øker fortsatt med antall meldinger og ulike start- og sluttdatoer. Stor trafikk og store CSV-filer er ikke belastningstestet.
- En skadet fil gir 503 uten delsummer. Antall demomeldinger, dekning og manglende kWh vises for å redusere risikoen for at anslag tolkes som målinger eller som hele fylkets forbruk. Se [T58–T61](testlogg.md#statistikksiden).

## Kartside

`statistikk` og den eldre adressen `kart` krever leserrolle og validerer periode og fylke på serveren. Ugyldig søk eller lesefeil gir ingen kartdata. Bare disse sidene bruker eksterne kartbiblioteker. [T62–T66](testlogg.md#kart-og-diagram-på-statistikksiden) dekker rolle, nettverk og bortfall.

- UNPKG mottar IP-adressen ved henting. `Referrer-Policy: no-referrer` hindrer at søkeadressen sendes i henvisningen. Lokale vektorflater erstatter bakgrunnsfliser. Kartutsnitt og leverandørsøk behandles i nettleseren.
- Eksterne skript kan lese innhold på statistikksiden. [Versjoner og sjekksummer](kilder.md#programvare) er låst med SRI og anonym CORS. Kontroller kode og lisens ved oppgradering. Hvis ressursene faller bort, finnes fylkeslenker og tall i HTML.
- Offentlig GeoJSON inneholder bare geografi og kildeinformasjon. Den beskyttede HTML-siden inneholder fylkessummer for de tre valgbare fylkene og eventuelle kartdetaljer for valgte demoleverandører. Ingen ordinære kontoer får kartpunkt. Kartet bruker tekstnoder og kopier av serverens HTML-kodede detaljer. En lenke til meldinger krever ny tilgangskontroll.

## Før bruk av reelle data

Avklar hvem som tildeler og fjerner tilgang, hvor lenge rapporter lagres, hvordan feil rettes og hvordan data gjenopprettes ved tap. Undersøk om en rapport kan avsløre forhold hos enkeltkunder i små områder. Vurder behovet for database ved flere samtidige brukere.
