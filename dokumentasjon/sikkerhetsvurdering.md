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
