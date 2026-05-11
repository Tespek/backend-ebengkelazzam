<x-app-layout>

    {{-- ── Header ──────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Kategori Produk</h1>
            <p class="text-sm text-white/40 mt-1">Kelola kategori produk bengkel</p>
        </div>
        <button onclick="toggleFormTambah()"
                class="btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-2xl
                       text-sm font-semibold text-white whitespace-nowrap self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kategori
        </button>
    </div>

    {{-- ── Form Tambah ─────────────────────────────────────────────────────── --}}
    <div id="form-tambah-wrapper"
         style="{{ $errors->has('nama_kategori') ? '' : 'display:none' }}"
         class="bg-dark-800 border border-amber-500/20 rounded-3xl p-5 mb-5 shadow-card">
        <p class="text-xs font-semibold uppercase tracking-widest text-amber-400/70 mb-4">
            Tambah Kategori Baru
        </p>
        {{-- PENTING: form ini hanya POST, TIDAK ada _method --}}
        <form action="{{ route('kategori.store') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="text"
                   name="nama_kategori"
                   value="{{ old('nama_kategori') }}"
                   required
                   placeholder="Nama kategori..."
                   class="flex-1 bg-dark-700 border border-white/8 rounded-xl px-4 py-3
                          text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                          placeholder:text-white/25" />
            <button type="submit"
                    class="btn-primary px-6 py-3 rounded-2xl text-sm font-semibold text-white whitespace-nowrap">
                Simpan
            </button>
        </form>
        @error('nama_kategori')
            <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- ── Modal Edit ───────────────────────────────────────────────────────── --}}
    <div id="modal-edit"
         style="display:none"
         class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
        <div class="bg-dark-800 border border-white/10 rounded-3xl p-6 w-full max-w-sm shadow-card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Edit Kategori</h3>
                <button type="button" onclick="closeEdit()"
                        class="p-1.5 rounded-lg text-white/30 hover:text-white hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Form edit: action di-set via JS sebelum submit --}}
            <form id="form-edit" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" value="PATCH" />
                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                        Nama Kategori
                    </label>
                    <input type="text"
                           id="edit-nama-input"
                           name="nama_kategori"
                           required
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3
                                  text-sm text-white/80 focus:outline-none focus:border-amber-500/40" />
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeEdit()"
                            class="flex-1 py-2.5 rounded-xl bg-white/5 hover:bg-white/10
                                   text-white/60 hover:text-white text-sm font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn-primary flex-1 py-2.5 rounded-xl text-sm font-semibold text-white">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Tabel Kategori ───────────────────────────────────────────────────── --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up"
         style="animation-delay:.1s">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">#</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Nama Kategori</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Jumlah Produk</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($kategoris as $k)
                    <tr class="hover:bg-white/[0.03] transition-colors">
                        <td class="px-5 py-3.5 text-white/40 font-mono text-xs">{{ $k->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <span class="text-white/80 font-medium">{{ $k->nama_kategori }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
                                         bg-white/5 text-white/60 text-xs font-bold">
                                {{ $k->produks_count }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick="openEdit({{ $k->id }}, '{{ addslashes($k->nama_kategori) }}')"
                                        class="px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500/20
                                               text-amber-400 text-xs font-semibold transition-colors">
                                    Edit
                                </button>
                                <form action="{{ route('kategori.destroy', $k->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20
                                                   text-red-400 text-xs font-semibold transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center gap-2 text-white/25">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span class="text-sm">Belum ada kategori. Klik "Tambah Kategori" untuk memulai.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kategoris->hasPages())
        <div class="px-5 py-4 border-t border-white/5">
            {{ $kategoris->links() }}
        </div>
        @endif
    </div>

    @push('scripts')
    <script>
        // ── Form Tambah ──────────────────────────────────────────────────────
        function toggleFormTambah() {
            var el = document.getElementById('form-tambah-wrapper');
            el.style.display = el.style.display === 'none' ? '' : 'none';
        }

        // ── Modal Edit ───────────────────────────────────────────────────────
        function openEdit(id, nama) {
            // Set action form ke URL yang benar
            var form = document.getElementById('form-edit');
            form.action = '/kategori/' + id;

            // Isi input dengan nama saat ini
            document.getElementById('edit-nama-input').value = nama;

            // Tampilkan modal
            document.getElementById('modal-edit').style.display = 'flex';
        }

        function closeEdit() {
            document.getElementById('modal-edit').style.display = 'none';
        }

        // Tutup modal saat klik backdrop
        document.getElementById('modal-edit').addEventListener('click', function(e) {
            if (e.target === this) closeEdit();
        });

        // Tutup modal saat tekan Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeEdit();
        });
    </script>
    @endpush

</x-app-layout>
