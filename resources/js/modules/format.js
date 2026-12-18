const rupiahFormatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

const numberFormatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

export function formatRupiah(value) {
    return rupiahFormatter.format(Number(value) || 0).replace(/ /g, ' ');
}

export function formatNumber(value) {
    return numberFormatter.format(Number(value) || 0);
}

/** "1.500.000" -> 1500000 */
export function parseMoney(value) {
    const digits = String(value ?? '').replace(/[^\d]/g, '');
    return digits === '' ? 0 : Number(digits);
}

export function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

export function debounce(fn, wait = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), wait);
    };
}
