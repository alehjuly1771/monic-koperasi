import { formatNumber } from './format.js';

/**
 * Input nominal (input[data-money]) diformat dengan pemisah ribuan saat
 * diketik. Server menormalkan kembali nilainya sebelum validasi, sehingga
 * form tetap berfungsi walau JavaScript nonaktif.
 */
export function initMoneyInputs(root = document) {
    root.querySelectorAll('input[data-money]').forEach((input) => {
        if (input.dataset.moneyReady) {
            return;
        }
        input.dataset.moneyReady = '1';

        const reformat = () => {
            const caretFromEnd = input.value.length - (input.selectionStart ?? input.value.length);
            const digits = input.value.replace(/[^\d]/g, '').replace(/^0+(?=\d)/, '');

            input.value = digits === '' ? '' : formatNumber(digits);

            const caret = Math.max(0, input.value.length - caretFromEnd);
            input.setSelectionRange(caret, caret);
        };

        input.addEventListener('input', reformat);

        // Server selalu mengirim nilai awal berupa angka bulat polos.
        if (input.value !== '') {
            const digits = input.value.replace(/[^\d]/g, '');
            input.value = digits === '' ? '' : formatNumber(digits);
        }
    });
}
