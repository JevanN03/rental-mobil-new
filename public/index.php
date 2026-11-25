<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Periksa mode pemeliharaan sebelum memuat aplikasi.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Muat pemuat kelas Composer.
require __DIR__.'/../vendor/autoload.php';

// Jalankan Laravel untuk menangani permintaan HTTP.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
