<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Toyota Avanza Veloz',
    'plate_number' => 'DEMO-001',
    'brand' => 'Toyota',
    'year' => 'Avanza Veloz',
    'type' => 'MPV',
    'color' => 'Silver',
    'transmission' => 'MT',
    'fuel_type' => 'Bensin',
    'capacity' => 7,
    'price_per_day' => '340000.00',
    'price_per_hour' => '43000.00',
    'price_with_driver' => '550000.00',
    'status' => 'available',
    'image_path' => NULL,
    'created_at' => '2026-05-03T23:47:49.000000Z',
    'updated_at' => '2026-07-29T00:26:21.000000Z',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Suzuki XL7 Alpha',
    'plate_number' => 'DEMO-002',
    'brand' => 'Suzuki',
    'year' => 'XL7',
    'type' => 'MPV',
    'color' => 'Coklat',
    'transmission' => 'AT',
    'fuel_type' => 'Bensin',
    'capacity' => 7,
    'price_per_day' => '400000.00',
    'price_per_hour' => '70000.00',
    'price_with_driver' => NULL,
    'status' => 'available',
    'image_path' => NULL,
    'created_at' => '2026-06-01T20:35:03.000000Z',
    'updated_at' => '2026-07-30T00:54:40.000000Z',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Toyota Rush',
    'plate_number' => 'DEMO-003',
    'brand' => 'Toyota',
    'year' => '2019',
    'type' => 'SUV',
    'color' => 'Putih',
    'transmission' => 'MT',
    'fuel_type' => 'Bensin',
    'capacity' => 7,
    'price_per_day' => '350000.00',
    'price_per_hour' => '45000.00',
    'price_with_driver' => '550000.00',
    'status' => 'available',
    'image_path' => NULL,
    'created_at' => '2026-07-30T06:01:28.000000Z',
    'updated_at' => '2026-07-30T06:01:28.000000Z',
  ),
);

        foreach ($cars as $car) {
            Car::updateOrCreate(['id' => $car['id']], $car);
        }
    }
}
