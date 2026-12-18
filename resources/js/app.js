import { Dropdown, Offcanvas, Modal, Tooltip } from 'bootstrap';
import { initForms } from './modules/forms.js';
import { initMoneyInputs } from './modules/money-input.js';
import { initConfirm } from './modules/confirm.js';
import { initReveal } from './modules/reveal.js';
import { initPasswordToggles } from './modules/password-toggle.js';

// Komponen Bootstrap diinisialisasi melalui data-API; impor di atas
// memastikan modul tersebut ikut dibundel.
void [Dropdown, Offcanvas, Modal];

document.addEventListener('DOMContentLoaded', () => {
    initForms();
    initMoneyInputs();
    initConfirm();
    initReveal();
    initPasswordToggles();

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new Tooltip(el));

    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });

    loadPageScript();
});

/**
 * Skrip khusus halaman dimuat sesuai atribut data-page pada <body>
 * sehingga halaman lain tidak ikut memuat kode yang tidak dipakai.
 */
const pages = import.meta.glob('./pages/*.js');

async function loadPageScript() {
    const page = document.body.dataset.page;
    const loader = page ? pages[`./pages/${page}.js`] : null;

    if (!loader) {
        return;
    }

    const module = await loader();
    module.default?.();
}
