
import { getJSON, rentalDays, rupiah, todayISO } from './format';

document.querySelectorAll('[data-clear-rental-draft]').forEach((el) => {
    try { localStorage.removeItem(el.dataset.clearRentalDraft); } catch {}
});

const form = document.querySelector('#rental-form');

if (form) {
    const catalog = JSON.parse(document.querySelector('#equipment-data').textContent);
    const byId = new Map(catalog.map((e) => [String(e.id), e]));
    const initialItems = Object.values(JSON.parse(document.querySelector('#initial-items').textContent || '[]') || {});
    const hasServerState = form.dataset.hasOld === '1';

    const rowsBox = form.querySelector('#item-rows');
    const template = document.querySelector('#item-row-template');
    const addBtn = form.querySelector('#add-item');
    const daysEl = form.querySelector('#summary-days');
    const totalEl = form.querySelector('#summary-total');
    const submitBtn = form.querySelector('#submit-rental');
    const emptyEl = form.querySelector('#empty-rows');
    const DRAFT_KEY = form.dataset.draftKey;

    let nextIndex = 0;
    const stock = new Map();


    const saveDraft = () => {
        try {
            const items = [...rowsBox.querySelectorAll('[data-row]')].map((r) => ({
                equipment_id: r.querySelector('select').value,
                quantity: r.querySelector('[data-qty]').value,
                start_date: r.querySelector('[data-start]').value,
                end_date: r.querySelector('[data-end]').value,
            }));
            localStorage.setItem(DRAFT_KEY, JSON.stringify({ items }));
        } catch {  }
    };
    const loadDraft = () => {
        try { return JSON.parse(localStorage.getItem(DRAFT_KEY) || 'null'); } catch { return null; }
    };
    

    const recalc = () => {
        let total = 0;
        let valid = rowsBox.children.length > 0;
        addBtn.disabled = rowsBox.children.length >= 15;
        const seen = new Set();

        rowsBox.querySelectorAll('[data-row]').forEach((r) => {
            const start = r.querySelector('[data-start]').value;
            const end = r.querySelector('[data-end]').value;
            const days = rentalDays(start, end);
            r.querySelector('[data-days]').textContent = days ? `${days} hari sewa` : '';
            const item = byId.get(r.querySelector('select').value);
            const qty = Math.max(0, parseInt(r.querySelector('[data-qty]').value, 10) || 0);
            const free = stock.get(r);
            if (free != null) {
                const info = r.querySelector('[data-stock-info]');
                info.textContent = free === 0 ? 'Habis pada tanggal ini.' : qty > free ? `Hanya tersisa ${free} unit pada tanggal ini.` : `Tersedia ${free} unit pada tanggal ini.`;
                info.className = 'mt-1 text-xs font-semibold ' + (free === 0 || qty > free ? 'text-rose-700' : 'text-emerald-800');
            }
            const sub = item ? item.price * qty * days : 0;
            r.querySelector('[data-subtotal]').textContent = item && days ? rupiah(sub) : '-';
            total += sub;

            if (!item || !days || start < todayISO() || qty < 1 || qty > 50 || free == null || qty > free || seen.has(item?.id)) valid = false;
            if (item) seen.add(item.id);
        });

        daysEl.textContent = String(rowsBox.children.length);
        totalEl.textContent = rupiah(total);
        submitBtn.disabled = !valid;
        emptyEl.classList.toggle('hidden', rowsBox.children.length > 0);
        saveDraft();
    };

    const tokens = new WeakMap();
    const checkRow = async (row) => {
        const info = row.querySelector('[data-stock-info]');
        const id = row.querySelector('select').value;
        const s = row.querySelector('[data-start]').value;
        const e = row.querySelector('[data-end]').value;
        const token = (tokens.get(row) || 0) + 1;
        tokens.set(row, token);
        stock.set(row, null);

        if (!id || !s || !e || e < s || s < todayISO()) {
            stock.set(row, null);
            info.textContent = id ? 'Pilih tanggal sewa yang valid.' : '';
            info.className = 'mt-1 text-xs text-pine-600';
            return recalc();
        }

        info.textContent = 'Memeriksa stok...';
        info.className = 'mt-1 text-xs text-pine-600';
        recalc();

        try {
            const data = await getJSON(form.dataset.availabilityUrl, { start_date: s, end_date: e, equipment_id: id });
            if (tokens.get(row) !== token) return;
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
            if (tokens.get(row) !== token) return;
            stock.set(row, null);
            info.textContent = 'Stok belum bisa dicek. Ubah tanggal untuk mencoba lagi.';
            info.className = 'mt-1 text-xs text-amber-800';
        }
        recalc();
    };

    const addRow = (item = {}, focus = false) => {
        if (rowsBox.children.length >= 15) return;
        const i = nextIndex++;
        const row = template.content.firstElementChild.cloneNode(true);
        const select = row.querySelector('select');
        const qty = row.querySelector('[data-qty]');

        select.name = `items[${i}][equipment_id]`;
        qty.name = `items[${i}][quantity]`;
        const start = row.querySelector('[data-start]');
        const end = row.querySelector('[data-end]');
        start.name = `items[${i}][start_date]`;
        end.name = `items[${i}][end_date]`;
        start.value = item.start_date ?? '';
        end.value = item.end_date ?? '';
        end.min = start.value || todayISO();
        start.addEventListener('change', () => {
            end.min = start.value || todayISO();
            if (end.value && end.value < start.value) end.value = '';
            checkRow(row);
        });
        end.addEventListener('change', () => checkRow(row));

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
            qty.value = Math.min(Math.max(1, v), Math.max(1, Math.min(50, max)));
            recalc();
        };
        row.querySelector('[data-dec]').addEventListener('click', () => setQty((parseInt(qty.value, 10) || 1) - 1));
        row.querySelector('[data-inc]').addEventListener('click', () => setQty((parseInt(qty.value, 10) || 0) + 1));
        qty.addEventListener('input', () => recalc());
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

    form.addEventListener('submit', saveDraft);


    const draft = loadDraft();
    const saved = Array.isArray(draft?.items) ? draft.items.filter((d) => d && byId.has(String(d.equipment_id))) : [];
    const seed = hasServerState ? [...initialItems] : [...saved];
    if (!hasServerState) {
        for (const item of initialItems) {
            if (!byId.has(String(item.equipment_id))) continue;
            if (!seed.some((old) => String(old.equipment_id) === String(item.equipment_id))) {
                if (seed.length < 15) seed.push(item);
                else {
                    const notice = form.querySelector('#draft-notice');
                    notice.textContent = 'Maksimal 15 jenis alat. Hapus satu alat sebelum menambah alat lain.';
                    notice.classList.remove('hidden');
                }
            }
        }
    }
    if (seed.length) seed.slice(0, 15).forEach((it) => addRow(it)); else addRow();
    recalc();
}
