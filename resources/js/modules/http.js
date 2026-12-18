/**
 * Pembungkus Fetch API untuk komunikasi dengan backend Laravel.
 * Menyertakan token CSRF dan cookie sesi, serta menormalkan error.
 */

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

export class HttpError extends Error {
    constructor(message, status, errors = {}) {
        super(message);
        this.status = status;
        this.errors = errors;
    }
}

async function request(url, options = {}) {
    let response;

    try {
        response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken(),
                ...(options.headers ?? {}),
            },
        });
    } catch {
        throw new HttpError('Tidak dapat terhubung ke server. Periksa koneksi Anda.', 0);
    }

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const message = {
            401: 'Sesi Anda telah berakhir. Silakan masuk kembali.',
            403: 'Anda tidak memiliki akses untuk tindakan ini.',
            419: 'Sesi kedaluwarsa. Muat ulang halaman.',
            429: 'Terlalu banyak permintaan. Coba lagi sebentar.',
        }[response.status] ?? data.message ?? 'Terjadi kesalahan pada server.';

        throw new HttpError(message, response.status, data.errors ?? {});
    }

    return data;
}

export function getJson(url, params = {}, options = {}) {
    const query = new URLSearchParams(
        Object.entries(params).filter(([, value]) => value !== null && value !== undefined && value !== ''),
    ).toString();

    return request(query ? `${url}?${query}` : url, options);
}

export function postJson(url, body = {}, options = {}) {
    return request(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
        ...options,
    });
}
