<x-app-layout>

    <div class="max-w-3xl mx-auto animate-slide-up">

        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('customers.index') }}"
               class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white/50 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-2xl font-extrabold text-white">Detail Customer</h1>
        </div>

        {{-- Profile --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-6 mb-4 shadow-card">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center flex-shrink-0"
                     style="box-shadow:0 0 20px rgba(200,98,26,0.3)">
                    <span class="text-xl font-extrabold text-white">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">{{ $customer->name }}</h2>
                    <p class="text-sm text-white/45">{{ $customer->email }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-5 pt-5 border-t border-white/5">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-white/25 mb-1">No. HP</p>
                    <p class="text-sm text-white/70">{{ $customer->no_hp ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-white/25 mb-1">Kota</p>
                    <p class="text-sm text-white/70">{{ $customer->kota ?? '—' }}, {{ $customer->provinsi ?? '—' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-white/25 mb-1">Alamat</p>
                    <p class="text-sm text-white/70">{{ $customer->alamat ?? '—' }}</p>
                </div>
            </div>
        </div>

        {{-- Bookings --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">
                Riwayat Service ({{ $customer->bookings->count() }})
            </p>
            <div class="space-y-2">
                @forelse($customer->bookings->take(5) as $b)
                <div class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03]">
                    <div>
                        <p class="text-sm font-medium text-white/75">Booking #{{ $b->id }}</p>
                        <p class="text-xs text-white/35">{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</p>
                    </div>
                    @php
                        $badge = match($b->status) {
                            'pending'     => 'bg-amber-500/15 text-amber-400',
                            'on_progress' => 'bg-blue-500/15 text-blue-400',
                            'done'        => 'bg-green-500/15 text-green-400',
                            default       => 'bg-white/10 text-white/50',
                        };
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $badge }}">
                        {{ ucfirst(str_replace('_',' ',$b->status)) }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-white/30 py-2">Belum ada riwayat service</p>
                @endforelse
            </div>
        </div>

        {{-- Orders --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">
                Riwayat Order ({{ $customer->orders->count() }})
            </p>
            <div class="space-y-2">
                @forelse($customer->orders->take(5) as $o)
                <div class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03]">
                    <div>
                        <p class="text-sm font-medium text-white/75">Order #{{ $o->id }}</p>
                        <p class="text-xs text-white/35">{{ $o->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="text-sm font-semibold text-amber-400">Rp {{ number_format($o->total_harga,0,',','.') }}</span>
                </div>
                @empty
                <p class="text-sm text-white/30 py-2">Belum ada riwayat order</p>
                @endforelse
            </div>
        </div>

    </div>

</x-app-layout>
