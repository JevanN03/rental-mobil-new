<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Pelanggan Contoh',
    'rating' => 5,
    'content' => 'Contoh ulasan: mobil nyaman dan pelayanan ramah.',
    'is_active' => 1,
    'created_at' => '2026-06-01T20:29:13.000000Z',
    'updated_at' => '2026-07-30T07:19:55.000000Z',
  ),
);

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(['id' => $testimonial['id']], $testimonial);
        }
    }
}
