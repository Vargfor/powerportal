[Arbeidslogg for dag 2](../arbeidslogg/dag-02.md) · [Rutine for planlagring](2026-12-14-dag-02-planlagring.md)

# Dag 2 – Fra innlogging til trygg lagring i CSV

**Mandag 14. desember 2026 | Fagprøve – Powerportal**

## 1. Dagens mål

En strømleverandør skal kunne logge inn, fylle ut et tilgjengelig skjema og lagre en gyldig melding. Serveren skal avvise ugyldige opplysninger og brukere uten riktige rettigheter.

Prosjektet er allerede satt opp med PHP 8.4, Gimle, Git og en egen lagringsmappe. Vi bygger videre på dette uten å endre selve Gimle-rammeverket.

**Arbeidsmetode:** Codex utfører én avgrenset deloppgave om gangen. Du gjennomgår endringene og tester dem før vi går videre. Datofilteret skriver du selv senere.

## 2. Arbeidsoppgaver i prioritert rekkefølge

### Del 1 – Eksempelmelding, datastruktur og arbeidslogg

Vi bruker samme fiktive melding gjennom hele fagprøven.

| Felt | Verdi |
|---|---|
| Leverandør-ID | leverandor01 |
| Fylke | Telemark |
| Fra-dato | 2026-12-14 |
| Til-dato | 2026-12-16 |
| Forventet forbruk | Høyere |

CSV-filen skal ha følgende struktur.

```csv
leverandor_id,fylke,fra_dato,til_dato,endring
leverandor01,Telemark,2026-12-14,2026-12-16,hoyere
```

- Bruk UTF-8, kommaseparerte verdier og datoformatet `YYYY-MM-DD`.
- Bruk `hoyere` og `lavere` som interne verdier.
- Hent leverandør-ID fra innlogget bruker.
- Lagre meldingene i `storage/meldinger.csv`, utenfor offentlig tilgjengelig mappe.
- Opprett dokumentasjonsstruktur og start arbeidsloggen før kodearbeidet.

Eksempelmeldingen dokumenteres som forventet resultat. Den faktiske CSV-raden skal opprettes gjennom skjemaet.

### Del 2 – Innlogging og tilgangsstyring

Opprett tre fiktive testkontoer med to roller.

| Testkonto | Rolle | Tilgang |
|---|---|---|
| `leverandor01` | Leverandør | Sende inn meldinger |
| `fornybar01` | Leser | Lese meldinger |
| `statlig01` | Leser | Lese meldinger |

- Bruk Gimles ruting, sidemaler og støtte for PHP-økter.
- Oppbevar testkontoer med passordhasher i lokal konfigurasjon utenfor Git og offentlig mappe.
- Bruk `password_hash()` og `password_verify()`.
- Forny økt-ID ved innlogging og avslutt økten ved utlogging.
- Kontroller innlogging og rolle på serveren ved hver beskyttet forespørsel.
- Bruk CSRF-beskyttelse på innlogging, innsending og utlogging.
- Gi leserne en enkel innlogget startside frem til oversikten bygges på dag 3.

Tilgangskontrollen følger anbefalingene fra [OWASP om tilgangsstyring](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html) og [OWASP om CSRF-beskyttelse](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html).

### Del 3 – Skjema og universell utforming

Bygg skjemaet med eksisterende mønstre i Gimle.

```text
Powerportal                              Logg ut

Meld inn forventet strømforbruk

Innlogget som Leverandør 01

Fylke
[ Velg fylke                         ▾ ]

Fra og med
[ dd.mm.åååå                          ]

Til og med
[ dd.mm.åååå                          ]

Forventet strømforbruk
( ) Høyere enn vanlig
( ) Lavere enn vanlig

[ Send inn melding ]
```

Første versjon bruker Telemark, Vestfold og Buskerud som testfylker.

**Design og tilgjengelighet**

- Enkel, nøytral skeleton-utforming i tråd med AGENTS.md.
- Norsk bokmål og korrekt språkattributt.
- Semantisk HTML med synlige etiketter, `fieldset` og `legend`.
- God kontrast, tydelig tastaturfokus og konsekvente knapper.
- Tydelige tilstander ved hover, trykk og valg.
- Responsiv utforming som fungerer på mobil og ved forstørring.
- Feilbeskrivelser i tekst, knyttet til riktig felt.
- Behold gyldige utfylte verdier ved feil.

Bruk [W3Cs veiledning om tilbakemeldinger i skjemaer](https://www.w3.org/WAI/tutorials/forms/notifications/) som faglig støtte.

**Stoppunkt:** Du gjennomgår HTML, CSS, skjemafeltene og brukerflyten før Codex begynner med lagringen.

### Del 4 – Validering på serveren

Når skjemaet er gjennomgått, implementerer Codex valideringen som en egen deloppgave.

| Kontroll | Forventet resultat |
|---|---|
| Alle felt er fylt ut | Godkjent |
| Fylket finnes i tillatt liste | Godkjent |
| Datoene er reelle kalenderdatoer | Godkjent |
| Sluttdato er lik startdato | Godkjent |
| Sluttdato er før startdato | Avvist |
| Ukjent fylke eller forbruksverdi | Avvist |
| Manglende eller ugyldig CSRF-token | Avvist |
| Brukeren har feil rolle | Avvist |

Eksempler på feilmeldinger:

- «Velg et fylke.»
- «Oppgi en gyldig startdato.»
- «Sluttdatoen kan ikke være før startdatoen.»
- «Velg om strømforbruket forventes å bli høyere eller lavere enn vanlig.»

Alle verdier kontrolleres på serveren, også når nettleseren allerede har validert skjemaet.

### Del 5 – Lagring av meldinger

- Bruk PHP-funksjonen `fputcsv()` med eksplisitte CSV-innstillinger.
- Opprett filen og kolonneoverskriftene ved første gyldige innsending.
- Bruk eksklusiv fillås med `flock()` under skriving.
- Kontroller at åpning, låsing og skriving lykkes.
- Vis en forståelig feilmelding ved lagringsfeil uten å avsløre serverinformasjon.
- Vis bekreftelsen «Meldingen er lagret» etter vellykket lagring.
- Omdiriger etter vellykket innsending slik at oppdatering av siden ikke lagrer meldingen på nytt.

## 3. Testplan

Du utfører selv de tre viktigste kontrollene. Codex kan bistå med testoppsett, feilsøking og supplerende kontroller.

| ID | Test | Forventet resultat |
|---|---|---|
| T01 | Send inn Telemark-meldingen som leverandør | Én korrekt CSV-rad |
| T02 | Velg sluttdato før startdato | Feilmelding og uendret CSV |
| T03 | Forsøk direkte innsending som leser | HTTP 403 og uendret CSV |
| T04 | Forsøk innsending uten innlogging | Ingen lagring |
| T05 | Send inn ugyldig fylke | Avvist |
| T06 | Oppgi 31. februar | Avvist |
| T07 | Bruk samme start- og sluttdato | Godkjent |
| T08 | Oppdater siden etter innsending | Ingen duplikat |
| T09 | Forsøk å åpne CSV-filen direkte via nettleseren | Ingen tilgang til innholdet |
| T10 | Gjennomfør skjemaet med tastatur | Alle kontroller er tilgjengelige |
| T11 | Send inn uten gyldig CSRF-token | Avvist |
| T12 | Logg ut og forsøk å åpne skjemaet igjen | Krever innlogging |

Testloggen skal inneholde forventet resultat, faktisk resultat, status og eventuelle rettelser. Ingen tester merkes som bestått før de er gjennomført.

## 4. Dokumentasjon, arbeidslogg og Git

Opprett følgende struktur i prosjektet.

```text
dokumentasjon/
├── arbeidslogg/
│   └── dag-02.md
├── systemdokumentasjon.md
├── brukerveiledning.md
├── sikkerhetsvurdering.md
├── testlogg.md
├── kilder.md
└── oppgave-1-notater.md
```

Dokumentasjonen oppdateres fortløpende gjennom arbeidsdagen.

| Dokument | Innhold på dag 2 |
|---|---|
| Arbeidslogg | Arbeidsoppgaver, tekniske valg, begrunnelser og utfordringer |
| Systemdokumentasjon | Oppsett, roller, prosjektstruktur, dataflyt og CSV-format |
| Brukerveiledning | Innlogging, innsending, feilmeldinger og utlogging |
| Sikkerhetsvurdering | Risiko, tilgangskontroll, validering, passord og fillagring |
| Testlogg | Testtilfeller, gjennomføring og faktiske resultater |
| Kilder | Gimle, PHP, OWASP, W3C og bruk av Codex |
| Oppgave 1 | Stikkord til presentasjonen om læretiden |

Hver oppføring i arbeidsloggen skal beskrive følgende.

- Hva som ble gjort, og hvorfor.
- Hvilke filer som ble endret.
- Hva Codex bidro med.
- Hva du selv bestemte, gjennomgikk eller endret.
- Hvordan arbeidet ble kontrollert.
- Eventuelle problemer og videre arbeid.
- Tilhørende Git-commit når den finnes.

Codex skal aldri dokumentere at du har gjennomført en aktivitet eller test uten at du faktisk har gjort det.

**Foreslåtte Git-commits etter gjennomgang**

```text
docs: opprett arbeidslogg og dokumenter CSV-format
feat: legg til innlogging og rollebasert tilgang
feat: opprett tilgjengelig skjema for forbruksmeldinger
feat: valider og lagre meldinger i CSV
docs: dokumenter tester og sikkerhetsvurderinger for dag 2
```

## 5. Avslutning av arbeidsdagen

Sett av de siste 30 minuttene til følgende.

- **10 minutter** – Gjennomgå Git-endringer og kontroller CSV-filen.
- **10 minutter** – Ferdigstill arbeidslogg, testresultater og dokumentasjon.
- **10 minutter** – Samle eksempler til oppgave 1.

Til presentasjonen bruker du Git og kodegjennomgang som forslag til utviklingspraksis. Beskriv hvordan praksisen brukes, hvorfor den er nyttig, og hva du har lært. Du velger selv en reell, anonymisert sikkerhetshendelse fra læretiden.

### Ferdigkriterier for dag 2

- [ ] Tre testkontoer og to roller fungerer.
- [ ] Leverandøren kan sende inn en gyldig melding.
- [ ] Telemark-meldingen er kontrollert i CSV-filen.
- [ ] Ugyldige datoer blir avvist.
- [ ] Leserkontoer kan ikke sende inn meldinger.
- [ ] Skjemaet er kontrollert for tastaturbruk og kontrast.
- [ ] Arbeidet er dokumentert og gjennomgått i Git.
- [ ] Bidragene fra Codex er tydelig merket.
- [ ] Eksempler til oppgave 1 er påbegynt.

**Dag 3:** Du skriver selv datofilteret. Telemark-meldingen skal vises 14., 15. og 16. desember. Ved valg av 17. desember skal det stå «Ingen meldinger for valgt dato». Deretter kobles oversikten til kartet.

Første deloppgave ved oppstart blir å etablere dokumentasjonen, arbeidsloggen og CSV-formatet. Deretter tar vi én oppgave om gangen.

Ingen prosjektfiler er endret og ingen funksjonstester er gjennomført i denne planleggingsfasen.
