/*
 | MATERI 5 - JavaScript lanjutan pada form pemesanan (KF-05 & KF-06)
 |  - DOM dinamis      : baris alat ditambah/dihapus dari <template>
 |  - Asynchronous JS  : cek stok tiap baris ke server dengan fetch + async/await
 |  - Web Storage      : draf form disimpan di localStorage (try/catch, boleh kosong)
 |
 | Total di layar hanya PRATINJAU. Server menghitung ulang saat pesanan disimpan.
 */
import { debounce, getJSON, rentalDays, rupiah, todayISO } from './format';

const form = document.querySelector('#rental-form');

if (form) {
    const catalog = JSON.parse(document.querySelector('#equipment-data').textContent);
    const byId = new Map(catalog.map((e) => [String(e.id), e]));
    const initialItems = JSON.parse(document.querySelector('#initial-items').textContent || '[]');
    const hasServerState = form.dataset.hasOld === '1';

    const rowsBox = form.querySelector('#item-rows');
    const template = document.querySelector('#item-row-template');
    const addBtn = form.querySelector('#add-item');
    const startEl = form.querySelector('[name="start_date"]');
    const endEl = form.querySelector('[name="end_date"]');
    const daysEl = form.querySelector('#summary-days');
    const totalEl = form.querySelector('#summary-total');
    const submitBtn = form.querySelector('#submit-rental');
    const emptyEl = form.querySelector('#empty-rows');
    const DRAFT_KEY = 'camprent:draft';

    let nextIndex = 0;
    const stock = new Map();   // rowEl -> sisa unit dari server (null = belum diketahui)

    startEl.min = todayISO();
    endEl.min = todayISO();

    // ---------- Draf localStorage ----------
    const saveDraft = () => {
        try {
            const items = [...rowsBox.querySelectorAll('[data-row]')].map((r) => ({
                equipment_id: r.querySelector('select').value,
                quantity: r.querySelector('[data-qty]').value,
            }));
            localStorage.setItem(DRAFT_KEY, JSON.stringify({ start: startEl.value, end: endEl.value, items }));
        } catch { /* storage dinonaktifkan: abaikan */ }
    };
    const loadDraft = () => {
        try { return JSON.parse(localStorage.getItem(DRAFT_KEY) || 'null'); } catch { return null; }
    };
    const clearDraft = () => { try { localStorage.removeItem(DRAFT_KEY); } catch { /* abaikan */ } };

    // ---------- Pratinjau total ----------
    const recalc = () => {
        const days = rentalDays(startEl.value, endEl.value);
        let total = 0;
        let valid = days > 0 && rowsBox.children.length > 0;

        rowsBox.querySelectorAll('[data-row]').forEach((r) => {
            const item = byId.get(r.querySelector('select').value);
            const qty = Math.max(0, parseInt(r.querySelector('[data-qty]').value, 10) || 0);
            const free = stock.get(r);
            const sub = item ? item.price * qty * days : 0;
            r.querySelector('[data-subtotal]').textContent = item && days ? rupiah(sub) : '-';
            total += sub;

            if (!item || qty < 1 || (free !== null && free !== undefined && qty > free)) valid = false;
        });

        daysEl.textContent = days ? `${days} hari` : '-';
        totalEl.textContent = rupiah(total);
        submitBtn.disabled = !valid;
        emptyEl.classList.toggle('hidden', rowsBox.children.length > 0);
        saveDraft();
    };

    // ---------- Cek stok per baris (async) ----------
    const tokens = new WeakMap();
    const checkRow = async (row) => {
        const info = row.querySelector('[data-stock-info]');
        const id = row.querySelector('select').value;
        const s = startEl.value;
        const e = endEl.value;

        if (!id || !s || !e || e < s) {
            stock.set(row, null);
            info.textContent = id ? 'Pilih tanggal sewa untuk melihat stok.' : '';
            info.className = 'mt-1 text-xs text-pine-600';
            return recalc();
        }

        info.textContent = 'Memeriksa stok...';
        info.className = 'mt-1 text-xs text-pine-600';
        const token = (tokens.get(row) || 0) + 1;
        tokens.set(row, token);

        try {
            const data = await getJSON(form.dataset.availabilityUrl, { start_date: s, end_date: e, equipment_id: id });
            if (tokens.get(row) !== token) return;   // respons usang
            const free = data.items[0]?.available ?? 0;
            stock.set(row, free);
            const qty = parseInt(row.querySelector('[data-qty]').value, 10) || 0;
            if (free === 0) {
                info.textContent = 'Habis pada tanggal ini.';
                info.className = 'mt-1 text-xs font-semibold text-rose-700';
            } else if (qty > free) {
                info.textContent = `Hanya tersisa ${free} unit pada tanggal ini.`;
                info.className = 'mt-1 text-xs font-semibold text-rose-700';
            } else {
                info.textContent = `Tersedia ${free} unit pada tanggal ini.`;
                info.className = 'mt-1 text-xs font-semibold text-emerald-800';
            }
        } catch {
            stock.set(row, null);   // server tetap memvalidasi saat pesanan dikirim
            info.textContent = 'Stok belum bisa dicek. Server akan memeriksa saat pesanan dikirim.';
            info.className = 'mt-1 text-xs text-amber-800';
        }
        recalc();
    };
    const checkAllRows = () => rowsBox.querySelectorAll('[data-row]').forEach(checkRow);
    const checkAllDebounced = debounce(checkAllRows, 300);

    // ---------- Tambah / hapus baris (DOM dinamis) ----------
    const addRow = (item = {}, focus = false) => {
        const i = nextIndex++;
        const row = template.content.firstElementChild.cloneNode(true);
        const select = row.querySelector('select');
        const qty = row.querySelector('[data-qty]');

        select.name = `items[${i}][equipment_id]`;
        qty.name = `items[${i}][quantity]`;

        // isi pilihan alat, dikelompokkan per kategori
        const groups = new Map();
        catalog.forEach((e) => {
            if (!groups.has(e.category)) {
                const g = document.createElement('optgroup');
                g.label = e.category ?? 'Lainnya';
                groups.set(e.category, g);
            }
            const o = document.createElement('option');
            o.value = e.id;
            o.textContent = `${e.name} (${rupiah(e.price)}/hari)`;
            groups.get(e.category).append(o);
        });
        groups.forEach((g) => select.append(g));

        select.value = item.equipment_id ?? '';
        qty.value = item.quantity ?? 1;

        const setQty = (v) => {
            const max = byId.get(select.value)?.stock ?? 50;
            qty.value = Math.min(Math.max(1, v), max);
            checkRow(row);
        };
        row.querySelector('[data-dec]').addEventListener('click', () => setQty((parseInt(qty.value, 10) || 1) - 1));
        row.querySelector('[data-inc]').addEventListener('click', () => setQty((parseInt(qty.value, 10) || 0) + 1));
        qty.addEventListener('input', () => checkRow(row));
        select.addEventListener('change', () => { qty.value = 1; checkRow(row); });
        row.querySelector('[data-remove]').addEventListener('click', () => {
            stock.delete(row);
            row.remove();
            recalc();
        });

        rowsBox.append(row);
        stock.set(row, null);
        checkRow(row);
        if (focus) select.focus();
    };

    addBtn.addEventListener('click', () => addRow({}, true));

    startEl.addEventListener('change', () => {
        if (endEl.value && endEl.value < startEl.value) endEl.value = startEl.value;
        endEl.min = startEl.value || todayISO();
        checkAllDebounced();
    });
    endEl.addEventListener('change', checkAllDebounced);
    form.addEventListener('submit', clearDraft);

    // ---------- Inisialisasi ----------
    // Prioritas: input lama dari server (validasi gagal) > pilihan dari URL > draf tersimpan > baris kosong
    let seed = initialItems;
    if (!hasServerState && initialItems.length === 0) {
        const draft = loadDraft();
        if (draft) {
            if (!startEl.value && draft.start >= todayISO()) startEl.value = draft.start;
            if (!endEl.value && draft.end >= todayISO()) endEl.value = draft.end;
            seed = (draft.items || []).filter((d) => byId.has(String(d.equipment_id)));
        }
    }
    if (seed.length) seed.forEach((it) => addRow(it)); else addRow();
    recalc();
}
