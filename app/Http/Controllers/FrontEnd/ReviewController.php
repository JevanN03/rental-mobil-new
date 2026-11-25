<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

/**
 * Menangani pengiriman ulasan / penilaian (testimoni) kepuasan pelanggan.
 * Pelanggan yang telah login dapat mengisi rating bintang dan ulasan teks.
 */
class ReviewController extends Controller
{
    /**
     * Menampilkan formulir pembuatan ulasan dan penilaian baru.
     */
    public function create()
    {
        $canReview = $this->canReview();
        return view('frontend.reviews.create', compact('canReview'));
    }

    /**
     * Menyimpan ulasan baru dari pelanggan ke basis data (status awal non-aktif hingga disetujui admin).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:2000',
        ]);

        if (!$this->canReview()) {
            return redirect()->route('reviews.create')->with('error', 'Ulasan hanya dapat diberikan setelah menyelesaikan penyewaan.');
        }

        // Gunakan nama akun penyewa yang sedang login
        Testimonial::create([
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'rating' => $validated['rating'],
            'content' => $validated['content'],
            'is_active' => false,
        ]);

        return redirect()->route('reviews.create')->with('success_review', 'Terima kasih! Ulasan & Penilaian Anda berhasil dikirim.');
    }

    private function canReview(): bool
    {
        return Order::where('user_id', Auth::id())
            ->whereIn('status', ['completed', 'completed_extended'])
            ->exists();
    }
}
