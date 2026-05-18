<x-app-layout>
    @php
        $bengkelName = $bengkel->nama_bengkel ?? 'eBengkel';
        $today       = \Illuminate\Support\Carbon::now();
    @endphp

    {{-- ── Daily Rollup Header ─────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Daily Rollup</h1>
            <p class="text-sm text-white/40 mt-1 font-medium">
                Metrics and activity for {{ $today->format('F j, Y') }}
            </p>
        </div>

        <a href="{{ route('service-orders.create') }}"
           class="btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-2xl
                       text-sm font-semibold text-white whitespace-nowrap self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            New Service Order
        </a>
    </div>

    {{-- ── Stat Cards ───────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 animate-slide-up"
         style="animation-delay:0.05s">

        {{-- Income --}}
        <x-stat-card
            label="Income"
            value="Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}"
            sub="Hari ini"
            icon="chart"
            trend="+8.4% from yesterday"
            :trendUp="true"
        />

        {{-- New Orders --}}
        <x-stat-card
            label="New Orders"
            value="{{ $orderBaru }}"
            sub="{{ \App\Models\orders::where('status','pending')->count() }} pending approval"
            icon="bag"
        />

        {{-- Active Services --}}
        <x-stat-card
            label="Active Services"
            value="{{ $serviceAktif }}"
            sub="In bays 1–4"
            icon="clock"
        />

        {{-- Customers --}}
        <x-stat-card
            label="Total Customers"
            value="{{ $totalCustomer }}"
            sub="Terdaftar"
            icon="users"
        />

    </div>

    {{-- ── Chart + Activity ─────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 animate-slide-up" style="animation-delay:0.1s">

        {{-- ── Service Volume Chart ──────────────────────────────────────────── --}}
        <div class="lg:col-span-3 chart-card rounded-3xl p-6 shadow-card">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-dark-900 leading-tight">Service Volume</h2>
                    <p class="text-xs text-dark-500/50 mt-0.5">Pendapatan 7 hari terakhir</p>
                </div>

                {{-- Toggle Week / Month --}}
                <div class="flex items-center gap-1 bg-amber-500/15 rounded-xl p-1 flex-shrink-0">
                    <button id="btn-week"
                            onclick="switchChart('week')"
                            class="toggle-btn active px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                        Week
                    </button>
                    <button id="btn-month"
                            onclick="switchChart('month')"
                            class="toggle-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-dark-500/60 transition-all">
                        Month
                    </button>
                </div>
            </div>

            {{-- Canvas --}}
            <div style="position:relative; height:220px;">
                <canvas id="serviceChart"></canvas>
            </div>
        </div>

        {{-- ── Recent Activity ───────────────────────────────────────────────── --}}
        <div class="lg:col-span-2 activity-card rounded-3xl shadow-card flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 pt-6 pb-4">
                <h2 class="text-base font-bold text-dark-900">Recent Activity</h2>
                <button class="p-1.5 rounded-lg hover:bg-amber-500/10 transition-colors">
                    <svg class="w-4 h-4 text-dark-500/50" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>
                    </svg>
                </button>
            </div>

            {{-- Activity List --}}
            <div class="flex-1 overflow-y-auto px-6 pb-2 space-y-0">
                @forelse($recentActivity as $i => $item)
                    <x-activity-item
                        :item="$item"
                        :last="$loop->last"
                    />
                @empty
                    <div class="py-8 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-amber-500/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <p class="text-sm text-dark-500/50 font-medium">Belum ada aktivitas</p>
                    </div>
                @endforelse
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-amber-900/10">
                <button class="w-full text-center text-sm font-semibold text-amber-600 hover:text-amber-700 transition-colors">
                    View All Activity
                </button>
            </div>

        </div>
    </div>

    {{-- ── Monthly Summary Strip ────────────────────────────────────────────── --}}
    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 animate-slide-up" style="animation-delay:0.15s">

        {{-- Pendapatan Bulan Ini --}}
        <div class="bg-dark-700 border border-white/5 rounded-3xl p-5 shadow-soft card-hover">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-white/30">Pendapatan Bulan Ini</p>
                <div class="w-8 h-8 rounded-xl bg-gold-400/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-white">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
            <p class="text-xs text-white/30 mt-1">{{ \Illuminate\Support\Carbon::now()->format('F Y') }}</p>
        </div>

        {{-- Booking Selesai Bulan Ini --}}
        @php
            $bookingSelesai = \App\Models\Booking::where('status','done')
                ->whereMonth('updated_at', now()->month)
                ->whereYear('updated_at', now()->year)
                ->count();
        @endphp
        <div class="bg-dark-700 border border-white/5 rounded-3xl p-5 shadow-soft card-hover">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-white/30">Service Selesai</p>
                <div class="w-8 h-8 rounded-xl bg-green-500/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-white">{{ $bookingSelesai }}</p>
            <p class="text-xs text-white/30 mt-1">Bulan {{ \Illuminate\Support\Carbon::now()->format('F Y') }}</p>
        </div>

        {{-- Order Pending --}}
        @php
            $orderPending = \App\Models\orders::where('status','pending')->count();
        @endphp
        <div class="bg-dark-700 border border-white/5 rounded-3xl p-5 shadow-soft card-hover">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-white/30">Order Pending</p>
                <div class="w-8 h-8 rounded-xl bg-amber-500/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-white">{{ $orderPending }}</p>
            <p class="text-xs text-white/30 mt-1">Menunggu konfirmasi</p>
        </div>

    </div>

    {{-- ── Chart Script ─────────────────────────────────────────────────────── --}}
    @push('scripts')
    <script>
    (function () {
        const weekLabels   = @json($chartData['labels']);
        const weekRevenues = @json($chartData['revenues']);

        // Dummy month data (30 hari terakhir, dikelompokkan per minggu)
        const monthLabels   = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        const monthRevenues = [
            weekRevenues.reduce((a,b)=>a+b,0) * 0.8,
            weekRevenues.reduce((a,b)=>a+b,0) * 1.1,
            weekRevenues.reduce((a,b)=>a+b,0) * 0.95,
            weekRevenues.reduce((a,b)=>a+b,0) * 1.2,
        ];

        let currentMode = 'week';
        let chartInstance = null;

        function buildGradient(ctx) {
            const gradient = ctx.createLinearGradient(0, 0, 0, 220);
            gradient.addColorStop(0,   'rgba(200, 98, 26, 0.35)');
            gradient.addColorStop(0.6, 'rgba(200, 98, 26, 0.08)');
            gradient.addColorStop(1,   'rgba(200, 98, 26, 0.00)');
            return gradient;
        }

        function initChart(labels, data) {
            const canvas = document.getElementById('serviceChart');
            if (!canvas) return;
            if (chartInstance) chartInstance.destroy();

            const ctx = canvas.getContext('2d');
            const gradient = buildGradient(ctx);

            chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data,
                        borderColor: '#c8621a',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 4,
                        pointBackgroundColor: '#c8621a',
                        pointBorderColor: '#f5edd8',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#c8621a',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1a1917',
                            titleColor: '#f5edd8',
                            bodyColor: '#c8a07a',
                            borderColor: 'rgba(200,98,26,0.3)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID'),
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(0,0,0,0.06)', drawBorder: false },
                            ticks: { color: '#8a7a6a', font: { size: 11, weight: '500' } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.06)', drawBorder: false },
                            ticks: {
                                color: '#8a7a6a',
                                font: { size: 11 },
                                callback: v => v === 0 ? '0' : (v >= 1000000 ? (v/1000000).toFixed(1)+'M' : (v/1000).toFixed(0)+'K'),
                            },
                        },
                    },
                },
            });
        }

        window.switchChart = function(mode) {
            currentMode = mode;
            document.getElementById('btn-week').classList.toggle('active', mode === 'week');
            document.getElementById('btn-month').classList.toggle('active', mode === 'month');
            document.getElementById('btn-week').classList.toggle('text-dark-500/60', mode !== 'week');
            document.getElementById('btn-month').classList.toggle('text-dark-500/60', mode !== 'month');

            if (mode === 'week')  initChart(weekLabels, weekRevenues);
            else                  initChart(monthLabels, monthRevenues);
        };

        document.addEventListener('DOMContentLoaded', () => initChart(weekLabels, weekRevenues));
    })();
    </script>
    @endpush

</x-app-layout>
