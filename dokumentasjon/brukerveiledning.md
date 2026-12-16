# Brukerveiledning for Powerportal

## Logg inn og ut

Åpne Powerportal, skriv inn brukernavn og passord og velg **Logg inn**. Du kan bruke Tab til å flytte mellom feltene og Enter til å sende inn skjemaet.

| Brukernavn | Side etter innlogging |
|---|---|
| `leverandor01` | Meld inn forventet strømforbruk |
| `fornybar01` eller `statlig01` | Meldingsoversikt |

Ved feil passord kan du rette brukernavnet eller skrive passordet på nytt. Hvis du får «Ingen tilgang», velg **Til startsiden** for å gå tilbake til siden din. Bruk **Logg ut** før du bytter konto.

## Send inn en melding som strømleverandør

Du kan velge både tidligere og framtidige datoer. Skriv årstallet med fire sifre. Kontroller årstallene før du sender inn.

1. Logg inn med testkontoen `leverandor01`.
2. Velg **Telemark**. Skriv **14/12/2026** i «Fra og med» og **16/12/2026** i «Til og med». Begge dagene er med i perioden. Du kan også taste åtte sifre, for eksempel `14122026`, så setter skjemaet inn skråstrekene. Hvis knappen **Kalender** vises, kan du velge dato der.
3. Velg **Høyere enn vanlig** i dette eksempelet. Du kan også velge **Som vanlig** når kundene ventes å bruke like mye strøm som normalt, eller **Lavere enn vanlig** ved nedgang.
4. Bruk Tab for å gå mellom feltene og piltastene for å skifte mellom de tre valgene. Kontroller at du ser hvilket felt som har fokus.
5. La begge kWh-feltene stå tomme eller fyll ut begge som beskrevet nedenfor. La korrigering være av ved en ny melding. Velg **Send inn melding**. Hvis en dato er feil, les beskjeden ved feltet og rett datoen. Sluttdatoen kan være samme dag som startdatoen eller senere. Send inn på nytt etter retting.
6. Se etter **Meldingen er lagret.** Skjemaet tømmes slik at du kan sende inn en ny melding. Logg ut når du er ferdig.

Ved lagringsfeil beholdes feltene. Prøv igjen senere. Hvis du får beskjed om at skjemaet er utdatert eller brukt, sjekk om du allerede har sendt meldingen fra en annen fane før du prøver på nytt.

## Meld inn forbrukstall og korriger en melding

**Send inn melding** lagrer også kWh og korrigeringer. Last inn siden på nytt hvis du fortsatt ser «Kontroller uten å lagre».

1. Velg Telemark, 14.–16. desember 2026 og **Høyere enn vanlig**. Skriv `10000` i normalforbruk og `12000` i forventet forbruk. Tallene gjelder hver dag i perioden. Du kan bruke komma eller punktum og inntil tre desimaler. Ved **Som vanlig** må tallene være like.
2. Velg **Send inn melding**. Se etter **Meldingen er lagret.**
3. Hvis anslaget for 15. desember må endres, velger du Telemark på nytt og setter begge datoene til 15. desember. Velg for eksempel **Lavere enn vanlig** og kryss av for **Dette er en korrigering av tidligere melding**.
4. Oppgi begge de nye tallene eller la begge stå tomme. Ved korrigering uten tall faller også tidligere kWh bort for den dagen. Se over opplysningene og velg **Send inn melding**.

En korrigering erstatter bare dine egne tidligere opplysninger i samme fylke på de valgte dagene. I eksemplet beholder 14. og 16. desember de opprinnelige tallene. En vanlig melding uten tall fjerner ingen tidligere tall.

## Finn meldinger som leser

«Som vanlig» betyr at en leverandør har meldt normalt forbruk. Har leverandøren oppgitt tall, ser du normalforbruk og forventet forbruk i kWh per dag. Ved en korrigering vises også historikken. Se etter «Erstattet for valgt dato» på tidligere meldinger og «Korrigering» på rettelsen.

1. Logg inn med `fornybar01` eller `statlig01`. Oversikten viser dagens dato i Norge og alle fylker.
2. Skriv **15/12/2026** i feltet **Dato**. Du kan også bruke **Kalender** når knappen vises. Uten JavaScript skriver du skråstrekene selv. Du kan søke på både tidligere og framtidige datoer.
3. Velg **Telemark** i **Fylke**, og trykk **Vis meldinger**. Med tastatur bruker du Tab mellom feltene, piltaster i listen og Enter på knappen.
4. Se etter meldingen fra `leverandor01` for 14.–16. desember med høyere forbruk enn vanlig. Både første og siste dag er med. Hver melding vises separat under fylkesnavnet.
5. Endre dato til **17/12/2026** og søk på nytt. Meldingen for 14.–16. desember er ute av perioden. Andre meldinger kan fortsatt gjelde. Velg **Alle fylker** og søk igjen for å finne Vestfold.

«Ingen meldinger for valgt dato» betyr at det mangler meldinger for utvalget. Forbruket kan likevel avvike fra det vanlige. Hvis datoen er ugyldig, rett feltet og søk igjen. Hvis meldingene ikke kan leses, prøv igjen senere. Logg ut før du bytter konto.

### Finn demomeldingene

Demomeldinger vises med navn, sted og «(demodata)». De fem leverandørene har ingen egen innlogging. Du kan se dem med begge leserkontoene.

| Dato | Fylke | Hva du kan se |
|---|---|---|
| 16/12/2026 | Telemark | Grenland Energi i Skien og Fjellstrøm på Rjukan forventer høyere forbruk. Midtmark Kraft i Bø forventer lavere. De tre har til sammen 20 000 kWh normalt og 22 000 kWh forventet den dagen. |
| 16/12/2026 | Buskerud | Dalstrøm i Drammen og Bergdal Energi i Kongsberg har til sammen 23 000 kWh normalt og 24 450 kWh forventet. |
| 22/12/2026 | Telemark | Fjellstrøm har korrigert meldingen for denne dagen. Sammenlign med 21. og 23. desember. |
| 04/01/2027 | Alle fylker | Tre av de fem demoleverandørene har oppgitt kWh. De to andre har bare oppgitt forventet nivå. |

Tallene i tabellen gjelder bare demomeldingene. Oversikten viser også meldinger som er sendt inn via skjemaet.

## Se statistikk for meldt strømforbruk

1. Logg inn med en leserkonto og velg **Statistikk** i menyen. Første visning gjelder inneværende uke. Har du søkt på en bestemt dato i meldingsoversikten, følger datoen og fylket med.
2. Skriv **16/12/2026** i begge datofeltene, velg **Telemark** og trykk **Vis statistikk**. Du kan også velge en lengre periode i fortid eller framtid. Både første og siste dato er med.
3. I eksemplet har tre av fire leverandører oppgitt tall. Disse tre forventer til sammen 22 000 kWh mot normalt 20 000 kWh. Avviket er +2 000 kWh eller +10 %. Tallene er anslag for kundene til leverandørene som har oppgitt kWh.
4. Velg **Vis meldingene for valgt dato** for å se grunnlaget. Lenken vises når perioden er én dag. Velg **Statistikk** i menyen for å komme tilbake til samme dato og fylke.
5. Prøv **14/12/2026** til **20/12/2026** i Telemark. I testgrunnlaget på serveren er det meldt høyere forbruk på sju dager, men bare tre dager har kWh-tall. En melding uten tall gjelder også etter 16. desember.
6. Velg **Alle fylker** for å sammenligne ukene i Buskerud, Telemark og Vestfold. Hvis du velger mer enn tolv uker, kan du bla under tabellen. Oppsummeringen gjelder alltid hele perioden.

Hver dato telles én gang per meldt nivå. To meldinger om økning samme dato gir én dag med økning. Hvis en annen leverandør melder nedgang samme dato, telles dagen også under «Lavere». En strek betyr at forbrukstall mangler. Når samlet normalforbruk er null, står det «Kan ikke beregnes» i prosentfeltet.

## Åpne kartet

Kartet vises automatisk til høyre for meldingene. På smale skjermer finner du kartet under meldingene. Velg dato og fylke og trykk **Vis meldinger** for å oppdatere listen.

Dra kartet for å flytte det. Bruk **+** og **−** for å zoome. Med tastatur kan du bruke Tab til kartet, piltastene for å flytte det og pluss og minus for å zoome. Hvis kartet mangler, kan du fortsatt søke og lese meldingene på samme side.

De mørke linjene viser grensene til Buskerud, Telemark og Vestfold. Når du zoomer langt ut, skjules fylkesnavnene for å unngå at de overlapper. Zoom inn for å vise navnene igjen.

Alle tre fylker vises også når søket er tomt. Bruk feltet **Fylke** for å velge fylke og les meldingene i listen. Fylkene er foreløpig ikke klikkbare. Hvis grensene mangler, kan du fortsatt bruke bakgrunnskartet og listen.
