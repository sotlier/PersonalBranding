import * as bootstrap from 'bootstrap';

document.querySelectorAll('dialog.dialog[data-bs-show-on-load="true"]').forEach((dialog) => {
    bootstrap.Dialog.getOrCreateInstance(dialog).show();
});

document.querySelectorAll('[data-bs-toggle="datepicker"][data-datepicker-input]').forEach((datepickerButton) => {
    const input = document.getElementById(datepickerButton.dataset.datepickerInput);

    if (!(input instanceof HTMLInputElement) || !input.form) {
        throw new Error('A datepicker button must reference a hidden input associated with a form.');
    }

    const includeCurrentTime = datepickerButton.hasAttribute('data-datepicker-include-time');
    input.form.addEventListener('submit', () => {
        const [selectedDate] = bootstrap.Datepicker.getOrCreateInstance(datepickerButton).getSelectedDates();
        input.value = selectedDate
            ? `${selectedDate}${includeCurrentTime ? `T${new Date().toTimeString().slice(0, 5)}` : ''}`
            : '';
    });
});
