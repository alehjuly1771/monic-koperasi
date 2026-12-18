import { initMemberPicker } from '../modules/member-picker.js';
import { postJson, getJson } from '../modules/http.js';
import { debounce, escapeHtml, formatRupiah, parseMoney } from '../modules/format.js';

/**
 * Form pengajuan pinjaman: simulasi angsuran dihitung oleh server
 * (POST /pinjaman/simulasi) agar sama persis dengan perhitungan saat
 * pinjaman disimpan.
 */
export default function initPinjamanCreate() {
    const form = document.getElementById('formPinjaman');
    const jumlah = form.querySelector('#jumlah_pinjaman');
    const tenor = form.querySelector('#tenor_bulan');
    const ringkasan = document.getElementById('simulasiRingkasan');
    const jadwal = document.getElementById('simulasiJadwal');
    const picker = form.querySelector('[data-member-picker]');
    const memberInfo = document.getElementById('infoAnggota');

    const simulasi = debounce(async () => {
        const nilai = parseMoney(jumlah.value);

        if (!nilai || !tenor.value) {
            ringkasan.innerHTML = '<p class="text-muted small mb-0">Isi jumlah pinjaman dan tenor untuk melihat simulasi.</p>';
            jadwal.innerHTML = '';
            return;
        }

        ringkasan.setAttribute('aria-busy', 'true');

        try {
            const data = await postJson(form.dataset.simulasiUrl, { jumlah_pinjaman: nilai, tenor_bulan: Number(tenor.value) });
            renderSimulasi(data);
        } catch (error) {
            const pesan = Object.values(error.errors ?? {}).flat()[0] ?? error.message;
            ringkasan.innerHTML = `<p class="text-danger small mb-0">${escapeHtml(pesan)}</p>`;
            jadwal.innerHTML = '';
        } finally {
            ringkasan.removeAttribute('aria-busy');
        }
    }, 400);

    const renderSimulasi = ({ ringkasan: r, jadwal: rows }) => {
        ringkasan.innerHTML = `
            <div class="row g-3">
                <div class="col-6"><div class="small text-muted">Angsuran / bulan</div><div class="fs-5 fw-bold text-money">${formatRupiah(r.angsuran_per_bulan)}</div></div>
                <div class="col-6"><div class="small text-muted">Bunga flat</div><div class="fs-5 fw-bold">${r.bunga_persen}% / bln</div></div>
                <div class="col-6"><div class="small text-muted">Total bunga</div><div class="fw-semibold text-money">${formatRupiah(r.total_bunga)}</div></div>
                <div class="col-6"><div class="small text-muted">Total kewajiban</div><div class="fw-semibold text-money">${formatRupiah(r.total_kewajiban)}</div></div>
            </div>`;

        jadwal.innerHTML = `
            <div class="table-responsive" style="max-height: 320px">
                <table class="table table-sm">
                    <caption class="visually-hidden">Simulasi jadwal angsuran</caption>
                    <thead><tr><th scope="col">Ke</th><th scope="col" class="text-end">Pokok</th><th scope="col" class="text-end">Bunga</th><th scope="col" class="text-end">Angsuran</th><th scope="col" class="text-end">Sisa pokok</th></tr></thead>
                    <tbody>
                        ${rows.map((row) => `<tr>
                            <td>${row.angsuran_ke}</td>
                            <td class="text-end text-money">${formatRupiah(row.pokok)}</td>
                            <td class="text-end text-money">${formatRupiah(row.bunga)}</td>
                            <td class="text-end text-money fw-semibold">${formatRupiah(row.jumlah)}</td>
                            <td class="text-end text-money">${formatRupiah(row.sisa)}</td>
                        </tr>`).join('')}
                    </tbody>
                </table>
            </div>`;
    };

    jumlah.addEventListener('input', simulasi);
    tenor.addEventListener('input', simulasi);
    simulasi();

    if (picker) {
        initMemberPicker(picker, async (member) => {
            if (!member) {
                memberInfo.innerHTML = '';
                return;
            }

            try {
                const data = await getJson(picker.dataset.summaryUrl.replace('__ID__', member.id));
                memberInfo.innerHTML = data.pinjaman_aktif
                    ? `<div class="alert alert-warning small mb-0 mt-2"><i class="bi bi-exclamation-triangle alert-icon me-1" aria-hidden="true"></i>
                        Anggota masih memiliki pinjaman ${data.pinjaman_aktif.kode} (${data.pinjaman_aktif.status}). Pengajuan baru akan ditolak sistem.</div>`
                    : `<div class="small text-muted mt-2">Total simpanan: <strong class="text-money">${formatRupiah(data.saldo.total)}</strong> · tidak ada pinjaman berjalan.</div>`;
            } catch (error) {
                memberInfo.innerHTML = `<div class="small text-danger mt-2">${escapeHtml(error.message)}</div>`;
            }
        });
    }
}
