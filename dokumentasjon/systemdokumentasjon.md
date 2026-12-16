# Powerportal – systemdokumentasjon

Prosjektet bruker PHP 8.4 og Gimle. PHP i kommandolinjen er kontrollert med versjon 8.4.27. Se arbeidsloggen for [dag 2](arbeidslogg/dag-02.md) og [dag 3](arbeidslogg/dag-03.md) for status.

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
| `oversikt` | GET og HEAD | Meldingsoversikt med kart for `fornybar01` og `statlig01` |
| `kart` | GET og HEAD | Eldre lenker gir samme visning og søkevalg som `oversikt` |
| `logg-ut` | POST | Avslutter økten og sender brukeren tilbake til innlogging |

Beskyttede sider sender utloggede brukere til innlogging og gir HTTP 403 ved feil rolle. Bare leverandøren får sende inn meldinger. Begge leserkontoene har samme søkemuligheter.

## Meldingsskjema og validering

Gimle viser `template/melding.php` etter rollekontrollen. Skjemaet har fire obligatoriske felt og et skjult CSRF-token. Kontoen vises som tekst. Fylke, periode og endring er tomme ved første visning, slik at leverandøren velger verdiene selv.

Begge datofeltene bruker `dd/mm/åååå` uavhengig av nettleserens språk. Med JavaScript setter `public/dato.js` inn skråstreker ved inntasting av sifre og viser en kalenderknapp i nettlesere som støtter det. Uten JavaScript kan brukeren skrive datoen med skråstreker selv.

Ved **Send inn melding** sjekker serveren rolle og CSRF-token før `lib/melding.php` kontrollerer feltene. Skjemaet bruker `novalidate` slik at serveren kan vise alle feil på norsk samlet. PHP kontrollerer datoformat, kalenderdatoer og rekkefølge. Ugyldige felt gir HTTP 422. Ved gyldige felt bygger PHP en rad med datoene i formatet `Y-m-d`.

Kjør `php tester/melding.php` fra prosjektroten for å gjenta feltkontrollene uten nettleser eller skriving til fil. Rolle og CSRF må testes separat via HTTPS.

### Toårsgrense for meldinger

Serveren beregner tidligste og seneste dato på nytt ved visning og kontroll av skjemaet. Begge datoene må ligge innenfor to kalenderår før og etter dagens dato i `Europe/Oslo`. Begge grenser er inkludert. Regelen gjelder hvert felt. En periode kan derfor strekke seg fra den tidligste til den seneste datoen.

`datogrenser()` i `lib/melding.php` leverer de samme datoene til serverkontrollen, hjelpeteksten og kalendernes `min` og `max`. Først sjekkes datoformat og kalenderdato, deretter intervallet og til slutt rekkefølgen. En feil ved en grense vises ved det aktuelle feltet uten en ekstra feil om rekkefølgen. CSV-formatet er uendret.

### Utprøving av daglig forbruk og korrigering

`validerForbruk()` i `lib/melding.php` godtar to tomme felt eller to ikke-negative kWh-tall. Begge tall må stemme med valgt retning. Like tall passer ingen av retningene. Hvert tall kan ha opptil ti heltallssifre og tre desimaler med komma eller punktum. `lesWattimer()` gjør om til hele Wh før sammenligning og summering. Korrigering er av som standard.

`public/meldingsskjema.js` oppdaterer knappeteksten. Serveren i `public/index.php` kontrollerer også utvidede meldinger uten JavaScript. Ved gyldig kWh-par eller avkrysset korrigering vises en bekreftelse med HTTP 200. Feltene beholdes og lagringsfunksjonen kalles ikke. Bare ordinære meldinger med tomme kWh-felt går til dagens femkolonners CSV.

## Beregning av meldt forbruk

`beregnStatistikk()` i `lib/statistikk.php` tar validerte meldinger i registreringsrekkefølge og to datoer i formatet `Y-m-d`. Kjør `php tester/statistikk.php` for å prøve beregningen i minnet. Ingen leserrute bruker den ennå.

- Hver kalenderdag i valgt periode, fra og med start til og med slutt i norsk tid, behandles med eksisterende `filtrerDato()` og `grupperEtterFylke()`. Resultatet inneholder hele perioden, fylkessummer og fylker per ISO-uke. Første og siste uke avgrenses til den valgte perioden.
- En innsending teller én gang i hver periode den berører. Fem meldinger samme dag kan gi én dag med økning. En dato kan telle i begge retninger. Tomme fylker har null meldinger. Eldre rader uten forbrukstall bidrar med retning.
- For samme leverandør, fylke og dag gjelder siste oppgitte kWh-par. En ordinær melding uten tall beholder tidligere tall. En rad med `korrigering=1` fjerner tidligere retninger og tall fra beregningen for akkurat denne kombinasjonen før den nye raden tas med. Historikken beholdes.
- Normalforbruk og forventet forbruk summeres for de samme bidragene. Avvik i prosent regnes av samlet normalforbruk og avrundes til to desimaler. Manglende tall gir `null` for forbruk og avvik. Normalforbruk på null gir `null` bare for prosent. Resultatet teller unike leverandører, leverandører med tall og dager med tall.

## Dataflyt og lagring

Leverandøren fyller ut fire felt. Serveren henter leverandør-ID fra den innloggede kontoen, kontrollerer tilgang og validerer feltene. Først da kan serveren legge til én rad i `storage/meldinger.csv`. Leseren kan finne meldingen på fylke og dato.

CSV passer her fordi prototypen har få meldinger med faste felt. Filen bruker UTF-8, komma og én overskriftsrad. En rad beskriver hele perioden for leverandørens egne kunder. En tom oversikt sier ingenting om det faktiske forbruket.

PHP-prosessen må kunne opprette filer i `storage/` og lese og skrive den eksisterende filen. `lib/lagring.php` åpner uten å tømme filen, tar en eksklusiv lås med `flock()` og skriver overskrift bare når filen er tom. En eksisterende fil må ha riktig overskrift og avsluttende linjeskift. Radene bygges med `fputcsv()`. Ved skrivefeil forsøker koden å gjenopprette tidligere fillengde før låsen frigis.

`lagreMelding()` venter på låsen uten egen tidsgrense. Så lenge kallet venter, får brukeren ingen feilmelding fra lagringskoden. Ved vanlig retur eller unntak lukker `finally` filen med `fclose()`, slik at låsen frigis. Se [testen med opptatt lås](testlogg.md#opptatt-fillås).

Etter vellykket skriving bruker serveren opp innsendingens engangskode og sender HTTP 303 til skjemasiden. Bekreftelsen vises én gang. Oppdatering av siden gjentar bare GET. Gamle skjemaer eller gjenbruk av koden gir HTTP 409. Lagringsfeil gir HTTP 503 og en generell feilmelding. Kontroller filrettigheter, ledig plass, overskrift og siste linje før ny innsending.

Kjør `php tester/lagring.php` for å gjenta testen av første og neste rad og avvisning ved feil filformat. Testen oppretter og rydder bort en egen midlertidig mappe. Den bruker ingen data fra portalen.

| Kolonne | Kilde og regel |
|---|---|
| `leverandor_id` | Fiktiv ID fra innlogget konto. Kan ikke velges i skjemaet. |
| `fylke` | Telemark, Vestfold eller Buskerud |
| `fra_dato` | Første gyldige kalenderdato i formatet ÅÅÅÅ-MM-DD |
| `til_dato` | Siste dato, tidligst samme dag som startdatoen |
| `endring` | `hoyere` eller `lavere`, sammenlignet med vanlig forbruk |

## Lesing av meldinger

`lesMeldinger()` i `lib/lagring.php` bruker fylkene og endringene fra `lib/melding.php`. Funksjonen returnerer én liste i filrekkefølge. Hver rad har de fem kolonnenavnene som nøkler. Periodene beholder CSV-formatet. Toårsgrensen gjelder kun for nye innsendinger.

Før første innsending, ved tom fil eller ved bare korrekt overskrift er listen tom. Funksjonen åpner en eksisterende fil i lesemodus og tar delt lås uten venting. Den kontrollerer overskrift, avsluttende linjeskift, felter og at lesingen nådde hele filens lengde. Ved feil forkastes alle radene. Låsen frigis når filen lukkes.

Ruten kontrollerer rollen før lesing. Den håndterer både `RuntimeException` og `ErrorException` med HTTP 503 og en generell beskjed. Ved gjentatte feil kontrolleres lås, lesetilgang og filformat. Kjør `php tester/lagring.php` for å prøve lesing og skriving i en isolert mappe.

## Søke etter meldinger

GET-skjemaet sender `dato` i formatet `dd/mm/åååå` og `fylke` til `oversikt`. Manglende dato gir dagens dato i `Europe/Oslo`. Manglende eller tomt fylke velger alle. Tom dato, ugyldig kalenderdato, ukjent fylke eller listeverdier gir HTTP 422 med feltfeil før lesing.

`validerSok()` bruker `lesDato()` til å konvertere søkedatoen til CSV-format. Kandidatens `filtrerDato()` beholder alle perioder som dekker dagen, inkludert begge grensedatoene. `grupperEtterFylke()` avgrenser deretter til valgt fylke og beholder filrekkefølgen innad i hver gruppe.

`template/oversikt.php` viser gruppene i alfabetisk rekkefølge fra `FYLKER`. Et gyldig søk uten treff viser dato, fylkesvalg og en tommelding med HTTP 200. Kjør `php tester/oversikt.php` for å kontrollere datofilter, norsk midnatt, feltkontroll og fylkesutvalg.

## Funksjonskommentarer

Skriv en kort kommentar på bokmål rett over hver funksjon i prosjektets PHP- og JavaScript-kode, også i testene. Forklar hva funksjonen gjør og hva resultatet blir. For anonyme funksjoner står kommentaren over linjen som registrerer eller bruker funksjonen.

## Kartside

Kandidaten endret [plan 3](planer/2026-12-16-dag-04-fylkeskart-v3.md) etter del 2. Begge leserrutene bruker nå samme søk og mal. Ved vellykket lesing inkluderer `template/oversikt.php` kartet fra `template/kart.php`, også når søkeresultatet er tomt. Ved feltfeil eller lesefeil vises feilmeldingen uten kart.

`public/leserkart.css` plasserer kartet til høyre med 42 % av bredden når innholdet har minst 48 rem tilgjengelig. Ellers følger kartet etter meldingene. `public/leserkart.js` viser bakgrunnskartet med Leaflet 1.9.4 og OpenStreetMap. Startutsnittet dekker de tre fylkene med yttergrenser avrundet utover fra Fylker-S.

I del 3 henter `visFylker()` [lokale fylkesgrenser](../public/fylkesgrenser.geojson) fra samme mappe som skriptet. Den kontrollerer at alle tre fylkesnavnene forekommer én gang hver og at hvert fylke har en MultiPolygon med gyldig utstrekning. Leaflet tegner fylkene som ett kartlag uten klikk. Navnene skjules under zoomnivå 6. Laget er uavhengig av valgt fylke, dato og antall treff.

Ved feil vises en egen beskjed uten å avbryte bakgrunnskartet eller tekstlisten. Ved oppdatering av grensene må [kilde, utvalg og sjekksummer](kilder.md#fylkesgrenser) kontrolleres på nytt. Se [T43](testlogg.md#t43--fylkesgrenser).

Unngå offentlige filer med samme grunnnavn som en rute. Apache med MultiViews kunne velge `kart.css` ved oppslag på `kart` før Gimle behandlet forespørselen. Kontroller rutene på portalserveren i tillegg til den isolerte testkopien. Se [T42](testlogg.md#t42--kart-og-meldinger-på-samme-side).

### Videre arbeid med fylker og meldinger

I senere deler skal kartet bruke det samme grupperte resultatet som tekstlisten. Fylkesgrensene skal kunne velges også ved null treff. Hver melding i utvalget skal få én markør.

CSV inneholder bare fylke som sted. Codex har kontrollert følgende visningspunkter mot [fylkesgrensene](kilder.md#fylkesgrenser). Leaflet bruker breddegrad først for markører. GeoJSON lagrer lengdegrad først.

| Fylke | Nummer | Breddegrad | Lengdegrad |
|---|---|---:|---:|
| Buskerud | 33 | 60,25 | 9,15 |
| Telemark | 40 | 59,50 | 8,60 |
| Vestfold | 39 | 59,30 | 10,16 |

Bruk en egen markørgruppe per fylke slik at zoom aldri slår sammen ulike fylker. [PinSearch](https://unpkg.com/leaflet.pinsearch@1.0.5/src/Leaflet.PinSearch.js) henter titlene når kontrollen legges til. Den vanlige fokuseringen leter etter en markør på kartet. En markør kan være skjult i en gruppe. Knytt derfor hver unike søketittel til markøren, bruk `focusOnMarker: false` og la [gruppens zoomToShowLayer](https://github.com/Leaflet/Leaflet.markercluster/blob/v1.5.3/src/MarkerClusterGroup.js) åpne markøren før boblen vises. Kontroller i T37 at hele utvalget er søkbart uansett kartutsnitt.

## Forventet fil etter første gyldige innsending

```csv
leverandor_id,fylke,fra_dato,til_dato,endring
leverandor01,Telemark,2026-12-14,2026-12-16,hoyere
```

Eksemplet brukes som fasit i [T01](testlogg.md). La skjemaet opprette raden. Hvis det finnes tidligere meldinger, skal de stå urørt og overskriften bare forekomme én gang.
