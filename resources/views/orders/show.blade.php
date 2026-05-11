<x-app-layout>

    <div class="max-w-2xl mx-auto animate-slide-up">

        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('orders.index') }}"
               class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white/50 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-white">Order #{{ $order->id }}</h1>
                <p class="text-sm text-white/40 mt-0.5">{{ $order->created_at->format('d F Y, H:i') }}</p>
            </div>
        </div>

        {{-- Customer --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">Customer</p>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center flex-shrink-0">
                    <span class="text-sm font-bold text-white">{{ strtoupper(substr($order->customer->name ?? 'C', 0, 1)) }}</span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">{{ $order->customer->name ?? '-' }}</p>
                    <p class="text-xs text-white/40">{{ $order->customer->email ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-white/5 text-xs text-white/50 space-y-1">
                <p>{{ $order->alamat_pengiriman }}</p>
                <p>{{ $order->kota }}, {{ $order->provinsi }}</p>
            </div>
        </div>

        {{-- Items --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">Item Pesanan</p>
            <div class="space-y-2">
                @forelse($order->orderItems as $item)
                <div class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03]">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white/80">{{ $item->produk->nama_produk ?? 'Produk' }}</p>
                            <p class="text-xs text-white/35">{{ $item->qty }} × Rp {{ number_format($item->harga,0,',','.') }}</p>
                        </div>
                    </div>
                    <span class="text-sm font-semibold text-white/70">Rp {{ number_format($item->subtotal,0,',','.') }}</span>
                </div>
                @empty
                <p class="text-sm text-white/30">Tidak ada item</p>
                @endforelse
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 mb-4 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">Ringkasan Pembayaran</p>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-white/50">Subtotal</span><span class="text-white/70">Rp {{ number_format($order->total_harga - $order->ongkir,0,',','.') }}</span></div>
                <div class="flex justify-between"><span class="text-white/50">Ongkir ({{ $order->kurir }} {{ $order->service }})</span><span class="text-white/70">Rp {{ number_format($order->ongkir,0,',','.') }}</span></div>
                <div class="border-t border-white/5 pt-2 flex justify-between font-semibold">
                    <span class="text-white/70">Total</span>
                    <span class="text-amber-400">Rp {{ number_format($order->total_harga,0,',','.') }}</span>
                </div>
            </div>
            @if($order->payment)
            <div class="mt-3 pt-3 border-t border-white/5 flex items-center justify-between">
                <span class="text-xs text-white/40">Status Pembayaran</span>
                @php
                    $pb = match($order->payment->transaction_status) {
                        'settlement' => 'bg-green-500/15 text-green-400',
                        'pending'    => 'bg-amber-500/15 text-amber-400',
                        default      => 'bg-red-500/15 text-red-400',
                    };
                @endphp
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $pb }}">
                    {{ ucfirst($order->payment->transaction_status) }}
                    @if($order->payment->payment_type) · {{ $order->payment->payment_type }} @endif
                </span>
            </div>
            @endif
        </div>

    </div>

</x-app-layout>
