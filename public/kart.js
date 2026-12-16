const kartfelt = document.getElementById('kart');
const kartstatus = document.getElementById('kartstatus');

// Kontroller at Leaflets stilark faktisk avgrenser kartflisene til kartfeltet.
if (!window.L || getComputedStyle(kartfelt).overflow !== 'hidden') {
	kartstatus.textContent = 'Kartet kunne ikke lastes. Bruk meldingsoversikten eller prøv igjen senere.';
} else {
	kartfelt.hidden = false;
	kartstatus.textContent = '';
	const kart = L.map(kartfelt, {
		zoomControl: false,
		zoomSnap: 0.25,
		zoomAnimation: false,
		fadeAnimation: false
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
			? 'Hele eller deler av kartet mangler. Bruk meldingsoversikten eller prøv igjen senere.'
			: '';
	});
	bakgrunn.addTo(kart);
}
