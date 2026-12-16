# Arbeidslogg for onsdag 16. desember 2026

[Opprinnelig plan](../planer/2026-12-16-dag-04-fylkeskart.md) · [Versjon 2](../planer/2026-12-16-dag-04-fylkeskart-v2.md) · [Gjeldende plan, versjon 3](../planer/2026-12-16-dag-04-fylkeskart-v3.md) · [Testlogg](../testlogg.md#dag-4--kartgrunnlag)

## Del 1 – Kartdata, biblioteker og lisenser

**Mål og kandidatens valg.** Kartet utgjør minst halvparten av leveransen. Begge leserne skal finne de samme meldingene på en egen kartside og i tekstoversikten. Dato og fylke skal følge med ved sidebytte. Kandidaten valgte Leaflet, PinSearch, én søkbar markør per melding gruppert etter fylke og et bakgrunnskart med veier, steder og fylkesgrenser. Kandidaten foreslo data fra robhop.

**Endring i planen.** Første forslag lot kartet betjene skjemaet. Versjon 2 foreslo sidefelt og én markør per fylke. Kandidatens avklaringer i versjon 3 gjør kartet til en egen side. Derfor prioriteres kartgrunnlag og visning før tilkobling av Telemark. Testene må også dekke sidebytte og individuelle treff i grupper. Ingen separat endringsbestilling er mottatt i denne økten.

**Codex.** Lagret de tre planene over og opprettet denne loggen. Dokumenterte utvalg, versjoner, lisenser og kreditering i [kilder](../kilder.md#kartgrunnlag-og-lisenser-16-desember-2026), visningspunkter i [systemdokumentasjonen](../systemdokumentasjon.md#kartside) og planlagte kontroller i [sikkerhetsvurderingen](../sikkerhetsvurdering.md#kartside) og testloggen. [Brukerveiledningen](../brukerveiledning.md#åpne-kartet) beskrev hva et punkt betyr. Codex foreslår OpenStreetMap, Leaflet.markercluster 1.5.3 og tre fylker fra Fylker-S.geojson.

**Problemer og tiltak.** Sandkassen startet ikke. Kontroller ble kjørt med godkjent tilgang utenfor den. PinSearch finner ikke nødvendigvis en skjult markør ved vanlig fokusering. Systemdokumentasjonen beskriver hvordan gruppen kan åpne riktig melding. T37 skal prøve dette i nettleseren.

**Forventet.** Tre separate fylker, ett visningspunkt innenfor hvert fylke og tilgjengelige bibliotekfiler med dokumenterte lisenser.

**Faktisk.** T33–T35 besto. Ingen kartkode, PHP, CSV eller filer i Gimle ble endret. Ingen kartfliser ble lastet ned.

**Gjenstår.** Kandidatens gjennomgang av del 1. Neste del er en beskyttet kartside med Leaflet og bakgrunnskart. T36–T39 og kandidatens egen karttest er ikke kjørt.

**Git og dokumentkontroll.** Utgangspunktet var `246151a`. Del 1 er lagret i `f348843`. Alle tre plantekstene stemte med originalene. Filene som de lokale lenkene viser til, finnes. Kodehenvisningen i versjon 2 er bevart fra prosjektroten og har en egen relativ lenke over planen. Alle sju sjekksummene for skript og stilark stemte ved ny henting. `git diff --cached --check` fant ingen formateringsfeil.

## Før del 2 – Kommentarer i koden

**Kandidatens ønske.** Forklar kort hva hver funksjon gjør og hva som skjer. Dette arbeidet ble prioritert før del 2. Kartplanen og karttestene er uendret.

**Codex.** La til eller presiserte kommentarer i `lib/lagring.php`, `lib/melding.php`, `lib/oversikt.php`, `lib/tilgang.php`, `public/dato.js`, `public/index.php` og `tester/lagring.php` i `e0987dc`. Tok også med anonyme funksjoner og beskrev praksisen i [systemdokumentasjonen](../systemdokumentasjon.md#funksjonskommentarer).

**Forventet.** En kort forklaring før hver funksjon og uendret programlogikk.

**Faktisk.** Etter retting av et falskt treff i kontrollen besto [T40](../testlogg.md#t40--funksjonskommentarer-16-desember-2026). Alle 26 funksjonene har kommentarer. Bare kommentarer ble endret i kodefilene. Sandkassen feilet ved oppstart, og kontrollene ble kjørt med godkjent tilgang utenfor den.

**Gjenstår.** Kandidatens gjennomgang. Del 2 er ikke startet.

## Del 2 – Egen kartside med Leaflet

**Kandidatens beslutning.** Kandidaten ba om å gjennomføre del 2 av versjon 3. Målet er å vurdere bakgrunnskartet før fylkesgrensene tegnes.

**Codex.** I `7d5938b` la Codex til leserruten i `public/index.php`, knappen «Vis kart» i `template/oversikt.php` og kartsiden i `template/kart.php`, `public/kart.css` og `public/kart.js`. Tekstoversikten er fortsatt startsiden. Enkel navigasjon med dato og fylke ble tatt med nå slik at kartet kan prøves fra portalen uten å miste søket. Meldinger og markørsøk følger senere. Oppdaterte systemdokumentasjon, brukerveiledning, sikkerhetsvurdering, kilder og testlogg.

**Forventet.** Begge leserkontoene skal kunne vise kartet, zoome, flytte utsnittet og gå tilbake til samme søk. Uvedkommende skal avvises. Tekstoversikten skal fungere ved kartfeil.

**Faktisk.** [T41](../testlogg.md#t41--bakgrunnskart) besto etter at kontrollen av manglende stilark ble rettet. Sandkassen startet ikke. Codex kjørte kontrollene med godkjent tilgang utenfor den og brukte en isolert kopi til nettlesertesten.

**Stoppunkt.** Kandidatens vurdering av utsnitt, størrelse og navigasjon gjenstår. Del 3 med egne fylkesgrenser er ikke startet.

## Endring etter del 2 – Kart ved siden av meldingene

**Kandidatens gjennomgang og ønske.** Kandidaten så tekst i stedet for kart og ønsket et mindre kart ved siden av meldingene. Dette erstatter de to sidene i planversjon 3. Retting og felles visning fikk prioritet før del 3. Sidebytte i del 6 utgår. Samme søkeresultat skal senere drive markørene og tekstlisten.

**Codex.** Portalserveren valgte `kart.css` ved forespørsel til `kart`. Testkopien fra T41 manglet denne oppførselen. I `b844127` endret Codex navn på `public/kart.css` og `public/kart.js` til `public/leserkart.css` og `public/leserkart.js`. I `public/index.php` bruker nå begge leserrutene `template/oversikt.php`, som inkluderer `template/kart.php`. Codex beholdt gamle kartlenker, valgte 42 % kartbredde og la kartet under meldingene på smale skjermer. Oppdaterte brukerveiledning, systemdokumentasjon, sikkerhetsvurdering, kilder og testlogg.

**Forventet.** Én side med søkeresultat og kart, uten filkollisjon. Meldingene skal også vises ved bortfall av kartet.

**Faktisk.** [T42](../testlogg.md#t42--kart-og-meldinger-på-samme-side) besto etter justering for forstørring. Syntakskontroller, alle tre PHP-testprogrammene og Git-kontrollen besto. Codex kontrollerte portalserveren uten innlogging og testet innlogget visning i en isolert kopi. Sandkassen startet ikke, så kontrollene ble kjørt med godkjent tilgang utenfor den.

**Gjenstår.** Kandidatens vurdering av den samlede visningen før del 3. Kartet viser foreløpig bare bakgrunnen.

## Del 3 – Fylkesgrenser på kartet

**Kandidatens beslutning.** Kandidaten ba om å gjennomføre del 3. Målet er å kontrollere geografien for Buskerud, Telemark og Vestfold før Telemark kobles til meldingene. Kartet står fortsatt ved siden av tekstlisten.

**Codex.** I `04f4960` lagret Codex de tre fylkene i `public/fylkesgrenser.geojson`. `public/leserkart.js` tegner grensene med Leaflet. `public/leserkart.css` og `template/kart.php` viser navn, kilde, lisens og melding ved feil. Codex valgte mørke grenser, svakt fyll og synlige navn som skjules ved sterk utzooming for å unngå overlapp. Oppdaterte kilder, brukerveiledning, systemdokumentasjon, sikkerhetsvurdering og testlogg.

**Forventet.** Begge lesere ser tre fylker uavhengig av antall treff. Kart og meldingsliste skal fortsatt fungere ved feil i fylkesfilen.

**Faktisk.** [T43](../testlogg.md#t43--fylkesgrenser) besto. Codex kontrollerte ressursene på portalserveren og testet innlogget visning i en isolert kopi. Sandkassen startet ikke, så kontrollene ble kjørt med godkjent tilgang utenfor den.

**Stoppunkt.** Kandidatens egen kontroll av grensene gjenstår. Del 4 med klikk på Telemark og første markør er ikke startet.

## Endringsbestilling – Statistikk

[Statistikkplan](../planer/2026-12-16-dag-04-statistikk.md) · [Revidert statistikkplan](../planer/2026-12-16-dag-04-statistikk-v2.md)

### Statistikk del 1 – Prioritering og konsekvenser

**Kundens mål.** Kunden vil se når og hvor strømforbruket ofte ventes å være forhøyet. Meldinger fra leverandørene er forventninger. De kan belyse både tidligere og kommende uker.

**Kandidatens valg 16. desember 2026.** Prioriter statistikk foran neste kartdel. Behold enkeltdagssøket. Flytt senere kartet til statistikksiden med felles periodevalg. Vis alle 15 fylker, men behold Buskerud, Telemark og Vestfold i skjemaet og beregningene. Bare de tre eksisterende kontoene skal ha innlogging. Tre ekstra leverandører i Telemark og to i Buskerud blir fiktive datakilder.

**Revisjon.** Hovedtallet på kartet blir unike dager med meldt økning. Innsendinger telles separat i detaljene. Bare en uttrykkelig korrigering erstatter tidligere retning og forbrukstall for samme leverandør, fylke og dag. Vis hvor mange leverandører som har oppgitt kWh, og håndter null i normalforbruk uten å dele på null.

**Konsekvenser.** Kartplanens del 4 utsettes. Ny prioritet er å teste beregningene, deretter vise skjemaet til kandidaten før lagringen endres. CSV har fem felt og trenger en kontrollert overgang til åtte. Gamle rader må bevares. Senere må begge leserkontoene testes på statistikk, leverandøren avvises, og datooppslag og kart testes på nytt. Datofilteret som kandidaten skrev, beholdes.

**Codex.** Gjennomgikk lesing, filter, tilgang og skjema. Lagret de to planene i `dokumentasjon/planer/` og oppdaterte denne loggen. Sandkassen startet ikke. Kontroller ble kjørt med godkjent tilgang utenfor den.

**Kontroll av del 1.** Forventet to komplette planer og uendret utgangspunkt. Begge planfilene i `95733e5` stemte med de klargjorte tekstene, og de tre opprinnelige testprogrammene besto med PHP 8.4.27. Kodehenvisningene i første plan tar utgangspunkt i prosjektroten.

### Statistikk del 2 – Testgrunnlag

**Codex.** Laget `tester/statistikk.php` med fiktive meldinger i minnet. Testene skiller vanlige innsendinger fra uttrykkelige rettelser og kontrollerer dager, beløp, dekning, leverandør og fylke. Forventet gyldig PHP og beskjed om at beregningen mangler. Syntakskontrollen besto og testprogrammet avsluttet med forventet kode 2. Beregningene var ennå ikke prøvd. Kandidatens egen kontroll er ikke registrert.

### Statistikk del 3 – Beregninger

**Codex, 16. desember 2026.** I `cd2ea58` la Codex til `lib/statistikk.php`, omregning til hele Wh i `lib/melding.php` og testgrunnlaget fra del 2. Beregningen gjenbruker kandidatens datofilter og eksisterende fylkesgruppering. Den skiller dager fra innsendinger og behandler rettelser i registreringsrekkefølge.

**Forventet.** Tre dager med økning i Telemark og sju med nedgang i Vestfold i uke 51. Tre leverandører med tall 16/12 skal gi +10 %. I den separate prøven med rettelse uten kWh skal bare 15/12 miste tidligere tall.

**Faktisk.** [T44 og T45](../testlogg.md#dag-4--statistikk) besto. Resultatet var tre og sju dager, 20 000 mot 22 000 kWh og +10 %. Rettelsen ga to dager med økning, én med nedgang og +4 000 kWh for de to dagene med tall. Testen som først manglet beregningsfilen, kjørte nå ferdig.

### Statistikk del 4 – Skjema til gjennomgang

**Kandidatens valg.** To valgfrie felt per dag og en uttrykkelig avkryssing for korrigering. Gjennomgå skjemaet før lagring kobles til.

**Codex.** I `8eb4d1a` ble `template/melding.php`, `public/portal.css`, `public/meldingsskjema.js`, `public/index.php`, `lib/melding.php` og `tester/melding.php` endret eller lagt til. Codex valgte parvis utfylling, samsvar med retning, inntil ti heltallssifre og tre desimaler. Serveren stopper utvidede meldinger før lagring for å unngå at nye opplysninger går tapt i gammel fil. Knappeteksten følger feltene når JavaScript er på.

**Forventet.** Gyldige nye felt kan kontrolleres uten CSV-endring. Ordinære meldinger skal fremdeles kunne lagres. Eksisterende datofilter, søk og lagring skal fungere.

**Faktisk.** [T46 og T47](../testlogg.md#dag-4--statistikk) besto. Første nettleserprøve fant to skjemaer med samme navn på sikkerhetsfeltet. Codex avgrenset prøven til meldingsskjemaet og kjørte den på nytt. Ingen endring i CSV ved utprøving. Vanlig innsending ga en rad med fem felt i testkopien. Begge lesere ble avvist ved skjemaet. Alle fire PHP-testprogrammer, syntakskontroller og Git-kontroll besto. Ingen innsendinger ble gjort på portalserveren.

**Dokumentasjon.** Codex oppdaterte `arbeidslogg/dag-04.md`, `testlogg.md`, `systemdokumentasjon.md`, `brukerveiledning.md`, `sikkerhetsvurdering.md` og `kilder.md` i `dokumentasjon/`.

**Stoppunkt.** Kandidatens egen gjennomgang av skjemaet gjenstår. Neste del er å bevare gamle rader ved overgang til åtte felt. Deretter følger fem fiktive datakilder uten nye innlogginger og en statistikkside for begge lesere. Kartarbeidet venter til statistikksiden er testet. Vanlig leseroversikt skal kontrolleres igjen etter endringene.

### Skjemagjennomgang 16. desember 2026 – Fjernet toårsgrensen

**Kandidatens ønske.** Tillat innmelding også mer enn to år tilbake eller fram i tid.

**Codex.** I `6d2e970` fjernet Codex beregningen av datogrenser og kontrollen mot dagens dato i `lib/melding.php` og `public/index.php`. Oppdaterte hjelpetekst og kalender i `template/melding.php` og `public/dato.js`, fjernet en foreldet kommentar i `lib/lagring.php` og erstattet grensetestene i `tester/melding.php`. Beholdt kontroll av datoformat, kalender og rekkefølge. Kandidatens datofilter og CSV-formatet er uendret. Oppdaterte brukerveiledning, systemdokumentasjon, sikkerhetsvurdering, testlogg og kilder.

**Forventet.** Meldinger fra 2000 til 2040 skal kunne registreres og finnes av begge lesere. Ugyldige kalenderdatoer og omvendte perioder skal fortsatt avvises.

**Faktisk.** [T48 og T49](../testlogg.md#datoer-uten-toårsgrense) besto i en isolert kopi, også med innsending uten JavaScript. Begge lesere fikk treff på start- og sluttdagen og tomt treff dagen etter. Alle fire PHP-testprogrammer, syntakskontroller og Git-kontroll besto. Sandkassen startet ikke, så kontrollene ble kjørt med godkjent tilgang utenfor den.

**Gjenstår.** Kandidatens egen gjennomgang av skjemaet. Valget «Som vanlig» er fortsatt et forslag. Lagring av nye felt er ikke koblet til.

### Skjemagjennomgang 16. desember 2026 – Som vanlig

**Kandidatens ønske.** Tilby et tredje valg for normalt forbruk. Da kan leseren skille en forventning om normalt forbruk fra manglende rapportering.

**Codex.** I `3792e6d` ble «Som vanlig» lagt til mellom de to tidligere valgene i `lib/melding.php`. Codex valgte feltverdien `normalt`. Ved oppgitte tall kreves likhet i hele Wh. Skjema, CSV-lesing og oversikt deler samme liste. Hjelpeteksten i `template/melding.php` og opptellingen i `lib/statistikk.php` ble oppdatert sammen med `tester/melding.php`, `tester/lagring.php` og `tester/statistikk.php`. Brukerveiledning, systemdokumentasjon, sikkerhetsvurdering, kilder og testlogg ble oppdatert.

**Forventet.** Én dag per dato med meldt normalt forbruk. Ingen slik dag ved manglende meldinger eller når bare motsatte avvik summerer seg til null. Begge lesere skal se det nye valget i oversikten.

**Faktisk.** [T50 og T51](../testlogg.md#som-vanlig) besto, inkludert én Wh i avvik og korrigering av én dag. Begge lesere fikk riktige treff i testkopien. Alle fire PHP-testprogrammer og syntakskontrollene besto. Sandkassen startet ikke, så kontrollene ble kjørt med godkjent tilgang utenfor den.

**Gjenstår.** Kandidatens egen kontroll av det oppdaterte skjemaet. kWh og korrigeringer er fortsatt bare til utprøving. Ta med «Som vanlig» som egen kolonne når statistikksiden bygges. Kartets planlagte hovedtall er fortsatt dager med meldt økning.

### Statistikk del 5 – Lagring av kWh og korrigeringer

**Kandidatens beslutning 16. desember 2026.** Gå videre med lagringen etter endringene i skjemaet. Gamle meldinger skal bevares slik at de fortsatt kan brukes i leseroversikten og i statistikken.

**Codex, `74ae616`.** Valgte å oppgradere ved første gyldige innsending. `lib/lagring.php` støtter begge formatene, validerer hele filen, samordner skriving med en egen lås og beholder originalen som sikkerhetskopi ved overgangen. `lib/melding.php`, `public/index.php` og `template/melding.php` sender alle åtte felt til lagring. Fjernet `public/meldingsskjema.js` og tilhørende utprøvingsstil i `public/portal.css`. En ny nøkkel for engangskoden beskytter mot lagring fra gamle prøveskjemaer.

**Visning.** `lib/oversikt.php` og `template/oversikt.php` viser hvilke meldinger som er erstattet for valgt dato, samt innsendte dagstall. Kandidatens datofilter er uendret. Historikken er synlig for begge lesere.

**Forventet.** Bevar de fem opprinnelige feltene i samme rekkefølge. Tomme dagstall skal skilles fra null. Gi bare korrigeringen virkning på overlappende dager for samme leverandør og fylke. Samtidige innsendinger og feil ved filbytte skal ikke føre til tap av historikk.

**Kontroller og problemer.** Codex utvidet `tester/lagring.php`, `tester/melding.php` og `tester/oversikt.php`. Sandkassen startet ikke, så kontrollene ble kjørt med godkjent tilgang utenfor den. Ved simulert versjonsbytte viste testserveren først den tidligere visningen. Etter omstart av testprosessen med ny kode ble det gamle skjemaet avvist. Se [T52–T54](../testlogg.md#lagring-av-kwh-og-korrigeringer).

**Faktisk.** Alle fire PHP-testprogrammer, syntakskontroller og Git-kontroll besto. Tolv samtidige skrivere ga tolv nye rader og én identisk kopi av den gamle filen. Tre simulerte feil før filbytte lot originalen stå urørt. Begge lesere så rettelsen bare på den valgte dagen. Testene brukte isolerte filer og kontoer. Codex oppdaterte brukerveiledning, systemdokumentasjon, sikkerhetsvurdering, testlogg og kilder.

**Gjenstår.** Kandidatens egen kontroll er ikke registrert. Portalens egen CSV ble ikke endret av testene. Den konverteres ved neste gyldige innsending hvis den har fem kolonner. Neste del er fem fiktive leverandører uten nye innlogginger, deretter statistikksiden. Kartarbeidet venter til statistikksiden er testet.

### Statistikk del 6 – Fem fiktive leverandører

**Kandidatens valg 16. desember 2026.** Tre fiktive leverandører i Telemark og to i Buskerud skal gi grunnlag for sammenligning på tvers av uker og senere kartvisning. Behold de tre eksisterende innloggingene.

**Codex, `c71fa17`.** La inn fem navn, ID-er, steder og omtrentlige punkter i `lib/leverandorer.php`. Laget 21 fiktive meldinger for uke 50–52 og uke 1 i `cli/demodata.php`. Opprettet en separat, Git-ignorert `storage/demomeldinger.csv` med `cli/opprett-demomeldinger.php` for å bevare innsendte data. `lib/lagring.php` leser begge kildene før kandidatens uendrede datofilter. `template/oversikt.php` merker leverandørene med navn, sted og «(demodata)».

**Problemer og løsninger.** En tidligere melding dekker Telemark fra 15. til 26. desember. Beholdt meldingen og dokumenterte hvorfor 17. desember har treff på serveren. Webserveren kjører med en annen bruker enn den som opprettet filen. Codex ga `www-data` egen lesetilgang til den nye demofilen og kontrollerte tilgangslisten. Sandkassen startet ikke ved flere kontroller. De ble kjørt med godkjent tilgang utenfor den.

**Forventet.** To kjøringer skal gi samme 21 demomeldinger uten endringer i hovedfil eller kontoer. De tre i Telemark skal gi +10 % 16. desember. I januar skal tre av fem oppgi kWh.

**Faktisk.** [T55–T57](../testlogg.md#fem-fiktive-leverandører) besto. Portalens fire tidligere meldinger ble bevart. Samlet lesing av 25 meldinger ga 20 000 mot 22 000 kWh i Telemark 16/12. Tre av fire rapporterende leverandører der hadde oppgitt tall. Begge leserkontoene ble prøvd i en isolert kopi. Alle fem PHP-testprogrammer, inkludert nye `tester/demodata.php`, og syntakskontrollene besto. Codex oppdaterte brukerveiledning, systemdokumentasjon, sikkerhetsvurdering, kilder og testlogg.

**Gjenstår.** Kandidatens egen gjennomgang er ikke registrert. Neste del er statistikksiden med periodevalg og uketabell. Kartet venter fortsatt.

### Statistikk del 7 – Statistikkside for begge lesere

**Kandidatens valg 16. desember 2026.** Bygg statistikksiden med periodevalg, fylkesfilter, kWh og avvik. Vis dager med høyere, normalt og lavere meldt forbruk. Behold enkeltdagssøket og vent med kartflyttingen.

**Codex, `aa2aad6`.** La til leserruten i `public/index.php`, validering og norsk tallvisning i `lib/statistikkside.php`, felles meny i `template/lesermeny.php` og siden i `template/statistikk.php`. Oppdaterte `template/oversikt.php`, `public/portal.css`, `public/leserkart.css` og `public/uketabell.css`. Et søk på én dato kan åpnes i begge visninger med samme fylke.

**Problem og løsning.** Datoformatet tillater svært lange perioder. For å unngå en beregning per dag deler `lib/statistikk.php` perioden der meldingsgrunnlaget eller synlig uke skifter. Kandidatens datofilter er uendret. Codex valgte norsk kalenderuke som standard og tolv uker per tabellside med summer for hele perioden. Stilarket fikk et eget navn for å unngå tidligere problem med at webserveren leverte CSS på en rute. Sandkassen startet ikke, så kontrollene ble kjørt med godkjent tilgang utenfor den.

**Forventet.** Begge lesere får samme tall. Telemark 16/12 gir 20 000 mot 22 000 kWh og +10 %. Tomme treff, manglende tall og null i normalforbruk skal skilles fra hverandre. Leverandøren skal avvises.

**Faktisk.** [T58–T61](../testlogg.md#statistikksiden) besto. 30 sammenligningsperioder ga samme tall som den tidligere daglige beregningen. Begge testlesere fikk forventet resultat i HTTPS-kopien. På serveren ga de eksisterende filene fem meldinger i Telemark 16/12. I hele uke 51 hadde sju dager meldt økning og tre dager kWh. Alle fem PHP-testprogrammer besto, inkludert utvidet `tester/statistikk.php`. Codex oppdaterte brukerveiledning, systemdokumentasjon, sikkerhetsvurdering, testlogg og kilder.

**Gjenstår.** Kandidatens egen gjennomgang og innlogget visning på selve portalserveren er ikke registrert. Kartet ligger fortsatt ved meldingsoversikten. Flytting og fylkestall hører til del 8.

### Statistikk del 8 – Kart og diagram i samme analyse

**Kandidatens valg 16. desember 2026.** Den opprinnelige planen la kartet ved meldingsoversikten. Etter kundens endringsbestilling vurderte kandidaten kartet som mer nyttig til geografisk analyse sammen med statistikken. Dette skiller innrapporterte meldinger fra analysen, reduserer navigasjon og unngår dobbelt funksjonalitet. Kandidaten ønsket filter ved fylkesklikk, tydelig datadekning, farger etter prosent, norsk tallformat og mobilvisning. Se [første plan](../planer/2026-12-16-dag-04-statistikk.md) og [revisjon 2](../planer/2026-12-16-dag-04-statistikk-v2.md).

**Codex, `0558a41`.** Flyttet kartet etter at beregningene og statistikksiden var testet. Oppdaterte `public/index.php`, `lib/statistikk.php`, `lib/statistikkside.php`, `template/statistikk.php`, `template/oversikt.php`, `template/kart.php` og ny `template/diagram.php`. Oppdaterte `public/fylkesgrenser.geojson`, `public/leserkart.js`, `public/leserkart.css`, ny `public/meldingsliste.css` og `tester/demodata.php`. Beholdt kandidatens datofilter, meldinger og kontoer uendret. Oppdaterte systemdokumentasjon, brukerveiledning, sikkerhetsvurdering, kilder og testlogg.

**Valg og problemer.** Codex valgte lokale vektorflater uten bakgrunnsfliser, standardutsnitt rundt de tre rapporterende fylkene og egen knapp for alle 15. Etter første skjermkontroll fikk avvik fra og med 10 % i begge retninger en mørkere nyanse. Grensen er en visuell inndeling. Kartets tall viser unike dager med økning. Nære leverandører grupperes først etter fylkesvalg. PinSearch fikk begrenset tastaturstyring til søkefeltet. På 320 piksler lå kartboblen tett på zoomkontrollene. Økt avstand og ny skjermkontroll løste det.

**Forventet.** Ett fylkesvalg skal bevare perioden, filtrere hele analysen og vise rapporterende demoleverandører. Eksempeluka skal gi 129 000 mot 139 350 kWh. Manglende grunnlag må være forståelig uten farge eller kart.

**Faktisk.** [T62–T66](../testlogg.md#kart-og-diagram-på-statistikksiden) besto. Begge lesere åpnet kartet i HTTPS-kopien. Testkopien og portalens filer ga +10 350 kWh og +8,02 %. Den ekstra meldingen uten kWh på serveren ga sju dager med økning i Telemark mot tre i kopien. Fem PHP-testprogrammer, syntakskontroller og Git-kontroll besto.

**Gjenstår.** Kandidatens egen gjennomgang er ikke registrert. Innlogget prøve på portalserveren, skjermleser og nettleserens egen zoom gjenstår.

## Dagsavslutning 16. desember 2026

Kunden ba om statistikk over forventet strømforbruk. Kandidaten prioriterte derfor statistikken og flyttet kartet fra meldingsoversikten til analysen. Ved dagens slutt bruker kart, diagram og uketabell samme periode. Koden for siste del er lagret i `0558a41` og dokumentasjonen i `27e77c6`.

Codex kontrollerte at arbeidsområdet var rent før dagsavslutningen. Ingen nye funksjonstester ble kjørt ved avslutningen. Ved neste gjennomgang kan kandidaten prøve begge leserkontoene på portalserveren og sammenligne Telemark 16. desember med meldingene for samme dato. Forventet resultat er 20 000 kWh normalt og 22 000 kWh forventet, et avvik på +10 %.
