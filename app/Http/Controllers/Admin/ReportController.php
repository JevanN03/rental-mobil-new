<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Fine;
use App\Models\Car;
use App\Models\CarCondition;
use Carbon\Carbon;

/**
 * Mengelola laporan operasional dan keuangan rental oleh admin.
 * Mencakup laporan penyewaan, pendapatan sewa dan denda, penggunaan armada,
 * produktivitas sopir, serta hasil inspeksi fisik yang dapat dicetak.
 */
class ReportController extends Controller
{
    /**
     * Menampilkan halaman filter dan hasil agregasi data laporan berdasarkan rentang tanggal dan kategori.
     */
    public function index(Request $request)
    {
        $this->validateFilters($request);
        $reportType = $request->get('report_type', 'orders');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status', 'all');

        $data = [];
        $summary = [];

        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();

            if ($reportType === 'orders') {
                // 1. Laporan Pesanan Sewa Mobil
                $query = Order::with(['user', 'car', 'driver'])
                    ->whereBetween('created_at', [$start, $end]);

                if ($status && $status !== 'all') {
                    $query->where('status', $status);
                }

                $data = $query->latest()->get();

                $summary = [
                    'total_orders' => $data->count(),
                    'total_revenue' => $data->whereIn('status', ['active', 'completed', 'completed_extended'])->sum('total_price'),
                    // DP sudah terverifikasi pada status ini, termasuk saat pelunasan masih diproses.
                    'total_dp' => $data->whereIn('payment_status', ['partially_paid', 'rest_uploaded', 'rest_rejected', 'paid'])->sum('down_payment'),
                    'total_remaining' => $data->sum('remaining_payment'),
                    'completed' => $data->where('status', 'completed')->count(),
                    'active' => $data->where('status', 'active')->count(),
                    'pending' => $data->where('status', 'pending')->count(),
                    'cancelled' => $data->where('status', 'cancelled')->count(),
                    'lepas_kunci' => $data->where('service_type', 'lepas_kunci')->count(),
                    'dengan_sopir' => $data->where('service_type', 'dengan_sopir')->count(),
                ];
            } elseif ($reportType === 'revenue') {
                // 2. Laporan Pendapatan (Sewa + Denda)
                $orderData = Order::with(['user', 'car', 'driver'])
                    ->whereIn('status', ['active', 'completed', 'completed_extended'])
                    ->whereBetween('created_at', [$start, $end])
                    ->latest()->get();

                $finesData = Fine::where('status', 'paid')
                    ->whereBetween('created_at', [$start, $end])
                    ->get();

                $rentalRevenue = $orderData->sum('total_price');
                $finesRevenue = $finesData->sum('amount');
                $totalGrossRevenue = $rentalRevenue + $finesRevenue;

                $data = (object) [
                    'orders' => $orderData,
                    'fines' => $finesData,
                ];

                $summary = [
                    'total_transactions' => $orderData->count(),
                    'rental_revenue' => $rentalRevenue,
                    'fines_revenue' => $finesRevenue,
                    'total_gross_revenue' => $totalGrossRevenue,
                    'avg_revenue' => $orderData->count() > 0 ? ($rentalRevenue / $orderData->count()) : 0,
                ];
            } elseif ($reportType === 'fines') {
                // 3. Laporan Denda
                $query = Fine::with(['order.user', 'order.car'])
                    ->whereBetween('created_at', [$start, $end]);

                if ($status && $status !== 'all') {
                    $query->where('status', $status);
                }

                $data = $query->latest()->get();

                $summary = [
                    'total_fines' => $data->count(),
                    'total_amount' => $data->sum('amount'),
                    'paid' => $data->where('status', 'paid')->count(),
                    'unpaid' => $data->where('status', 'unpaid')->count(),
                    'paid_amount' => $data->where('status', 'paid')->sum('amount'),
                    'unpaid_amount' => $data->where('status', 'unpaid')->sum('amount'),
                ];
            } elseif ($reportType === 'cars') {
                // 4. Laporan Utilitas Armada Mobil
                $cars = Car::all();

                $data = $cars->map(function ($car) use ($start, $end) {
                    $orders = Order::where('car_id', $car->id)
                        ->whereBetween('created_at', [$start, $end])
                        ->get();

                    return (object) [
                        'car' => $car,
                        'total_orders' => $orders->count(),
                        'total_revenue' => $orders->whereIn('status', ['active', 'completed', 'completed_extended'])->sum('total_price'),
                        'active_orders' => $orders->where('status', 'active')->count(),
                        'completed_orders' => $orders->where('status', 'completed')->count(),
                    ];
                })->sortByDesc('total_orders');

                $summary = [
                    'total_cars' => $cars->count(),
                    'available_cars' => $cars->where('status', 'available')->count(),
                    'rented_cars' => $cars->where('status', 'rented')->count(),
                    'maintenance_cars' => $cars->where('status', 'maintenance')->count(),
                ];
            } elseif ($reportType === 'drivers') {
                // 5. Laporan Penugasan & Kinerja Sopir
                $drivers = \App\Models\Driver::all();

                $data = $drivers->map(function ($driver) use ($start, $end) {
                    $orders = Order::where('driver_id', $driver->id)
                        ->whereBetween('created_at', [$start, $end])
                        ->get();

                    return (object) [
                        'driver' => $driver,
                        'total_assignments' => $orders->count(),
                        'completed_assignments' => $orders->where('status', 'completed')->count(),
                        'active_assignments' => $orders->where('status', 'active')->count(),
                        'total_revenue' => $orders->whereIn('status', ['active', 'completed', 'completed_extended'])->sum('total_price'),
                    ];
                })->sortByDesc('total_assignments');

                $summary = [
                    'total_drivers' => $drivers->count(),
                    'available_drivers' => $drivers->where('status', 'available')->count(),
                    'on_duty_drivers' => $drivers->whereIn('status', ['on_duty', 'booked'])->count(),
                ];
            } elseif ($reportType === 'car_conditions') {
                // 6. Laporan Inspeksi Kondisi Fisik Mobil
                $query = CarCondition::with(['car', 'photos'])
                    ->whereBetween('created_at', [$start, $end]);

                $data = $query->latest()->get();

                $summary = [
                    'total_inspections' => $data->count(),
                    'total_photos' => $data->sum(fn($item) => $item->photos->count()),
                ];
            }
        }

        return view('admin.reports.index', compact(
            'reportType', 'startDate', 'endDate', 'status', 'data', 'summary'
        ));
    }

    /**
     * Siapkan laporan dengan tata letak untuk dicetak.
     */
    public function print(Request $request)
    {
        $this->validateFilters($request);
        $reportType = $request->get('report_type', 'orders');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $status = $request->get('status', 'all');

        $data = [];
        $summary = [];

        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();

            if ($reportType === 'orders') {
                $query = Order::with(['user', 'car', 'driver'])
                    ->whereBetween('created_at', [$start, $end]);
                if ($status && $status !== 'all') {
                    $query->where('status', $status);
                }
                $data = $query->latest()->get();
                $summary = [
                    'total_orders' => $data->count(),
                    'total_revenue' => $data->whereIn('status', ['active', 'completed', 'completed_extended'])->sum('total_price'),
                    // DP sudah terverifikasi pada status ini, termasuk saat pelunasan masih diproses.
                    'total_dp' => $data->whereIn('payment_status', ['partially_paid', 'rest_uploaded', 'rest_rejected', 'paid'])->sum('down_payment'),
                    'total_remaining' => $data->sum('remaining_payment'),
                    'completed' => $data->where('status', 'completed')->count(),
                    'active' => $data->where('status', 'active')->count(),
                    'pending' => $data->where('status', 'pending')->count(),
                    'cancelled' => $data->where('status', 'cancelled')->count(),
                    'lepas_kunci' => $data->where('service_type', 'lepas_kunci')->count(),
                    'dengan_sopir' => $data->where('service_type', 'dengan_sopir')->count(),
                ];
            } elseif ($reportType === 'revenue') {
                $orderData = Order::with(['user', 'car', 'driver'])
                    ->whereIn('status', ['active', 'completed', 'completed_extended'])
                    ->whereBetween('created_at', [$start, $end])
                    ->latest()->get();

                $finesData = Fine::where('status', 'paid')
                    ->whereBetween('created_at', [$start, $end])
                    ->get();

                $rentalRevenue = $orderData->sum('total_price');
                $finesRevenue = $finesData->sum('amount');
                $totalGrossRevenue = $rentalRevenue + $finesRevenue;

                $data = (object) [
                    'orders' => $orderData,
                    'fines' => $finesData,
                ];

                $summary = [
                    'total_transactions' => $orderData->count(),
                    'rental_revenue' => $rentalRevenue,
                    'fines_revenue' => $finesRevenue,
                    'total_gross_revenue' => $totalGrossRevenue,
                    'avg_revenue' => $orderData->count() > 0 ? ($rentalRevenue / $orderData->count()) : 0,
                ];
            } elseif ($reportType === 'fines') {
                $query = Fine::with(['order.user', 'order.car'])
                    ->whereBetween('created_at', [$start, $end]);
                if ($status && $status !== 'all') {
                    $query->where('status', $status);
                }
                $data = $query->latest()->get();
                $summary = [
                    'total_fines' => $data->count(),
                    'total_amount' => $data->sum('amount'),
                    'paid' => $data->where('status', 'paid')->count(),
                    'unpaid' => $data->where('status', 'unpaid')->count(),
                    'paid_amount' => $data->where('status', 'paid')->sum('amount'),
                    'unpaid_amount' => $data->where('status', 'unpaid')->sum('amount'),
                ];
            } elseif ($reportType === 'cars') {
                $cars = Car::all();
                $data = $cars->map(function ($car) use ($start, $end) {
                    $orders = Order::where('car_id', $car->id)
                        ->whereBetween('created_at', [$start, $end])->get();
                    return (object) [
                        'car' => $car,
                        'total_orders' => $orders->count(),
                        'total_revenue' => $orders->whereIn('status', ['active', 'completed', 'completed_extended'])->sum('total_price'),
                        'active_orders' => $orders->where('status', 'active')->count(),
                        'completed_orders' => $orders->where('status', 'completed')->count(),
                    ];
                })->sortByDesc('total_orders');
                $summary = [
                    'total_cars' => $cars->count(),
                    'available_cars' => $cars->where('status', 'available')->count(),
                    'rented_cars' => $cars->where('status', 'rented')->count(),
                    'maintenance_cars' => $cars->where('status', 'maintenance')->count(),
                ];
            } elseif ($reportType === 'drivers') {
                $drivers = \App\Models\Driver::all();
                $data = $drivers->map(function ($driver) use ($start, $end) {
                    $orders = Order::where('driver_id', $driver->id)
                        ->whereBetween('created_at', [$start, $end])->get();
                    return (object) [
                        'driver' => $driver,
                        'total_assignments' => $orders->count(),
                        'completed_assignments' => $orders->where('status', 'completed')->count(),
                        'active_assignments' => $orders->where('status', 'active')->count(),
                        'total_revenue' => $orders->whereIn('status', ['active', 'completed', 'completed_extended'])->sum('total_price'),
                    ];
                })->sortByDesc('total_assignments');

                $summary = [
                    'total_drivers' => $drivers->count(),
                    'available_drivers' => $drivers->where('status', 'available')->count(),
                    'on_duty_drivers' => $drivers->whereIn('status', ['on_duty', 'booked'])->count(),
                ];
            } elseif ($reportType === 'car_conditions') {
                $query = CarCondition::with(['car', 'photos'])
                    ->whereBetween('created_at', [$start, $end]);

                $data = $query->latest()->get();

                $summary = [
                    'total_inspections' => $data->count(),
                    'total_photos' => $data->sum(fn($item) => $item->photos->count()),
                ];
            }
        }

        return view('admin.reports.print', compact(
            'reportType', 'startDate', 'endDate', 'status', 'data', 'summary'
        ));
    }

    private function validateFilters(Request $request): void
    {
        $request->validate([
            'report_type' => 'nullable|in:orders,revenue,fines,cars,drivers,car_conditions',
            'start_date' => 'nullable|required_with:end_date|date_format:Y-m-d',
            'end_date' => 'nullable|required_with:start_date|date_format:Y-m-d|after_or_equal:start_date',
            'status' => 'nullable|in:all,pending,active,completed,completed_extended,cancelled,unpaid,payment_uploaded,payment_rejected,paid',
        ], [
            'start_date.date_format' => 'Tanggal mulai harus berupa tanggal yang valid.',
            'end_date.date_format' => 'Tanggal akhir harus berupa tanggal yang valid.',
            'start_date.required_with' => 'Tanggal mulai wajib diisi.',
            'end_date.required_with' => 'Tanggal akhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
        ]);
    }
}
