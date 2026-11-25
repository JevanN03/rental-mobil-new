<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

/**
 * Mengelola testimoni / ulasan pelanggan oleh admin.
 * Mencakup daftar testimoni, persetujuan/penayangan testimoni di beranda (maksimal 6), dan penghapusan.
 */
class TestimonialController extends Controller
{
    /**
     * Menampilkan daftar semua ulasan/testimoni pelanggan.
     */
    public function index()
    {
        $testimonials = Testimonial::with('user')->latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Mengubah status tampil testimoni (tampilkan / sembunyikan di halaman depan).
     */
    public function toggleActive(Testimonial $testimonial)
    {
        $newStatus = !$testimonial->is_active;

        if ($newStatus && Testimonial::where('is_active', true)->count() >= 6) {
            return redirect()->back()->with('error', 'Maksimal 6 testimoni yang dapat ditampilkan di Beranda. Nonaktifkan salah satu testimoni terlebih dahulu.');
        }

        $testimonial->update(['is_active' => $newStatus]);

        $statusText = $newStatus ? 'ditampilkan di Beranda' : 'disembunyikan dari Beranda';
        return redirect()->route('admin.testimonials.index')->with('success', "Testimoni {$statusText}.");
    }

    /**
     * Menghapus ulasan/testimoni dari basis data.
     */
    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}
