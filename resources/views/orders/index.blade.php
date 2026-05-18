<x-app-layout>

    {{-- ── Header ──────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Orders</h1>
            <p class="text-sm text-white/40 mt-1">Kelola semua pesanan produk pelanggan</p>
        </div>
    </div>

    {{-- ── Stats ───────────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-3 lg:grid-cols-6 gap-3 mb-6 animate-slide-up" style="animation-delay:.04s">
        @foreach([
            ['label'=>'Total',      'value'=>$stats['total'],      'color'=>'bg-white/5',        'text'=>'text-white'],
            ['label'=>'Pending',    'value'=>$stats['pending'],    'color'=>'bg-amber-500/10',   'text'=>'text-amber-400'],
            ['label'=>'Processing', 'value'=>$stats['processing'], 'color'=>'bg-blue-500/10',    'text'=>'text-blue-400'],
            ['label'=>'Shipped',    'value'=>$stats['shipped'],    'color'=>'bg-purple-500/10',  'text'=>'text-purple-400'],
            ['label'=>'Done',       'value'=>$stats['done'],       'color'=>'bg-green-500/10',   'text'=>'text-green-400'],
            ['label'=>'Cancelled',  'value'=>$stats['cancelled'],  'color'=>'bg-red-500/10',     'text'=>'text-red-400'],
        ] as $s)
        <div class="{{ $s['color'] }} border border-white/5 rounded-2xl p-3 lg:p-4 card-hover text-center lg:text-left">
            <p class="text-[9px] lg:text-[10px] font-semibold uppercase tracking-widest text-white/35">{{ $s['label'] }}</p>
            <p class="text-xl lg:text-2xl font-extrabold {{ $s['text'] }} mt-1">{{ $s['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- ── Filter ───────────────────────────────────────────────────────────── --}}
    <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-5 animate-slide-up" style="animation-delay:.07s">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/25 pointer-events-none"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama customer atau ID order..."
                   class="w-full bg-dark-700 border border-white/8 rounded-xl pl-10 pr-4 py-2.5
                          text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                          placeholder:text-white/25 transition-colors" />
        </div>
        <select name="status"
                class="bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-sm text-white/70
                       focus:outline-none focus:border-amber-500/40">
            <option value="">Semua Status</option>
            <option value="pending"    {{ request('status')==='pending'    ? 'selected':'' }}>Pending</option>
            <option value="processing" {{ request('status')==='processing' ? 'selected':'' }}>Processing</option>
            <option value="shipped"    {{ request('status')==='shipped'    ? 'selected':'' }}>Shipped</option>
            <option value="done"       {{ request('status')==='done'       ? 'selected':'' }}>Done</option>
            <option value="cancelled"  {{ request('status')==='cancelled'  ? 'selected':'' }}>Cancelled</option>
        </select>
        <button type="submit"
                class="bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/20
                       text-amber-400 rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors">
            Filter
        </button>
        @if(request('search') || request('status'))
        <a href="{{ route('orders.index') }}"
           class="bg-white/5 hover:bg-white/10 border border-white/8 text-white/50 hover:text-white
                  rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors">
            Reset
        </a>
        @endif
    </form>

    {{-- ── Tabel ────────────────────────────────────────────────────────────── --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up"
         style="animation-delay:.1s">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Order</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Customer</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Kurir</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Status</th>
                        <th class="px-5 py-3.5 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Total</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Pembayaran</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Resi</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($orders as $o)
                    <tr class="hover:bg-white/[0.025] transition-colors">

                        {{-- Order ID + Tanggal --}}
                        <td class="px-5 py-3.5">
                            <p class="text-white/70 font-mono text-xs font-semibold">#{{ str_pad($o->id, 4, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-white/30 text-[10px] mt-0.5">{{ $o->created_at->format('d M Y') }}</p>
                        </td>

                        {{-- Customer --}}
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600
                                            flex items-center justify-center flex-shrink-0">
                                    <span class="text-[10px] font-bold text-white">
                                        {{ strtoupper(substr($o->customer->name ?? 'C', 0, 1)) }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-white/80 font-medium text-xs truncate max-w-[120px]">
                                        {{ $o->customer->name ?? '-' }}
                                    </p>
                                    <p class="text-white/30 text-[10px]">{{ $o->kota }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Kurir --}}
                        <td class="px-5 py-3.5">
                            @if($o->kurir)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md
                                             bg-white/8 text-white/60 text-[10px] font-semibold uppercase">
                                    {{ $o->kurir }}
                                </span>
                                <p class="text-white/30 text-[10px] mt-0.5">{{ $o->service }}</p>
                            @else
                                <span class="text-white/20 text-xs">—</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-3.5">
                            @php
                                $badge = match($o->status) {
                                    'pending'    => 'bg-amber-500/15 text-amber-400 border-amber-500/20',
                                    'processing' => 'bg-blue-500/15 text-blue-400 border-blue-500/20',
                                    'shipped'    => 'bg-purple-500/15 text-purple-400 border-purple-500/20',
                                    'done'       => 'bg-green-500/15 text-green-400 border-green-500/20',
                                    'cancelled'  => 'bg-red-500/15 text-red-400 border-red-500/20',
                                    default      => 'bg-white/10 text-white/50 border-white/10',
                                };
                                $dot = match($o->status) {
                                    'pending'    => 'bg-amber-400',
                                    'processing' => 'bg-blue-400',
                                    'shipped'    => 'bg-purple-400',
                                    'done'       => 'bg-green-400',
                                    'cancelled'  => 'bg-red-400',
                                    default      => 'bg-white/40',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg
                                         text-[11px] font-semibold border {{ $badge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                                {{ ucfirst($o->status) }}
                            </span>
                        </td>

                        {{-- Total --}}
                        <td class="px-5 py-3.5 text-right">
                            <p class="text-white/80 font-semibold text-sm">
                                Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                            </p>
                            <p class="text-white/30 text-[10px]">
                                +Rp {{ number_format($o->ongkir, 0, ',', '.') }} ongkir
                            </p>
                        </td>

                        {{-- Pembayaran --}}
                        <td class="px-5 py-3.5">
                            @if($o->payment)
                                @php
                                    $pb = match($o->payment->transaction_status) {
                                        'settlement' => 'bg-green-500/15 text-green-400',
                                        'pending'    => 'bg-amber-500/15 text-amber-400',
                                        default      => 'bg-red-500/15 text-red-400',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md
                                             text-[10px] font-semibold {{ $pb }}">
                                    {{ ucfirst($o->payment->transaction_status) }}
                                </span>
                                @if($o->payment->payment_type)
                                    <p class="text-white/25 text-[10px] mt-0.5">{{ $o->payment->payment_type }}</p>
                                @endif
                            @else
                                <span class="text-white/20 text-xs">—</span>
                            @endif
                        </td>

                        {{-- Resi --}}
                        <td class="px-5 py-3.5">
                            @if($o->tracking)
                                <p class="text-white/70 font-mono text-xs">{{ $o->tracking->no_resi }}</p>
                                <p class="text-white/30 text-[10px] mt-0.5 truncate max-w-[100px]">
                                    {{ $o->tracking->status_terakhir }}
                                </p>
                            @else
                                <span class="text-white/20 text-xs">Belum ada</span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('orders.show', $o->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                                      bg-amber-500/10 hover:bg-amber-500/20 text-amber-400
                                      text-xs font-semibold transition-colors">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-white/25">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <div>
                                    <p class="text-sm font-medium">Belum ada order</p>
                                    <p class="text-xs mt-1 text-white/15">Order dari pelanggan akan muncul di sini</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="px-5 py-4 border-t border-white/5 flex items-center justify-between">
            <p class="text-xs text-white/30">
                Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} order
            </p>
            {{ $orders->links() }}
        </div>
        @endif
    </div>

</x-app-layout>
