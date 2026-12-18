/**
 * Tombol [data-password-toggle="#id"] menampilkan/menyembunyikan kata sandi.
 */
export function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.querySelector(button.dataset.passwordToggle);

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!visible));
            button.setAttribute('aria-label', visible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
            button.querySelector('i')?.classList.toggle('bi-eye', visible);
            button.querySelector('i')?.classList.toggle('bi-eye-slash', !visible);
        });
    });
}
