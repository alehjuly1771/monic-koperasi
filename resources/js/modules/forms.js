/**
 * Validasi sisi klien memakai constraint HTML5 + gaya Bootstrap, dan
 * mencegah pengiriman ganda pada form transaksi. Validasi tetap
 * dilakukan ulang di server.
 */
export function initForms() {
    document.querySelectorAll('form.needs-validation').forEach((form) => {
        form.setAttribute('novalidate', '');

        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopImmediatePropagation();
                form.classList.add('was-validated');
                form.querySelector(':invalid')?.focus();
            }
        });
    });

    // Halaman yang dipulihkan dari cache "kembali" browser: aktifkan lagi tombolnya.
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        document.querySelectorAll('form[data-submitting]').forEach((form) => {
            delete form.dataset.submitting;
            delete form.dataset.confirmed;
            form.querySelectorAll('button[type="submit"]').forEach((button) => {
                button.disabled = false;
                button.querySelector('.spinner-border')?.remove();
            });
        });
    });

    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) {
                return;
            }

            if (form.dataset.submitting) {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = '1';
            form.querySelectorAll('button[type="submit"]').forEach((button) => {
                button.disabled = true;
                button.insertAdjacentHTML(
                    'afterbegin',
                    '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>',
                );
            });
        });
    });
}
