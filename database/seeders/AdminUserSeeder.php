<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Admin Contoh',
    'email' => 'admin@example.com',
    'role' => 'admin',
    'phone' => NULL,
    'address' => NULL,
    'created_at' => '2026-05-03T23:42:35.000000Z',
    'updated_at' => '2026-05-03T23:42:35.000000Z',
  ),
  1 => 
  array (
    'id' => 3,
    'name' => 'Pelanggan Contoh',
    'email' => 'customer@example.com',
    'role' => 'penyewa',
    'phone' => NULL,
    'address' => 'Jl. Contoh No. 1, Denpasar, Bali',
    'created_at' => '2026-05-03T23:46:51.000000Z',
    'updated_at' => '2026-05-03T23:46:51.000000Z',
  ),
);

        foreach ($users as $user) {
            $u = User::firstOrNew(['id' => $user['id']]);
            // Pengisian ulang data contoh harus mempertahankan kata sandi akun yang sudah ada.
            if (! $u->exists) {
                $u->password = Str::random(40);
            }
            $u->forceFill($user)->save();
        }
    }
}
