<?php

return [

    /* Nama aplikasi yang ditampilkan pada notifikasi. */

    'name' => env('APP_NAME', 'Bali Sentosa Rent Car'),

    /* Lingkungan tempat aplikasi dijalankan. */

    'env' => env('APP_ENV', 'production'),

    /* Tampilkan rincian kesalahan untuk penelusuran masalah saat pengembangan. */

    'debug' => (bool) env('APP_DEBUG', false),

    /* Alamat dasar untuk membuat tautan saat menjalankan perintah konsol. */

    'url' => env('APP_URL', 'http://localhost'),

    /* Zona waktu acuan untuk tanggal dan jam aplikasi. */

    'timezone' => 'Asia/Makassar',

    /* Bahasa utama aplikasi serta bahasa cadangan untuk terjemahan. */

    'locale' => env('APP_LOCALE', 'id'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'id'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /* Kunci untuk mengenkripsi dan membuka kembali data aplikasi. */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /* Penyimpanan status mode pemeliharaan. */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
