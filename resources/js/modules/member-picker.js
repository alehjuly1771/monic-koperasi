import { getJson } from './http.js';
import { debounce, escapeHtml } from './format.js';

/**
 * Pemilih anggota aktif dengan pencarian ke server (GET /anggota/cari).
 * Markup: resources/views/components/member-picker.blade.php
 *
 * @param {HTMLElement} root  elemen [data-member-picker]
 * @param {(member: object|null) => void} onChange
 */
export function initMemberPicker(root, onChange = () => {}) {
    const input = root.querySelector('[data-picker-search]');
    const hidden = root.querySelector('[data-picker-value]');
    const results = root.querySelector('[data-picker-results]');
    const selected = root.querySelector('[data-picker-selected]');
    const selectedLabel = root.querySelector('[data-picker-selected-label]');
    const clearButton = root.querySelector('[data-picker-clear]');
    const searchBox = root.querySelector('[data-picker-searchbox]');
    const url = root.dataset.url;

    let options = [];
    let activeIndex = -1;

    const closeResults = () => {
        results.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        activeIndex = -1;
    };

    const select = (member) => {
        hidden.value = member ? member.id : '';
        selectedLabel.textContent = member ? `${member.nama} (${member.no_anggota})` : '';
        selected.hidden = !member;
        searchBox.hidden = Boolean(member);
        closeResults();
        hidden.dispatchEvent(new Event('change', { bubbles: true }));
        onChange(member);

        if (!member) {
            input.value = '';
            input.focus();
        }
    };

    const render = (message = null) => {
        results.hidden = false;
        input.setAttribute('aria-expanded', 'true');

        if (message) {
            results.innerHTML = `<div class="px-3 py-2 text-muted small">${escapeHtml(message)}</div>`;
            return;
        }

        results.innerHTML = options.map((m, i) => `
            <button type="button" role="option" id="${root.id}-opt-${i}" class="member-picker-option${i === activeIndex ? ' active' : ''}" data-index="${i}" aria-selected="${i === activeIndex}">
                <div class="fw-semibold">${escapeHtml(m.nama)}</div>
                <div class="small text-muted">${escapeHtml(m.no_anggota)} · NIK ${escapeHtml(m.nik)}</div>
            </button>`).join('');

        input.setAttribute('aria-activedescendant', activeIndex >= 0 ? `${root.id}-opt-${activeIndex}` : '');
    };

    const search = debounce(async () => {
        const q = input.value.trim();

        if (q.length < 2) {
            closeResults();
            return;
        }

        render('Mencari...');

        try {
            const { data } = await getJson(url, { q });
            options = data;
            activeIndex = data.length ? 0 : -1;
            render(data.length ? null : 'Anggota aktif tidak ditemukan.');
        } catch (error) {
            render(error.message);
        }
    }, 300);

    input.addEventListener('input', search);

    input.addEventListener('keydown', (event) => {
        if (results.hidden || !options.length) {
            return;
        }

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            activeIndex = (activeIndex + step + options.length) % options.length;
            render();
        } else if (event.key === 'Enter') {
            event.preventDefault();
            if (activeIndex >= 0) {
                select(options[activeIndex]);
            }
        } else if (event.key === 'Escape') {
            closeResults();
        }
    });

    results.addEventListener('mousedown', (event) => {
        const option = event.target.closest('[data-index]');
        if (option) {
            event.preventDefault();
            select(options[Number(option.dataset.index)]);
        }
    });

    input.addEventListener('blur', () => setTimeout(closeResults, 150));
    clearButton.addEventListener('click', () => select(null));

    // Anggota yang sudah dipilih dari server (old input atau parameter URL).
    if (hidden.value) {
        onChange({ id: Number(hidden.value) });
    }
}
