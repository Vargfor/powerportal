// Nettleserens datovelger bruker sitt eget språkformat. Vis alltid dag først i tekstfeltet.
for (const felt of document.querySelectorAll('.dato input[type="text"]')) {
	const kalender = document.createElement('input');
	kalender.type = 'date';
	felt.inputMode = 'numeric';

	function oppdaterDato() {
		const [dag, måned, år] = felt.value.split('/');
		kalender.value = felt.value && !felt.validity.patternMismatch ? `${år}-${måned}-${dag}` : '';
		felt.setCustomValidity(felt.value && !kalender.value
			? 'Skriv en gyldig dato med dag først, for eksempel 14/12/2026.'
			: '');
	}

	felt.addEventListener('input', () => {
		// Sett inn skråstreker ved fortløpende inntasting uten å flytte markøren ved retting.
		if (felt.selectionStart === felt.value.length) {
			felt.value = felt.value
				.replace(/^(\d{2})(\d)/, '$1/$2')
				.replace(/^(\d{2}\/\d{2})(\d)/, '$1/$2');
		}
		oppdaterDato();
	});
	oppdaterDato();

	if (kalender.type !== 'date' || !kalender.showPicker) {
		continue;
	}
	kalender.tabIndex = -1;
	kalender.setAttribute('aria-hidden', 'true');
	const knapp = document.createElement('button');
	knapp.type = 'button';
	knapp.textContent = 'Kalender';
	knapp.setAttribute('aria-label', 'Kalender for ' + felt.labels[0].textContent.toLowerCase());
	knapp.addEventListener('click', () => kalender.showPicker());
	kalender.addEventListener('change', () => {
		felt.value = kalender.value.split('-').reverse().join('/');
		oppdaterDato();
		felt.focus();
	});
	felt.after(kalender, knapp);
}
