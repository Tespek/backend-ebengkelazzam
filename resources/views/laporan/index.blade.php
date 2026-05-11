<x-app-layout>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Laporan Penjualan</h1>
            <p class="text-sm text-white/40 mt-1">Ringkasan pendapatan dan transaksi</p>
        </div>
        {{-- Periode Toggle --}}
        <div class="flex items-center gap-1 bg-dark-700 border border-white/8 rounded-2xl p-1">
            @foreach(['minggu'=>'7 Hari','bulan'=>'30 Hari','tahun'=>'12 Bulan'] as $key=>$label)
            <a href="{{ route('laporan.index', ['periode'=>$key]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition-all
                      {{ $periode===$key ? 'bg-amber-500 text-white shadow' : 'text-white/50 hover:text-white' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6 animate-slide-up" style="animation-delay:.05s">
        <div class="stat-card card-hover rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-dark-500/60 mb-2">Total Pendapatan</p>
            <p class="text-xl font-extrabold text-dark-900">Rp {{ number_format($data['grand_total'],0,',','.') }}</p>
        </div>
        <div class="stat-card card-hover rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-blue-600/70 mb-2">Penjualan Produk</p>
            <p class="text-xl font-extrabold text-dark-900">Rp {{ number_format($data['grand_total_orders'],0,',','.') }}</p>
            <p class="text-xs text-dark-500/50 mt-1">{{ array_sum($data['jumlah_orders']) }} transaksi</p>
        </div>
        <div class="stat-card card-hover rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-green-600/70 mb-2">Pendapatan Service</p>
            <p class="text-xl font-extrabold text-dark-900">Rp {{ number_format($data['grand_total_bookings'],0,',','.') }}</p>
            <p class="text-xs text-dark-500/50 mt-1">{{ array_sum($data['jumlah_bookings']) }} booking</p>
        </div>
        <div class="stat-card card-hover rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-amber-600/70 mb-2">Total Transaksi</p>
            <p class="text-xl font-extrabold text-dark-900">{{ $data['total_transaksi'] }}</p>
            <p class="text-xs text-dark-500/50 mt-1">Order + Booking</p>
        </div>
    </div>

    {{-- Chart --}}
    <div class="chart-card rounded-3xl p-6 shadow-card mb-6 animate-slide-up" style="animation-delay:.08s">
        <h2 class="text-base font-bold text-dark-900 mb-4">Grafik Pendapatan</h2>
        <div style="position:relative;height:240px;">
            <canvas id="laporanChart"></canvas>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up" style="animation-delay:.1s">
        <div class="px-5 py-4 border-b border-white/5">
            <h2 class="text-sm font-semibold text-white/70">Detail Per Periode</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Periode</th>
                        <th class="px-5 py-3 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Penjualan Produk</th>
                        <th class="px-5 py-3 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Jml</th>
                        <th class="px-5 py-3 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Pendapatan Service</th>
                        <th class="px-5 py-3 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Jml</th>
                        <th class="px-5 py-3 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($data['labels'] as $i => $label)
                    @php $rowTotal = ($data['total_orders'][$i]??0) + ($data['total_bookings'][$i]??0); @endphp
                    <tr class="hover:bg-white/[0.03] transition-colors">
                        <td class="px-5 py-3 text-white/70 font-medium">{{ $label }}</td>
                        <td class="px-5 py-3 text-right text-blue-400">Rp {{ number_format($data['total_orders'][$i]??0,0,',','.') }}</td>
                        <td class="px-5 py-3 text-right text-white/40 text-xs">{{ $data['jumlah_orders'][$i]??0 }}</td>
                        <td class="px-5 py-3 text-right text-green-400">Rp {{ number_format($data['total_bookings'][$i]??0,0,',','.') }}</td>
                        <td class="px-5 py-3 text-right text-white/40 text-xs">{{ $data['jumlah_bookings'][$i]??0 }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-amber-400">Rp {{ number_format($rowTotal,0,',','.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-white/30">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="border-t border-white/10">
                    <tr class="bg-white/[0.02]">
                        <td class="px-5 py-3 text-xs font-bold text-white/50 uppercase tracking-widest">TOTAL</td>
                        <td class="px-5 py-3 text-right font-bold text-blue-400">Rp {{ number_format($data['grand_total_orders'],0,',','.') }}</td>
                        <td class="px-5 py-3 text-right text-white/40 text-xs">{{ array_sum($data['jumlah_orders']) }}</td>
                        <td class="px-5 py-3 text-right font-bold text-green-400">Rp {{ number_format($data['grand_total_bookings'],0,',','.') }}</td>
                        <td class="px-5 py-3 text-right text-white/40 text-xs">{{ array_sum($data['jumlah_bookings']) }}</td>
                        <td class="px-5 py-3 text-right font-bold text-amber-400">Rp {{ number_format($data['grand_total'],0,',','.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
    (function(){
        const labels   = @json($data['labels']);
        const orders   = @json($data['total_orders']);
        const bookings = @json($data['total_bookings']);

        const canvas = document.getElementById('laporanChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Penjualan Produk',
                        data: orders,
                        backgroundColor: 'rgba(59,130,246,0.65)',
                        borderColor: 'rgba(59,130,246,1)',
                        borderWidth: 1,
                        borderRadius: 6,
                    },
                    {
                        label: 'Pendapatan Service',
                        data: bookings,
                        backgroundColor: 'rgba(34,197,94,0.65)',
                        borderColor: 'rgba(34,197,94,1)',
                        borderWidth: 1,
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { color: '#8a7a6a', font: { size: 11 } } },
                    tooltip: {
                        backgroundColor: '#1a1917',
                        titleColor: '#f5edd8',
                        bodyColor: '#c8a07a',
                        borderColor: 'rgba(200,98,26,0.3)',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: { label: c => ' Rp ' + c.parsed.y.toLocaleString('id-ID') },
                    },
                },
                scales: {
                    x: { grid: { color: 'rgba(0,0,0,0.06)' }, ticks: { color: '#8a7a6a', font: { size: 10 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.06)' },
                        ticks: {
                            color: '#8a7a6a',
                            font: { size: 10 },
                            callback: v => v >= 1000000 ? (v/1000000).toFixed(1)+'M' : (v/1000).toFixed(0)+'K',
                        },
                    },
                },
            },
        });
    })();
    </script>
    @endpush

</x-app-layout>
