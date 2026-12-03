<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    /**
     * Pastikan halaman tentang perusahaan memuat informasi yang diharapkan.
     */
    public function test_about_page_loads_successfully(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('Tentang Kami');
        $response->assertSee('Bali Sentosa Rent Car');
        $response->assertSee('Hubungi Kami');
        $response->assertSee('+6281246916677');
        $response->assertSee('https://wa.me/6281246916677', false);
        $response->assertDontSee('81339364877');
        $response->assertSee('07:00 - 21:00 WITA');
        $response->assertDontSee('07:00 - 22:00 WITA');
    }

    /**
     * Pastikan tautan kontak lama mengarah ke halaman tentang perusahaan.
     */
    public function test_contact_page_redirects_to_about(): void
    {
        $response = $this->get('/contact');

        $response->assertRedirect('/about');
    }
}
