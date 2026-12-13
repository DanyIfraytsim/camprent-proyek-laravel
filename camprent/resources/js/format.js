

const rupiahFormatter = new Intl.NumberFormat('id-ID');

export const rupiah = (n) => 'Rp ' + rupiahFormatter.format(Number(n) || 0);


export function rentalDays(start, end) {
    if (!start || !end) return 0;
    const s = new Date(start + 'T00:00:00');
    const e = new Date(end + 'T00:00:00');
    const diff = Math.round((e - s) / 86400000);
    return diff < 0 ? 0 : diff + 1;
}

export const todayISO = () => {
    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    return d.toISOString().slice(0, 10);
};

export function debounce(fn, wait = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), wait);
    };
}


export async function getJSON(url, params) {
    const res = await fetch(`${url}?${new URLSearchParams(params)}`, {
        headers: { Accept: 'application/json' },
    });
    if (!res.ok) {
        const err = new Error('Permintaan gagal');
        err.status = res.status;
        try { err.body = await res.json(); } catch {  }
        throw err;
    }
    return res.json();
}
