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
5. La begge kWh-feltene stå tomme og la korrigering være av. Velg **Send inn melding**. Hvis en dato er feil, les beskjeden ved feltet og rett datoen. Sluttdatoen kan være samme dag som startdatoen eller senere. Send inn på nytt etter retting.
6. Se etter **Meldingen er lagret.** Skjemaet tømmes slik at du kan sende inn en ny melding. Logg ut når du er ferdig.

Ved lagringsfeil beholdes feltene. Prøv igjen senere. Hvis du får beskjed om at skjemaet er utdatert eller brukt, sjekk om du allerede har sendt meldingen fra en annen fane før du prøver på nytt.

## Prøv kWh og korrigering uten å lagre

1. Velg Telemark, 14.–16. desember 2026 og **Høyere enn vanlig**. Skriv `10000` i normalforbruk og `12000` i forventet forbruk. Tallene gjelder per dag. Du kan bruke komma eller punktum og inntil tre desimaler.
2. Velg **Kontroller uten å lagre**. Siden bekrefter at opplysningene er gyldige og at meldingen ikke er lagret. Prøv gjerne å tømme bare ett tallfelt for å se feilmeldingen.
3. Velg **Som vanlig** og skriv `10000` i begge feltene. Velg **Kontroller uten å lagre**. Hvis tallene er ulike, får du en feilmelding ved forventet forbruk.
4. Kryss av for **Dette er en korrigering av tidligere melding**. Sett begge datoene til 15. desember, velg **Lavere enn vanlig** og tøm begge tallfeltene. Kontroller igjen. Når lagring av korrigeringer er på plass, vil dette erstatte dine tidligere opplysninger i Telemark bare den 15. desember, også tidligere kWh for den dagen.

**Viktig under utprøvingen.** Uten JavaScript står det «Send inn melding» på knappen hele tiden. Serveren kontrollerer meldinger med kWh eller korrigering uten å lagre dem. Hvis begge tallfeltene er tomme og korrigering er av, lagres en gyldig melding som vanlig.

## Finn meldinger som leser

«Som vanlig» betyr at en leverandør har meldt normalt forbruk. «Ingen meldinger for valgt dato» betyr at det mangler meldinger for utvalget.

1. Logg inn med `fornybar01` eller `statlig01`. Oversikten viser dagens dato i Norge og alle fylker.
2. Skriv **15/12/2026** i feltet **Dato**. Du kan også bruke **Kalender** når knappen vises. Uten JavaScript skriver du skråstrekene selv. Du kan søke på både tidligere og framtidige datoer.
3. Velg **Telemark** i **Fylke**, og trykk **Vis meldinger**. Med tastatur bruker du Tab mellom feltene, piltaster i listen og Enter på knappen.
4. Se etter meldingen fra `leverandor01` for 14.–16. desember med høyere forbruk enn vanlig. Både første og siste dag er med. Hver melding vises separat under fylkesnavnet.
5. Endre dato til **17/12/2026** og søk på nytt. I eksemplet er Telemark tomt. Velg **Alle fylker** og søk igjen for å finne Vestfold.

«Ingen meldinger for valgt dato» betyr at det mangler meldinger for utvalget. Forbruket kan likevel avvike fra det vanlige. Hvis datoen er ugyldig, rett feltet og søk igjen. Hvis meldingene ikke kan leses, prøv igjen senere. Logg ut før du bytter konto.

## Åpne kartet

Kartet vises automatisk til høyre for meldingene. På smale skjermer finner du kartet under meldingene. Velg dato og fylke og trykk **Vis meldinger** for å oppdatere listen.

Dra kartet for å flytte det. Bruk **+** og **−** for å zoome. Med tastatur kan du bruke Tab til kartet, piltastene for å flytte det og pluss og minus for å zoome. Hvis kartet mangler, kan du fortsatt søke og lese meldingene på samme side.

De mørke linjene viser grensene til Buskerud, Telemark og Vestfold. Når du zoomer langt ut, skjules fylkesnavnene for å unngå at de overlapper. Zoom inn for å vise navnene igjen.

Alle tre fylker vises også når søket er tomt. Bruk feltet **Fylke** for å velge fylke og les meldingene i listen. Fylkene er foreløpig ikke klikkbare. Hvis grensene mangler, kan du fortsatt bruke bakgrunnskartet og listen.
