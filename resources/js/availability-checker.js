/*
 | MATERI 5 - JavaScript lanjutan: DOM dinamis + asynchronous JavaScript (fetch, async/await)
 |
 | Dipakai di hero beranda dan halaman detail alat.
 | Markup: <div data-availability data-url="..." data-equipment-id="3"> ... </div>
 */
import { debounce, getJSON, rentalDays, rupiah, todayISO } from './format';

document.querySelectorAll('[data-availability]').forEach((root) => {
    const url = root.dataset.url;
    const equipmentId = root.dataset.equipmentId;
    const start = root.querySelector('[data-start]');
    const end = root.querySelector('[data-end]');
    const out = root.querySelector('[data-result]');
    const daysLabel = root.querySelector('[data-days]');
    const limit = Number(root.dataset.limit || 6);

    start.min = todayISO();
    end.min = todayISO();

    const message = (text, tone = 'text-pine-700') => {
        out.replaceChildren();
        const p = document.createElement('p');
        p.className = `text-sm ${tone}`;
        p.textContent = text;
        out.append(p);
    };

    // Elemen dibuat dengan createElement + textContent (bukan innerHTML) agar aman dari XSS
    const row = (item) => {
        const li = document.createElement('li');
        li.className = 'tag-drop flex items-center justify-between gap-3 py-2.5';

        const left = document.createElement('a');
        left.href = `/katalog/${item.slug}`;
        left.className = 'min-w-0 hover:underline';
        const name = document.createElement('span');
        name.className = 'block truncate text-sm font-semibold text-pine-900';
        name.textContent = item.name;
        const price = document.createElement('span');
        price.className = 'text-xs text-pine-600';
        price.textContent = `${rupiah(item.price_per_day)} per hari`;
        left.append(name, price);

        const badge = document.createElement('span');
        const ok = item.available > 0;
        badge.className = 'shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold ' +
            (ok ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900');
        badge.textContent = ok ? `${item.available} unit tersedia` : 'Habis';

        li.append(left, badge);
        return li;
    };

    let requestId = 0;

    const check = async () => {
        const s = start.value;
        const e = end.value;

        if (!s || !e) { out.replaceChildren(); daysLabel && (daysLabel.textContent = ''); return; }
        if (e < s) { message('Tanggal selesai harus sama dengan atau setelah tanggal mulai.', 'text-rose-700'); return; }

        daysLabel && (daysLabel.textContent = `${rentalDays(s, e)} hari sewa`);
        message('Memeriksa stok...');

        const current = ++requestId;   // abaikan respons lama bila pengguna sudah mengubah tanggal lagi
        try {
            const params = { start_date: s, end_date: e };
            if (equipmentId) params.equipment_id = equipmentId;

            const data = await getJSON(url, params);
            if (current !== requestId) return;

            if (equipmentId) {
                const item = data.items[0];
                const ok = item && item.available > 0;
                message(
                    ok ? `${item.available} dari ${item.stock} unit tersedia pada tanggal ini.` : 'Semua unit sudah terpesan pada tanggal ini.',
                    ok ? 'font-semibold text-emerald-800' : 'font-semibold text-rose-700'
                );
                root.dispatchEvent(new CustomEvent('availability:loaded', { detail: { item, days: data.days } }));
                return;
            }

            // Urutkan: yang tersedia dulu, ambil beberapa teratas
            const items = data.items.sort((a, b) => b.available - a.available).slice(0, limit);
            const ul = document.createElement('ul');
            ul.className = 'divide-y divide-pine-100';
            items.forEach((item) => ul.append(row(item)));
            out.replaceChildren(ul);
        } catch (err) {
            if (current !== requestId) return;
            const detail = err.body?.errors ? Object.values(err.body.errors).flat()[0] : null;
            message(detail || 'Stok tidak bisa dimuat. Coba lagi sebentar.', 'text-rose-700');
        }
    };

    const debounced = debounce(check, 250);
    start.addEventListener('change', () => {
        if (end.value && end.value < start.value) end.value = start.value;
        end.min = start.value || todayISO();
        debounced();
    });
    end.addEventListener('change', debounced);
});
