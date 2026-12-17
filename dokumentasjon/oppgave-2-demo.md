# Oppgave 2 – vis Powerportal for nemnda

**Start med behovet.** Leverandørene melder hva de forventer at kundene vil bruke. Leserne skal kunne finne en enkelt melding og se når og hvor det ofte er meldt høyere forbruk.

## 1. Følg én melding i testkopien

Bruk en egen testkopi til innsending. Utviklingsserveren har et fast eksempel i desember som endres hvis du sender inn nye meldinger for samme periode.

1. Logg inn som leverandør i testkopien. Velg **Telemark**, **01/03/2027** til **03/03/2027** og **Høyere enn vanlig**. Skriv `1000` og `1100` kWh per dag. Send inn én gang og vis kvitteringen.
2. Logg ut og bytt til en leser. Finn meldingen i **Meldingsoversikt** både 1. og 3. mars. Vis at 4. mars gir tomt treff med dette testgrunnlaget. Forklar at datofilteret tar med begge grensedatoer.
3. Gå tilbake til 3. mars og velg **Statistikk**. Dato og fylke følger med. Velg deretter **Alle fylker** og hent 1.–3. mars. Velg Telemark på kartet. Vis samme periode i diagrammet og uketabellen. Tre dager gir 3 000 mot 3 300 kWh, altså +300 kWh og +10 %.

Hvis du bare har utviklingsserveren tilgjengelig, vis skjemaet uten å sende inn. Bruk de eksisterende meldingene i neste del.

## 2. Regn ut én dag på utviklingsserveren

Logg inn som `fornybar01`. Søk på **Telemark 16/12/2026** i meldingsoversikten. Velg **Statistikk**. Samme oppslag med `statlig01` gir samme resultat.

> Her har vi fem meldinger fra fire leverandører. To meldinger er fra samme leverandør og mangler forbrukstall. Derfor bygger regnestykket på tre leverandører.

- Normalt forbruk er 10 000 + 6 000 + 4 000 = **20 000 kWh**.
- Forventet forbruk er 12 000 + 6 600 + 3 400 = **22 000 kWh**.
- Forskjellen er 2 000 kWh. Del 2 000 på 20 000 og gang med 100. Det gir **+10 %**.

Hvis nemnda spør om én leverandør kan melde nedgang samtidig som summen øker, vis [de tre bidragene](systemdokumentasjon.md#regneeksempel-for-telemark-16-desember-2026). Fjellstrøms økning på 600 kWh og Midtmark Krafts nedgang på 600 kWh opphever hverandre. Grenland Energi står for nettoøkningen.

## 3. Vis hvorfor kartet ble flyttet

> Kunden ville se når og hvor det ofte var meldt høyere forbruk. Derfor valgte jeg å flytte kartet fra meldingsoversikten til statistikksiden. Her kan leseren velge et fylke og sammenligne tallene uten å skrive inn perioden på nytt.

Velg **Alle fylker** og hent **14/12/2026** til **20/12/2026**. Velg tallet **7** i Telemark. Pek på datoene, diagrammet og uketabellen.

- Sju ulike dager har meldt økning. Flere meldinger samme dag gir fortsatt bare én dag med økning.
- Tre dager har kWh. De gir 60 000 normalt og 66 000 forventet. En melding uten tall bidrar til dagstallet.
- Velg **Alle fylker** og prøv **01/02/2027** til **07/02/2027**. Forklar at manglende meldinger betyr at vi mangler grunnlag for å anslå forbruket.

Hvis kartet uteblir, bruk fylkesvalget og vis de samme tallene i diagrammet og tabellen. Avslutt med **Logg ut**.

## Vær klar til å forklare egen innsats

Vis datofilteret i [lib/oversikt.php](../lib/oversikt.php). Forklar hvordan du avgjorde hvilke datoer som skulle være med, og hvorfor du prioriterte statistikk etter endringsbestillingen. Bruk [arbeidsloggen](arbeidslogg/dag-05.md) til å skille egne valg og prøver fra det Codex implementerte og testet.
