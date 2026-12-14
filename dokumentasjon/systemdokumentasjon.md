# Powerportal – systemdokumentasjon

Prosjektet bruker PHP 8.4 og Gimle. PHP i kommandolinjen er kontrollert med versjon 8.4.27. Denne versjonen av dokumentet beskriver oppsettet og den avtalte datastrukturen. Følg [arbeidsloggen](arbeidslogg/dag-02.md) for status på implementeringen.

## Utviklingsmiljø

1. Kjør `git submodule update --init --recursive` fra prosjektroten for å hente Gimle i versjonen som prosjektet bruker.
2. Følg [Gimles oppsettsveiledning](../module/gimle/doc/setupsite.md). Opprett `cache/`, `temp/` og `storage/` med skrivetilgang for PHP-prosessen. Hold mappene utenfor webroten.
3. Opprett lokal `config.ini` med prosjektmappen som `jail` og riktig HTTPS-adresse i `[base.pc]`. Ta med eventuell undermappe i både adresse og rutemønster. Filen er utelatt fra Git.
4. La webserveren vise bare `public/` og sende ruter til `public/index.php` med riktig `PATH_INFO`. Kontroller at startsiden åpner uten PHP-feil.

## Avtalt dataflyt

Leverandøren fyller ut fire felt. Serveren henter leverandør-ID fra den innloggede kontoen, kontrollerer tilgang og validerer feltene. Først da kan serveren legge til én rad i `storage/meldinger.csv`. Leseren skal senere kunne finne meldingen på fylke og dato.

CSV passer her fordi prototypen har få meldinger med faste felt. Filen bruker UTF-8, komma og én overskriftsrad. En rad beskriver hele perioden for leverandørens egne kunder. En tom oversikt sier ingenting om det faktiske forbruket.

| Kolonne | Kilde og regel |
|---|---|
| `leverandor_id` | Fiktiv ID fra innlogget konto. Kan ikke velges i skjemaet. |
| `fylke` | Telemark, Vestfold eller Buskerud |
| `fra_dato` | Første gyldige kalenderdato i formatet ÅÅÅÅ-MM-DD |
| `til_dato` | Siste dato, tidligst samme dag som startdatoen |
| `endring` | `hoyere` eller `lavere`, sammenlignet med vanlig forbruk |

## Forventet fil etter første gyldige innsending

```csv
leverandor_id,fylke,fra_dato,til_dato,endring
leverandor01,Telemark,2026-12-14,2026-12-16,hoyere
```

Eksemplet brukes som fasit i [T01](testlogg.md). La skjemaet opprette raden. Hvis det finnes tidligere meldinger, skal de stå urørt og overskriften bare forekomme én gang.
