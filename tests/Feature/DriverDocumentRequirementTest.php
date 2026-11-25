<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DriverDocumentRequirementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');
        $this->app->usePublicPath(Storage::disk('public')->path(''));
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_creation_requires_each_identity_document_before_saving(): void
    {
        foreach ([['image_path', 'sim_path', 'ktp_path'], ['image_path'], ['sim_path'], ['ktp_path']] as $missing) {
            $data = ['name' => 'Sopir Baru', 'status' => 'available'];
            foreach (['image_path', 'sim_path', 'ktp_path'] as $field) {
                if (!in_array($field, $missing, true)) {
                    $data[$field] = UploadedFile::fake()->image($field . '.jpg');
                }
            }
            $response = $this->postJson(route('admin.drivers.store'), $data)
                ->assertUnprocessable()->assertJsonValidationErrors($missing);
            foreach ($missing as $field) {
                $labels = ['image_path' => 'Foto sopir', 'sim_path' => 'Foto SIM', 'ktp_path' => 'Foto KTP'];
                $response->assertJsonPath('errors.' . $field . '.0', $labels[$field] . ' wajib diunggah.');
            }
        }
        $this->assertDatabaseCount('drivers', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_creation_accepts_documents_and_profile_photo_up_to_five_mb(): void
    {
        $this->post(route('admin.drivers.store'), [
            'name' => 'Sopir Baru', 'status' => 'available',
            'image_path' => UploadedFile::fake()->image('foto.jpg')->size(5120),
            'sim_path' => UploadedFile::fake()->image('sim.jpg'),
            'ktp_path' => UploadedFile::fake()->image('ktp.png'),
        ])->assertRedirect(route('admin.drivers.index'))->assertSessionHasNoErrors();

        $driver = Driver::sole();
        Storage::disk('public')->assertExists($driver->image_path);
        Storage::disk('local')->assertExists([$driver->sim_path, $driver->ktp_path]);
    }

    public function test_edit_preserves_existing_documents_when_uploads_are_empty(): void
    {
        $driver = Driver::create([
            'name' => 'Sopir Lama', 'status' => 'available',
            'image_path' => 'images/drivers/foto.jpg',
            'sim_path' => 'driver_docs/sim.jpg', 'ktp_path' => 'driver_docs/ktp.jpg',
        ]);
        Storage::disk('local')->put($driver->sim_path, 'original SIM');
        Storage::disk('local')->put($driver->ktp_path, 'original KTP');
        Storage::disk('public')->put($driver->image_path, 'original photo');

        $this->get(route('admin.drivers.edit', $driver))->assertOk()
            ->assertSee('Kosongkan jika tetap menggunakan foto sopir yang tersimpan.')
            ->assertSee('Kosongkan jika tetap menggunakan SIM yang tersimpan.')
            ->assertSee('Kosongkan jika tetap menggunakan KTP yang tersimpan.');

        $this->put(route('admin.drivers.update', $driver), [
            'name' => 'Nama Diperbarui', 'status' => 'available',
            'image_path' => null, 'sim_path' => null, 'ktp_path' => null,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.drivers.index'));

        $driver->refresh();
        $this->assertSame('Nama Diperbarui', $driver->name);
        $this->assertSame('driver_docs/sim.jpg', $driver->sim_path);
        $this->assertSame('driver_docs/ktp.jpg', $driver->ktp_path);
        $this->assertSame('images/drivers/foto.jpg', $driver->image_path);
        $this->assertSame('original photo', Storage::disk('public')->get($driver->image_path));
        $this->assertSame('original SIM', Storage::disk('local')->get($driver->sim_path));
        $this->assertSame('original KTP', Storage::disk('local')->get($driver->ktp_path));
    }

    public function test_edit_requires_only_the_missing_document_and_allows_completing_it(): void
    {
        foreach (['sim_path', 'ktp_path'] as $missing) {
            $existing = $missing === 'sim_path' ? 'ktp_path' : 'sim_path';
            $driver = Driver::create(['name' => 'Sopir Lama', 'status' => 'available', 'image_path' => 'images/drivers/existing.jpg', $existing => 'driver_docs/existing.jpg']);
            Storage::disk('local')->put($driver->$existing, 'existing document');

            $this->get(route('admin.drivers.edit', $driver))->assertOk()
                ->assertSee($missing === 'sim_path' ? 'Foto SIM belum tersedia. Wajib diunggah.' : 'Foto KTP belum tersedia. Wajib diunggah.');
            $this->putJson(route('admin.drivers.update', $driver), ['name' => 'Nama Baru', 'status' => 'available'])
                ->assertUnprocessable()->assertJsonValidationErrors($missing)->assertJsonMissingValidationErrors($existing);
            $this->assertSame('Sopir Lama', $driver->fresh()->name);

            $this->put(route('admin.drivers.update', $driver), [
                'name' => 'Nama Baru', 'status' => 'available', $missing => UploadedFile::fake()->image($missing . '.jpg'),
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.drivers.index'));
            $driver->refresh();
            $this->assertSame('driver_docs/existing.jpg', $driver->$existing);
            Storage::disk('local')->assertExists($driver->$missing);
        }
    }

    public function test_edit_requires_missing_profile_photo_and_allows_completing_it(): void
    {
        $driver = Driver::create([
            'name' => 'Sopir Lama', 'status' => 'available',
            'sim_path' => 'driver_docs/sim.jpg', 'ktp_path' => 'driver_docs/ktp.jpg',
        ]);
        $data = ['name' => 'Nama Baru', 'status' => 'available'];
        $this->get(route('admin.drivers.edit', $driver))->assertOk()
            ->assertSee('Foto sopir belum tersedia. Wajib diunggah.');
        $this->putJson(route('admin.drivers.update', $driver), $data)
            ->assertUnprocessable()->assertJsonPath('errors.image_path.0', 'Foto sopir wajib diunggah.');
        $this->assertSame('Sopir Lama', $driver->fresh()->name);
        $this->put(route('admin.drivers.update', $driver), $data + [
            'image_path' => UploadedFile::fake()->image('foto.png'),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.drivers.index'));
        Storage::disk('public')->assertExists($driver->fresh()->image_path);
        $this->assertSame('driver_docs/sim.jpg', $driver->fresh()->sim_path);
        $this->assertSame('driver_docs/ktp.jpg', $driver->fresh()->ktp_path);
    }

    public function test_invalid_profile_photo_is_rejected_in_indonesian(): void
    {
        foreach ([
            [UploadedFile::fake()->image('besar.jpg')->size(5121), 'Ukuran Foto sopir maksimal 5 MB.'],
            [UploadedFile::fake()->create('foto.txt', 1, 'text/plain'), 'Foto sopir harus berupa gambar.'],
            [UploadedFile::fake()->image('foto.gif'), 'Foto sopir harus berformat JPG, JPEG, atau PNG.'],
        ] as [$photo, $message]) {
            $this->postJson(route('admin.drivers.store'), [
                'name' => 'Sopir Baru', 'status' => 'available', 'image_path' => $photo,
                'sim_path' => UploadedFile::fake()->image('sim.jpg'),
                'ktp_path' => UploadedFile::fake()->image('ktp.jpg'),
            ])->assertUnprocessable()->assertJsonPath('errors.image_path.0', $message);
        }
        $this->assertDatabaseCount('drivers', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
