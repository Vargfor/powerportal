# Arbeidslogg for mandag 14. desember 2026

## Planer for dag 2

- [Fra innlogging til trygg lagring i CSV](../planer/2026-12-14-dag-02-innsending-og-csv.md)
- [Fast rutine for lagring av planer](../planer/2026-12-14-dag-02-planlagring.md)

## Første arbeidsøkt – bevare planer og skille dem fra resultater

**Utgangspunkt.** Prosjektet hadde Git-historikk til og med `be16436`, Gimle som undermodul og en velkomstside. Codex fant ingen tidligere prosjektlogg eller lokal instruksfil i prosjektroten. PHP i kommandolinjen var versjon 8.4.27.

**Kandidatens valg.** Kandidaten ba om å lagre alle ferdige planer fra Plan Mode. Arbeidet deles opp slik at kandidaten kan gjennomgå og teste hver del. Kandidaten valgte fem CSV-felt med leverandør-ID fra innloggingen og skal selv skrive datofilteret. Git og kodegjennomgang er valgt som mulig eksempel til oppgave 1. Kandidaten velger selv sikkerhetshendelsen.

**Codex-bidrag.** Codex undersøkte startfilene, rutingen, øktstøtten og lagringsoppsettet i Gimle. Codex arkiverte begge planene ovenfor, opprettet [prosjektinstruksene](../../AGENTS.md) og startet denne loggen. Planene viser hva som var avtalt da de ble skrevet. Loggen viser hva som er gjort. Nye versjoner får egne filer slik at endringer i prioritering og testbehov kan spores.

**Avgrensning.** I Plan Mode kunne Codex bare lese prosjektet. Planene ble derfor lagret ved oppstart av implementeringen. Telemark-raden i dagsplanen er forventet testdata. Ingen melding er sendt inn.

**Gjenstår.** Kandidatens gjennomgang, innlogging, skjema, validering og CSV-lagring gjenstår. Ingen av portaltestene T01–T12 er kjørt.

**Kontroll utført av Codex.** Alle sju lokale lenker i de fire dokumentene peker til eksisterende filer. Dagsplanen inneholder T01–T12. CSV-eksemplet har fem kolonner i både overskriften og dataraden. Git fant ingen formateringsfeil med `git diff --cached --check` for planene og prosjektinstruksene.

**Git.** Commit `03f0a3e` inneholder begge planene og prosjektinstruksene. Arbeidsloggen følger i en egen commit.

## Del 1 – datastruktur og dokumentasjon

**Codex** opprettet [systemdokumentasjon](../systemdokumentasjon.md), [brukerveiledning](../brukerveiledning.md), [sikkerhetsvurdering](../sikkerhetsvurdering.md), [testlogg](../testlogg.md), [kilder](../kilder.md) og [notater til oppgave 1](../oppgave-1-notater.md) i commit `a03e4ee`. Forrige logg er lagret i `199d61c`.

Målet var å ha en fasit klar før første innsending. Codex sammenlignet CSV-eksemplet med dagsplanen og kontrollerte alle fem felt i begge rader, 18 lokale dokumentlenker og 12 planlagte tester. Ingen CSV-fil ble opprettet. Kandidatens egne eksempler fra læretiden gjenstår.

## Del 2 – innlogging og tilgangsstyring

**Kandidatens valg** var én leverandør og to lesere, med kontroll av tilgang på serveren. Kandidatens gjennomgang og egen testing er ikke registrert ennå.

**Codex** la til rutene i `public/index.php`, økt- og passordkontroll i `lib/tilgang.php` og opprettelse av fiktive kontoer i `cli/opprett-testkontoer.php`. Egne maler i `canvas/portal.php`, `template/innlogging.php` og `template/start.php` bruker norsk tekst, synlige etiketter og enkel utforming fra `public/portal.css`. Gimle ble ikke endret. Codex oppdaterte de fem fag- og testdokumentene for å skille fungerende innlogging fra planlagt meldingsflyt.

**Feil og retting.** Den første isolerte testen stoppet fordi sletting av øktkapselen manglet SameSite. Codex brukte de samme innstillingene som ved opprettelse og gjentok testen. Direkte HTTPS på lokal port 443 avviste tilkoblingen. Prosjektets konfigurerte HTTPS-adresse fungerte.

**Kontroller.** Seks PHP-filer besto syntakskontroll. Codex opprettet tre lokale testkontoer, kontrollerte passordhashene og prøvde begge rollesidene med hver konto. Resultater og avgrensning står i [testloggen](../testlogg.md). De private filene er utelatt fra Git.

**Gjenstår.** Kandidaten gjennomgår innloggingen. Neste del er meldingsskjemaet. Det skal gjennomgås før validering og CSV-lagring kobles på. T01–T12 er fortsatt åpne.

**Git.** Implementeringen av innlogging og rollesider ligger i `4abb4e7`.

**Kandidatens gjennomgang.** Kandidaten bekreftet at gjennomgang og testing av del 2 var gjennomført uten merknader. Enkeltkontroller ble ikke spesifisert. Resultatene fra Codex står separat i testloggen.

## Del 3 – meldingsskjema til gjennomgang

**Codex** koblet leverandørsiden i `public/index.php` til `template/melding.php`. Skjemaet viser fire obligatoriske felt. Kontoen vises som tekst slik at leverandøren ser hvem meldingen gjelder. Sendeknappen er deaktivert med en forklaring frem til gjennomgangen. `public/portal.css` gir synlig fokus og markerer valget med radioknapp, skriftvekt og bakgrunn.

**Kontroller.** Begge endrede PHP-filer besto syntakskontroll. Den første Chromium-pakken var for x86-64. Codex hentet ARM64-utgaven av nettleseren i en midlertidig mappe utenfor prosjektet. Skjemaet ble kontrollert med tastatur, to skjermbredder og alle tre testkontoene. [Testloggen](../testlogg.md) beskriver T10 og T12, hva som fungerte og hva som gjenstår. Ingen melding ble sendt eller lagret.

**Dokumentasjon.** Codex oppdaterte brukerveiledningen, systemdokumentasjonen, kildene og testloggen. Kandidaten gjennomgår skjemaet før neste del med servervalidering og CSV-lagring.

**Git.** Meldingsskjemaet til gjennomgang ligger i `2579199`.

## Tilpasning av datoformat i del 3

**Kandidatens valg.** Begge datofelt skal vise dag før måned med skråstreker, som i 14/12/2026. Nettleserens standardfelt hadde vist måned først.

**Codex** endret `template/melding.php`, opprettet `public/dato.js` og tilpasset `public/portal.css`. Tekstfeltene bruker fast datoformat. Kalenderen er tilgjengelig der nettleseren støtter den. Brukerveiledningen og systemdokumentasjonen beskriver endringen. I neste del skal serveren tolke dag først og konvertere gyldige datoer til det avtalte CSV-formatet før lagring.

**Kontroll.** PHP og JavaScript besto syntakskontroll. Første skjermbilde ved 320 piksler viste avkortet knappetekst. Codex justerte bredden og gjentok kontrollen i Chromium. Begge språkinnstillingene ga samme datoformat. Se [testloggen](../testlogg.md). Ingen innsending eller lagring ble aktivert.

**Git.** Datoendringen ligger i `d88fc13`.

**Kandidatens tilbakemelding.** Kandidaten bekreftet at datotesten nå fungerte. Dette gjelder datoformatet i skjemaet.

## Del 4 – servervalidering

**Codex** la til en egen POST-behandling for leverandører i `public/index.php`. Etter rolle- og CSRF-kontroll sjekker `lib/melding.php` feltverdier, kalenderdatoer og rekkefølge. Gyldige datoer gjøres om til CSV-format. Avsenderen kommer fra økten. `template/melding.php` beholder utfylte verdier og viser feil ved riktig felt. Knappen heter «Kontroller melding» mens lagring gjenstår.

**Kontroll og dokumentasjon.** Codex testet PHP-koden, alle tre kontoene over HTTPS, tastaturnavigasjon og retting av sluttdato i Chromium. Resultatene står i [testloggen](../testlogg.md). `tester/melding.php` gjør feltkontrollene repeterbare. Systemdokumentasjon, brukerveiledning, sikkerhetsvurdering og kilder er oppdatert.

**Gjenstår.** Kandidaten prøver valideringen. CSV-lagring er neste del. Kandidatens tre kontroller av lagrede data, avvist periode og lesertilgang står fortsatt åpne.

**Git.** Servervalidering og PHP-test ligger i `b441ee8`. Codex kjørte `php tester/melding.php` med godkjent resultat.

## Forbedring under testing – toårsgrense

**Kandidatens initiativ.** Under gjennomgangen av del 4 påpekte kandidaten at datoer kan ha riktig format og likevel ligge for langt tilbake eller frem i tid. Kandidaten foreslo en grense på to år i begge retninger og ba om at den ble innført. Dette reduserer risikoen for at et feiltastet årstall gir en misvisende rapport.

**Prioritering.** Endringen ble lagt inn i servervalideringen før CSV-lagring. Begge feltene skal kontrolleres mot dagens dato i Norge, og begge grensedatoer skal godtas. Endringen påvirker skjema, validering og tester. Den endrer verken CSV-format eller kandidatens oppgave med datofilteret.

**Codex-bidrag.** Codex endret `lib/melding.php`, `public/index.php`, `template/melding.php` og `public/dato.js` slik at serveren og begge kalenderne bruker samme intervall. Codex valgte 28. februar som grense i begge retninger når dagens dato er 29. februar. Brukerveiledning, systemdokumentasjon og sikkerhetsvurdering ble oppdatert.

**Kontroller.** Codex utvidet `tester/melding.php` med faste testdatoer og kontrollerte grensedatoer, skuddår, norsk midnatt og begge feltene hver for seg. Chromium og direkte HTTPS-kall bekreftet at grensedatoene godtas og datoer utenfor avvises. Se [testresultatene](../testlogg.md#grensetester-for-meldingsdatoer). Kandidatens egen test av den nye regelen og del 5 med CSV-lagring gjenstår.

**Dokumentasjonsrutine.** Kandidaten ba om at alle etterspurte endringer dokumenteres fortløpende uten spørsmål om dokumentasjon hver gang. Codex la dette inn i [prosjektinstruksene](../../AGENTS.md).

**Git.** Implementeringen og grensetestene ligger i `26733a6`.

## Del 5 – lagring av meldinger

**Kandidatens bestilling.** Kandidaten ba om neste del av dagsplanen. Målet var å lagre én gyldig melding med de fem avtalte feltene og bevare eksisterende data ved avslag.

**Codex-bidrag.** Codex koblet «Send inn melding» i `template/melding.php` og `public/index.php` til `lib/lagring.php`. CSV-filen opprettes ved første gyldige innsending. Eksklusiv fillås beskytter skrivingen. Etter lagring får brukeren en bekreftelse via omdirigering. Codex la til en engangskode slik at dobbeltklikk eller et gammelt kontrollskjema ikke gir en ekstra rad. Ved lagringsfeil beholdes feltene.

**Kontroller.** Codex laget `tester/lagring.php` og kjørte begge PHP-testene. I en midlertidig prosjektkopi ble innholdet i CSV-filen sammenlignet før og etter gyldige og avviste innsendinger. Samtidige skrivere og manglende skrivetilgang ble prøvd. Første nettlesertest tok med engangskoden i sammenligningen av meldingsfelt. Testen ble rettet. Etter et tidsavbrudd ved utlogging ble filkontrollen isolert i en anonym nettleserøkt. Hele flyten besto ved ny kjøring. Se [testloggen](../testlogg.md#tester-av-meldingsflyten-med-lagring).

**Dokumentasjon og videre arbeid.** Systemdokumentasjon, brukerveiledning, sikkerhetsvurdering, kilder og testlogg er oppdatert. Codex skrev ingen meldinger i portalens egen CSV-fil. Kandidatens gjennomgang, egne kontroller T01–T03 og kontroll av direkte filtilgang etter første lagring gjenstår. Datofilteret er fortsatt kandidatens egen oppgave.

**Git.** CSV-lagringen og PHP-testen ligger i `1770f5f`.

## Oppfølging etter kandidatens test av del 5

Kandidaten bekreftet at testene fungerte som forventet. Dagens tekniske mål om lagring av en gyldig melding er nå bekreftet i portalen.

Codex kontrollerte CSV-filen uten å endre den. Den avtalte eksempelraden for Telemark forekom én gang. Direkte tilgang til den eksisterende filen uten innlogging ga HTTP 404. [Testloggen](../testlogg.md#etterkontroll-i-portalen) skiller kandidatens tilbakemelding fra denne kontrollen og beskriver hvordan Vestfold-meldingen påvirker testen av tomt treff neste dag.

Bare arbeidsloggen og testloggen ble oppdatert. Datofilteret er kandidatens neste kodeoppgave. Eksemplene fra læretiden til oppgave 1 er fortsatt kandidatens egne.

## Kildekontroll ved valg av PHP-funksjoner

**Kandidatens ønske.** Les «User Contributed Notes» ved valg av PHP-funksjoner. Kandidaten viste til en rapport om en fillås som ble stående etter minnemangel i Apache.

**Codex-bidrag.** Codex la regelen i [AGENTS.md](../../AGENTS.md), gjennomgikk `lib/lagring.php` fra `1770f5f` og oppdaterte [kilder](../kilder.md#fillås-og-minnemangel), [systemdokumentasjon](../systemdokumentasjon.md#dataflyt-og-lagring) og [sikkerhetsvurdering](../sikkerhetsvurdering.md). Kontrollen av del 5 ble prioritert før videre arbeid. Dagsplanen, PHP-koden og CSV-formatet er uendret.

**Kontroll.** Codex forventet at lagringen ventet uten å skrive og fortsatte etter frigivelse. Filen var tom etter ett sekund og fikk deretter én korrekt rad og overskrift. [Testloggen](../testlogg.md#opptatt-fillås) beskriver forsøket og den beståtte lagringstesten. Minnefeilen i Apache er ikke gjenskapt. Codex anbefaler å begrense ventetiden på låsen. Kandidaten har ikke tatt stilling til dette tiltaket.

## Avslutning av dag 2

Kandidaten avsluttet dag 2 den 14. desember 2026 etter å ha bekreftet at T01–T03 fungerte som forventet. Dagsmålet er nådd. Leverandøren kan logge inn, fylle ut skjemaet og lagre en gyldig melding i CSV.

Codex registrerte avslutningen i arbeidsloggen. Ingen nye tester ble kjørt ved avslutningen. Kildekontrollen og testen med opptatt fillås ligger i `eb352b4`. En tidsgrense for låsen står som en åpen anbefaling. Kandidaten bestemmer rapportflyten og skriver datofilteret selv.
