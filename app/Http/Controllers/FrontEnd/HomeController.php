<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Car;
use App\Models\Testimonial;

/**
 * Menampilkan halaman utama (Beranda) website rental mobil.
 * Menampilkan mobil unggulan dan ulasan pelanggan yang telah diaktifkan.
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda publik.
     */
    public function index()
    {
        // Ambil daftar mobil unggulan untuk ditampilkan di beranda
        $featuredCars = Car::whereIn('status', ['available', 'rented'])->take(3)->get();
        
        // Ambil daftar ulasan / testimoni aktif (maksimal 6 ulasan)
        $testimonials = Testimonial::with('user')->where('is_active', true)->latest()->take(6)->get();

        return view('frontend.home', compact('featuredCars', 'testimonials'));
    }
}
