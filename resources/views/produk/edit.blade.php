<x-app-layout>

    <div class="max-w-2xl mx-auto animate-slide-up">

        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('produk.index') }}"
               class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white/50 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-white">Edit Produk</h1>
                <p class="text-sm text-white/40 mt-0.5">{{ $produk->nama_produk }}</p>
            </div>
        </div>

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data"
              class="bg-dark-800 border border-white/5 rounded-3xl p-6 shadow-card space-y-5">
            @csrf @method('PATCH')

            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-2xl p-4">
                <ul class="space-y-1">
                    @foreach($errors->all() as $e)
                        <li class="text-sm text-red-400 flex items-center gap-2">
                            <span class="w-1 h-1 rounded-full bg-red-400 flex-shrink-0"></span>{{ $e }}
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                  focus:outline-none focus:border-amber-500/40" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Kategori</label>
                    <select name="kategori_id" required
                            class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                   focus:outline-none focus:border-amber-500/40">
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id', $produk->kategori_id)==$k->id ? 'selected':'' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" required min="0"
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                  focus:outline-none focus:border-amber-500/40" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" required min="0"
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                  focus:outline-none focus:border-amber-500/40" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Berat (gram)</label>
                    <input type="number" name="berat" value="{{ old('berat', $produk->berat) }}" required min="0"
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                  focus:outline-none focus:border-amber-500/40" />
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                                     focus:outline-none focus:border-amber-500/40 resize-none">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Gambar Baru (opsional)</label>
                    @if($produk->gambar)
                    <div class="mb-3">
                        <img src="{{ Str::startsWith($produk->gambar, 'http') ? $produk->gambar : asset('storage/'.$produk->gambar) }}" alt="Gambar saat ini"
                             class="w-24 h-24 object-cover rounded-xl border border-white/10" />
                        <p class="text-xs text-white/30 mt-1">Gambar saat ini</p>
                    </div>
                    @endif
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/60
                                  focus:outline-none focus:border-amber-500/40
                                  file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0
                                  file:bg-amber-500/15 file:text-amber-400 file:text-xs file:font-semibold
                                  hover:file:bg-amber-500/25 file:cursor-pointer" />
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('produk.index') }}"
                   class="flex-1 text-center py-3 rounded-2xl bg-white/5 hover:bg-white/10 text-white/60 hover:text-white text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary flex-1 py-3 rounded-2xl text-sm font-semibold text-white">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</x-app-layout>
