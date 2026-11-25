<?php

namespace Database\Seeders;

use App\Models\Fine;
use Illuminate\Database\Seeder;

class FineSeeder extends Seeder
{
    public function run(): void
    {
        $fines = array (
  0 => 
  array (
    'id' => 3,
    'order_id' => 30,
    'type' => 'keterlambatan',
    'delay_hours' => 1,
    'amount' => '34000.00',
    'description' => 'Contoh denda keterlambatan pengembalian mobil.',
    'proof_image' => NULL,
    'payment_proof' => NULL,
    'payment_rejected_reason' => NULL,
    'status' => 'paid',
    'created_at' => '2026-07-26T23:40:29.000000Z',
    'updated_at' => '2026-07-27T00:56:23.000000Z',
  ),
  1 => 
  array (
    'id' => 5,
    'order_id' => 7,
    'type' => 'keterlambatan',
    'delay_hours' => 2,
    'amount' => '240000.00',
    'description' => 'Contoh denda keterlambatan pengembalian mobil.',
    'proof_image' => NULL,
    'payment_proof' => NULL,
    'payment_rejected_reason' => NULL,
    'status' => 'paid',
    'created_at' => '2026-07-28T09:07:52.000000Z',
    'updated_at' => '2026-07-28T09:11:40.000000Z',
  ),
);

        foreach ($fines as $fine) {
            Fine::updateOrCreate(['id' => $fine['id']], $fine);
        }
    }
}
