[Arbeidslogg for dag 4](../arbeidslogg/dag-04.md#endringsbestilling--statistikk) · [Forrige versjon](2026-12-16-dag-04-statistikk.md)

# Revidert statistikkplan – versjon 2

## 1. Kartet viser dager med forhøyet forbruk

Hovedtallet i hvert fylke blir **antall unike dager med meldt høyere forbruk i valgt periode**.

| Fylke | Antall meldinger | Dager med økning | Tall på kartet |
|---|---:|---:|---:|
| Telemark | 12 | 5 | **5** |
| Buskerud | 8 | 3 | **3** |
| Vestfold | 15 | 7 | **7** |

Når leseren klikker på tallet, zoomer kartet inn og viser leverandørene og detaljene.

```text
Telemark

Valgt periode          14.–20. desember
Dager med økning       5 av 7
Dager med nedgang      2 av 7
Antall meldinger       12
Antall leverandører    3
```

Fylker uten datagrunnlag vises med en strek, slik at de kan skilles fra fylker med rapporterte data og null dager med økning.

## 2. Leverandøren bestemmer om meldingen er en korrigering

Innmeldingsskjemaet får et nytt valg.

```text
☐ Dette er en korrigering av tidligere melding

Korrigeringen erstatter tidligere opplysninger
fra samme leverandør i samme fylke på datoene
som overlapper.
```

Ved vanlig innsending beholder vi den tidligere avtalte regelen. Ved korrigering erstattes både retning og forbrukstall for de aktuelle datoene.

### Konkret testtilfelle

Leverandør A sender følgende meldinger for Telemark.

| Melding | Periode | Retning | Normal | Forventet |
|---|---|---|---:|---:|
| Opprinnelig | 14.–16. desember | Høyere | 10 000 | 12 000 |
| Korrigering | 15. desember | Lavere | Ikke oppgitt | Ikke oppgitt |

Forventet resultat i statistikken:

| Dato | Retning | Normal | Forventet |
|---|---|---:|---:|
| 14. desember | Høyere | 10 000 | 12 000 |
| 15. desember | Lavere | – | – |
| 16. desember | Høyere | 10 000 | 12 000 |
| **Sum** | | **20 000** | **24 000** |

Resultatet blir dermed:

- 2 dager med høyere forbruk.
- 1 dag med lavere forbruk.
- 4 000 kWh forventet økning.
- 20 % forventet økning for dagene med forbrukstall.

Begge meldingene beholdes i historikken. Korrigeringen påvirker bare den overlappende datoen.

### Konsekvens for CSV

Vi trenger ytterligere ett felt i det planlagte CSV-formatet.

```text
leverandor_id
fylke
fra_dato
til_dato
endring
normal_kwh
forventet_kwh
korrigering
```

Eksisterende meldinger behandles som ordinære meldinger uten kWh.

## 3. Vis datagrunnlaget for statistikken

Statistikksiden får en tydelig oppsummering.

```text
Forbruksstatistikk – Telemark
14.–20. desember 2026

Normalforbruk                    140 000 kWh
Forventet forbruk                154 000 kWh
Forventet avvik                  +14 000 kWh
Prosentvis avvik                       +10 %

Datagrunnlag
3 av 5 leverandører oppga kWh.
```

Jeg anbefaler også at vi viser hvor mange dager som har forbrukstall, siden en leverandør kan ha rapportert kWh for bare deler av perioden.

### Manglende verdier og nullforbruk

| Normalforbruk | Forventet | Avvik | Prosent |
|---:|---:|---:|---|
| 10 000 kWh | 12 000 kWh | +2 000 kWh | +20 % |
| 0 kWh | 500 kWh | +500 kWh | Kan ikke beregnes |
| 0 kWh | 0 kWh | 0 kWh | Kan ikke beregnes |
| Mangler | Mangler | – | – |

Normalforbruk og forventet forbruk skal alltid beregnes fra de samme leverandørene og datoene.

## 4. Utvidet testgrunnlag

Disse testene legges inn i planen i tillegg til de tidligere avtalte testene.

| Test | Forventet resultat |
|---|---|
| Fem meldinger om økning samme dato | Én dag med økning på kartet |
| Vanlig overlappende melding uten kWh | Tidligere kWh beholdes |
| Korrigering med motsatt retning uten kWh | Tidligere retning og kWh erstattes |
| Korrigering av én dag i en tredagersperiode | Bare den aktuelle dagen endres |
| Korrigering fra en annen leverandør | Andre leverandørers meldinger forblir uendret |
| Tre av fem leverandører oppgir kWh | Datagrunnlaget viser 3 av 5 |
| Samlet normalforbruk er null | Avvik i kWh vises, prosent kan ikke beregnes |
| Ingen leverandører oppgir kWh | Retningsstatistikk vises fortsatt |

## 5. Videre arbeidsrekkefølge

Vi beholder statistikken som hovedprioritet.

1. Dokumentere endringsbestillingen og revidert plan.
2. Lage testgrunnlaget for opptelling, korrigeringer og kWh.
3. Implementere statistikkberegningene.
4. Utvide innmeldingsskjemaet og gjennomgå det sammen.
5. Tilpasse CSV-lagringen.
6. Opprette de fem fiktive leverandørene.
7. Bygge og teste statistikksiden.
8. Flytte kartet til statistikksiden og implementere fylkestall og markørgruppering.

**Min anbefaling er å holde kartarbeidet på pause frem til statistikkberegningene er testet.** Da vet vi at tallene kartet senere skal presentere, er korrekte.

Ingen prosjektfiler er endret. Vi er fortsatt i planleggingsfasen.
