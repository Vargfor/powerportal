# Powerportal

## Planer og arbeidslogg

- Dokumenter automatisk alle endringer brukeren ber om, uten å spørre om dokumentasjon fra gang til gang. Før ønsket, begrunnelsen når den er kjent, gjennomføringen og faktiske testresultater i arbeidsloggen. Oppdater berørte fag- og brukerdokumenter i samme arbeidsøkt. Skill kandidatens ønsker fra valg Codex gjorde underveis.
- Lagre hver ferdige plan fra Plan Mode i sin helhet som Markdown i `dokumentasjon/planer/`. Hvis modusen hindrer filendringer, lagre alle ventende planer så snart filendringer er tillatt. Ta også med planer som senere er revidert.
- Bruk `ÅÅÅÅ-MM-DD-dag-NN-kort-tittel.md` i fagprøven og `ÅÅÅÅ-MM-DD-kort-tittel.md` ellers. Gi nye revisjoner en egen fil med suffiks `-v2`, `-v3` osv. Bevar originalen og knytt revisjoner til forrige versjon.
- Legg en relativ lenke til riktig arbeidslogg over den opprinnelige planteksten. Lenk tilbake fra loggen. Bevar planen slik den ble lagt frem, også etter gjennomføring. Registrer resultatene i loggen.
- Versjoner planer og logg i Git. Hold uvedkommende endringer utenfor. Oppgi commitreferanse i loggen når den er kjent.
- Før logg fortløpende i `dokumentasjon/arbeidslogg/dag-NN.md`. Ta med dato, mål, begrunnelse, endrede filer, problemer, løsninger, kontroller og gjenstående arbeid. Beskriv hvordan en endringsbestilling påvirker den opprinnelige planen, prioriteringen og testene.
- Skill mellom kandidatens beslutninger, Codex-bidrag og kandidatens egen gjennomgang og testing. Dokumenter bare faktisk utført arbeid. Oppgi forventet og faktisk resultat hver for seg. Bruk tydelig status for tester som gjenstår.

## Arbeidsdeling og dokumentasjon

- Gjør én avgrenset deloppgave om gangen. Vis endringene for kandidaten før neste del. Stopp etter skjemaet for kandidatens gjennomgang før lagring kobles til. Kandidaten bestemmer rapportflyten og skriver datofilteret selv.
- Bruk PHP og eksisterende mønstre i Gimle. Hold prosjektets endringer utenfor rammeverkets undermodul.
- Før du velger eller tar i bruk en PHP-funksjon, les både funksjonsbeskrivelsen og «User Contributed Notes» i [PHP-manualen](https://www.php.net/manual/en/). Sjekk om rapporterte problemer gjelder prosjektets PHP-versjon, kjøremiljø og bruksmåte. Skill brukerobservasjoner fra dokumentert virkemåte. Test relevante feiltilfeller når det er mulig, og dokumenter kilder, funn og usikkerhet.
- Oppdater systemdokumentasjon, brukerveiledning, sikkerhetsvurdering, testlogg og kilder når arbeidet berører dem. Oppgi kilder og lisenser for kartdata før bruk. Bruk norsk bokmål.

## Design og universell utforming

- Bruk som standard et svært enkelt skeleton-design i all CSS med minimal grunnutforming, nøktern typografi og få, nøytrale farger. Skeleton betyr enkel utforming. Unngå animerte innlastingsplassholdere.
- Hold knapper og andre kontroller enkle og visuelt konsistente. Unngå fancy knapper, mange knappfarger, gradienter, store dekorative skygger og unødvendige animasjoner. Bruk mer dekorativt design bare når brukeren uttrykkelig ber om det.
- Sørg for svært god kontrast mellom tekst og bakgrunn og tydelig respons ved `:hover`, `:active`, `:focus-visible` og valgte tilstander. Tastaturfokus skal være lett å se.
- Bruk farger sparsomt for funksjon, som feil, advarsler og markørens flyttemodus. Behold avtalte funksjonelle fargetilstander. Formidle også informasjonen med tekst eller andre tydelige kjennetegn.
- Bruk semantisk HTML, korrekt språk, synlige etiketter og feilmeldinger knyttet til feltene. Kontroller tastaturbruk, små skjermer og forstørring. Gi kartet en tilsvarende tekstoversikt med valgt dato og tydelig beskjed ved tomt treff.

## Sikkerhet og personvern

- Bruk fiktive data og lagre bare nødvendige opplysninger. Hold CSV, testkontoer og lokale hemmeligheter utenfor offentlig mappe og Git. Unngå passord, øktdata og andre hemmeligheter i logger og dokumentasjon.
- Kontroller innlogging og rolle på serveren ved hver beskyttet forespørsel. Bare leverandører kan sende inn meldinger. Kart og oversikt krever lesetilgang. Hent leverandør-ID fra innlogget konto.
- Bruk passordhasher, forny økt-ID ved innlogging, avslutt økten ved utlogging og bruk CSRF-beskyttelse på skjemaer som endrer tilstand.
- Valider fylke, gyldige kalenderdatoer, rekkefølge og forventet endring på serveren. Tillat perioder på én dag. Bruk trygg koding av HTML-utdata, fillås ved CSV-skriving og forståelige feilmeldinger uten interne serverdetaljer.
