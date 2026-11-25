<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class IndonesianValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function car(): Car
    {
        return Car::create([
            'name' => 'Mobil Uji', 'brand' => 'Toyota', 'year' => '2024', 'type' => 'MPV',
            'plate_number' => 'DK 1234 TEST', 'transmission' => 'AT', 'capacity' => 7,
            'price_per_day' => 300000, 'status' => 'available',
        ]);
    }

    public function test_default_locale_has_translations_for_every_builtin_validation_rule(): void
    {
        $this->assertSame('id', app()->getLocale());
        $english = require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php');
        $indonesian = require lang_path('id/validation.php');
        unset($english['custom'], $english['attributes']);
        foreach (Arr::dot($english) as $key => $value) {
            $this->assertTrue(Arr::has($indonesian, $key), 'Terjemahan belum tersedia: ' . $key);
            $this->assertNotSame($value, Arr::get($indonesian, $key), $key);
        }
    }

    public function test_duplicate_plate_message_is_indonesian_and_keeps_original_error_key(): void
    {
        $car = $this->car();
        $this->actingAs($this->admin())->postJson(route('admin.cars.store'), ['plate_number' => $car->plate_number])
            ->assertUnprocessable()
            ->assertJsonPath('errors.plate_number.0', 'Nomor plat kendaraan sudah terdaftar.');
        $other = $car->replicate();
        $other->plate_number = 'DK 9999 TEST';
        $other->save();
        $this->putJson(route('admin.cars.update', $other), ['plate_number' => $car->plate_number])
            ->assertUnprocessable()
            ->assertJsonPath('errors.plate_number.0', 'Nomor plat kendaraan sudah terdaftar.');
        $this->assertSame('DK 9999 TEST', $other->fresh()->plate_number);
    }

    public function test_registration_errors_and_json_summary_are_indonesian(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Penyewa', 'email' => 'tidak-valid', 'phone' => '08123', 'address' => 'Denpasar',
            'password' => 'abc', 'password_confirmation' => 'xyz', 'terms' => '1',
        ])->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'Email harus berupa alamat email yang valid.')
            ->assertJsonPath('errors.password.0', 'Kata sandi harus berisi minimal 8 karakter.');
        $this->assertContains('Konfirmasi kata sandi tidak cocok.', $response->json('errors.password'));
        $this->assertStringContainsString('kesalahan lainnya', $response->json('message'));
        $this->assertStringNotContainsString('more errors', $response->json('message'));
        $this->assertDatabaseCount('users', 0);
    }

    public function test_customer_and_profile_email_errors_are_indonesian(): void
    {
        $renter = User::factory()->create(['role' => 'penyewa']);
        $taken = User::factory()->create();
        $data = ['name' => 'Nama Uji', 'email' => $taken->email, 'address' => 'Denpasar'];
        $this->actingAs($this->admin())->putJson(route('admin.customers.update', $renter), $data)
            ->assertUnprocessable()->assertJsonPath('errors.email.0', 'Email sudah digunakan oleh akun lain.');
        $this->actingAs($renter)->putJson(route('profile.update.ajax'), $data)
            ->assertUnprocessable()->assertJsonPath('errors.email.0', 'Email sudah digunakan oleh akun lain.');
    }

    public function test_admin_driver_and_report_validation_use_translated_field_labels(): void
    {
        $this->actingAs($this->admin());
        $this->postJson(route('admin.admins.store'), ['phone' => str_repeat('1', 21)])
            ->assertUnprocessable()->assertJsonPath('errors.phone.0', 'Nomor telepon tidak boleh lebih dari 20 karakter.');
        $this->postJson(route('admin.drivers.store'), ['name' => str_repeat('a', 256), 'status' => 'invalid'])
            ->assertUnprocessable()->assertJsonPath('errors.name.0', 'Nama tidak boleh lebih dari 255 karakter.')
            ->assertJsonPath('errors.status.0', 'Status yang dipilih tidak valid.');
        $this->getJson(route('admin.reports.index', ['report_type' => 'invalid']))
            ->assertUnprocessable()->assertJsonPath('errors.report_type.0', 'Jenis laporan yang dipilih tidak valid.');
        $this->getJson(route('admin.reports.index', ['start_date' => '2026-11-19', 'end_date' => '2026-11-18']))
            ->assertUnprocessable()->assertJsonPath('errors.end_date.0', 'Tanggal akhir tidak boleh sebelum tanggal mulai.');
    }

    public function test_fine_rejection_and_photo_caption_errors_are_indonesian(): void
    {
        $this->actingAs($this->admin());
        $this->postJson(route('admin.fines.store'), ['type' => 'keterlambatan', 'amount' => -1])
            ->assertUnprocessable()->assertJsonPath('errors.amount.0', 'Nominal denda harus minimal 0.')
            ->assertJsonPath('errors.delay_hours.0', 'Jumlah jam keterlambatan wajib diisi untuk denda keterlambatan.');
        $car = $this->car();
        $order = Order::create([
            'car_id' => $car->id, 'user_id' => User::factory()->create()->id,
            'start_date' => now(), 'end_date' => now()->addDay(), 'total_price' => 300000,
            'status' => 'pending', 'payment_status' => 'dp_uploaded',
        ]);
        $this->postJson(route('admin.orders.verify-payment', $order), ['action' => 'reject'])
            ->assertUnprocessable()->assertJsonPath('errors.rejected_reason.0', 'Alasan penolakan wajib diisi saat menolak pembayaran.');
        $response = $this->postJson(route('admin.car-conditions.store'), [
            'car_id' => $car->id, 'captions' => ['eksterior' => [str_repeat('a', 501)]],
        ])->assertUnprocessable();
        $this->assertSame('Keterangan foto tidak boleh lebih dari 500 karakter.', $response->json('errors')['captions.eksterior.0'][0]);
    }

    public function test_booking_and_review_errors_are_indonesian(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'penyewa']));
        $this->postJson(route('orders.store'), [])->assertUnprocessable()
            ->assertJsonPath('errors.car_id.0', 'Mobil wajib diisi.');
        $this->postJson(route('reviews.store'), ['rating' => 6, 'content' => str_repeat('a', 2001)])
            ->assertUnprocessable()->assertJsonPath('errors.rating.0', 'Penilaian tidak boleh lebih dari 5.')
            ->assertJsonPath('errors.content.0', 'Ulasan tidak boleh lebih dari 2000 karakter.');
    }

    public function test_access_denied_and_standard_error_pages_are_indonesian(): void
    {
        config(['app.debug' => false]);
        $this->actingAs(User::factory()->create(['role' => 'penyewa']))->get('/admin')
            ->assertForbidden()->assertSee('Anda tidak memiliki izin untuk mengakses halaman admin.');
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
        $this->assertSame('Sesi telah berakhir. Muat ulang halaman dan coba lagi.', __('Page Expired'));
        $this->assertSame('Kata sandi yang dimasukkan tidak cocok.', __('auth.password'));
    }

    public function test_guest_json_warning_is_translated_without_changing_status(): void
    {
        $this->getJson('/admin')->assertUnauthorized()
            ->assertJsonPath('message', 'Silakan masuk untuk melanjutkan.');
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_rate_limit_warning_keeps_retry_headers_and_status(): void
    {
        \Illuminate\Support\Facades\Route::get('/test-warning-throttle', fn () => response()->json(['ok' => true]))
            ->middleware('throttle:1,1');
        $this->getJson('/test-warning-throttle')->assertOk();
        $this->getJson('/test-warning-throttle')->assertStatus(429)->assertHeader('Retry-After')
            ->assertJsonPath('message', 'Terlalu banyak percobaan. Silakan coba beberapa saat lagi.');
    }
}
