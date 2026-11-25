<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi basis data dengan data awal aplikasi.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CarSeeder::class,
            DriverSeeder::class,
            CarConditionSeeder::class,
            OrderSeeder::class,
            FineSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
