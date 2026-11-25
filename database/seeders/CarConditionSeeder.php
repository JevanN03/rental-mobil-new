<?php

namespace Database\Seeders;

use App\Models\CarCondition;
use Illuminate\Database\Seeder;

class CarConditionSeeder extends Seeder
{
    public function run(): void
    {
        $conditions = [
            [
                'id' => 1,
                'car_id' => 1,
                'created_at' => '2026-05-03 23:51:14',
                'updated_at' => '2026-06-01 20:17:09',
            ],
            [
                'id' => 2,
                'car_id' => 1,
                'created_at' => '2026-06-01 00:00:40',
                'updated_at' => '2026-06-01 20:17:09',
            ],
            [
                'id' => 3,
                'car_id' => 2,
                'created_at' => '2026-06-01 20:35:52',
                'updated_at' => '2026-06-01 20:35:52',
            ],
            [
                'id' => 4,
                'car_id' => 3,
                'created_at' => '2026-07-30 06:02:30',
                'updated_at' => '2026-07-30 06:02:30',
            ],
        ];

        foreach ($conditions as $condition) {
            CarCondition::updateOrCreate(['id' => $condition['id']], $condition);
        }
    }
}
