/**
 * Checkbox/radio dengan data-reveal="#id" menampilkan elemen target ketika
 * tercentang. Input di dalam target dinonaktifkan saat tersembunyi agar
 * tidak ikut divalidasi maupun dikirim.
 */
export function initReveal() {
    document.querySelectorAll('[data-reveal]').forEach((toggle) => {
        const target = document.querySelector(toggle.dataset.reveal);

        if (!target) {
            return;
        }

        const sync = () => {
            const show = toggle.checked;
            target.hidden = !show;
            target.querySelectorAll('input, select, textarea').forEach((field) => {
                field.disabled = !show;
            });
        };

        toggle.addEventListener('change', sync);
        sync();
    });
}
