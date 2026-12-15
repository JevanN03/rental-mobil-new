<?php

namespace Tests\Feature;

use App\Models\{Car, CarCondition, CarConditionPhoto, Driver, Fine, Order, User};
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Mail, Storage};
use Tests\TestCase;

class BlackboxEpRegressionTest extends TestCase
{
    use RefreshDatabase;

    private User $renter;
    private User $admin;
    private Car $car;
    private Driver $driver;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Carbon::setTestNow('2026-10-22 10:00:00');
        Mail::fake();
        Storage::fake('local');
        Storage::fake('public');
        $this->renter = User::factory()->create(['role' => 'penyewa']);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->car = Car::create([
            'name' => 'Avanza EP', 'brand' => 'Toyota', 'year' => '2024', 'type' => 'MPV',
            'plate_number' => 'DK 1234 EP', 'transmission' => 'AT', 'capacity' => 7,
            'price_per_day' => 300000, 'price_per_hour' => 30000, 'price_with_driver' => 800000,
            'status' => 'available',
        ]);
        $this->driver = Driver::create(['name' => 'Sopir EP', 'status' => 'available']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function booking(array $changes = []): array
    {
        return array_replace([
            'car_id' => $this->car->id, 'service_type' => 'lepas_kunci', 'rent_type' => 'harian',
            'start_date' => '2026-10-23 10:00:00', 'end_date' => '2026-10-24 10:00:00',
            'birth_date' => '2000-01-01', 'address' => 'Denpasar',
            'identity_doc' => UploadedFile::fake()->image('sim.jpg'), 'car_condition_confirmed' => '1',
        ], $changes);
    }

    private function order(array $changes = []): Order
    {
        return Order::create(array_replace([
            'user_id' => $this->renter->id, 'car_id' => $this->car->id,
            'service_type' => 'lepas_kunci', 'rent_type' => 'harian',
            'start_date' => '2026-10-23 10:00:00', 'end_date' => '2026-10-24 10:00:00',
            'total_price' => 300000, 'down_payment' => 90000, 'remaining_payment' => 210000,
            'status' => 'pending', 'payment_status' => 'unpaid', 'payment_deadline' => now()->addHour(),
        ], $changes));
    }

    public function test_identity_is_required_for_both_services_before_files_or_orders_are_created(): void
    {
        foreach (['lepas_kunci', 'dengan_sopir'] as $service) {
            $this->actingAs($this->renter)->postJson('/orders', $this->booking([
                'service_type' => $service, 'driver_id' => $this->driver->id,
                'pickup_location' => 'Bandara', 'identity_doc' => null,
            ]))->assertUnprocessable()->assertJsonValidationErrors('identity_doc');
        }
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_driver_status_and_existing_assignment_are_both_checked(): void
    {
        $data = $this->booking(['service_type' => 'dengan_sopir', 'driver_id' => $this->driver->id, 'pickup_location' => 'Bandara']);
        $this->driver->update(['status' => 'on_duty']);
        $this->actingAs($this->renter)->postJson('/orders', $data)->assertUnprocessable()->assertJsonValidationErrors('driver_id');
        $this->driver->update(['status' => 'available']);
        $otherCar = $this->car->replicate();
        $otherCar->plate_number = 'DK 4321 EP';
        $otherCar->save();
        $this->order(['car_id' => $otherCar->id, 'driver_id' => $this->driver->id]);
        $this->postJson('/orders', $data)->assertUnprocessable()->assertJsonValidationErrors('driver_id');
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_zero_duration_is_rejected_and_fractional_hours_match_the_displayed_price(): void
    {
        $this->actingAs($this->renter)->postJson('/orders', $this->booking(['end_date' => '2026-10-23 10:00:00']))
            ->assertUnprocessable()->assertJsonValidationErrors('end_date');
        $this->assertDatabaseCount('orders', 0);
        $this->post('/orders', $this->booking(['rent_type' => 'jam', 'end_date' => '2026-10-23 11:30:00']))
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['total_price' => 60000, 'down_payment' => 18000, 'remaining_payment' => 42000]);
    }

    public function test_extension_rejects_other_owner_cancelled_parent_and_different_car(): void
    {
        $other = User::factory()->create(['role' => 'penyewa']);
        $parent = $this->order(['status' => 'active', 'user_id' => $other->id]);
        $this->actingAs($this->renter)->post('/orders', $this->booking(['extend_from_id' => $parent->id]))->assertForbidden();
        $this->get('/orders/create?car_id='.$this->car->id.'&extend_from_id='.$parent->id)->assertForbidden();
        $parent->update(['user_id' => $this->renter->id, 'status' => 'cancelled']);
        $this->post('/orders', $this->booking(['extend_from_id' => $parent->id]))->assertForbidden();
        $parent->update(['status' => 'active']);
        $otherCar = $this->car->replicate();
        $otherCar->plate_number = 'DK 4321 EP';
        $otherCar->save();
        $this->post('/orders', $this->booking(['car_id' => $otherCar->id, 'extend_from_id' => $parent->id]))->assertForbidden();
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame('active', $parent->fresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_valid_extension_retains_its_driver_and_can_be_edited_without_a_duplicate(): void
    {
        Storage::disk('local')->put('identity_docs/existing.jpg', 'existing');
        $this->driver->update(['status' => 'on_duty']);
        $parent = $this->order([
            'status' => 'active', 'driver_id' => $this->driver->id, 'service_type' => 'dengan_sopir',
            'identity_doc_path' => 'identity_docs/existing.jpg',
        ]);
        $data = $this->booking([
            'extend_from_id' => $parent->id, 'service_type' => 'dengan_sopir',
            'driver_id' => (string) $this->driver->id, 'pickup_location' => 'Bandara', 'identity_doc' => null,
            'start_date' => '2026-10-24 10:00:00', 'end_date' => '2026-10-25 10:00:00',
        ]);
        $this->actingAs($this->renter)->post('/orders', $data)->assertRedirect()->assertSessionHasNoErrors();
        $child = Order::latest('id')->first();
        $this->assertSame('completed_extended', $parent->fresh()->status);
        $this->assertSame('on_duty', $this->driver->fresh()->status);
        $this->assertSame('identity_docs/existing.jpg', $child->identity_doc_path);
        $this->get('/orders/create?car_id='.$this->car->id.'&from_order='.$child->id)->assertOk();
        $this->post('/orders', array_replace($data, ['from_order' => $child->id, 'end_date' => '2026-10-26 10:00:00']))
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('orders', 2);
        $this->assertEquals(1600000, $child->fresh()->total_price);
        $this->post('/orders', $data)->assertForbidden();
        $this->assertDatabaseCount('orders', 2);
    }

    public function test_expired_dp_is_rejected_without_saving_a_proof(): void
    {
        $order = $this->order(['payment_deadline' => now()->subSecond()]);
        $this->actingAs($this->renter)->post('/orders/payment/'.$order->id.'/upload-proof', [
            'type' => 'dp', 'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('unpaid', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->payment_proof_dp);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_invalid_payment_states_cannot_overwrite_existing_proofs(): void
    {
        Storage::disk('local')->put('payment_proofs/existing.jpg', 'original');
        $order = $this->order(['payment_status' => 'paid', 'payment_proof_dp' => 'payment_proofs/existing.jpg']);
        foreach (['dp', 'rest'] as $type) {
            $this->actingAs($this->renter)->post('/orders/payment/'.$order->id.'/upload-proof', [
                'type' => $type, 'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ])->assertRedirect()->assertSessionHas('error');
        }
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(['payment_proofs/existing.jpg'], Storage::disk('local')->allFiles());
        $this->assertSame('original', Storage::disk('local')->get('payment_proofs/existing.jpg'));
    }

    public function test_paid_fine_cannot_be_reopened_but_rejected_fine_can_be_resubmitted(): void
    {
        $fine = Fine::create(['order_id' => $this->order()->id, 'type' => 'kerusakan', 'amount' => 100000, 'description' => 'Baret', 'status' => 'paid']);
        $this->actingAs($this->renter)->post('/my-fines/'.$fine->id.'/upload-proof', [
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertSame('paid', $fine->fresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles());
        $fine->update(['status' => 'payment_rejected']);
        $this->post('/my-fines/'.$fine->id.'/upload-proof', [
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertSame('payment_uploaded', $fine->fresh()->status);
        Storage::disk('local')->assertExists($fine->fresh()->payment_proof);
    }

    public function test_reviews_require_completed_rental_on_form_and_submission(): void
    {
        $this->actingAs($this->renter)->get('/reviews/create')->assertOk()->assertDontSee('id="rating-input"', false);
        $this->post('/reviews', ['rating' => 4, 'content' => 'Baik'])->assertRedirect()->assertSessionHas('error');
        $this->assertDatabaseCount('testimonials', 0);
        $this->order(['status' => 'completed']);
        $this->get('/reviews/create')->assertOk()->assertSee('id="rating-input"', false);
        $this->post('/reviews', ['rating' => 4, 'content' => 'Baik'])->assertRedirect()->assertSessionHas('success_review');
        $this->assertDatabaseHas('testimonials', ['user_id' => $this->renter->id, 'rating' => 4, 'is_active' => false]);
    }

    public function test_cancelled_order_stays_cancelled_through_verification_and_update(): void
    {
        $order = $this->order(['status' => 'cancelled', 'payment_status' => 'dp_uploaded']);
        $this->actingAs($this->admin)->post('/admin/orders/'.$order->id.'/verify-payment', ['action' => 'verify'])
            ->assertRedirect()->assertSessionHas('error');
        $this->put('/admin/orders/'.$order->id, ['status' => 'active', 'payment_status' => 'partially_paid'])
            ->assertRedirect()->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('dp_uploaded', $order->fresh()->payment_status);
        $this->assertSame('available', $this->car->fresh()->status);
        Mail::assertNothingSent();
    }

    public function test_late_fine_is_calculated_on_both_create_and_update(): void
    {
        $data = ['order_id' => $this->order(['status' => 'completed'])->id, 'type' => 'keterlambatan', 'delay_hours' => 2, 'amount' => 1, 'description' => 'Terlambat', 'status' => 'unpaid'];
        $this->actingAs($this->admin)->post('/admin/fines', $data)->assertRedirect()->assertSessionHasNoErrors();
        $fine = Fine::firstOrFail();
        $this->assertEquals(60000, $fine->amount);
        $this->put('/admin/fines/'.$fine->id, array_replace($data, ['delay_hours' => 3]))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertEquals(90000, $fine->fresh()->amount);
        $this->get('/admin/fines/create')->assertOk()->assertSee('10% dari total sewa per jam');
        $this->get('/admin/fines/'.$fine->id.'/edit')->assertOk()->assertSee('10% dari total sewa per jam');
    }

    public function test_customer_routes_cannot_read_modify_or_delete_an_admin(): void
    {
        $this->actingAs($this->admin)->get('/admin/customers/'.$this->admin->id)->assertForbidden();
        $this->get('/admin/customers/'.$this->admin->id.'/edit')->assertForbidden();
        $this->put('/admin/customers/'.$this->admin->id, ['name' => 'Changed', 'email' => 'changed@example.test'])->assertForbidden();
        $this->delete('/admin/customers/'.$this->admin->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'email' => $this->admin->email]);
    }

    public function test_report_and_print_include_extension_revenue_and_actual_photo_totals(): void
    {
        $parent = $this->order(['status' => 'completed_extended', 'payment_status' => 'paid', 'driver_id' => $this->driver->id]);
        $this->order(['status' => 'completed', 'payment_status' => 'paid', 'extended_from_order_id' => $parent->id, 'driver_id' => $this->driver->id]);
        $condition = CarCondition::create(['car_id' => $this->car->id]);
        CarConditionPhoto::create(['car_condition_id' => $condition->id, 'category' => 'interior', 'photo_path' => 'test.jpg']);
        $this->actingAs($this->admin);
        foreach (['/admin/reports', '/admin/reports/print'] as $path) {
            foreach (['orders', 'revenue', 'cars', 'drivers', 'car_conditions', 'fines'] as $type) {
                $response = $this->get($path.'?report_type='.$type.'&start_date=2026-10-01&end_date=2026-10-31')->assertOk();
                if ($type === 'orders') $this->assertEquals(600000, $response->viewData('summary')['total_revenue']);
                if ($type === 'revenue') $this->assertEquals(600000, $response->viewData('summary')['rental_revenue']);
                if (in_array($type, ['cars', 'drivers'])) $this->assertEquals(600000, $response->viewData('data')->first()->total_revenue);
                if ($type === 'car_conditions') $this->assertEquals(1, $response->viewData('summary')['total_photos']);
            }
        }
    }

    public function test_collected_dp_counts_only_verified_payments_and_respects_report_filters(): void
    {
        foreach (['unpaid', 'dp_uploaded', 'dp_rejected'] as $paymentStatus) {
            $this->order(['payment_status' => $paymentStatus, 'down_payment' => 90000]);
            $this->order(['status' => 'cancelled', 'payment_status' => $paymentStatus, 'down_payment' => 90000]);
        }

        $this->order(['status' => 'active', 'payment_status' => 'partially_paid', 'down_payment' => 90000]);
        $this->order(['status' => 'active', 'payment_status' => 'rest_uploaded', 'down_payment' => 120000]);
        $this->order(['status' => 'active', 'payment_status' => 'rest_rejected', 'down_payment' => 135000]);
        $this->order(['status' => 'completed', 'payment_status' => 'paid', 'down_payment' => 150000]);
        $this->order(['status' => 'completed_extended', 'payment_status' => 'paid', 'down_payment' => 180000]);
        $this->order(['status' => 'cancelled', 'payment_status' => 'partially_paid', 'down_payment' => 210000]);
        $outsidePeriod = $this->order(['status' => 'completed', 'payment_status' => 'paid', 'down_payment' => 300000]);
        $outsidePeriod->created_at = '2026-09-30 10:00:00';
        $outsidePeriod->save();

        $this->actingAs($this->admin);
        foreach (['/admin/reports', '/admin/reports/print'] as $path) {
            foreach (['all' => 885000, 'active' => 345000, 'completed' => 150000, 'cancelled' => 210000, 'pending' => 0] as $status => $expectedDp) {
                $response = $this->get($path.'?report_type=orders&start_date=2026-10-01&end_date=2026-10-31&status='.$status)
                    ->assertOk();
                $this->assertEquals($expectedDp, $response->viewData('summary')['total_dp'], $path.' status='.$status);
                if ($status === 'all') {
                    $this->assertEquals(12, $response->viewData('summary')['total_orders']);
                    $this->assertEquals(1500000, $response->viewData('summary')['total_revenue']);
                }
            }

            $response = $this->get($path.'?report_type=orders&start_date=2026-08-01&end_date=2026-08-31')->assertOk();
            $this->assertEquals(0, $response->viewData('summary')['total_dp']);
        }
    }

    public function test_invalid_and_reversed_dates_produce_validation_errors_including_print(): void
    {
        $this->actingAs($this->admin);
        foreach (['/admin/reports', '/admin/reports/print'] as $path) {
            $this->getJson($path.'?start_date=abc&end_date=2026-10-31')->assertUnprocessable()->assertJsonValidationErrors('start_date');
            $this->getJson($path.'?start_date=2026-10-31&end_date=2026-10-01')->assertUnprocessable()->assertJsonValidationErrors('end_date');
            $this->getJson($path.'?start_date=2026-02-30&end_date=2026-10-31')->assertUnprocessable()->assertJsonValidationErrors('start_date');
        }
    }
}
