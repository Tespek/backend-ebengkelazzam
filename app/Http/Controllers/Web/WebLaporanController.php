<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\orders;
use App\Models\payments;
use App\Models\setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class WebLaporanController extends Controller
{
    public function index(Request $request)
    {
        $bengkel = setting::first();
        $periode = $request->get('periode', 'minggu');

        $data  = match ($periode) {
            'bulan' => $this->getDataBulan(),
            'tahun' => $this->getDataTahun(),
            default => $this->getDataMinggu(),
        };

        return view('laporan.index', compact('bengkel', 'periode', 'data'));
    }

    private function getDataMinggu(): array
    {
        $start = Carbon::now()->subDays(6)->startOfDay();
        $end   = Carbon::now()->endOfDay();
        return $this->buildData($start, $end, 'Y-m-d', 'D d/m');
    }

    private function getDataBulan(): array
    {
        $start = Carbon::now()->subDays(29)->startOfDay();
        $end   = Carbon::now()->endOfDay();
        return $this->buildData($start, $end, 'Y-m-d', 'd M');
    }

    private function getDataTahun(): array
    {
        $start = Carbon::now()->subMonths(11)->startOfMonth();
        $end   = Carbon::now()->endOfMonth();
        return $this->buildData($start, $end, 'Y-m', 'M Y');
    }

    private function buildData(Carbon $start, Carbon $end, string $groupFormat, string $labelFormat): array
    {
        $orderRows = DB::table('orders')
            ->join('payments', 'orders.id', '=', 'payments.order_id')
            ->whereBetween('payments.payment_time', [$start, $end])
            ->where('payments.transaction_status', 'settlement')
            ->select(
                DB::raw("DATE_FORMAT(payments.payment_time, '%Y-%m-%d') as tgl"),
                DB::raw('SUM(payments.gross_amount) as total'),
                DB::raw('COUNT(orders.id) as jumlah')
            )
            ->groupBy('tgl')
            ->get()->keyBy('tgl');

        $bookingRows = DB::table('bookings')
            ->whereBetween('updated_at', [$start, $end])
            ->where('status', 'done')
            ->select(
                DB::raw("DATE_FORMAT(updated_at, '%Y-%m-%d') as tgl"),
                DB::raw('SUM(COALESCE(total_biaya_service, 0) + booking_fee) as total'),
                DB::raw('COUNT(id) as jumlah')
            )
            ->groupBy('tgl')
            ->get()->keyBy('tgl');

        $labels = $totalOrders = $totalBookings = $jumlahOrders = $jumlahBookings = [];
        $seen   = [];
        $current = $start->copy();

        while ($current->lte($end)) {
            $key   = $current->format('Y-m-d');
            $label = $current->format($labelFormat);

            if (!in_array($label, $seen)) {
                $seen[]           = $label;
                $labels[]         = $label;
                $totalOrders[]    = 0;
                $totalBookings[]  = 0;
                $jumlahOrders[]   = 0;
                $jumlahBookings[] = 0;
            }

            $idx = array_search($label, $seen);

            if (isset($orderRows[$key])) {
                $totalOrders[$idx]  += (float) $orderRows[$key]->total;
                $jumlahOrders[$idx] += (int)   $orderRows[$key]->jumlah;
            }
            if (isset($bookingRows[$key])) {
                $totalBookings[$idx]  += (float) $bookingRows[$key]->total;
                $jumlahBookings[$idx] += (int)   $bookingRows[$key]->jumlah;
            }

            $current->addDay();
        }

        return [
            'labels'               => $labels,
            'total_orders'         => $totalOrders,
            'total_bookings'       => $totalBookings,
            'jumlah_orders'        => $jumlahOrders,
            'jumlah_bookings'      => $jumlahBookings,
            'grand_total_orders'   => array_sum($totalOrders),
            'grand_total_bookings' => array_sum($totalBookings),
            'grand_total'          => array_sum($totalOrders) + array_sum($totalBookings),
            'total_transaksi'      => array_sum($jumlahOrders) + array_sum($jumlahBookings),
        ];
    }
}
