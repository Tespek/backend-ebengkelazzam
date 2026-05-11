<x-app-layout>

    <div class="max-w-2xl mx-auto animate-slide-up">

        {{-- Header --}}
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('service-orders.index') }}"
               class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white/50 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-white">Service Order #{{ $booking->id }}</h1>
                <p class="text-sm text-white/40 mt-0.5">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d F Y') }}</p>
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">Customer</p>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center flex-shrink-0">
                    <span class="text-sm font-bold text-white">{{ strtoupper(substr($booking->customer->name ?? 'C', 0, 1)) }}</span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">{{ $booking->customer->name ?? '-' }}</p>
                    <p class="text-xs text-white/40">{{ $booking->customer->no_hp ?? $booking->customer->email ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Services --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">Jenis Service</p>
            <div class="space-y-2">
                @forelse($booking->bookingDetails as $detail)
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.03]">
                    <div class="w-7 h-7 rounded-lg bg-amber-500/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span class="text-sm text-white/75">{{ $detail->jenisService->nama_service ?? '-' }}</span>
                </div>
                @empty
                <p class="text-sm text-white/30">Tidak ada jenis service</p>
                @endforelse
            </div>
        </div>

        {{-- Biaya --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">Biaya</p>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-white/50">Booking Fee</span>
                    <span class="text-white/80">Rp {{ number_format($booking->booking_fee,0,',','.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-white/50">Total Biaya Service</span>
                    <span class="text-white/80">{{ $booking->total_biaya_service ? 'Rp '.number_format($booking->total_biaya_service,0,',','.') : '—' }}</span>
                </div>
                <div class="border-t border-white/5 pt-2 flex justify-between text-sm font-semibold">
                    <span class="text-white/70">Total</span>
                    <span class="text-amber-400">Rp {{ number_format(($booking->booking_fee + ($booking->total_biaya_service ?? 0)),0,',','.') }}</span>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-4">Update Status</p>
            <form action="{{ route('service-orders.update', $booking->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-white/50 mb-2">Status</label>
                        <select name="status" required
                                class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                       focus:outline-none focus:border-amber-500/40">
                            <option value="pending"     {{ $booking->status==='pending'     ? 'selected':'' }}>Pending</option>
                            <option value="on_progress" {{ $booking->status==='on_progress' ? 'selected':'' }}>On Progress</option>
                            <option value="done"        {{ $booking->status==='done'        ? 'selected':'' }}>Done</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-white/50 mb-2">Total Biaya Service (Rp)</label>
                        <input type="number" name="total_biaya_service"
                               value="{{ $booking->total_biaya_service }}"
                               placeholder="0"
                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                      focus:outline-none focus:border-amber-500/40" />
                    </div>
                </div>

                <button type="submit"
                        class="btn-primary w-full py-3 rounded-2xl text-sm font-semibold text-white">
                    Simpan Perubahan
                </button>
            </form>
        </div>

    </div>

</x-app-layout>
