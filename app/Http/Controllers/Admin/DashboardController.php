<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Car;
use Carbon\Carbon;

/**
 * Menampilkan dasbor utama panel administrator.
 * Menyediakan statistik metrik harian, grafik tren pendapatan & pesanan per bulan,
 * jadwal pengembalian hari ini, serta ketersediaan armada saat ini.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman ringkasan analitik dan metrik operasional dasbor admin.
     */
    public function index()
    {
        $now = Carbon::now();

        // 1. Kartu Ringkasan Statistik Harian
        $totalOrdersToday = Order::whereDate('created_at', Carbon::today())
            ->count();

        $totalRevenueToday = Order::where('payment_status', 'paid')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');

        $totalCars = Car::count();
        $availableCars = Car::where('status', 'available')->count();
        $rentedCars = Car::where('status', 'rented')->count();

        // 2. Lima pesanan terbaru yang masuk hari ini
        $recentOrders = Order::with(['user', 'car'])
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->take(5)
            ->get();

        // 3. Data Grafik Tren Pendapatan & Pesanan Bulanan
        $chartMonthParam = request('chart_month');

        if ($chartMonthParam && preg_match('/^\d{4}-\d{2}$/', $chartMonthParam)) {
            $chartCarbon = Carbon::createFromFormat('Y-m', $chartMonthParam)->startOfMonth();
        } else {
            $chartCarbon = Carbon::now()->startOfMonth();
        }

        $selectedMonth = $chartCarbon->format('Y-m');
        
        $indonesianMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $selectedMonthName = $indonesianMonths[$chartCarbon->month] . ' ' . $chartCarbon->year;

        $daysInMonth = $chartCarbon->daysInMonth;
        $chartLabels = [];
        $chartRevenueData = [];
        $chartOrdersData = [];

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dateStr = $chartCarbon->copy()->setDay($i)->format('Y-m-d');
            $chartLabels[] = (string) $i;

            $dailyRevenue = Order::whereDate('created_at', $dateStr)
                ->where('payment_status', 'paid')
                ->sum('total_price');

            $dailyOrders = Order::whereDate('created_at', $dateStr)
                ->count();

            $chartRevenueData[] = (float) $dailyRevenue;
            $chartOrdersData[] = (int) $dailyOrders;
        }

        // 4. Jadwal Pengembalian Mobil Hari Ini
        $returnsToday = Order::with(['user', 'car'])
            ->whereDate('end_date', Carbon::today())
            ->whereIn('status', ['active', 'pending'])
            ->get();

        // 5. Ketersediaan armada saat ini
        $carsStatus = Car::orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'rented' THEN 2 WHEN 'maintenance' THEN 3 WHEN 'booked' THEN 4 ELSE 5 END")->get();

        return view('admin.dashboard', compact(
            'totalOrdersToday',
            'totalRevenueToday',
            'totalCars',
            'availableCars',
            'rentedCars',
            'recentOrders',
            'selectedMonth',
            'selectedMonthName',
            'chartLabels',
            'chartRevenueData',
            'chartOrdersData',
            'returnsToday',
            'carsStatus'
        ));
    }
}
