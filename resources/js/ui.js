/*
 | MATERI 4 - JavaScript dasar & manipulasi DOM
 | querySelector, addEventListener, classList, atribut data-*, aria-*.
 */

// Menu navigasi mobile
document.querySelectorAll('[data-nav-toggle]').forEach((btn) => {
    const target = document.querySelector(btn.dataset.navToggle);
    if (!target) return;
    btn.addEventListener('click', () => {
        const open = target.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', String(open));
    });
});

// Pesan flash bisa ditutup, dan hilang sendiri untuk pesan sukses
document.querySelectorAll('[data-flash]').forEach((box) => {
    box.querySelector('[data-flash-close]')?.addEventListener('click', () => box.remove());
    if (box.dataset.flash === 'success') setTimeout(() => box.remove(), 6000);
});

// Aksordeon FAQ
document.querySelectorAll('[data-accordion]').forEach((group) => {
    group.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
        const panel = document.getElementById(trigger.getAttribute('aria-controls'));
        trigger.addEventListener('click', () => {
            const willOpen = trigger.getAttribute('aria-expanded') !== 'true';
            // hanya satu panel terbuka pada satu waktu
            group.querySelectorAll('[data-accordion-trigger]').forEach((t) => {
                t.setAttribute('aria-expanded', 'false');
                document.getElementById(t.getAttribute('aria-controls')).dataset.open = 'false';
            });
            trigger.setAttribute('aria-expanded', String(willOpen));
            panel.dataset.open = String(willOpen);
        });
    });
});

// Konfirmasi sebelum aksi yang menghapus: <form data-confirm="Pesan...">
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
});

// Kirim form otomatis saat pilihan berubah: <select data-autosubmit>
document.querySelectorAll('[data-autosubmit]').forEach((el) => {
    el.addEventListener('change', () => el.form?.submit());
});

// Tampilkan nama berkas yang dipilih dan beri peringatan bila terlalu besar
document.querySelectorAll('input[type="file"][data-file-label]').forEach((input) => {
    const label = document.querySelector(input.dataset.fileLabel);
    const maxBytes = Number(input.dataset.maxBytes || 0);
    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!label) return;
        if (!file) { label.textContent = 'Belum ada berkas dipilih'; return; }
        if (maxBytes && file.size > maxBytes) {
            label.textContent = `${file.name} terlalu besar (maksimal ${Math.round(maxBytes / 1048576)} MB)`;
            input.value = '';
            return;
        }
        label.textContent = `${file.name} (${(file.size / 1024).toFixed(0)} KB)`;
    });
});

// Pratinjau foto peralatan sebelum diunggah
document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    const img = document.querySelector(input.dataset.preview);
    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file || !img) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
    });
});
