<x-filament-panels::page>

    {{-- ── Tab Periode ─────────────────────────────────────────────────────── --}}
    <div class="flex gap-2 mb-6">
        @foreach (['minggu' => 'Mingguan (7 Hari)', 'bulan' => 'Bulanan (30 Hari)', 'tahun' => 'Tahunan (12 Bulan)'] as $key => $label)
            <button
                wire:click="setPeriode('{{ $key }}')"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                    {{ $periode === $key
                        ? 'bg-primary-600 text-white shadow'
                        : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    @php
        $data  = $this->getLaporanData();
        $title = match($periode) {
            'minggu' => '7 Hari Terakhir',
            'bulan'  => '30 Hari Terakhir',
            'tahun'  => '12 Bulan Terakhir',
        };
    @endphp

    {{-- ── Kartu Ringkasan ─────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Total Pendapatan --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 border border-gray-200 dark:border-gray-700">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Pendapatan</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                Rp {{ number_format($data['grand_total'], 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ $title }}</p>
        </div>

        {{-- Pendapatan Produk --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 border border-gray-200 dark:border-gray-700">
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-500">Penjualan Produk</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                Rp {{ number_format($data['grand_total_orders'], 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ array_sum($data['jumlah_orders']) }} transaksi</p>
        </div>

        {{-- Pendapatan Service --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 border border-gray-200 dark:border-gray-700">
            <p class="text-xs font-semibold uppercase tracking-wide text-green-500">Pendapatan Service</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                Rp {{ number_format($data['grand_total_bookings'], 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ array_sum($data['jumlah_bookings']) }} booking</p>
        </div>

        {{-- Total Transaksi --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 border border-gray-200 dark:border-gray-700">
            <p class="text-xs font-semibold uppercase tracking-wide text-purple-500">Total Transaksi</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                {{ $data['total_transaksi'] }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Order + Booking</p>
        </div>

    </div>

    {{-- ── Grafik Batang ────────────────────────────────────────────────────── --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 border border-gray-200 dark:border-gray-700 mb-6">
        <h2 class="text-base font-semibold text-gray-700 dark:text-gray-200 mb-4">
            Grafik Pendapatan — {{ $title }}
        </h2>
        <div style="position:relative; height:280px;">
            <canvas id="laporanChart"></canvas>
        </div>
    </div>

    {{-- ── Tabel Detail ─────────────────────────────────────────────────────── --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-base font-semibold text-gray-700 dark:text-gray-200">Detail Per Periode</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Periode</th>
                        <th class="px-6 py-3 text-right">Penjualan Produk</th>
                        <th class="px-6 py-3 text-right">Jml Order</th>
                        <th class="px-6 py-3 text-right">Pendapatan Service</th>
                        <th class="px-6 py-3 text-right">Jml Booking</th>
                        <th class="px-6 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($data['labels'] as $i => $label)
                        @php
                            $rowTotal = ($data['total_orders'][$i] ?? 0) + ($data['total_bookings'][$i] ?? 0);
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-3 font-medium text-gray-800 dark:text-gray-200">{{ $label }}</td>
                            <td class="px-6 py-3 text-right text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($data['total_orders'][$i] ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-right text-gray-500">{{ $data['jumlah_orders'][$i] ?? 0 }}</td>
                            <td class="px-6 py-3 text-right text-green-600 dark:text-green-400">
                                Rp {{ number_format($data['total_bookings'][$i] ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-right text-gray-500">{{ $data['jumlah_bookings'][$i] ?? 0 }}</td>
                            <td class="px-6 py-3 text-right font-semibold text-gray-900 dark:text-white">
                                Rp {{ number_format($rowTotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-700 font-semibold text-gray-700 dark:text-gray-200">
                    <tr>
                        <td class="px-6 py-3">TOTAL</td>
                        <td class="px-6 py-3 text-right text-blue-600 dark:text-blue-400">
                            Rp {{ number_format($data['grand_total_orders'], 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-3 text-right">{{ array_sum($data['jumlah_orders']) }}</td>
                        <td class="px-6 py-3 text-right text-green-600 dark:text-green-400">
                            Rp {{ number_format($data['grand_total_bookings'], 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-3 text-right">{{ array_sum($data['jumlah_bookings']) }}</td>
                        <td class="px-6 py-3 text-right text-gray-900 dark:text-white">
                            Rp {{ number_format($data['grand_total'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ── Chart.js ─────────────────────────────────────────────────────────── --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @endpush

    <script>
        (function () {
            const labels   = @json($data['labels']);
            const orders   = @json($data['total_orders']);
            const bookings = @json($data['total_bookings']);

            function initChart() {
                const canvas = document.getElementById('laporanChart');
                if (!canvas) return;

                // Hancurkan instance lama jika ada (saat Livewire re-render)
                if (canvas._chartInstance) {
                    canvas._chartInstance.destroy();
                }

                const ctx = canvas.getContext('2d');
                canvas._chartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Penjualan Produk (Rp)',
                                data: orders,
                                backgroundColor: 'rgba(59,130,246,0.7)',
                                borderColor: 'rgba(59,130,246,1)',
                                borderWidth: 1,
                                borderRadius: 4,
                            },
                            {
                                label: 'Pendapatan Service (Rp)',
                                data: bookings,
                                backgroundColor: 'rgba(34,197,94,0.7)',
                                borderColor: 'rgba(34,197,94,1)',
                                borderWidth: 1,
                                borderRadius: 4,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID'),
                                },
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: v => 'Rp ' + v.toLocaleString('id-ID'),
                                },
                            },
                        },
                    },
                });
            }

            // Inisialisasi pertama kali
            document.addEventListener('DOMContentLoaded', initChart);

            // Re-inisialisasi setelah Livewire update
            document.addEventListener('livewire:navigated', initChart);
            document.addEventListener('livewire:update', () => setTimeout(initChart, 100));
        })();
    </script>

</x-filament-panels::page>
