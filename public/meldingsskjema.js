const sendMelding = document.getElementById('send-melding');

// Viser om knappen bare kontrollerer de nye feltene eller sender inn en vanlig melding.
function oppdaterKnapp() {
	const felt = sendMelding.form.elements;
	const kontroll = felt.normal_kwh.value !== '' || felt.forventet_kwh.value !== '' || felt.korrigering.checked;
	sendMelding.textContent = kontroll ? 'Kontroller uten å lagre' : 'Send inn melding';
}

sendMelding.form.addEventListener('input', oppdaterKnapp);
window.addEventListener('pageshow', oppdaterKnapp);
oppdaterKnapp();
