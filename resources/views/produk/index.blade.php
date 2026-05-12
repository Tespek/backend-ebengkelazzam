<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Produk</h1>
            <p class="text-sm text-white/40 mt-1">Kelola inventaris produk bengkel</p>
        </div>
        <a href="{{ route('produk.create') }}"
           class="btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-2xl text-sm font-semibold text-white whitespace-nowrap self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Produk
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-6 animate-slide-up" style="animation-delay:.05s">
        <div class="bg-white/5 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Total Produk</p>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-amber-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Stok Rendah</p>
            <p class="text-2xl font-extrabold text-amber-400 mt-1">{{ $stats['stok_rendah'] }}</p>
        </div>
        <div class="bg-red-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Stok Habis</p>
            <p class="text-2xl font-extrabold text-red-400 mt-1">{{ $stats['stok_habis'] }}</p>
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
                   placeholder="Cari nama produk..."
                   class="w-full bg-dark-700 border border-white/8 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white/80
                          focus:outline-none focus:border-amber-500/40 placeholder:text-white/25" />
        </div>
        <select name="kategori_id"
                class="bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5 text-sm text-white/70
                       focus:outline-none focus:border-amber-500/40">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}" {{ request('kategori_id')==$k->id ? 'selected':'' }}>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/20 text-amber-400
                       rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors">
            Filter
        </button>
    </form>

    {{-- Grid Produk --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 animate-slide-up" style="animation-delay:.1s">
        @forelse($produks as $p)
        <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card card-hover group">
            {{-- Gambar --}}
            <div class="aspect-square bg-dark-700 flex items-center justify-center overflow-hidden">
                @if($p->gambar)
                    <img src="{{ Str::startsWith($p->gambar, 'http') ? $p->gambar : asset('storage/'.$p->gambar) }}" alt="{{ $p->nama_produk }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                @else
                    <svg class="w-12 h-12 text-white/10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                @endif
            </div>
            {{-- Info --}}
            <div class="p-4">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-amber-500/60 mb-1">
                    {{ $p->kategori->nama_kategori ?? '—' }}
                </p>
                <p class="text-sm font-semibold text-white/85 leading-tight mb-2">{{ $p->nama_produk }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-amber-400">Rp {{ number_format($p->harga,0,',','.') }}</span>
                    @php
                        $stokColor = $p->stok === 0 ? 'text-red-400 bg-red-500/10' : ($p->stok <= 5 ? 'text-amber-400 bg-amber-500/10' : 'text-green-400 bg-green-500/10');
                    @endphp
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md {{ $stokColor }}">
                        {{ $p->stok === 0 ? 'Habis' : 'Stok: '.$p->stok }}
                    </span>
                </div>
                {{-- Actions --}}
                <div class="flex gap-2 mt-3 pt-3 border-t border-white/5">
                    <a href="{{ route('produk.edit', $p->id) }}"
                       class="flex-1 text-center py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 text-xs font-semibold transition-colors">
                        Edit
                    </a>
                    <form action="{{ route('produk.destroy', $p->id) }}" method="POST"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 text-xs font-semibold transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-white/30">
            <svg class="w-12 h-12 mx-auto mb-3 text-white/10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Belum ada produk
        </div>
        @endforelse
    </div>

    @if($produks->hasPages())
    <div class="mt-6">{{ $produks->links() }}</div>
    @endif

</x-app-layout>
