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
