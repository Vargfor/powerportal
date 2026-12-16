[Arbeidslogg for dag 4](../arbeidslogg/dag-04.md) · [Neste versjon](2026-12-16-dag-04-fylkeskart-v2.md)

# Dag 4 – Første kartkobling for Telemark

## Mitt forslag

La kartet fungere som en ekstra måte å betjene det eksisterende søkeskjemaet på.

Når leseren klikker på Telemark, skal kartet velge Telemark i den eksisterende nedtrekkslisten og sende inn skjemaet automatisk. Datofeltet beholdes urørt.

## Slik blir flyten

```text
Leseren velger 16/12/2026
             ↓
Klikker på Telemark i kartet
             ↓
Eksisterende fylkesvalg settes til Telemark
             ↓
Eksisterende søkeskjema sendes inn
             ↓
        validerSok()
             ↓
        filtrerDato()
             ↓
     grupperEtterFylke()
             ↓
Eksisterende tekstoversikt viser meldingen
```

## Minste nødvendige endring

- Legg inn et enkelt kart med Telemark som første klikkbare fylke i `template/oversikt.php`.
- Bruk en liten JavaScript-funksjon som setter fylkesvalget og sender inn skjemaet med `requestSubmit()`.
- Behold det manuelle fylkesvalget slik at oversikten fortsatt fungerer uten JavaScript.
- Sørg for at Telemark kan velges med tastatur og har synlig fokus og valgt tilstand.

Eksisterende PHP-kode, datofilter, CSV-lesing og tilgangskontroll beholdes uendret.

Kartgrunnlag er foreløpig ikke valgt i prosjektet. Utgiver, datasett, lisens og kreditering avklares og dokumenteres før geografiske kartdata tas i bruk.

## Din første gjennomgang

| Valgt dato | Handling | Forventet resultat |
|---|---|---|
| 14/12/2026 | Klikk Telemark | Meldingen vises. |
| 16/12/2026 | Klikk Telemark | Meldingen vises fortsatt. |
| 17/12/2026 | Klikk Telemark | Ingen meldinger for valgt dato. |
| 17/12/2026 | Velg alle fylker manuelt | Vestfold-meldingen vises. |

Kontroller også at datoen beholdes når du endrer den og klikker direkte på Telemark uten først å trykke «Vis meldinger».

**Stoppunkt:** Du prøver Telemark selv før vi kobler til Buskerud og Vestfold.
