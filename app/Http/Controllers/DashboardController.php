<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\customer;
use App\Models\orders;
use App\Models\payments;
use App\Models\setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $bengkel = setting::first();

        // ── Statistik Hari Ini ────────────────────────────────────────────────
        $today = Carbon::today();

        $pendapatanHariIni = payments::where('transaction_status', 'settlement')
            ->whereDate('payment_time', $today)
            ->sum('gross_amount');

        $pendapatanHariIni += Booking::where('status', 'done')
            ->whereDate('updated_at', $today)
            ->sum(DB::raw('COALESCE(total_biaya_service, 0) + booking_fee'));

        $orderBaru = orders::whereDate('created_at', $today)->count();

        $serviceAktif = Booking::where('status', 'on_progress')->count();

        $totalCustomer = customer::count();

        // ── Statistik Bulan Ini ───────────────────────────────────────────────
        $startBulan = Carbon::now()->startOfMonth();
        $endBulan   = Carbon::now()->endOfMonth();

        $pendapatanBulanIni = payments::where('transaction_status', 'settlement')
            ->whereBetween('payment_time', [$startBulan, $endBulan])
            ->sum('gross_amount');

        $pendapatanBulanIni += Booking::where('status', 'done')
            ->whereBetween('updated_at', [$startBulan, $endBulan])
            ->sum(DB::raw('COALESCE(total_biaya_service, 0) + booking_fee'));

        // ── Grafik 7 Hari Terakhir ────────────────────────────────────────────
        $chartData = $this->getChartData7Hari();

        // ── Recent Activity ───────────────────────────────────────────────────
        $recentBookings = Booking::with('customer')
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = orders::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // Gabung dan sort by created_at
        $recentActivity = collect()
            ->merge($recentBookings->map(fn($b) => [
                'type'    => 'booking',
                'icon'    => 'wrench',
                'color'   => 'amber',
                'title'   => 'Booking Service',
                'desc'    => ($b->customer->name ?? 'Customer') . ' — ' . $b->status,
                'time'    => $b->created_at,
                'status'  => $b->status,
            ]))
            ->merge($recentOrders->map(fn($o) => [
                'type'    => 'order',
                'icon'    => 'shopping-bag',
                'color'   => 'blue',
                'title'   => 'Order Produk',
                'desc'    => ($o->customer->name ?? 'Customer') . ' — Rp ' . number_format($o->total_harga, 0, ',', '.'),
                'time'    => $o->created_at,
                'status'  => $o->status,
            ]))
            ->sortByDesc('time')
            ->take(8)
            ->values();

        return view('dashboard.index', compact(
            'bengkel',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'orderBaru',
            'serviceAktif',
            'totalCustomer',
            'chartData',
            'recentActivity'
        ));
    }

    private function getChartData7Hari(): array
    {
        $labels   = [];
        $revenues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('D, d M');

            $rev = payments::where('transaction_status', 'settlement')
                ->whereDate('payment_time', $date)
                ->sum('gross_amount');

            $rev += Booking::where('status', 'done')
                ->whereDate('updated_at', $date)
                ->sum(DB::raw('COALESCE(total_biaya_service, 0) + booking_fee'));

            $revenues[] = (float) $rev;
        }

        return ['labels' => $labels, 'revenues' => $revenues];
    }
}
