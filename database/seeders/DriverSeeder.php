<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Sopir Contoh',
    'phone' => NULL,
    'address' => 'Jl. Contoh No. 2, Denpasar, Bali',
    'status' => 'available',
    'image_path' => NULL,
    'sim_path' => NULL,
    'ktp_path' => NULL,
    'created_at' => '2026-07-09T18:31:26.000000Z',
    'updated_at' => '2026-07-29T00:08:07.000000Z',
  ),
);

        foreach ($drivers as $driver) {
            Driver::updateOrCreate(['id' => $driver['id']], $driver);
        }
    }
}
