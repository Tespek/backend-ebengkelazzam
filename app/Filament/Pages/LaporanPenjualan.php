<?php

namespace App\Filament\Pages;

use App\Models\orders;
use App\Models\Booking;
use App\Models\payments;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanPenjualan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.laporan-penjualan';

    protected static ?string $navigationLabel = 'Laporan Penjualan';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?string $title = 'Laporan Penjualan';

    protected static ?int $navigationSort = 1;

    public string $periode = 'minggu';

    public function setPeriode(string $periode): void
    {
        $this->periode = $periode;
    }

    public function getLaporanData(): array
    {
        return match ($this->periode) {
            'minggu'  => $this->getDataMinggu(),
            'bulan'   => $this->getDataBulan(),
            'tahun'   => $this->getDataTahun(),
            default   => $this->getDataMinggu(),
        };
    }

    // ── Data 7 hari terakhir ──────────────────────────────────────────────────

    private function getDataMinggu(): array
    {
        $start = Carbon::now()->subDays(6)->startOfDay();
        $end   = Carbon::now()->endOfDay();

        return $this->buildData($start, $end, 'Y-m-d', 'D, d M');
    }

    // ── Data 30 hari terakhir (per minggu) ───────────────────────────────────

    private function getDataBulan(): array
    {
        $start = Carbon::now()->subDays(29)->startOfDay();
        $end   = Carbon::now()->endOfDay();

        return $this->buildData($start, $end, 'Y-W', 'W');
    }

    // ── Data 12 bulan terakhir ───────────────────────────────────────────────

    private function getDataTahun(): array
    {
        $start = Carbon::now()->subMonths(11)->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        return $this->buildData($start, $end, 'Y-m', 'M Y');
    }

    // ── Builder utama ─────────────────────────────────────────────────────────

    private function buildData(Carbon $start, Carbon $end, string $groupFormat, string $labelFormat): array
    {
        // Orders (produk) yang sudah dibayar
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
            ->get()
            ->keyBy('tgl');

        // Bookings yang sudah selesai
        $bookingRows = DB::table('bookings')
            ->whereBetween('updated_at', [$start, $end])
            ->where('status', 'done')
            ->select(
                DB::raw("DATE_FORMAT(updated_at, '%Y-%m-%d') as tgl"),
                DB::raw('SUM(COALESCE(total_biaya_service, 0) + booking_fee) as total'),
                DB::raw('COUNT(id) as jumlah')
            )
            ->groupBy('tgl')
            ->get()
            ->keyBy('tgl');

        // Gabungkan semua tanggal dalam rentang
        $labels          = [];
        $totalOrders     = [];
        $totalBookings   = [];
        $jumlahOrders    = [];
        $jumlahBookings  = [];

        $current = $start->copy();
        $seen    = [];

        while ($current->lte($end)) {
            $key   = $current->format('Y-m-d');
            $label = $current->format($labelFormat === 'W' ? '\W\e\e\k W' : $labelFormat);

            // Untuk grouping mingguan/bulanan, hindari duplikat label
            if (! in_array($label, $seen)) {
                $seen[]         = $label;
                $labels[]       = $label;
                $totalOrders[]   = 0;
                $totalBookings[] = 0;
                $jumlahOrders[]  = 0;
                $jumlahBookings[] = 0;
            }

            $idx = array_search($label, $seen) ;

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

        $grandTotalOrders   = array_sum($totalOrders);
        $grandTotalBookings = array_sum($totalBookings);

        return [
            'labels'              => $labels,
            'total_orders'        => $totalOrders,
            'total_bookings'      => $totalBookings,
            'jumlah_orders'       => $jumlahOrders,
            'jumlah_bookings'     => $jumlahBookings,
            'grand_total_orders'  => $grandTotalOrders,
            'grand_total_bookings'=> $grandTotalBookings,
            'grand_total'         => $grandTotalOrders + $grandTotalBookings,
            'total_transaksi'     => array_sum($jumlahOrders) + array_sum($jumlahBookings),
        ];
    }
}
