const kartfelt = document.getElementById('kart');
const kartstatus = document.getElementById('kartstatus');

// Leser de lokale fylkesgrensene og viser dem samlet. Kart og tekstliste kan brukes også ved feil.
async function visFylker(kart) {
	try {
		const fil = new URL('fylkesgrenser.geojson', document.currentScript.src);
		const svar = await fetch(fil);
		if (!svar.ok) throw new Error('Fylkesfilen er utilgjengelig.');
		const data = await svar.json();
		const mangler = new Set(['Buskerud', 'Telemark', 'Vestfold']);
		if (data.type !== 'FeatureCollection') throw new Error('Ukjent kartformat.');
		for (const fylke of data.features) {
			if (fylke.geometry.type !== 'MultiPolygon' || !mangler.delete(fylke.properties.fylkesnavn)) {
				throw new Error('Ugyldig fylke.');
			}
		}
		if (mangler.size) throw new Error('Ufullstendig fylkesutvalg.');

		const fylker = L.geoJSON(data, {
			interactive: false,
			style: { color: '#182e42', weight: 2, fillOpacity: 0.06 },
			// Sjekker at fylket har en flate før navnet plasseres på kartet.
			onEachFeature(fylke, lag) {
				if (!lag.getBounds().isValid()) throw new Error('Tom fylkesgeometri.');
				lag.bindTooltip(fylke.properties.fylkesnavn, {
					permanent: true, direction: 'center', className: 'fylkesnavn'
				});
			}
		});
		fylker.addTo(kart);
		document.getElementById('kartkilde').hidden = false;
	} catch {
		document.getElementById('grensestatus').textContent =
			'Fylkesgrensene kunne ikke vises. Prøv igjen senere.';
	}
}

// Kontroller at Leaflets stilark faktisk avgrenser kartflisene til kartfeltet.
if (!window.L || getComputedStyle(kartfelt).overflow !== 'hidden') {
	kartstatus.textContent = 'Kartet kunne ikke lastes. Du kan fortsatt lese meldingene på siden.';
} else {
	kartfelt.hidden = false;
	kartstatus.textContent = '';
	const kart = L.map(kartfelt, {
		zoomControl: false,
		zoomSnap: 0.25,
		zoomAnimation: false,
		fadeAnimation: false
	});
	// Skjuler navnene når fylkene ligger for tett på skjermen til at navnene kan leses.
	kart.on('zoomend', () => {
		kartfelt.classList.toggle('utzoomet', kart.getZoom() < 6);
	});
	// Yttergrensene til de tre fylkene, avrundet utover til nærmeste hundredels grad.
	kart.fitBounds([[58.77, 7.09], [61.10, 10.61]], { padding: [16, 24] });
	L.control.zoom({ zoomInTitle: 'Zoom inn', zoomOutTitle: 'Zoom ut' }).addTo(kart);
	kart.attributionControl.setPrefix('<a href="https://leafletjs.com/">Leaflet</a>');

	const bakgrunn = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '<a href="https://www.openstreetmap.org/copyright">© OpenStreetMap contributors</a>'
	});
	// Viser en advarsel så lenge kartet har fliser som ikke kunne lastes.
	bakgrunn.on('tileerror tileunload', (hendelse) => {
		if (hendelse.type === 'tileerror') {
			hendelse.tile.classList.add('kartfeil');
		}
		kartstatus.textContent = kartfelt.querySelector('.kartfeil')
			? 'Hele eller deler av kartet mangler. Prøv igjen senere.'
			: '';
	});
	bakgrunn.addTo(kart);
	visFylker(kart);
}
