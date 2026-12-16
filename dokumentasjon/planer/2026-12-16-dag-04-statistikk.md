[Arbeidslogg for dag 4](../arbeidslogg/dag-04.md#endringsbestilling--statistikk) · [Neste versjon](2026-12-16-dag-04-statistikk-v2.md) · [Prosjektrot for kodehenvisningene i punkt 8](../../)

# Forslag til revidert plan – Dag 4

## 1. Beslutninger vi har tatt

| Område | Beslutning |
|---|---|
| Innlogging | Fortsatt kun tre innloggingskontoer |
| Ekstra leverandører | Tre i Telemark og to i Buskerud |
| Forbruksdata | Normalforbruk og forventet forbruk i kWh per dag |
| Registrering | Begge kWh-feltene er valgfrie |
| Overlappende forbrukstall | Siste registrerte melding med kWh gjelder per leverandør, fylke og dato |
| Meldingsoversikt | Beholder dagens enkeltdagssøk |
| Statistikkside | Egen side med periodevalg, statistikk og kart |
| Kartgrunnlag | Alle 15 fylker |
| Innmelding og statistikk | Buskerud, Telemark og Vestfold |
| Tall på kartet | Antall meldinger som overlapper valgt periode |
| Kartinteraksjon | Klikk på et tall zoomer inn og viser leverandørene |

## 2. Ny navigasjon

Etter innlogging får begge leserkontoene tilgang til to sider.

```text
Powerportal                                        Logg ut
──────────────────────────────────────────────────────────

[ Meldingsoversikt ]    [ Statistikk ]
```

**Meldingsoversikt** beholder dagens funksjonalitet og blir en ren tekstoversikt.

**Statistikk** blir den nye siden for analyse, periodevalg og kart.

## 3. Forslag til statistikksiden

```text
Powerportal                                        Logg ut
──────────────────────────────────────────────────────────

[ Meldingsoversikt ]    [ Statistikk ]

Statistikk for meldt strømforbruk

Fra og med          Til og med          Fylke
[ 14/12/2026 ]      [ 20/12/2026 ]      [ Alle fylker ▾ ]

[ Vis statistikk ]

──────────────────────────────────────────────────────────

Forbruk i valgt periode             Kart

Normalforbruk                       ┌─────────────────────┐
140 000 kWh                         │                  0  │
                                    │                0    │
Forventet forbruk                   │              0      │
154 000 kWh                         │            0        │
                                    │          0          │
Forventet avvik                     │        0            │
+14 000 kWh (+10 %)                 │      0   0          │
                                    │    0   5   0        │
Rapporterende leverandører          │      8   4          │
3                                   │        0            │
                                    └─────────────────────┘

──────────────────────────────────────────────────────────

Ukestatistikk

Uke     Fylke       Høyere   Lavere   Normal    Forventet
                     dager    dager    kWh       kWh
──────────────────────────────────────────────────────────
51      Buskerud       2        1      ...
51      Telemark       3        1      ...
51      Vestfold       0        7      ...
```

Tallene i skissen er illustrative. Tabellen og kartet skal alltid bygge på samme valgte periode.

Statistikksiden skal tydelig forklare at forbrukstallene er **innmeldte forventninger**, og at summene gjelder leverandørene som har rapportert.

## 4. Utvidelse av innmeldingsskjemaet

Det eksisterende skjemaet utvides med to felt.

```text
Fylke
[ Telemark                         ▾ ]

Fra og med
[ 14/12/2026 ] [ Kalender ]

Til og med
[ 16/12/2026 ] [ Kalender ]

Forventet strømforbruk
(●) Høyere enn vanlig
( ) Lavere enn vanlig

Normalforbruk per dag (valgfritt)
[ 10000                    ] kWh

Forventet forbruk per dag (valgfritt)
[ 12000                    ] kWh

[ Send inn melding ]
```

Jeg anbefaler følgende validering:

- Begge kWh-feltene kan stå tomme.
- Fyller man ut ett, må begge fylles ut.
- Negative verdier avvises.
- Forbrukstallene må stemme med valgt retning.
- Leverandør-ID hentes fortsatt fra innlogget konto.

Vi stopper for din gjennomgang av skjemaet før den nye lagringen kobles til.

## 5. Fiktive leverandører

Jeg foreslår følgende testgrunnlag, med fiktive navn og foreløpige geografiske plasseringer.

| Leverandør | Fylke | Sted | Normal/dag | Forventet/dag |
|---|---|---|---:|---:|
| Grenland Energi | Telemark | Skien | 10 000 | 12 000 |
| Fjellstrøm | Telemark | Rjukan | 6 000 | 6 600 |
| Midtmark Kraft | Telemark | Bø | 4 000 | 3 400 |
| Dalstrøm | Buskerud | Drammen | 15 000 | 17 250 |
| Bergdal Energi | Buskerud | Kongsberg | 8 000 | 7 200 |

Alle tall er fiktive og oppgitt i kWh.

Leverandørene får hver sin ID og geografiske plassering. Vi kan undersøke faktiske leverandørers offentlige kontorplasseringer når vi kommer til kartarbeidet.

**Ingen av disse fem får innloggingsmuligheter.**

De eksisterende kontoene beholdes:

- `leverandor01`
- `fornybar01`
- `statlig01`

Testmeldingene fordeles over flere uker, både historiske og fremtidige.

## 6. Beregning av statistikk

### Eksempel for Telemark 16. desember

| Leverandør | Normalforbruk | Forventet | Avvik |
|---|---:|---:|---:|
| Grenland Energi | 10 000 | 12 000 | +2 000 |
| Fjellstrøm | 6 000 | 6 600 | +600 |
| Midtmark Kraft | 4 000 | 3 400 | −600 |
| **Totalt** | **20 000** | **22 000** | **+2 000** |

Beregning av prosentvis avvik:

```text
(22 000 − 20 000) / 20 000 × 100 = 10 %
```

Dermed kan kunden se at det forventede forbruket er 10 % høyere enn normalt blant disse leverandørene.

### Telleregler

| Statistikk | Beregning |
|---|---|
| Antall meldinger | Hver overlappende melding telles én gang |
| Dager med høyere forbruk | Hver dato telles én gang per fylke |
| Dager med lavere forbruk | Hver dato telles én gang per fylke |
| Normalforbruk | Sum av rapportert normalforbruk for aktuelle dager |
| Forventet forbruk | Sum av rapportert forventet forbruk for aktuelle dager |
| Avvik i kWh | Forventet minus normalt |
| Avvik i prosent | Samlet avvik delt på samlet normalforbruk |
| Antall leverandører | Unike leverandører i utvalget |

En dato kan telle i begge retningskolonnene dersom forskjellige leverandører melder forskjellige retninger.

Gamle meldinger uten kWh bidrar fortsatt til antall meldinger og dager. Manglende forbrukstall skal ikke tolkes som nullforbruk.

## 7. Kartet og gruppering av markører

Jeg anbefaler å bruke [Leaflet.markercluster 1.5.3](https://github.com/Leaflet/Leaflet.markercluster/tree/v1.5.3), som vi allerede undersøkte i del 1.

Det er imidlertid viktig å skille mellom to nivåer.

### Nivå 1 – Landsoversikt

- Alle 15 fylker tegnes opp.
- Fylkesnavnene erstattes med tall.
- Tallene representerer antall meldinger i valgt periode.
- Fylker utenfor portalens rapporteringsområde markeres som uten datagrunnlag.
- Klikk på et tall zoomer inn på fylket.

### Nivå 2 – Leverandøroversikt

```text
             TELEMARK

                📍 Rjukan

        📍 Bø

                       📍 Skien
```

Klikk på en leverandør åpner en informasjonsboble.

```text
┌────────────────────────────────┐
│ Grenland Energi              × │
│ Skien, Telemark                │
│                                │
│ Antall meldinger          3    │
│ Normalforbruk        10 000 kWh│
│ Forventet            12 000 kWh│
│ Avvik                +20 %     │
│                                │
│ [ Vis meldinger ]              │
└────────────────────────────────┘
```

MarkerCluster grupperer normalt markører etter avstand på skjermen. Derfor anbefaler jeg at vi styrer fylkestallene selv og bruker MarkerCluster til å håndtere leverandører som ligger geografisk nær hverandre. Da unngår vi at leverandører fra forskjellige fylker blandes i samme fylkestall.

## 8. Hva vi kan gjenbruke

Gjennomgangen av eksisterende kode viser følgende.

| Eksisterende kode | Gjenbruk |
|---|---|
| [lib/lagring.php](lib/lagring.php) | CSV-lesing, fillås og validering |
| [lib/oversikt.php](lib/oversikt.php) | Ditt datofilter, fylkesgruppering og datoformat |
| [lib/melding.php](lib/melding.php) | Fylker, datovalidering og eksisterende meldingsfelt |
| [public/index.php](public/index.php) | Innlogging, roller og beskyttede ruter |
| [public/dato.js](public/dato.js) | Datofelt og kalender |
| [public/leserkart.js](public/leserkart.js) | Leaflet, zoom, bakgrunnskart og fylkesgrenser |

Jeg foreslår en ny `lib/statistikk.php` som holder beregningene adskilt fra visningen.

Ditt eksisterende datofilter beholdes. Det kan brukes for hver dato i valgt periode mens CSV-filen bare leses én gang per forespørsel.

### Viktig funn om CSV

Dagens kode krever nøyaktig fem kolonner.

```text
leverandor_id
fylke
fra_dato
til_dato
endring
```

Det nye formatet får ytterligere to.

```text
normal_kwh
forventet_kwh
```

Vi må derfor planlegge en kontrollert overgang med sikkerhetskopi og kompatibilitet med eksisterende meldinger. De gamle dataene skal bevares.

## 9. Foreslått arbeidsrekkefølge

| Del | Oppgave | Ansvar |
|---|---|---|
| 1 | Dokumentere endringsbestillingen og konsekvensene | Codex |
| 2 | Lage testgrunnlag for statistikk og beregninger | Codex og kandidat |
| 3 | Implementere og kontrollere statistikkberegningene | Kandidat og Codex |
| 4 | Utvide innmeldingsskjemaet med kWh | Codex |
| 5 | Tilpasse CSV-format og lagring etter gjennomgang | Codex |
| 6 | Opprette fem fiktive leverandører og testmeldinger | Codex |
| 7 | Bygge statistikksiden med periodevalg og uketabell | Codex |
| 8 | Teste statistikken og eksisterende meldingsoversikt | Begge |
| 9 | Flytte kartet til statistikksiden og tegne alle fylker | Codex |
| 10 | Implementere fylkestall, zoom og leverandørmarkører | Codex |
| 11 | Helhetlig testing og dokumentasjon | Begge |

Vi beholder arbeidsformen med én avgrenset deloppgave om gangen og kommentarer foran alle nye funksjoner.

## 10. Første implementeringssteg

Jeg anbefaler at vi begynner med **testgrunnlaget for statistikken**, etter at endringsbestillingen er loggført.

Da kan vi bevise at regnestykkene fungerer før vi endrer skjemaet, CSV-lagringen eller kartet.

Testgrunnlaget skal blant annet kontrollere:

- Telemark 14.–16. desember gir tre dager.
- To meldinger om økning samme dag gir én dag med økning.
- Motsatte retninger samme dag gir én dag i hver kolonne.
- Delvis overlappende perioder avgrenses riktig.
- Siste kWh-melding fra samme leverandør får prioritet.
- Telemark-eksempelet gir 20 000 mot 22 000 kWh og 10 % avvik.
- Manglende kWh og null i normalforbruk håndteres forståelig.
- Uker som krysser et årsskifte grupperes riktig.

---

**Min vurdering:** Dette gir deg en god faglig begrunnelse for å utvide datamodellen. Du kan demonstrere hvordan en endringsbestilling påvirker lagring, validering, beregninger, brukergrensesnitt og testing, samtidig som eksisterende funksjonalitet bevares.

Vi er fortsatt i planleggingsfasen. Ingen kode, dokumentasjon eller lagrede meldinger er endret i denne gjennomgangen.
