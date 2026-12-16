[Arbeidslogg for dag 4](../arbeidslogg/dag-04.md) · [Forrige versjon](2026-12-16-dag-04-fylkeskart-v2.md)

# Dag 4 – Interaktivt fylkeskart i Powerportal, versjon 3

## 1. Kandidatens beslutninger

Kartet utgjør minst 50 % av leveransen og skal ha en sentral plass i portalen.

- Egen kartside og egen tekstside med felles dato og fylkesvalg.
- Én søkbar markør per melding, gruppert etter fylke.
- Geografisk bakgrunnskart med steder og veier, med fylkesgrenser oppå.
- Leaflet som kartbibliotek og PinSearch som søkefunksjon.

## 2. Foreslått kartside

```text
Powerportal                                      Logg ut
────────────────────────────────────────────────────────

[ Kart ]  [ Meldingsoversikt ]

Dato [ 16/12/2026 ] [ Kalender ]   Fylke [ Alle fylker ▾ ]

┌──────────────────────────────────────────────────────┐
│  +                         [ Søk etter melding    ] │
│  −                                                   │
│                      BUSKERUD                        │
│                                                      │
│                 Geografisk kart                      │
│                 Veier og stedsnavn                   │
│                                                      │
│         TELEMARK                                     │
│             📍                    VESTFOLD           │
│                                      📍             │
│                                                      │
│                                                      │
│ Leaflet | © OpenStreetMap | Kartverket               │
└──────────────────────────────────────────────────────┘
```

Kartet benytter tilgjengelig skjermbredde og mesteparten av skjermhøyden. Den eksisterende tekstoversikten beholdes som en egen, fullverdig side.

## 3. Teknisk grunnlag

| Komponent | Formål |
|---|---|
| [Leaflet 1.9.4](https://leafletjs.com/reference-1.9.4.html) | Kart, zoom, panorering og markører |
| [Leaflet.PinSearch 1.0.5](https://github.com/MokahalA/Leaflet.PinSearch) | Søk etter individuelle meldinger |
| [Leaflet.markercluster](https://github.com/Leaflet/Leaflet.markercluster) | Gruppere og åpne overlappende markører |
| [OpenStreetMap](https://www.openstreetmap.org/) | Bakgrunnskart med veier og stedsnavn |
| [robhop/fylker-og-kommuner](https://github.com/robhop/fylker-og-kommuner) | Geografiske fylkesgrenser i GeoJSON |

Leaflet.markercluster og OpenStreetMap er Codex sine anbefalinger basert på kandidatens valg.

Fylkesgrensene lagres lokalt med Buskerud, Telemark og Vestfold. Kartverkets data krediteres i henhold til [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/deed.no). OpenStreetMaps [vilkår for kartfliser](https://operations.osmfoundation.org/policies/tiles/) følges.

## 4. Funksjonalitet

### Navigasjon

- `/kart` blir egen beskyttet kartside.
- `/oversikt` beholdes som tekstside.
- Begge sidene bruker GET-parametrene `dato` og `fylke`.
- Ved bytte mellom sidene følger valgene med.
- Begge leserkontoene får samme funksjonalitet.

### Markører

Hver melding får sin egen markør. Siden CSV-filen bare inneholder fylke som geografisk informasjon, plasseres markørene ved et fast representativt punkt innenfor fylket.

Flere meldinger i samme fylke samles i en gruppe som viser antallet. Gruppen kan åpnes slik at hver melding kan velges individuelt.

Markørene representerer fylkestilhørighet og skal ikke gi inntrykk av at leverandørens nøyaktige plassering er kjent.

Ved klikk på en markør foreslås en informasjonsboble.

```text
┌───────────────────────────────┐
│ Telemark                    × │
│                               │
│ Leverandør                    │
│ leverandor01                  │
│                               │
│ Periode                       │
│ 14/12/2026 – 16/12/2026       │
│                               │
│ Forventet forbruk             │
│ Høyere                        │
│                               │
│ [ Vis i meldingsoversikten ]  │
└───────────────────────────────┘
```

### Fylkesvalg og søk

- Klikk på fylkesflaten velger fylket og beholder datoen.
- Valgt fylke fremheves med tydelig omriss.
- Søk etter fylke, leverandør og periode finner individuelle markører.
- Meldinger med identiske opplysninger skilles med et løpenummer i søkeresultatet.
- Valg av søkeresultat åpner den aktuelle markøren, også når den ligger i en gruppe.
- Fylker uten meldinger kan fortsatt velges og gir tydelig beskjed om tomt treff.

## 5. Gjenbruk av kandidatens datofilter

Begge sidene bruker den samme eksisterende PHP-logikken.

```text
                CSV
                 ↓
           lesMeldinger()
                 ↓
           filtrerDato()
                 ↓
        grupperEtterFylke()
                 ↓
        ┌────────┴────────┐
        ↓                 ↓
      /kart           /oversikt
        ↓                 ↓
    Markører          Tekstliste
```

Kartet får bare validerte meldinger som gjelder valgt dato og fylke. Datofilteret beholdes uendret. Meldingsdata leveres gjennom den beskyttede leserruten, og CSV-filen forblir utenfor offentlig mappe.

## 6. Arbeidsrekkefølge

| Del | Oppgave | Gjennomgang |
|---|---|---|
| 1 | Avklare og dokumentere kartdata, biblioteker og lisenser | Kandidaten vurderer grunnlaget |
| 2 | Opprette egen kartside med Leaflet og bakgrunnskart | Kandidaten vurderer kartvisningen |
| 3 | Tegne fylkesgrensene | Kandidaten kontrollerer geografien |
| 4 | Koble Telemark til datofilteret og vise første markør | Kandidaten tester selv |
| 5 | Koble til resterende fylker og markørgruppering | Kandidaten tester flere meldinger |
| 6 | Implementere PinSearch og navigasjon mellom sidene | Kandidaten kontrollerer rapportflyten |
| 7 | Teste tilgjengelighet, tilgang og samsvar mellom sidene | Begge leserkontoene testes |

Vi stopper etter hver del for kandidatens gjennomgang.

## 7. Akseptansetester

| Dato | Buskerud | Telemark | Vestfold |
|---|---:|---:|---:|
| 14/12/2026 | 0 | 1 | 1 |
| 15/12/2026 | 0 | 1 | 1 |
| 16/12/2026 | 0 | 1 | 1 |
| 17/12/2026 | 0 | 0 | 1 |

I tillegg kontrolleres følgende.

- Flere meldinger i samme fylke og åpning av grupper.
- Søk etter meldinger som ligger i en gruppe.
- Samme meldingsinnhold på begge sider.
- Bevaring av dato og fylke ved sidebytte.
- Tastaturnavigasjon, mobilvisning og forstørring.
- Tilgjengelig tekstoversikt ved feil i kartbibliotek eller karttjeneste.
- Rollebeskyttelse og ugyldige søkeverdier.

## 8. Dokumentasjon og status

Alle tre planversjonene bevares. Arbeidsloggen for dag 4, systemdokumentasjonen, brukerveiledningen, sikkerhetsvurderingen, testloggen og kildene oppdateres fortløpende.

Kartbibliotekene og fylkesdataene er undersøkt i lesemodus. Integrasjonen mellom PinSearch og grupperte markører må fortsatt testes praktisk.

**Ingen prosjektfiler er endret. Ingen implementering er påbegynt.**
