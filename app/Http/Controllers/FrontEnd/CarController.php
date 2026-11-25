<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Car;

/**
 * Menampilkan katalog mobil publik bagi pelanggan/pengunjung.
 * Mendukung filter pencarian berdasarkan merek, tipe bodi, transmisi, dan rentang harga sewa.
 */
class CarController extends Controller
{
    /**
     * Menampilkan katalog daftar mobil dengan multi-filter dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Car::whereIn('status', ['available', 'rented']);

        // Filter berdasarkan kata kunci pencarian (merek, nama model, atau tipe)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Satu atau beberapa merek dapat dipilih pada penyaring katalog.
        if ($request->filled('brands') && is_array($request->brands)) {
            $brands = $request->brands;
            $query->where(function($q) use ($brands) {
                foreach ($brands as $brand) {
                    $q->orWhere('brand', 'like', "%{$brand}%");
                }
            });
        }

        // Filter berdasarkan tipe mobil (SUV, MPV, Sedan, dll)
        if ($request->filled('types') && is_array($request->types)) {
            $types = $request->types;
            $query->where(function($q) use ($types) {
                foreach ($types as $type) {
                    $q->orWhere('type', 'like', "%{$type}%");
                }
            });
        } elseif ($request->filled('type') && !is_array($request->type)) {
            // Kompatibilitas untuk parameter tunggal tipe mobil
            $query->where('type', 'like', '%' . $request->type . '%');
        }

        // Filter batas harga minimum
        if ($request->filled('min_price')) {
            $query->where('price_per_day', '>=', $request->min_price);
        }

        // Filter batas harga maksimum
        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        // Filter jenis transmisi (Manual / Otomatis)
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        $cars = $query->paginate(9);
        return view('frontend.cars.index', compact('cars'));
    }
}
