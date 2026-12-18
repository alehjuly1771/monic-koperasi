import { initMemberPicker } from '../modules/member-picker.js';
import { getJson } from '../modules/http.js';
import { escapeHtml, formatNumber, formatRupiah } from '../modules/format.js';

/**
 * Form transaksi simpanan: setelah anggota dipilih, saldo per jenis diambil
 * dari server. Penarikan hanya diizinkan untuk simpanan sukarela.
 */
export default function initSimpananCreate() {
    const form = document.getElementById('formSimpanan');
    const picker = form.querySelector('[data-member-picker]');
    const panel = document.getElementById('panelSaldo');
    const jenis = form.querySelector('#jenis');
    const tipeInputs = form.querySelectorAll('input[name="tipe"]');
    const hint = document.getElementById('hintJenis');
    const jumlah = form.querySelector('#jumlah');

    // Nominal baku per jenis (dari config koperasi) diisikan otomatis selama
    // petugas belum mengetik nominal sendiri.
    const nominalBaku = {
        pokok: Number(form.dataset.nominalPokok),
        wajib: Number(form.dataset.nominalWajib),
    };
    let jumlahDiubah = jumlah.value !== '' && jumlah.dataset.default !== jumlah.value.replace(/\D/g, '');

    jumlah.addEventListener('input', () => {
        jumlahDiubah = true;
    });

    const syncNominal = () => {
        if (jumlahDiubah) {
            return;
        }

        const tarik = form.querySelector('input[name="tipe"]:checked')?.value === 'tarik';
        const baku = tarik ? null : nominalBaku[jenis.value];
        jumlah.value = baku ? formatNumber(baku) : '';
    };

    let saldo = null;

    const syncTipe = () => {
        const tipe = form.querySelector('input[name="tipe"]:checked')?.value;
        const tarik = tipe === 'tarik';

        jenis.querySelectorAll('option').forEach((option) => {
            option.disabled = tarik && option.value !== '' && option.value !== 'sukarela';
        });

        if (tarik && jenis.value !== 'sukarela') {
            jenis.value = 'sukarela';
        }

        hint.textContent = tarik
            ? `Penarikan hanya dari simpanan sukarela${saldo ? `, saldo tersedia ${formatRupiah(saldo.sukarela)}` : ''}.`
            : {
                pokok: 'Simpanan pokok dicatat satu kali saat bergabung.',
                wajib: 'Simpanan wajib dibayar setiap bulan.',
                sukarela: 'Simpanan sukarela dapat disetor dengan nominal bebas.',
            }[jenis.value] ?? '';

        syncNominal();
    };

    const renderSaldo = (data) => {
        saldo = data?.saldo ?? null;

        if (!data) {
            panel.innerHTML = '<p class="text-muted mb-0 small">Pilih anggota untuk melihat saldo simpanannya.</p>';
            syncTipe();
            return;
        }

        const rows = [
            ['Simpanan pokok', data.saldo.pokok],
            ['Simpanan wajib', data.saldo.wajib],
            ['Simpanan sukarela', data.saldo.sukarela],
        ].map(([label, value]) => `
            <div class="d-flex justify-content-between py-1">
                <span class="text-muted">${label}</span><span class="fw-semibold text-money">${formatRupiah(value)}</span>
            </div>`).join('');

        panel.innerHTML = `
            ${rows}
            <hr class="my-2">
            <div class="d-flex justify-content-between">
                <span class="fw-bold">Total</span><span class="fw-bold text-money">${formatRupiah(data.saldo.total)}</span>
            </div>`;
        syncTipe();
    };

    initMemberPicker(picker, async (member) => {
        if (!member) {
            renderSaldo(null);
            return;
        }

        panel.innerHTML = '<p class="text-muted mb-0 small">Memuat saldo...</p>';

        try {
            const url = picker.dataset.summaryUrl.replace('__ID__', member.id);
            renderSaldo(await getJson(url));
        } catch (error) {
            panel.innerHTML = `<p class="text-danger mb-0 small">${escapeHtml(error.message)}</p>`;
        }
    });

    tipeInputs.forEach((input) => input.addEventListener('change', syncTipe));
    jenis.addEventListener('change', syncTipe);
    syncTipe();
}
