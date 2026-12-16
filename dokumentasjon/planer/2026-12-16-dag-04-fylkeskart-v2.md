[Arbeidslogg for dag 4](../arbeidslogg/dag-04.md) · [Forrige versjon](2026-12-16-dag-04-fylkeskart.md) · [Neste versjon](2026-12-16-dag-04-fylkeskart-v3.md) · [Kodehenvisning fra planmappen](../../public/index.php#L98-L99)

# Dag 4 – Interaktivt fylkeskart i Powerportal, versjon 2

## 1. Mål og utforming

Kartet skal være den sentrale arbeidsflaten for begge leserkontoene. Leseren skal kunne undersøke meldinger geografisk og se hvilke fylker som har meldinger på valgt dato.

Mitt foreløpige forslag til utforming er følgende.

```text
Powerportal                                    Logg ut
──────────────────────────────────────────────────────

Meldingsoversikt

Dato [ 16/12/2026 ] [ Kalender ] [ Vis meldinger ]

┌───────────────────────────────┬─────────────────────┐
│ +   [ Søk etter fylke      ] │ Meldinger          │
│ −                            │                     │
│                              │ Telemark            │
│          Buskerud (0)        │ 16/12/2026          │
│                              │                     │
│                              │ Leverandør          │
│    Telemark (1)              │ leverandor01        │
│                              │                     │
│                Vestfold (1)  │ Periode             │
│                              │ 14/12 – 16/12       │
│                              │                     │
│                              │ Forventet forbruk   │
│                              │ Høyere              │
│                              │                     │
│ Leaflet | Kartverket         │ [ Alle fylker ]     │
└───────────────────────────────┴─────────────────────┘

Fylke [ Alle fylker                         ▾ ]
```

Kartet får omtrent 65 % av tilgjengelig bredde på større skjermer. På mobil plasseres meldingene under kartet.

## 2. Teknisk grunnlag

- Bruk Leaflet 1.9.4 med tilhørende CSS.
- Bruk PinSearch 1.0.5 med tilhørende CSS og norsk søkefelt. Lås versjonen for å unngå uventede oppdateringer.
- Lagre et lokalt GeoJSON-utvalg med de tre fylkene.
- Dokumenter kartgrunnlag, bearbeiding, kreditering og programvarelisenser før bruk.
- Behold prosjektets enkle design med tydelige fylkesgrenser, markører og synlig valgt fylke.

## 3. Kartets funksjonalitet

- Vise alle tre fylkene samtidig ved innlogging.
- Tillate zoom og panorering.
- Vise én søkbar markør per fylke med antall meldinger for valgt dato.
- Gjøre både fylkesflaten og markøren klikkbar.
- Fremheve valgt fylke med tydelig omriss og tekst.
- Vise alle aktuelle meldinger separat i resultatfeltet.
- Beholde datoen ved fylkesbytte.
- Gi mulighet til å gå tilbake til alle fylker.
- Beholde tekstoversikten og manuelt fylkesvalg dersom kartet er utilgjengelig.

## 4. Gjenbruk av arbeidet fra dag 3

Ditt eksisterende datofilter beholdes uendret.

I [public/index.php:98–99](public/index.php#L98-L99) har vi allerede resultatet vi trenger.

```php
$treff = filtrerDato(lesMeldinger(), $dato);
$grupper = grupperEtterFylke($treff, $verdier['fylke']);
```

Vi utvider flyten slik at kartet får antall meldinger per fylke fra `$treff`, mens tekstoversikten fortsatt bruker `$grupper`.

```text
              CSV
               ↓
         filtrerDato()
               ↓
             $treff
               │
      ┌────────┴─────────┐
      ↓                  ↓
 Alle fylker       Valgt fylke
      ↓                  ↓
 Kartmarkører      Meldingsoversikt
```

Dermed kan leseren velge Telemark og samtidig se at Vestfold har en melding.

Eksisterende tilgangskontroll og GET-parametrene `dato` og `fylke` beholdes. Ingen ny offentlig meldings-API er nødvendig.

## 5. Arbeidsrekkefølge

Vi gjennomfører én avgrenset deloppgave om gangen.

| Del | Oppgave | Stoppunkt |
|---|---|---|
| 1 | Kartgrunnlag, lisenser og dokumentasjon | Du gjennomgår valgene |
| 2 | Leaflet med geografiske fylkesgrenser og stor kartflate | Du vurderer kart og plassering |
| 3 | Koble Telemark til datofilter og meldingsoversikt | Du tester første fylkesflyt selv |
| 4 | Koble til Buskerud og Vestfold med markører og antall | Du sammenligner fylkene |
| 5 | Implementere PinSearch og tastaturbetjening | Du tester søk og navigasjon |
| 6 | Helhetlig testing og dokumentasjon | Begge leserkontoene er kontrollert |

Ved mottatt endringsbestilling vurderes konsekvensene før neste deloppgave påbegynnes.

## 6. Testgrunnlag

Forventede resultater med testgrunnlaget fra dag 3.

| Dato | Buskerud | Telemark | Vestfold |
|---|---:|---:|---:|
| 14/12/2026 | 0 | 1 | 1 |
| 15/12/2026 | 0 | 1 | 1 |
| 16/12/2026 | 0 | 1 | 1 |
| 17/12/2026 | 0 | 0 | 1 |

I tillegg testes følgende.

- Samsvar mellom kart, markører og tekstoversikt.
- Flere samtidige meldinger i samme fylke.
- Søk, museklikk og tastaturnavigasjon.
- Ugyldig dato og utilgjengelige kartressurser.
- Små skjermer og 200 % forstørring.
- Begge leserkontoene og avvisning av leverandør.

## 7. Dokumentasjon og forutsetninger

Arbeidslogg for dag 4, testlogg, systemdokumentasjon, brukerveiledning, sikkerhetsvurdering og kilder oppdateres fortløpende. Begge planversjonene bevares.

Utformingen med sidefelt, rent fylkeskart og én markør per fylke er foreløpige anbefalinger fra Codex. Kandidaten bestemmer den endelige rapportflyten.
