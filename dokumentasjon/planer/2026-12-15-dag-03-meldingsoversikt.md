[Arbeidslogg for dag 3](../arbeidslogg/dag-03.md)

# Dag 3 – Fra innsendt melding til søkbar oversikt

**Tirsdag 15. desember 2026 | Fagprøve – Powerportal**

## 1. Dagens mål

En strømleverandør skal kunne sende inn en melding, og begge leserkontoene skal kunne finne den igjen på riktig dato og i riktig fylke.

Innsending og CSV-lagring fungerer fra dag 2. I dag bygger vi videre på dette med en tilgjengelig tekstoversikt. Kartet utsettes til en senere dag.

**Arbeidsdeling:** Du bestemmer rapportflyten og skriver datofilteret selv. Codex lager CSV-lesing, fylkesfilter, visning og tester. Vi tar én deloppgave om gangen, med din gjennomgang mellom hver del.

## 2. Avtalt rapportflyt

Begge leserkontoene, `fornybar01` og `statlig01`, får samme oversikt etter innlogging.

```text
Powerportal                              Logg ut

Meldingsoversikt

Innlogget som fornybar01

Dato
[ 15/12/2026             ] [ Kalender ]

Fylke
[ Alle fylker                        ▾ ]

[ Vis meldinger ]

Meldinger for 15/12/2026

Telemark
Leverandør         leverandor01
Periode            14/12/2026 – 16/12/2026
Forventet forbruk  Høyere enn vanlig

Vestfold
Leverandør         leverandor01
Periode            01/12/2026 – 31/12/2026
Forventet forbruk  Lavere enn vanlig
```

- Dagens dato i norsk tid og alle fylker er valgt ved innlogging.
- Leseren kan endre dato og velge Buskerud, Telemark eller Vestfold.
- Alle gyldige kalenderdatoer kan søkes opp. Toårsgrensen gjelder fortsatt ved innsending.
- Hver melding vises separat, gruppert alfabetisk etter fylke.
- Valgt dato og fylke beholdes etter søk.
- Tomt treff gir beskjeden «Ingen meldinger for valgt dato». Det skal fremgå hvilket fylke søket gjelder.

## 3. Arbeidsoppgaver i prioritert rekkefølge

### Del 1 – Dokumentasjon og testgrunnlag

Codex oppretter arbeidsloggen for dag 3, lagrer denne planen og registrerer dagens testtilfeller.

Vi har allerede tre meldinger i CSV-filen som gir et godt testgrunnlag.

| Fylke | Fra og med | Til og med | Forbruk |
|---|---|---|---|
| Telemark | 14/12/2024 | 13/12/2026 | Høyere |
| Telemark | 14/12/2026 | 16/12/2026 | Høyere |
| Vestfold | 01/12/2026 | 31/12/2026 | Lavere |

De eksisterende meldingene bevares.

### Del 2 – Lese meldinger fra CSV

Codex utvider `lib/lagring.php` med en funksjon som leser meldingene og returnerer en liste med de fem eksisterende feltnavnene.

- Åpne filen for lesing og bruke delt fillås.
- Kontrollere overskrift, feltantall, fylke, datoer, rekkefølge og forventet endring.
- Beholde historiske meldinger selv om datoene ligger utenfor dagens grense for innsending.
- Behandle manglende fil før første innsending, tom fil og fil med bare overskrift som en tom oversikt.
- Gi en forståelig feilmelding ved skadet fil eller lesefeil. Unngå å vise ufullstendige resultater.
- Teste med separate, midlertidige CSV-filer.

Funksjonsbeskrivelser og brukerkommentarer i PHP-manualen gjennomgås før bruk. Særlig relevante kilder er [fgetcsv](https://www.php.net/manual/en/function.fgetcsv.php), [flock](https://www.php.net/manual/en/function.flock.php) og [fopen](https://www.php.net/manual/en/function.fopen.php).

### Del 3 – Du skriver datofilteret

**Dette er din egen kodeoppgave.**

Codex klargjør testgrunnlaget og beskriver grensesnittet i `lib/oversikt.php`.

```php
function filtrerDato(array $meldinger, string $dato): array
```

Funksjonen skal motta alle meldingene og én validert dato i formatet `YYYY-MM-DD`. Den skal returnere meldingene som gjelder den valgte datoen, med alle opprinnelige felt bevart.

Både første og siste dag i perioden skal være inkludert. Perioder på én dag skal fungere.

Codex stopper før selve filteret skrives. Du implementerer funksjonen og tester den. Deretter kan vi gjennomgå resultatet sammen.

### Del 4 – Bygge tekstoversikten

Codex erstatter den midlertidige lesersiden på den eksisterende ruten `oversikt`.

- Bruke et GET-skjema med parameterne `dato` og `fylke`.
- Gjenbruke datoformatet og kalenderfunksjonen fra leverandørskjemaet, uten toårsgrensen.
- Kontrollere dato og fylke på serveren før søket utføres.
- Kalle ditt datofilter, deretter avgrense resultatet til valgt fylke.
- Vise meldingene gruppert etter fylke, med innsendingsrekkefølgen bevart innenfor hvert fylke.
- Vise feltfeil ved ugyldige søkeverdier og skille tekniske feil fra tomme treff.

Vi beholder det enkle skeleton-designet med god kontrast, tydelig tastaturfokus og synlige etiketter.

### Del 5 – Tilgangskontroll og sammenhengende testing

Codex kontrollerer hele flyten fra leverandør til begge leserkontoene.

Eksisterende rollekrav beholdes. Leverandøren skal ikke kunne åpne oversikten, og leserne skal ikke kunne sende inn meldinger. Alle dynamiske verdier skal kodes trygt før HTML-visning.

En ny innsending testes i en isolert prosjektkopi slik at dagens eksisterende testgrunnlag bevares.

## 4. Testplan

| ID | Test | Forventet resultat |
|---|---|---|
| T13 | Les eksisterende CSV | Tre korrekte meldinger |
| T14 | Logg inn som `fornybar01` | Oversikt med dagens dato og alle fylker |
| T15 | Logg inn som `statlig01` | Samme meldinger og søkemuligheter |
| T16 | Telemark 13. desember | Bare den eldre Telemark-meldingen |
| T17 | Telemark 14. desember | Eksempelmeldingen vises på startdatoen |
| T18 | Telemark 15. desember | Eksempelmeldingen vises |
| T19 | Telemark 16. desember | Eksempelmeldingen vises på sluttdatoen |
| T20 | Telemark 17. desember | Ingen meldinger for valgt dato |
| T21 | Alle fylker 17. desember | Vestfold-meldingen vises |
| T22 | Buskerud 15. desember | Tydelig beskjed om tomt treff |
| T23 | Melding som varer én dag | Vises bare den aktuelle dagen |
| T24 | Ugyldig dato eller fylke | Feltfeil og HTTP 422 |
| T25 | Gyldig dato utenfor toårsgrensen | Søket godtas |
| T26 | Åpne oversikten som leverandør | HTTP 403 |
| T27 | Åpne oversikten uten innlogging | Omdirigering til innlogging |
| T28 | Manglende, tom eller skadet CSV | Tom oversikt eller korrekt teknisk feilmelding |
| T29 | Flere meldinger i samme fylke | Alle relevante meldinger vises separat |
| T30 | Tastatur, liten skjerm og forstørring | Hele oversikten kan brukes |
| T31 | Ny innsending og oppslag med begge lesere | Begge finner den nye meldingen |
| T32 | Samtidig lesing og skriving | Ingen ufullstendige meldinger vises |

Du gjennomfører særlig T17–T21 og T31 selv. Codex bistår med automatiserte kontroller, feilsøking og øvrige tester.

## 5. Dokumentasjon og avslutning

Planen lagres som `dokumentasjon/planer/2026-12-15-dag-03-meldingsoversikt.md` når Plan Mode avsluttes. Arbeidsloggen for dag 3 opprettes samtidig.

Systemdokumentasjon, brukerveiledning, sikkerhetsvurdering, testlogg og kilder oppdateres fortløpende. Dine beslutninger, egen kode og egne tester skilles fra Codex sine bidrag.

### Ferdigkriterier for dag 3

- [ ] Leverandøren kan fortsatt sende inn meldinger.
- [ ] Begge leserkontoene kan finne den samme meldingen.
- [ ] Du har skrevet og testet datofilteret selv.
- [ ] Første og siste dag i perioden fungerer.
- [ ] Fylkesfilteret viser riktig utvalg.
- [ ] Tomme treff og tekniske feil håndteres tydelig.
- [ ] Tilgangskontrollen fungerer for alle tre kontoene.
- [ ] Oversikten er kontrollert for universell utforming.
- [ ] Faktiske testresultater og endringer er dokumentert og versjonert i Git.

**Neste arbeidsdag:** Koble kartet til den ferdige og testede rapportflyten.

Ingen prosjektfiler er endret og ingen nye funksjonstester er gjennomført i planleggingsfasen.
