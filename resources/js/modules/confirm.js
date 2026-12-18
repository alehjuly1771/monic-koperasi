import { Modal } from 'bootstrap';

/**
 * Form dengan atribut data-confirm meminta konfirmasi lewat modal sebelum
 * dikirim. Dipakai untuk aksi yang tidak dapat dibatalkan.
 */
export function initConfirm() {
    const modalEl = document.getElementById('confirmModal');

    if (!modalEl) {
        return;
    }

    const modal = Modal.getOrCreateInstance(modalEl);
    const messageEl = modalEl.querySelector('[data-confirm-message]');
    const okButton = modalEl.querySelector('[data-confirm-ok]');
    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) {
            return;
        }

        // Form yang belum valid ditangani validasi klien dulu; konfirmasi
        // baru ditanyakan setelah isian benar.
        if (form.classList.contains('needs-validation') && !form.checkValidity()) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        pendingForm = form;
        messageEl.textContent = form.dataset.confirm;
        okButton.className = `btn ${form.dataset.confirmVariant === 'danger' ? 'btn-danger' : 'btn-primary'}`;
        okButton.textContent = form.dataset.confirmLabel ?? 'Ya, lanjutkan';
        modal.show();
    }, true);

    okButton.addEventListener('click', () => {
        if (!pendingForm) {
            return;
        }

        const form = pendingForm;
        form.dataset.confirmed = '1';
        modal.hide();
        form.requestSubmit();

        // Bila pengiriman dibatalkan (mis. validasi gagal), konfirmasi diminta lagi.
        setTimeout(() => {
            if (!form.dataset.submitting) {
                delete form.dataset.confirmed;
            }
        }, 0);
    });

    modalEl.addEventListener('hidden.bs.modal', () => {
        if (pendingForm && !pendingForm.dataset.confirmed) {
            pendingForm = null;
        }
    });
}
