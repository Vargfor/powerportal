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

## Del 4 – Dokumentasjon

**Kandidatens ønske.** Forklar CSV-overgangen, beregningene, veien fra meldinger til statistikk og hvilke tilganger som er prøvd. Skill egen gjennomgang fra Codex sine tester.

**Codex.** Testresultatene fra del 1–3 er lagret i `259dee2`. Utvidet [systemdokumentasjonen](../systemdokumentasjon.md#overgang-fra-fem-til-åtte-felt) med betydningen av tomme felt og et [regneeksempel](../systemdokumentasjon.md#regneeksempel-for-telemark-16-desember-2026). Oppdaterte [brukerveiledningen](../brukerveiledning.md#sammenlign-meldingene-med-statistikken) og knyttet [sikkerhetsvurderingen](../sikkerhetsvurdering.md#risiko-og-kontroller-for-meldinger) til tilgangstestene i riktig miljø.

**Forventet.** Eksemplet skal kunne etterregnes fra de fiktive meldingene og stemme med T67.

**Faktisk.** Kontrollerte radene for Telemark 16. desember i begge CSV-filene. To meldinger uten kWh kom fra én leverandør. De tre andre oppga henholdsvis 10 000 mot 12 000, 6 000 mot 6 600 og 4 000 mot 3 400 kWh. Tallene stemte. En separat sletting av `template/welcome.php` ble holdt utenfor dokumentasjonsarbeidet.

## Del 5 – Forberedelser til fremføring

**Kandidatens mål.** Øve høyt på oppgave 1 innenfor 10–15 minutter. Vise innsending, oppslag, statistikk og kart i oppgave 2 og forklare valget etter kundens endringsbestilling.

**Codex.** Foreslo en disposisjon på omtrent 12 minutter i [notatene til oppgave 1](../oppgave-1-notater.md). Laget [demoguiden til oppgave 2](../oppgave-2-demo.md) med marsmeldingen i testkopien, regnestykket for Telemark og begrunnelsen for å flytte kartet. Veiledningene fra del 4 og øvingsmateriellet er lagret i `13c283e`.

**Forventet.** Eksemplene skal samsvare med de gjennomførte prøvene. Det skal være mulig å vise portalen uten å endre demogrunnlaget.

**Faktisk.** T67–T69 dekker oppslagene på utviklingsserveren. T70–T73 dekker innsending og oppslag i testkopien. Codex kontrollerte 79 lokale lenker i fag- og øvingsdokumentene og denne loggen før siste loggføring. Git-kontrollen av de lagrede dokumentene besto. Dagens midlertidige testmiljø ble fjernet. Bruk en egen testkopi ved ny innsending.

**Gjenstår for kandidaten.** Velge egne anonymiserte eksempler fra læretiden, øve høyt med tidtaking og gjennomføre demoen selv. Ingen egen gjennomgang er registrert for kandidaten. Gjennomkjøring på jobb-PC, siste fil- og lenkesjekk, PDF-eksport og levering er satt av til fredag.
