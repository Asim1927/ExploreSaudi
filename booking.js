const guestInput = document.querySelector('[data-guest-form] #guest_count');

if (guestInput) {
    const form = guestInput.form;
    const submitButton = form.querySelector('button[type="submit"]');
    let submitting = false;

    form.addEventListener('submit', (event) => {
        if (submitting) {
            event.preventDefault();
            return;
        }
        submitting = true;
        submitButton.disabled = true;
        submitButton.textContent = 'Confirming Booking...';
    });

    window.addEventListener('pageshow', () => {
        submitting = false;
        submitButton.disabled = false;
        submitButton.textContent = 'Confirm Booking';
    });

    guestInput.addEventListener('input', () => {
        const invalid = guestInput.value !== '' &&
            (!Number.isInteger(guestInput.valueAsNumber) ||
                guestInput.valueAsNumber < 1 ||
                guestInput.valueAsNumber > Number(guestInput.max));

        guestInput.setCustomValidity(invalid
            ? `Enter a whole number from 1 to ${guestInput.max}.`
            : '');
    });
}

document.querySelectorAll('[data-cancel-booking]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Cancel this booking?')) {
            event.preventDefault();
        }
    });
});
