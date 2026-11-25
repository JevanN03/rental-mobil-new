<?php

use Illuminate\Support\Str;

return [

    /* Penyimpanan data sesi pengguna. */

    'driver' => env('SESSION_DRIVER', 'database'),

    /* Durasi sesi dalam menit dan pilihan untuk mengakhirinya saat peramban ditutup. */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /* Enkripsi data sesi sebelum disimpan. */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /* Direktori penyimpanan sesi berbasis berkas. */

    'files' => storage_path('framework/sessions'),

    /* Koneksi basis data untuk penyimpanan sesi. */

    'connection' => env('SESSION_CONNECTION'),

    /* Tabel untuk menyimpan sesi pengguna. */

    'table' => env('SESSION_TABLE', 'sessions'),

    /* Penyimpanan tembolok yang digunakan oleh pengelola sesi. */

    'store' => env('SESSION_STORE'),

    /* Peluang membersihkan sesi kedaluwarsa pada setiap permintaan. */

    'lottery' => [2, 100],

    /* Nama kuki yang membawa pengenal sesi. */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    /* Jalur situs tempat kuki sesi berlaku. */

    'path' => env('SESSION_PATH', '/'),

    /* Domain tempat kuki sesi berlaku. */

    'domain' => env('SESSION_DOMAIN'),

    /* Batasi pengiriman kuki sesi ke koneksi HTTPS. */

    'secure' => env('SESSION_SECURE_COOKIE', env('APP_ENV') === 'production'),

    /* Cegah skrip halaman membaca kuki sesi. */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /* Atur pengiriman kuki sesi pada permintaan lintas situs. */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /* Pisahkan kuki menurut situs tingkat atas. */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
