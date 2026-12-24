<?php

return [
    // Zona waktu yang dipakai untuk rekap harian dan tampilan jam.
    'zona_waktu' => env('JIMPITAN_ZONA_WAKTU', 'Asia/Jakarta'),

    // Rp per 1 kredit. Top-up Rp50.000 = 50 kredit. Jangan diubah setelah ada transaksi.
    'nilai_kredit' => 1000,

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'production' => env('MIDTRANS_IS_PRODUCTION', false),
        // Opsional, dipisah koma. Contoh: qris,bca_va,bni_va,bri_va,permata_va,other_va
        // Kosongkan agar mengikuti pengaturan Snap Preferences di dashboard Midtrans.
        'enabled_payments' => env('MIDTRANS_ENABLED_PAYMENTS'),
    ],
];
