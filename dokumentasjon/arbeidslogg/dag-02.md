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
