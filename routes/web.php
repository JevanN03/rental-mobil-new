<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Rute Publik Pengunjung / Pelanggan (Admin dialihkan ke /admin)
Route::middleware(['redirect_admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\FrontEnd\HomeController::class, 'index'])->name('home');
    Route::get('/home', function() {
        return redirect('/');
    });
    Route::get('/terms', function() {
        return view('frontend.terms');
    })->name('terms');
    Route::get('/about', function() {
        return view('frontend.about');
    })->name('about');
    Route::redirect('/contact', '/about');
    Route::get('/cars', [\App\Http\Controllers\FrontEnd\CarController::class, 'index'])->name('cars.index');
});

Auth::routes(['reset' => false]);
Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])->middleware('throttle:5,1');

// Rute Khusus Pelanggan Terautentikasi (Admin dialihkan ke /admin)
Route::middleware(['auth', 'redirect_admin'])->group(function () {
    Route::get('/orders/create', [\App\Http\Controllers\FrontEnd\OrderController::class, 'create'])->name('orders.create');
    Route::get('/orders/extend/{order}', [\App\Http\Controllers\FrontEnd\OrderController::class, 'extend'])->name('orders.extend');
    Route::post('/orders', [\App\Http\Controllers\FrontEnd\OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
    Route::get('/orders/payment/{order}', [\App\Http\Controllers\FrontEnd\OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/payment/{order}/upload-proof', [\App\Http\Controllers\FrontEnd\OrderController::class, 'uploadPaymentProof'])->middleware('throttle:10,1')->name('orders.uploadPaymentProof');
    Route::get('/my-orders', [\App\Http\Controllers\FrontEnd\OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{order}', [\App\Http\Controllers\FrontEnd\OrderController::class, 'show'])->name('orders.show');
    Route::post('/my-orders/{order}/cancel', [\App\Http\Controllers\FrontEnd\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::put('/profile/update-ajax', [\App\Http\Controllers\FrontEnd\OrderController::class, 'updateProfile'])->middleware('throttle:10,1')->name('profile.update.ajax');
    Route::get('/my-fines', [\App\Http\Controllers\FrontEnd\FineController::class, 'index'])->name('fines.index');
    Route::post('/my-fines/{fine}/upload-proof', [\App\Http\Controllers\FrontEnd\FineController::class, 'uploadPaymentProof'])->middleware('throttle:10,1')->name('fines.uploadPaymentProof');

    Route::get('/reviews/create', [\App\Http\Controllers\FrontEnd\ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [\App\Http\Controllers\FrontEnd\ReviewController::class, 'store'])->middleware('throttle:5,1')->name('reviews.store');
});

// Batasi akses berkas ke direktori penyimpanan privat yang diizinkan.
$servePrivateFile = function (?string $relativePath, string $notFoundMessage = 'Berkas tidak ditemukan.') {
    if (!$relativePath || str_contains($relativePath, '..') || !Storage::disk('local')->exists($relativePath)) {
        abort(404, $notFoundMessage);
    }

    $baseReal = realpath(Storage::disk('local')->path(''));
    $fullReal = realpath(Storage::disk('local')->path($relativePath));

    if (!$baseReal || !$fullReal || !str_starts_with($fullReal, $baseReal . DIRECTORY_SEPARATOR)) {
        abort(403, 'Akses berkas tidak valid.');
    }

    return response()->file($fullReal);
};

// Berkas privat yang dapat diakses setelah pengguna masuk.
Route::middleware(['auth'])->group(function () use ($servePrivateFile) {
    // Tampilkan bukti pembayaran denda dari penyimpanan privat.
    Route::get('fine-payment-proof/{fine}', function (\App\Models\Fine $fine) use ($servePrivateFile) {
        $user = auth()->user();
        if ($user->role !== 'admin' && $fine->order->user_id !== $user->id) {
            abort(403);
        }
        return $servePrivateFile($fine->payment_proof, 'Bukti transfer denda tidak ditemukan.');
    })->name('fine-payment-proof.show');

    // Tampilkan foto inspeksi mobil dari penyimpanan privat.
    Route::get('car-condition-photo/{photo}', function (\App\Models\CarConditionPhoto $photo) use ($servePrivateFile) {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            $isLatestCarCondition = $photo->carCondition
                && $photo->carCondition->car
                && $photo->carCondition->car->latestCondition?->id === $photo->car_condition_id;

            $hasRelatedOrder = \App\Models\Order::where('user_id', $user->id)
                ->where('car_condition_id', $photo->car_condition_id)
                ->exists();

            if (!$isLatestCarCondition && !$hasRelatedOrder) {
                abort(403);
            }
        }
        return $servePrivateFile($photo->photo_path, 'Foto tidak ditemukan.');
    })->name('car-condition-photo.show');

    // Tampilkan bukti transfer uang muka atau pelunasan dari penyimpanan privat.
    Route::get('payment-proof/{order}/{type}', function (\App\Models\Order $order, string $type) use ($servePrivateFile) {
        $user = auth()->user();
        if ($user->role !== 'admin' && $order->user_id !== $user->id) {
            abort(403);
        }
        if (!in_array($type, ['dp', 'rest'], true)) {
            abort(404);
        }
        $field = $type === 'dp' ? 'payment_proof_dp' : 'payment_proof_rest';
        return $servePrivateFile($order->$field, 'Bukti transfer tidak ditemukan.');
    })->name('payment-proof.show');

    // Menampilkan dokumen identitas penyewa (hanya dapat dilihat oleh pemilik akun atau admin)
    Route::get('identity-doc/{order}', function (\App\Models\Order $order) use ($servePrivateFile) {
        $user = auth()->user();
        if ($user->role !== 'admin' && $order->user_id !== $user->id) {
            abort(403);
        }
        return $servePrivateFile($order->identity_doc_path, 'Dokumen tidak ditemukan.');
    })->name('identity-doc.show');
});

// Rute khusus panel admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () use ($servePrivateFile) {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('cars', \App\Http\Controllers\Admin\CarController::class)->except(['show']);
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->except(['show', 'create', 'store']);
    Route::resource('drivers', \App\Http\Controllers\Admin\DriverController::class);
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->only(['index', 'destroy']);
    Route::post('testimonials/{testimonial}/toggle-active', [\App\Http\Controllers\Admin\TestimonialController::class, 'toggleActive'])->name('testimonials.toggle-active');
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)->except(['create', 'store']);
    Route::resource('admins', \App\Http\Controllers\Admin\AdminAccountController::class)->except(['show']);
    Route::resource('fines', \App\Http\Controllers\Admin\FineController::class);
    Route::post('fines/{fine}/verify-payment', [\App\Http\Controllers\Admin\FineController::class, 'verifyPayment'])->name('fines.verify-payment');
    Route::post('orders/{order}/verify-payment', [\App\Http\Controllers\Admin\OrderController::class, 'verifyPayment'])->name('orders.verify-payment');

    // Laporan & Rekapitulasi Data
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/print', [\App\Http\Controllers\Admin\ReportController::class, 'print'])->name('reports.print');

    // Menampilkan berkas identitas penyewa untuk verifikasi admin
    Route::get('identity-doc/{order}', function (\App\Models\Order $order) use ($servePrivateFile) {
        return $servePrivateFile($order->identity_doc_path, 'Dokumen tidak ditemukan.');
    })->name('identity-doc.show');

    // Tampilkan dokumen sopir dari penyimpanan privat untuk pemeriksaan admin.
    Route::get('driver-doc/{driver}/{type}', function (\App\Models\Driver $driver, string $type) use ($servePrivateFile) {
        $fieldMap = [
            'photo' => 'image_path',
            'sim' => 'sim_path',
            'ktp' => 'ktp_path',
        ];
        if (!isset($fieldMap[$type])) {
            abort(404);
        }
        $field = $fieldMap[$type];
        return $servePrivateFile($driver->$field, 'Dokumen sopir tidak ditemukan.');
    })->name('driver-doc.show');

    // Pengelolaan Inspeksi Fisik Mobil & Foto Kondisi
    Route::delete('car-condition-photos/{photo}', [\App\Http\Controllers\Admin\CarConditionController::class, 'destroyPhoto'])->name('car-condition-photos.destroy');
    Route::resource('car-conditions', \App\Http\Controllers\Admin\CarConditionController::class)
        ->only(['create', 'store', 'show', 'edit', 'update']);
});
