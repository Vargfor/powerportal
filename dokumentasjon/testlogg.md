# Testlogg for dag 2

Bruk isolerte testdata. Noter dato, hvem som testet og Git-versjon ved hver gjennomføring. Ta vare på tidligere resultater ved ny test. Hold passord, økt-ID og CSRF-token utenfor loggen.

## Kandidatens tre kontroller

1. **T01** – Noter om filen finnes og antall rader før innsending. Følg [brukerveiledningen](brukerveiledning.md). Sammenlign den nye raden med [CSV-eksemplet](systemdokumentasjon.md).
2. **T02** – Behold samme fylke og endring. Velg 16. desember som start og 14. desember som slutt. Kontroller feilmeldingen og sammenlign hele CSV-filen før og etter.
3. **T03** – Prøv innsending direkte med en aktiv leserøkt og gyldig CSRF-token for økten. Kontroller at det er rollen som gir avslag. En skjult knapp eller avvist CSRF-token alene dokumenterer ikke rollekontroll.

Ved avvist innsending skal filen være uendret. Hvis den manglet på forhånd, skal den fortsatt mangle. Kontroller ugyldige felt på serveren selv når nettleseren stopper vanlig innsending.

## Resultater

| ID | Test | Forventet resultat | Faktisk resultat | Status | Retting eller merknad |
|---|---|---|---|---|---|
| T01 | Send inn Telemark-meldingen som leverandør | Én korrekt CSV-rad | — | Ikke kjørt | — |
| T02 | Velg sluttdato før startdato | Feilmelding og uendret CSV | — | Ikke kjørt | — |
| T03 | Forsøk direkte innsending som leser | HTTP 403 og uendret CSV | — | Ikke kjørt | — |
| T04 | Forsøk innsending uten innlogging | Ingen lagring | — | Ikke kjørt | — |
| T05 | Send inn ugyldig fylke | Avvist | — | Ikke kjørt | — |
| T06 | Oppgi 31. februar | Avvist | — | Ikke kjørt | — |
| T07 | Bruk samme start- og sluttdato | Godkjent | — | Ikke kjørt | — |
| T08 | Oppdater siden etter innsending | Ingen duplikat | — | Ikke kjørt | — |
| T09 | Forsøk å åpne CSV-filen direkte via nettleseren | Ingen tilgang til innholdet | — | Ikke kjørt | — |
| T10 | Gjennomfør skjemaet med tastatur | Alle kontroller er tilgjengelige | — | Ikke kjørt | — |
| T11 | Send inn uten gyldig CSRF-token | Avvist | — | Ikke kjørt | — |
| T12 | Logg ut og forsøk å åpne skjemaet igjen | Krever innlogging | — | Ikke kjørt | — |
