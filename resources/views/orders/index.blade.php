<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Orders</h1>
            <p class="text-sm text-white/40 mt-1">Daftar semua order produk</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-6 animate-slide-up" style="animation-delay:.05s">
        @foreach([
            ['label'=>'Total','value'=>$stats['total'],'color'=>'bg-white/5','text'=>'text-white'],
            ['label'=>'Pending','value'=>$stats['pending'],'color'=>'bg-amber-500/10','text'=>'text-amber-400'],
            ['label'=>'Processing','value'=>$stats['processing'],'color'=>'bg-blue-500/10','text'=>'text-blue-400'],
            ['label'=>'Shipped','value'=>$stats['shipped'],'color'=>'bg-purple-500/10','text'=>'text-purple-400'],
            ['label'=>'Done','value'=>$stats['done'],'color'=>'bg-green-500/10','text'=>'text-green-400'],
        ] as $s)
        <div class="{{ $s['color'] }} border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">{{ $s['label'] }}</p>
            <p class="text-2xl font-extrabold {{ $s['text'] }} mt-1">{{ $s['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-5 animate-slide-up" style="animation-delay:.08s">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/25 pointer-events-none"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari customer atau ID order..."
                   class="w-full bg-dark-700 border border-white/8 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white/80
                          focus:outline-none focus:border-amber-500/40 placeholder:text-white/25" />
        </div>
        <select name="status"
                class="bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-sm text-white/70
                       focus:outline-none focus:border-amber-500/40">
            <option value="">Semua Status</option>
            <option value="pending"    {{ request('status')==='pending'    ? 'selected':'' }}>Pending</option>
            <option value="processing" {{ request('status')==='processing' ? 'selected':'' }}>Processing</option>
            <option value="shipped"    {{ request('status')==='shipped'    ? 'selected':'' }}>Shipped</option>
            <option value="done"       {{ request('status')==='done'       ? 'selected':'' }}>Done</option>
        </select>
        <button type="submit"
                class="bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/20 text-amber-400
                       rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors">
            Filter
        </button>
    </form>

    {{-- Table --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up" style="animation-delay:.1s">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">#</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Customer</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Kota</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Status</th>
                        <th class="px-5 py-3.5 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Total</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Pembayaran</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($orders as $o)
                    <tr class="hover:bg-white/[0.03] transition-colors">
                        <td class="px-5 py-3.5 text-white/40 font-mono text-xs">#{{ $o->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center flex-shrink-0">
                                    <span class="text-[10px] font-bold text-white">{{ strtoupper(substr($o->customer->name ?? 'C', 0, 1)) }}</span>
                                </div>
                                <span class="text-white/80 font-medium">{{ $o->customer->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-white/50 text-xs">{{ $o->kota }}</td>
                        <td class="px-5 py-3.5">
                            @php
                                $badge = match($o->status) {
                                    'pending'    => 'bg-amber-500/15 text-amber-400',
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
                        <td class="px-5 py-3.5 text-right text-white/80 font-medium">Rp {{ number_format($o->total_harga,0,',','.') }}</td>
                        <td class="px-5 py-3.5">
                            @if($o->payment)
                                @php
                                    $pb = match($o->payment->transaction_status) {
                                        'settlement' => 'bg-green-500/15 text-green-400',
                                        'pending'    => 'bg-amber-500/15 text-amber-400',
                                        default      => 'bg-red-500/15 text-red-400',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $pb }}">
                                    {{ ucfirst($o->payment->transaction_status) }}
                                </span>
                            @else
                                <span class="text-white/25 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('orders.show', $o->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20
                                      text-blue-400 text-xs font-semibold transition-colors">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-white/30">
                            <svg class="w-10 h-10 mx-auto mb-3 text-white/15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Belum ada order
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-5 py-4 border-t border-white/5">{{ $orders->links() }}</div>
        @endif
    </div>

</x-app-layout>
