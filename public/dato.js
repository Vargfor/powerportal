// Nettleserens datovelger bruker sitt eget språkformat. Vis alltid dag først i tekstfeltet.
for (const felt of document.querySelectorAll('.dato input[type="text"]')) {
	const kalender = document.createElement('input');
	kalender.type = 'date';
	if (felt.dataset.min) kalender.min = felt.dataset.min;
	if (felt.dataset.max) kalender.max = felt.dataset.max;
	felt.inputMode = 'numeric';

	function oppdaterDato() {
		const [dag, måned, år] = felt.value.split('/');
		kalender.value = felt.value && !felt.validity.patternMismatch ? `${år}-${måned}-${dag}` : '';
		let feil = '';
		if (felt.value && !kalender.value) {
			feil = 'Skriv en gyldig dato i formatet dd/mm/åååå.';
		} else if (kalender.validity.rangeUnderflow || kalender.validity.rangeOverflow) {
			feil = document.getElementById('datoformat').textContent;
		}
		felt.setCustomValidity(feil);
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
