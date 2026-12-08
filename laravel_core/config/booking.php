<?php

return [

    /*
    |--------------------------------------------------------------------------
    * Batas waktu penahanan kursi (seat hold) sebelum pembayaran lunas.
    |--------------------------------------------------------------------------
    *
    * Kursi yang ditahan saat booking dibuat akan otomatis dilepaskan setelah
    * batas waktu ini jika pembayaran belum dilakukan.
    */
    'seat_hold_minutes' => env('SEAT_HOLD_MINUTES', 15),

    /*
    |--------------------------------------------------------------------------
    * Retensi dokumen identitas penumpang (hari)
    |--------------------------------------------------------------------------
    *
    * Dokumen identitas (KTP/Paspor) yang melewati batas waktu retensi akan
    * dianonimasi/dihapus oleh command documents:purge-expired tanpa
    * menghapus histori transaksi keuangan (booking, payment attempt, log).
    */
    'document_retention_days' => env('DOCUMENT_RETENTION_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    * Mata uang transaksi
    |--------------------------------------------------------------------------
    */
    'currency' => env('BOOKING_CURRENCY', 'IDR'),

    /*
    |--------------------------------------------------------------------------
    * Harga add-on (asuransi & bagasi) terpusat di konfigurasi.
    |--------------------------------------------------------------------------
    *
    * Harga ini digunakan secara konsisten pada halaman checkout/review,
    * snapshot harga booking, gateway pembayaran, email, dan admin. Jangan
    * menuliskan angka ini secara hard-coded di controller atau view.
    */
    'addons' => [
        'insurance' => [
            'price' => (int) env('BOOKING_INSURANCE_PRICE', 75000),
            'label' => 'Asuransi Perjalanan',
        ],
        'baggage' => [
            'price' => (int) env('BOOKING_BAGGAGE_PRICE', 150000),
            'label' => 'Bagasi Tambahan',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    * Biaya tambahan (admin & pajak)
    |--------------------------------------------------------------------------
    */
    'fees' => [
        'admin_fee' => (int) env('BOOKING_ADMIN_FEE', 0),
        'tax' => (int) env('BOOKING_TAX', 0),
    ],

    /*
    |--------------------------------------------------------------------------
    * Kelipatan harga untuk perjalanan pulang-pergi (round-trip).
    |--------------------------------------------------------------------------
    */
    'round_trip_multiplier' => (int) env('BOOKING_ROUND_TRIP_MULTIPLIER', 2),

    /*
    |--------------------------------------------------------------------------
    * Timeout HTTP panggilan API provider (detik)
    |--------------------------------------------------------------------------
    */
    'providers' => [
        'midtrans' => [
            'timeout' => (int) env('MIDTRANS_HTTP_TIMEOUT', 30),
        ],
        'doku' => [
            'timeout' => (int) env('DOKU_HTTP_TIMEOUT', 30),
        ],
    ],

];
