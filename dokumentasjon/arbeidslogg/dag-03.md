# Arbeidslogg for tirsdag 15. desember 2026

[Plan for dag 3](../planer/2026-12-15-dag-03-meldingsoversikt.md) · [Testlogg](../testlogg.md#dag-3--meldingsoversikt)

## Del 1 – Dokumentasjon og testgrunnlag

**Mål og kandidatens valg.** Begge lesere skal kunne finne samme innsendte melding på riktig dato og i riktig fylke. Kandidaten valgte dagens dato i Norge og alle fylker ved innlogging. Leserne skal kunne søke på alle gyldige datoer og se hver melding med leverandør-ID, periode og forventet endring, gruppert etter fylke. Toårsgrensen gjelder fortsatt ved innsending. Kandidaten skriver datofilteret selv.

**Prioritering.** Kartet flyttes til en senere dag. Først testes tekstoversikten med de tre eksisterende meldingene. T20 gjelder bare Telemark, siden Vestfold har en melding hele desember. T21 kontrollerer samme dato for alle fylker.

**Codex.** Lagret dagsplanen, opprettet denne loggen og registrerte T13–T32 i `dokumentasjon/testlogg.md`. Utgangspunktet var `adeb063` og PHP 8.4.27 CLI. Sandkassen feilet ved oppstart. En godkjent lesekontroll utenfor sandkassen bekreftet versjon og testgrunnlag.

**Kontroll.** Forventet to perioder i Telemark og én i Vestfold. Fant alle tre med fylke, datoer og forventet endring som i planen. CSV-filen ble bare lest. T13 med den nye lesefunksjonen og kandidatens egen gjennomgang gjenstår.
