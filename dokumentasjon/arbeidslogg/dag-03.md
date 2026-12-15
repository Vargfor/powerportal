# Arbeidslogg for tirsdag 15. desember 2026

[Plan for dag 3](../planer/2026-12-15-dag-03-meldingsoversikt.md) · [Testlogg](../testlogg.md#dag-3--meldingsoversikt)

## Del 1 – Dokumentasjon og testgrunnlag

**Mål og kandidatens valg.** Begge lesere skal kunne finne samme innsendte melding på riktig dato og i riktig fylke. Kandidaten valgte dagens dato i Norge og alle fylker ved innlogging. Leserne skal kunne søke på alle gyldige datoer og se hver melding med leverandør-ID, periode og forventet endring, gruppert etter fylke. Toårsgrensen gjelder fortsatt ved innsending. Kandidaten skriver datofilteret selv.

**Prioritering.** Kartet flyttes til en senere dag. Først testes tekstoversikten med de tre eksisterende meldingene. T20 gjelder bare Telemark, siden Vestfold har en melding hele desember. T21 kontrollerer samme dato for alle fylker.

**Codex.** Lagret dagsplanen, opprettet denne loggen og registrerte T13–T32 i `dokumentasjon/testlogg.md`. Utgangspunktet var `adeb063` og PHP 8.4.27 CLI. Sandkassen feilet ved oppstart. En godkjent lesekontroll utenfor sandkassen bekreftet versjon og testgrunnlag.

**Kontroll.** Forventet to perioder i Telemark og én i Vestfold. Fant alle tre med fylke, datoer og forventet endring som i planen. CSV-filen ble bare lest. T13 med den nye lesefunksjonen og kandidatens egen gjennomgang gjenstår.

**Git.** `6bd7654`. Planteksten stemte med den fremlagte planen. Git fant ingen formateringsfeil.

## Del 2 – Lese meldinger fra CSV

**Codex.** Utvidet `lib/lagring.php` og `tester/lagring.php`. Oppdaterte systemdokumentasjonen, sikkerhetsvurderingen, kildene og testloggen. Skrivefunksjonen er uendret. Leseren kontrollerer alle radene før den leverer data. Den eldre Telemark-perioden viser hvorfor lagrede meldinger må kunne leses uavhengig av toårsgrensen for nye innsendinger.

**Teknisk valg.** Codex valgte delt lås uten venting for å unngå at oversikten blir stående hvis en skriver holder låsen. Ved konflikt må leseren prøve igjen. Anbefalingen fra dag 2 om en tidsgrense for skriving er fortsatt åpen.

**Kontroller.** Forventet tre uendrede meldinger og ingen delvis oversikt ved feil. T13 og T32 besto. T28 besto i PHP, mens feilmeldingen i portalen gjenstår. Begge endrede PHP-filer besto syntakskontroll. Begge testprogrammene og `git diff --check` besto. Se [testloggen](../testlogg.md#dag-3--meldingsoversikt). Sandkassen feilet ved oppstart også for testene. De ble kjørt med godkjent tilgang utenfor sandkassen.

**Gjenstår.** Kandidatens gjennomgang og datofilteret, deretter tilkobling og nettlesertester.

**Git.** `d6dc010` inneholder CSV-lesingen, testene og dokumentasjonen for del 2.

## Del 3 – Testgrunnlag for kandidatens datofilter

**Codex.** Beskrev grensesnittet i `lib/oversikt.php` og la elleve faste eksempler i `tester/oversikt.php`. Oppdaterte testlogg, kilder og brukerveiledning. Testen bruker bare fiktive meldinger i minnet. Den kontrollerer datoer på tvers av fylkene, slik at kandidaten kan teste funksjonen uavhengig av nettsiden.

**Kontroll.** Forventet gyldig PHP og en tydelig beskjed om manglende funksjon. Begge filer besto syntakskontroll. Testprogrammet ga forventet beskjed og avslutningskode 2. Ingen filtertester er kjørt. Sandkassen feilet ved oppstart og kontrollene ble kjørt med godkjent tilgang utenfor den.

**Stoppunkt.** Kandidaten skriver og tester `filtrerDato`. Egen gjennomgang og testing er ikke registrert. Oversikten er fortsatt en midlertidig side. Del 4 og 5 gjenstår.

### Gjennomgang av kandidatens datofilter

Kandidaten skrev `filtrerDato` i `lib/oversikt.php` og ba om en vurdering. Codex gjennomgikk funksjonen uten å endre den. Testgrunnlaget ligger i `898f261`. Kandidatens kode var en lokal endring ved kontrollen.

**Forventet.** Alle elleve eksempler skal gi riktige meldinger i opprinnelig rekkefølge, inkludert begge grensedagene.

**Faktisk.** Syntakskontrollen og alle elleve eksempler besto. `git diff --check` meldte om ekstra tomlinjer på slutten av filen. Codex oppdaterte denne loggen og `dokumentasjon/testlogg.md`. Kandidatens egen test er ikke bekreftet. Tilkobling til oversikten og testene i portalen gjenstår.
