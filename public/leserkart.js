const kartfelt = document.getElementById('kart');
const visning = document.getElementById('kartvisning');
const statusfelt = document.getElementById('kartstatus');
const valgt = kartfelt.dataset.valgt;
const grenser = new URL('fylkesgrenser.geojson', document.currentScript.src);
const lenker = new Map();
for (const lenke of document.querySelectorAll('[data-fylke]')) {
	lenker.set(lenke.dataset.fylke, lenke);
}

// Lager tekstnoder slik at navn og stedsnavn aldri tolkes som HTML i kartet.
function karttekst(tekst) {
	const felt = document.createElement('span');
	felt.textContent = tekst;
	return felt;
}

// Bruker den viste prosenten, slik at også avrundet null får samme farge som i forklaringen.
function avviksklasse(lenke) {
	if (!lenke) return 'utenfor';
	if (lenke.dataset.dager === '–') return 'tomt';
	if (lenke.dataset.prosent === '') return 'ukjent';
	const prosent = Number(lenke.dataset.prosent);
	if (prosent === 0) return 'likt';
	if (prosent >= 10) return 'stor-okning';
	if (prosent <= -10) return 'stor-nedgang';
	return prosent > 0 ? 'hoyere' : 'lavere';
}

// Bruker samme fylkeslenke som diagrammet og beholder datoene fra det siste søket.
function leggTilFylke(lag, navn, lenke) {
	const klasse = avviksklasse(lenke);
	const tekst = lenke ? navn + ' · ' + lenke.nextElementSibling.textContent
		: navn + ' · Utenfor rapporteringsområdet';
	lag.setStyle({
		className: klasse, color: '#38444d', weight: valgt === navn ? 3 : 1,
		fillOpacity: 1, dashArray: klasse === 'ukjent' ? '5 3' : null
	});
	lag.bindTooltip(karttekst(tekst), { sticky: true });
	if (!lenke) {
		lag.bindPopup(karttekst(tekst));
		return;
	}
	// Lar hele fylkesflaten fungere som et alternativ til tallet.
	lag.on('click', () => lenke.click());
}

// Plasserer antall dager inne i hvert av de tre fylkene og gir tallet en tastaturlenke.
function leggTilTall(lag, navn, posisjon) {
	const lenke = lenker.get(navn);
	const tall = document.createElement('a');
	tall.href = lenke.href;
	tall.textContent = lenke.dataset.dager;
	tall.setAttribute('aria-label', navn + (tall.textContent === '–'
		? ' · Ingen meldinger' : ' · Dager med økning ' + tall.textContent));
	tall.title = navn + ' · ' + lenke.nextElementSibling.textContent;
	const merke = L.marker(posisjon, {
		interactive: false, keyboard: false,
		icon: L.divIcon({ className: 'dagtall', html: tall, iconSize: [40, 40] })
	});
	merke.addTo(lag);
}

// Begrens PinSearch til leverandørene i valgt fylke, også når markørene er gruppert.
function leverandorsok(kart, gruppe, punkter) {
	if (!L.Control.PinSearch) return;
	const sok = L.control.pinSearch({
		placeholder: 'Søk leverandør', focusOnMarker: false, searchBarWidth: '100%',
		// Åpner først en eventuell gruppe, deretter boblen for det valgte punktet.
		onSearch(navn) {
			const punkt = punkter.get(navn);
			if (!punkt || treff.style.display === 'none') return;
			// PinSearch sender samme valg fra både treffet og listen.
			treff.style.display = 'none';
			if (gruppe.zoomToShowLayer) {
				// Venter til punktet er synlig før boblen plasseres.
				gruppe.zoomToShowLayer(punkt, () => punkt.openPopup());
			} else {
				kart.panTo(punkt.getLatLng());
				punkt.openPopup();
			}
		}
	});
	// PinSearch lytter på hele dokumentet. Håndter tastene bare i selve søkefeltet.
	sok._onDocumentKeyup = function (hendelse) {
		if (hendelse.target !== felt) return;
		if (hendelse.key === 'Escape') treff.style.display = 'none';
		if (hendelse.key === 'Enter' && treff.style.display === 'block') {
			treff.querySelector('.highlight, :only-child')?.click();
		}
		if (treff.childElementCount && ['ArrowUp', 'ArrowDown'].includes(hendelse.key)) {
			const aktiv = treff.querySelector('.highlight');
			aktiv?.classList.remove('highlight');
			const neste = hendelse.key === 'ArrowUp' ? aktiv?.previousElementSibling : aktiv?.nextElementSibling;
			(neste || (hendelse.key === 'ArrowUp' ? treff.lastElementChild : treff.firstElementChild)).classList.add('highlight');
		}
	};
	sok.addTo(kart);
	sok.markerLabels = Array.from(punkter.keys());
	const boks = sok.getContainer();
	const felt = boks.querySelector('input');
	const treff = boks.querySelector('.search-results');
	felt.setAttribute('aria-label', 'Søk etter leverandør');
	L.DomEvent.disableScrollPropagation(boks);
	L.DomEvent.on(felt, 'keydown', L.DomEvent.stopPropagation);
	// Lukker trefflisten ved tabulering bort fra søket. Museklikk må rekke å velge et treff.
	felt.addEventListener('blur', () => {
		// Venter på klikket som følger når feltet mister fokus.
		setTimeout(() => { treff.style.display = 'none'; }, 200);
	});
}

// Gir demoleverandører ett punkt hver. Nærliggende punkter kan åpnes som en gruppe.
function visLeverandorer(kart) {
	const punkter = new Map();
	for (const sted of document.querySelectorAll('.punkter li')) {
		const navn = sted.querySelector('summary').textContent;
		const punkt = L.marker([sted.dataset.bredde, sted.dataset.lengde], {
			title: navn, alt: navn, icon: L.divIcon({ className: 'punkt', iconSize: [24, 24] })
		});
		const boble = document.createElement('div');
		const tittel = document.createElement('strong');
		tittel.textContent = navn;
		boble.append(tittel, sted.querySelector('details div').cloneNode(true));
		punkt.bindPopup(boble, { maxWidth: 210, autoPanPaddingTopLeft: [5, 104], maxHeight: 195, closeButton: true });
		punkter.set(navn, punkt);
	}
	if (!punkter.size) return;
	const gruppe = L.markerClusterGroup ? L.markerClusterGroup({
		animate: false, showCoverageOnHover: false, maxClusterRadius: 42,
		// Skiller antall leverandører i en gruppe fra antall dager i fylkene.
		iconCreateFunction(samling) {
			return L.divIcon({ className: 'gruppe', html: karttekst(samling.getChildCount() + ' stk.'), iconSize: [55, 36] });
		}
	}) : L.layerGroup();
	for (const punkt of punkter.values()) gruppe.addLayer(punkt);
	gruppe.addTo(kart);
	leverandorsok(kart, gruppe, punkter);
}

// Leser alle fylkene fra samme lokale fil og tilpasser utsnittet til valgt fylke eller område.
async function visKart() {
	if (!window.L || getComputedStyle(kartfelt).overflow !== 'hidden') throw new Error('Leaflet mangler.');
	const svar = await fetch(grenser);
	if (!svar.ok) throw new Error('Mangler kartfil.');
	const data = await svar.json();
	const lag = new Map();
	if (data.type !== 'FeatureCollection' || data.features.length !== 15) throw new Error('Ufullstendig kart.');
	const fylker = L.geoJSON(data, {
		// Kontrollerer at hvert fylke har et navn og en gyldig utstrekning.
		onEachFeature(fylke, flate) {
			const navn = fylke.properties.name;
			if (!navn || lag.has(navn) || !['Polygon', 'MultiPolygon'].includes(fylke.geometry.type)
				|| !flate.getBounds().isValid()) throw new Error('Ugyldig fylke.');
			lag.set(navn, flate);
			leggTilFylke(flate, navn, lenker.get(navn));
		}
	});
	const omrade = L.latLngBounds();
	for (const navn of lenker.keys()) omrade.extend(lag.get(navn).getBounds());
	visning.hidden = false;
	const kart = L.map(kartfelt, {
		zoomControl: false, zoomSnap: 0.25, maxZoom: 12, minZoom: 3, scrollWheelZoom: false,
		zoomAnimation: false, fadeAnimation: false, markerZoomAnimation: false
	});
	kart.attributionControl.setPrefix('<a href="https://leafletjs.com/">Leaflet</a>');
	L.control.zoom({ zoomInTitle: 'Zoom inn', zoomOutTitle: 'Zoom ut' }).addTo(kart);
	const utsnitt = valgt ? lag.get(valgt).getBounds() : omrade;
	// Gjenoppretter området uten å nullstille periode eller fylkesvalg.
	function visUtsnitt() {
		kart.fitBounds(utsnitt, { padding: [14, 24], animate: false });
	}
	visUtsnitt();
	fylker.addTo(kart);
	for (const navn of lenker.keys()) lag.get(navn).bringToFront();
	if (valgt) lag.get(valgt).bringToFront();
	const tall = L.layerGroup();
	leggTilTall(tall, 'Buskerud', [60.25, 9.15]);
	leggTilTall(tall, 'Telemark', [59.50, 8.60]);
	leggTilTall(tall, 'Vestfold', [59.30, 10.16]);
	// Ved stor avstand ville tallene ha dekket hverandre. Valgt fylke viser punkter i stedet.
	function visTall() {
		if (!valgt && kart.getZoom() >= 5.5) {
			tall.addTo(kart);
		} else {
			tall.remove();
		}
	}
	kart.on('zoomend', visTall);
	visTall();
	visLeverandorer(kart);
	document.getElementById('utsnitt').addEventListener('click', visUtsnitt);
	// Viser alle femten fylkene uten å endre utvalget i statistikken.
	document.getElementById('norge').addEventListener('click', () => {
		kart.fitBounds(fylker.getBounds(), { padding: [12, 12], animate: false });
	});
	statusfelt.textContent = '';
}

// Diagrammet, tabellen og fylkesvalget er uavhengige av kartet.
visKart().catch(() => {
	visning.hidden = true;
	statusfelt.textContent = 'Kartet kunne ikke lastes. Bruk fylkesvalget eller lenkene i diagrammet.';
});
