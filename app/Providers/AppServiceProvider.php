<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan layanan aplikasi.
     */
    public function register(): void
    {
        //
    }

    /**
     * Siapkan layanan sebelum permintaan diproses.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
