<?php

/*
 | Terjemahan pesan validasi (bahasa Indonesia). Kunci yang tidak ada di sini
 | otomatis memakai bahasa cadangan (en), jadi file ini cukup memuat yang dipakai aplikasi.
 */
return [
    'accepted' => ':attribute harus disetujui.',
    'array' => ':attribute harus berupa daftar.',
    'after_or_equal' => ':attribute harus sama dengan atau setelah :date.',
    'before_or_equal' => ':attribute harus sama dengan atau sebelum :date.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':attribute bukan tanggal yang valid.',
    'distinct' => ':attribute terisi ganda. Gabungkan jumlahnya pada satu baris.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'file' => ':attribute harus berupa berkas.',
    'image' => ':attribute harus berupa gambar.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'mimes' => ':attribute harus berformat: :values.',
    'required' => ':attribute wajib diisi.',
    'regex' => 'Format :attribute tidak valid.',
    'unique' => ':attribute sudah dipakai.',

    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'file' => 'Ukuran :attribute tidak boleh lebih dari :max KB.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
        'array' => ':attribute tidak boleh lebih dari :max butir.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'file' => 'Ukuran :attribute minimal :min KB.',
        'string' => ':attribute minimal :min karakter.',
        'array' => ':attribute minimal :min butir.',
    ],

    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'phone' => 'Nomor telepon',
        'address' => 'Alamat',
        'password' => 'Kata sandi',
        'start_date' => 'Tanggal mulai',
        'end_date' => 'Tanggal selesai',
        'items' => 'Daftar alat',
        'items.*.equipment_id' => 'Alat',
        'items.*.quantity' => 'Jumlah',
        'note' => 'Catatan',
        'proof' => 'Bukti pembayaran',
        'category_id' => 'Kategori',
        'price_per_day' => 'Tarif per hari',
        'stock' => 'Stok',
        'photo' => 'Foto',
        'description' => 'Deskripsi',
        'specs' => 'Spesifikasi',
        'daily_fine' => 'Tarif denda',
        'bank_account' => 'Rekening',
        'returned_at' => 'Tanggal dikembalikan',
        'return_condition' => 'Kondisi barang',
        'from' => 'Tanggal awal',
        'to' => 'Tanggal akhir',
    ],
];
