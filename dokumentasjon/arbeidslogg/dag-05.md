# Arbeidslogg for torsdag 17. desember 2026

[Avslutning av dag 4](dag-04.md#dagsavslutning-16-desember-2026) · [Statistikkplan, versjon 2](../planer/2026-12-16-dag-04-statistikk-v2.md) · [Testlogg for kart og diagram](../testlogg.md#kart-og-diagram-på-statistikksiden)

## Oppstart

**Kandidatens ønske.** Starte dag 5. Kandidaten har ennå ikke valgt dagens første oppgave.

**Codex.** Gjennomgikk dagsavslutningen, statistikkplanen og testloggen for å finne ut hvilke kontroller som gjenstår. Opprettet `dokumentasjon/arbeidslogg/dag-05.md`. Sandkassen feilet ved oppstart. Med godkjent tilgang fikk Codex lest prosjektstatusen.

**Forventet ved oppstart.** Arbeidsområdet er rent etter avslutningen av dag 4.

**Faktisk resultat.** Git viste ingen lokale filendringer før loggen ble opprettet. Siste commit var `3dbfdb6`. Alle åtte deler av statistikkplanen er gjennomført. Ingen funksjonstester er kjørt på dag 5.

## Forslag fra Codex til første kontroll

Begge leserkontoene ble prøvd i en isolert kopi på dag 4. På portalserveren ble tallene kontrollert direkte fra filene. Sammenlign derfor meldingsoversikten og statistikken for Telemark 16. desember 2026 med hver av de to leserkontoene på portalserveren.

**Forventet med gårsdagens data.** Begge lesere ser fem meldinger. Normalforbruket er 20 000 kWh og forventet forbruk er 22 000 kWh. Avviket er +2 000 kWh (+10 %).

**Status.** Ikke utført. Kandidatens egen gjennomgang og kontroll med skjermleser og nettleserens egen zoom gjenstår også.

## Del 1 – Statistikk på utviklingsserveren

**Kandidatens prioritering.** Følg dagsplanen uten faste klokkeslett. Prøv statistikken med begge leserne først. Bruk en separat testkopi til innsendinger for å bevare demogrunnlaget. Prioriter deretter feil i tall, tilgang og navigasjon, tilgjengelighet, dokumentasjon og øving. Fredagens gjennomkjøring på jobb-PC, PDF-eksport og levering ligger utenfor dagens arbeid.

**Codex.** Kjørte [T67–T69](../testlogg.md#dag-5--utviklingsserveren) med Chromium og Playwright mot portalens HTTPS-adresse. Logget ut mellom kontoene og sammenlignet sjekksummene for begge CSV-filene før og etter. Oppdaterte denne loggen og testloggen. Ingen endring i statistikkplanen eller programkoden.

**Forventet.** Begge lesere får tallene fra oppstarten. Et fylkesvalg beholder perioden og avgrenser diagram og tabell. En tom periode gir beskjed.

**Faktisk.** Begge lesere fikk fem meldinger og +10 % i Telemark 16. desember. Tre av fire leverandører oppga kWh. Kartvalget beholdt 14.–20. desember og ga 60 000 mot 66 000 kWh i både diagram og tabell. Perioden 1.–7. februar 2027 var tom. Begge CSV-filene var uendret.

**Gjenstår.** Kandidatens personlige gjennomgang er ikke registrert. Neste del er innsending og tilgang i testkopien.

## Del 2 – Innsending, oppslag og tilgang

**Kandidatens valg.** Kontroller at den opprinnelige flyten fortsatt virker etter endringsbestillingen. Nye meldinger skal bare sendes i testkopien.

**Codex.** Opprettet en midlertidig HTTPS-kopi med egne kontoer og egen lagring. Valgte Telemark 1.–3. mars 2027 for å unngå overlapp med demomeldingene. Oppdaterte denne loggen og [testloggen](../testlogg.md#dag-5--testkopien).

**Forventet.** Én gyldig melding skal finnes på begge grensedatoer. Ugyldige datoer og feil rolle skal avvises uten å legge til rader.

**Faktisk.** T70–T73 besto. Begge lesere fant meldingen bare innenfor perioden på de prøvde datoene. Feil datoer ga HTTP 422 og feil rolle ga 403. Kopien fikk én rad i tillegg til overskriften. Begge CSV-filene på utviklingsserveren var uendret. Testkopien ble fjernet etter kontrollen. De fem PHP-testprogrammene besto.

**Prioritering.** Ingen påviste feil i tall, tilgang eller navigasjon i disse prøvene. Gå videre med tilgjengelighet. Kandidatens egen test er ikke registrert.

## Del 3 – Tilgjengelighet

**Codex.** Fulgte kandidatens prioritering av tastatur, nettleserzoom og en kort skjermleserprøve da hovedflyten virket. Brukte en virtuell skjerm og verktøy pakket ut i en midlertidig mappe. Justerte stien til tastaturverktøyet i den lokale testkopien av Xvfb. Første forsøk med Orca stoppet fordi utdata ikke kunne åpnes. En rørledning for taleutdata løste dette. Oppdaterte denne loggen og [T74–T75](../testlogg.md#nettleserzoom-og-skjermleser).

**Forventet.** Fylkesvalget virker ved 200 % nettleserzoom og skjermleseren identifiserer sentrale kontroller.

**Faktisk.** Kartvalget beholdt perioden uten vannrett siderulling. Orca identifiserte blant annet startdato, valgt fylke, søkeknapp og kartområde. Ingen retting i portalen var nødvendig ut fra disse prøvene.

**Gjenstår.** Kandidatens egen utprøving. Codex kontrollerte generert taletekst. Lydgjengivelse og full tabellnavigasjon er uprøvd.
