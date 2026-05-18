<x-app-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('orders.index') }}"
                   class="flex items-center justify-center w-9 h-9 rounded-xl bg-dark-800 border border-white/5 text-white/50 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-white">
                        Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                    </h1>
                    <p class="text-sm text-white/40">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <div>
                @php
                    $statusColors = [
                        'pending'    => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                        'processing' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                        'shipped'    => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                        'done'       => 'bg-green-500/10 text-green-400 border border-green-500/20',
                        'cancelled'  => 'bg-red-500/10 text-red-400 border border-red-500/20',
                    ];
                    $statusLabels = [
                        'pending'    => 'Pending',
                        'processing' => 'Diproses',
                        'shipped'    => 'Dikirim',
                        'done'       => 'Selesai',
                        'cancelled'  => 'Dibatalkan',
                    ];
                    $statusColor = $statusColors[$order->status] ?? 'bg-white/10 text-white/50 border border-white/10';
                    $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                    {{ $statusLabel }}
                </span>
            </div>
        </div>

        {{-- Progress Steps --}}
        @php
            $steps = [
                ['key' => 'pending',    'label' => 'Pending'],
                ['key' => 'processing', 'label' => 'Diproses'],
                ['key' => 'shipped',    'label' => 'Dikirim'],
                ['key' => 'done',       'label' => 'Selesai'],
            ];
            $stepOrder = ['pending' => 0, 'processing' => 1, 'shipped' => 2, 'done' => 3, 'cancelled' => -1];
            $currentStep = $stepOrder[$order->status] ?? 0;
        @endphp
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
            <div class="flex items-center justify-between">
                @foreach ($steps as $i => $step)
                    @php
                        $isDone   = $currentStep > $i;
                        $isActive = $currentStep === $i;
                    @endphp
                    <div class="flex-1 flex flex-col items-center relative">
                        {{-- Connector line --}}
                        @if ($i < count($steps) - 1)
                            <div class="absolute top-4 left-1/2 w-full h-0.5 {{ $isDone ? 'bg-amber-500' : 'bg-white/10' }}"></div>
                        @endif
                        {{-- Dot --}}
                        <div class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full
                            {{ $isDone ? 'bg-amber-500 text-dark-900' : ($isActive ? 'bg-amber-500/20 border-2 border-amber-500 text-amber-400' : 'bg-dark-700 border border-white/10 text-white/30') }}">
                            @if ($isDone)
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span class="text-xs font-bold">{{ $i + 1 }}</span>
                            @endif
                        </div>
                        {{-- Label --}}
                        <span class="mt-2 text-xs font-medium {{ $isActive ? 'text-amber-400' : ($isDone ? 'text-white/70' : 'text-white/30') }}">
                            {{ $step['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Main Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kolom Kiri --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card Informasi Customer --}}
                <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
                    <h2 class="text-xs font-semibold text-white/30 uppercase tracking-widest mb-4">Informasi Customer</h2>
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center">
                            <span class="text-lg font-bold text-blue-400">
                                {{ strtoupper(substr($order->customer->name ?? 'C', 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-1 space-y-2">
                            <p class="text-white font-semibold">{{ $order->customer->name ?? '-' }}</p>
                            <p class="text-white/50 text-sm">{{ $order->customer->email ?? '-' }}</p>
                            <p class="text-white/50 text-sm">{{ $order->customer->no_hp ?? '-' }}</p>
                            <div class="pt-1 border-t border-white/5">
                                <p class="text-xs text-white/30 uppercase tracking-widest mb-1">Alamat Pengiriman</p>
                                <p class="text-white/70 text-sm">{{ $order->alamat_pengiriman ?? '-' }}</p>
                                <p class="text-white/50 text-sm">{{ $order->kota ?? '-' }}, {{ $order->provinsi ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Item Pesanan --}}
                <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
                    <h2 class="text-xs font-semibold text-white/30 uppercase tracking-widest mb-4">Item Pesanan</h2>
                    <div class="space-y-3">
                        @foreach ($order->orderItems as $item)
                            <div class="flex items-center gap-4 p-3 rounded-2xl bg-dark-700 border border-white/5">
                                {{-- Gambar Produk --}}
                                @if ($item->produk && $item->produk->gambar)
                                    <img src="{{ asset('storage/' . $item->produk->gambar) }}"
                                         alt="{{ $item->produk->nama }}"
                                         class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-dark-600 border border-white/5 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="text-white font-medium truncate">{{ $item->produk->nama ?? 'Produk tidak ditemukan' }}</p>
                                    <p class="text-white/40 text-sm">{{ $item->qty }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-white font-semibold">Rp {{ number_format($item->qty * $item->harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Ringkasan Harga --}}
                    <div class="mt-4 pt-4 border-t border-white/5 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-white/50">Subtotal</span>
                            <span class="text-white">Rp {{ number_format($order->total_harga - $order->ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-white/50">
                                Ongkir
                                @if($order->kurir)
                                    <span class="text-white/30">({{ $order->kurir }} {{ $order->service }})</span>
                                @endif
                            </span>
                            <span class="text-white">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-semibold pt-2 border-t border-white/5">
                            <span class="text-white">Total</span>
                            <span class="text-amber-400 text-base">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Card Tracking Pengiriman --}}
                <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
                    <h2 class="text-xs font-semibold text-white/30 uppercase tracking-widest mb-4">Tracking Pengiriman</h2>

                    @php
                        $trackingDetails = $order->tracking?->trackingDetails ?? collect();
                    @endphp

                    @if ($order->tracking && $trackingDetails->count() > 0)
                        {{-- Timeline --}}
                        <div class="relative space-y-0">
                            @foreach ($trackingDetails as $index => $detail)
                                <div class="relative flex gap-4 pb-6 last:pb-0">
                                    {{-- Garis penghubung --}}
                                    @if (!$loop->last)
                                        <div class="absolute left-3.5 top-8 bottom-0 w-0.5 bg-white/10"></div>
                                    @endif
                                    {{-- Dot --}}
                                    <div class="relative z-10 flex-shrink-0 mt-1">
                                        @if ($loop->first)
                                            <div class="w-7 h-7 rounded-full bg-amber-500/20 border-2 border-amber-500 flex items-center justify-center">
                                                <div class="w-2.5 h-2.5 rounded-full bg-amber-500"></div>
                                            </div>
                                        @else
                                            <div class="w-7 h-7 rounded-full bg-dark-700 border border-white/10 flex items-center justify-center">
                                                <div class="w-2 h-2 rounded-full bg-white/30"></div>
                                            </div>
                                        @endif
                                    </div>
                                    {{-- Konten --}}
                                    <div class="flex-1 min-w-0">
                                        <p class="text-white text-sm font-medium">{{ $detail->deskripsi }}</p>
                                        @if ($detail->lokasi)
                                            <div class="flex items-center gap-1 mt-0.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white/30 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <span class="text-white/40 text-xs">{{ $detail->lokasi }}</span>
                                            </div>
                                        @endif
                                        <p class="text-white/30 text-xs mt-1">
                                            {{ \Carbon\Carbon::parse($detail->tanggal)->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Empty State --}}
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-dark-700 border border-white/5 flex items-center justify-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                </svg>
                            </div>
                            <p class="text-white/30 text-sm">Belum ada data tracking</p>
                        </div>
                    @endif

                    {{-- Form Tambah Update Tracking (Alpine.js collapsible) --}}
                    @if ($order->tracking)
                        <div x-data="{ open: false }" class="mt-4 pt-4 border-t border-white/5">
                            <button @click="open = !open"
                                    type="button"
                                    class="flex items-center gap-2 text-sm text-amber-400 hover:text-amber-300 transition font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <span x-text="open ? 'Tutup Form' : 'Tambah Update Tracking'"></span>
                            </button>

                            <div x-show="open" x-transition class="mt-4">
                                <form action="{{ route('orders.addTracking', $order->id) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Tanggal & Waktu</label>
                                        <input type="datetime-local" name="tanggal"
                                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-amber-500/50 transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Lokasi</label>
                                        <input type="text" name="lokasi" placeholder="Contoh: Jakarta Selatan"
                                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm placeholder-white/20 focus:outline-none focus:border-amber-500/50 transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Deskripsi <span class="text-red-400">*</span></label>
                                        <input type="text" name="deskripsi" required placeholder="Contoh: Paket telah diterima di gudang"
                                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm placeholder-white/20 focus:outline-none focus:border-amber-500/50 transition">
                                    </div>
                                    <button type="submit" class="btn-primary w-full">
                                        Tambah Update
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Kolom Kanan --}}
            <div class="space-y-6">

                {{-- Card Update Status --}}
                <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
                    <h2 class="text-xs font-semibold text-white/30 uppercase tracking-widest mb-4">Update Status</h2>
                    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Status</label>
                            <select name="status"
                                    class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-amber-500/50 transition appearance-none">
                                <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="shipped"    {{ $order->status === 'shipped'    ? 'selected' : '' }}>Dikirim</option>
                                <option value="done"       {{ $order->status === 'done'       ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary w-full">
                            Update Status
                        </button>
                    </form>
                </div>

                {{-- Card Input Nomor Resi --}}
                <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
                    <h2 class="text-xs font-semibold text-white/30 uppercase tracking-widest mb-4">Input Nomor Resi</h2>
                    <form action="{{ route('orders.inputResi', $order->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Kurir</label>
                            @php
                                $isLhokseumawe = str_contains(strtolower($order->kota ?? ''), 'lhokseumawe');
                                $kuriers = $isLhokseumawe
                                    ? ['MAXIM', 'GRAB']
                                    : ['JNE'];
                            @endphp
                            <select name="courier"
                                    class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-amber-500/50 transition appearance-none">
                                @foreach ($kuriers as $kurir)
                                    <option value="{{ $kurir }}"
                                        {{ ($order->tracking?->courier === $kurir) ? 'selected' : '' }}>
                                        {{ $kurir }}
                                        @if(!$isLhokseumawe && $kurir === 'JNE') — Pengiriman Luar Kota @endif
                                        @if($kurir === 'MAXIM') — Delivery Dalam Kota @endif
                                        @if($kurir === 'GRAB') — GrabExpress Instant @endif
                                    </option>
                                @endforeach
                            </select>

                            {{-- Info kurir --}}
                            <div class="mt-2 flex items-center gap-1.5 p-2 rounded-lg
                                {{ $isLhokseumawe ? 'bg-green-500/8 border border-green-500/15' : 'bg-blue-500/8 border border-blue-500/15' }}">
                                <svg class="w-3 h-3 {{ $isLhokseumawe ? 'text-green-400' : 'text-blue-400' }} flex-shrink-0"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-[10px] {{ $isLhokseumawe ? 'text-green-400/80' : 'text-blue-400/80' }}">
                                    @if($isLhokseumawe)
                                        Tujuan <strong>Lhokseumawe</strong> — Gunakan Maxim atau Grab Express
                                    @else
                                        Tujuan <strong>{{ $order->kota }}</strong> — Pengiriman via JNE
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Nomor Resi</label>
                            <input type="text" name="no_resi"
                                   value="{{ $order->tracking?->no_resi }}"
                                   placeholder="Masukkan nomor resi"
                                   class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm font-mono placeholder-white/20 focus:outline-none focus:border-amber-500/50 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-white/30 uppercase tracking-widest mb-1">Catatan <span class="text-white/20">(opsional)</span></label>
                            <input type="text" name="catatan"
                                   placeholder="Catatan tambahan"
                                   class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-white text-sm placeholder-white/20 focus:outline-none focus:border-amber-500/50 transition">
                        </div>
                        <button type="submit" class="btn-primary w-full">
                            {{ $order->tracking ? 'Update Resi' : 'Simpan Resi' }}
                        </button>
                    </form>
                </div>

                {{-- Card Pembayaran --}}
                <div class="bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
                    <h2 class="text-xs font-semibold text-white/30 uppercase tracking-widest mb-4">Pembayaran</h2>

                    @if ($order->payment)
                        @php
                            $paymentStatusColors = [
                                'settlement' => 'bg-green-500/10 text-green-400 border border-green-500/20',
                                'pending'    => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                'deny'       => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                'expire'     => 'bg-white/5 text-white/30 border border-white/10',
                                'cancel'     => 'bg-red-500/10 text-red-400 border border-red-500/20',
                            ];
                            $paymentStatusColor = $paymentStatusColors[$order->payment->transaction_status] ?? 'bg-white/5 text-white/30 border border-white/10';
                        @endphp
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-white/30 uppercase tracking-widest">Status</span>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $paymentStatusColor }}">
                                    {{ ucfirst($order->payment->transaction_status) }}
                                </span>
                            </div>
                            @if($order->payment->payment_type)
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-white/30 uppercase tracking-widest">Metode</span>
                                <span class="text-white text-sm capitalize">{{ str_replace('_',' ',$order->payment->payment_type) }}</span>
                            </div>
                            @endif
                            @if($order->payment->gross_amount)
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-white/30 uppercase tracking-widest">Jumlah</span>
                                <span class="text-white font-semibold text-sm">Rp {{ number_format($order->payment->gross_amount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            @if($order->payment->payment_time)
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-white/30 uppercase tracking-widest">Waktu</span>
                                    <span class="text-white/60 text-sm">{{ $order->payment->payment_time->format('d M Y, H:i') }}</span>
                                </div>
                            @endif
                            @if($order->midtrans_order_id)
                                <div class="pt-2 border-t border-white/5">
                                    <p class="text-xs text-white/30 uppercase tracking-widest mb-1">Midtrans Order ID</p>
                                    <p class="text-white/60 text-xs font-mono break-all">{{ $order->midtrans_order_id }}</p>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <div class="w-10 h-10 rounded-xl bg-dark-700 border border-white/5 flex items-center justify-center mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <p class="text-white/30 text-sm">Belum ada data pembayaran</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>
</x-app-layout>
