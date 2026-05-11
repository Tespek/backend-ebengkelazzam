<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Customers</h1>
            <p class="text-sm text-white/40 mt-1">Daftar semua pelanggan terdaftar</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-3 mb-6 animate-slide-up" style="animation-delay:.05s">
        <div class="bg-white/5 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Total Customer</p>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-green-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Baru Bulan Ini</p>
            <p class="text-2xl font-extrabold text-green-400 mt-1">{{ $stats['baru_bulan'] }}</p>
        </div>
    </div>

    {{-- Search --}}
    <form method="GET" class="flex gap-3 mb-5 animate-slide-up" style="animation-delay:.08s">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/25 pointer-events-none"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, email, atau no HP..."
                   class="w-full bg-dark-700 border border-white/8 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white/80
                          focus:outline-none focus:border-amber-500/40 placeholder:text-white/25" />
        </div>
        <button type="submit"
                class="bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/20 text-amber-400
                       rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors">
            Cari
        </button>
    </form>

    {{-- Table --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up" style="animation-delay:.1s">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Customer</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Kontak</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Kota</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Bookings</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Orders</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($customers as $c)
                    <tr class="hover:bg-white/[0.03] transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-bold text-white">{{ strtoupper(substr($c->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-white/80">{{ $c->name }}</p>
                                    <p class="text-xs text-white/35">Bergabung {{ $c->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-xs text-white/60">{{ $c->email }}</p>
                            <p class="text-xs text-white/40">{{ $c->no_hp ?? '—' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-white/50">{{ $c->kota ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-amber-500/10 text-amber-400 text-xs font-bold">
                                {{ $c->bookings_count }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-bold">
                                {{ $c->orders_count }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('customers.show', $c->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10
                                      text-white/60 hover:text-white text-xs font-semibold transition-colors">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-white/30">
                            <svg class="w-10 h-10 mx-auto mb-3 text-white/15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Belum ada customer
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
        <div class="px-5 py-4 border-t border-white/5">{{ $customers->links() }}</div>
        @endif
    </div>

</x-app-layout>
