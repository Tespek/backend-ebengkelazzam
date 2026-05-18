<x-app-layout>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Pengiriman</h1>
            <p class="text-sm text-white/40 mt-1">Monitor status pengiriman semua order</p>
        </div>
        <a href="{{ route('shipping.calculator') }}"
           class="btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-2xl
                  text-sm font-semibold text-white whitespace-nowrap self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            Kalkulator Ongkir
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6 animate-slide-up" style="animation-delay:.04s">
        <div class="bg-purple-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Sedang Dikirim</p>
            <p class="text-2xl font-extrabold text-purple-400 mt-1">{{ $stats['total_dikirim'] }}</p>
        </div>
        <div class="bg-green-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Sudah Selesai</p>
            <p class="text-2xl font-extrabold text-green-400 mt-1">{{ $stats['total_selesai'] }}</p>
        </div>
        <div class="bg-amber-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Belum Ada Resi</p>
            <p class="text-2xl font-extrabold text-amber-400 mt-1">{{ $stats['belum_resi'] }}</p>
        </div>
        <div class="bg-white/5 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Total Tracking</p>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total_tracking'] }}</p>
        </div>
    </div>

    {{-- Info asal pengiriman --}}
    <div class="flex items-center gap-3 p-4 rounded-2xl bg-dark-700 border border-amber-500/15 mb-5 animate-slide-up"
         style="animation-delay:.06s">
        <div class="w-8 h-8 rounded-xl bg-amber-500/15 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-white/80">Titik Asal Pengiriman: <span class="text-amber-400">Lhokseumawe, Aceh</span></p>
            <p class="text-xs text-white/35 mt-0.5">Semua kalkulasi ongkir dihitung dari Lhokseumawe sebagai titik asal</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-5 animate-slide-up" style="animation-delay:.08s">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/25 pointer-events-none"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama customer, ID order, atau nomor resi..."
                   class="w-full bg-dark-700 border border-white/8 rounded-xl pl-10 pr-4 py-2.5
                          text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                          placeholder:text-white/25 transition-colors" />
        </div>
        <select name="status"
                class="bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-sm text-white/70
                       focus:outline-none focus:border-amber-500/40">
            <option value="">Semua Status</option>
            <option value="processing" {{ request('status')==='processing' ? 'selected':'' }}>Processing</option>
            <option value="shipped"    {{ request('status')==='shipped'    ? 'selected':'' }}>Shipped</option>
            <option value="done"       {{ request('status')==='done'       ? 'selected':'' }}>Done</option>
        </select>
        <button type="submit"
                class="bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/20
                       text-amber-400 rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors">
            Filter
        </button>
    </form>

    {{-- Tabel --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up"
         style="animation-delay:.1s">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Order</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Customer</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Tujuan</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Kurir</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">No. Resi</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Status Terakhir</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Status Order</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($orders as $o)
                    <tr class="hover:bg-white/[0.025] transition-colors">

                        {{-- Order --}}
                        <td class="px-5 py-3.5">
                            <p class="text-white/70 font-mono text-xs font-semibold">#{{ str_pad($o->id, 4, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-white/30 text-[10px] mt-0.5">{{ $o->created_at->format('d M Y') }}</p>
                        </td>

                        {{-- Customer --}}
                        <td class="px-5 py-3.5">
                            <p class="text-white/80 font-medium text-xs">{{ $o->customer->name ?? '-' }}</p>
                        </td>

                        {{-- Tujuan --}}
                        <td class="px-5 py-3.5">
                            <p class="text-white/70 text-xs">{{ $o->kota }}</p>
                            <p class="text-white/30 text-[10px]">{{ $o->provinsi }}</p>
                        </td>

                        {{-- Kurir --}}
                        <td class="px-5 py-3.5">
                            @if($o->kurir)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md
                                             bg-white/8 text-white/60 text-[10px] font-bold uppercase">
                                    {{ $o->kurir }}
                                </span>
                                <p class="text-white/30 text-[10px] mt-0.5">{{ $o->service }}</p>
                            @else
                                <span class="text-white/20 text-xs">—</span>
                            @endif
                        </td>

                        {{-- No Resi --}}
                        <td class="px-5 py-3.5">
                            @if($o->tracking)
                                <p class="text-amber-400 font-mono text-xs font-semibold">{{ $o->tracking->no_resi }}</p>
                                @if($o->tracking->last_update)
                                    <p class="text-white/25 text-[10px] mt-0.5">
                                        Update: {{ $o->tracking->last_update->diffForHumans() }}
                                    </p>
                                @endif
                            @else
                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-amber-400/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400/70"></span>
                                    Belum ada resi
                                </span>
                            @endif
                        </td>

                        {{-- Status Terakhir --}}
                        <td class="px-5 py-3.5 max-w-[160px]">
                            @if($o->tracking?->status_terakhir)
                                <p class="text-white/60 text-xs truncate">{{ $o->tracking->status_terakhir }}</p>
                            @else
                                <span class="text-white/20 text-xs">—</span>
                            @endif
                        </td>

                        {{-- Status Order --}}
                        <td class="px-5 py-3.5">
                            @php
                                $badge = match($o->status) {
                                    'processing' => 'bg-blue-500/15 text-blue-400',
                                    'shipped'    => 'bg-purple-500/15 text-purple-400',
                                    'done'       => 'bg-green-500/15 text-green-400',
                                    default      => 'bg-white/10 text-white/50',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $badge }}">
                                {{ ucfirst($o->status) }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('orders.show', $o->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                                      bg-amber-500/10 hover:bg-amber-500/20 text-amber-400
                                      text-xs font-semibold transition-colors">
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
                                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm font-medium">Belum ada data pengiriman</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="px-5 py-4 border-t border-white/5">
            {{ $orders->links() }}
        </div>
        @endif
    </div>

</x-app-layout>
