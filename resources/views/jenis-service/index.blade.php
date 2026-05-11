<x-app-layout>
<div x-data="jenisServicePage()" x-cloak>

    {{-- ── Header ──────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slide-up">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Jenis Service</h1>
            <p class="text-sm text-white/40 mt-1">Kelola daftar jenis service yang tersedia</p>
        </div>
        <button @click="showForm = !showForm"
                class="btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-2xl
                       text-sm font-semibold text-white whitespace-nowrap self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Jenis Service
        </button>
    </div>

    {{-- ── Stats ───────────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 gap-3 mb-6 animate-slide-up" style="animation-delay:.04s">
        <div class="bg-white/5 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Total Jenis Service</p>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-amber-500/10 border border-white/5 rounded-2xl p-4 card-hover">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/35">Sudah Dipakai</p>
            <p class="text-2xl font-extrabold text-amber-400 mt-1">{{ $stats['total_dipakai'] }}</p>
        </div>
    </div>

    {{-- ── Form Tambah ─────────────────────────────────────────────────────── --}}
    <div x-show="showForm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="bg-dark-800 border border-amber-500/20 rounded-3xl p-5 mb-5 shadow-card animate-slide-up">

        <p class="text-xs font-semibold uppercase tracking-widest text-amber-400/70 mb-4">Tambah Jenis Service Baru</p>

        <form id="form-tambah"
              action="{{ route('jenis-service.store') }}"
              method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                {{-- Nama Service --}}
                <div class="sm:col-span-1">
                    <label class="block text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1.5">
                        Nama Service
                    </label>
                    <input type="text"
                           name="nama_service"
                           value="{{ old('nama_service') }}"
                           required
                           placeholder="Contoh: Ganti Oli Mesin"
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5
                                  text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                                  placeholder:text-white/20 transition-colors" />
                    @error('nama_service')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga Min --}}
                <div>
                    <label class="block text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1.5">
                        Harga Estimasi Min (Rp)
                    </label>
                    <input type="number"
                           name="harga_estimasi_min"
                           value="{{ old('harga_estimasi_min', 0) }}"
                           required min="0"
                           placeholder="0"
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5
                                  text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                                  transition-colors" />
                    @error('harga_estimasi_min')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga Max --}}
                <div>
                    <label class="block text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1.5">
                        Harga Estimasi Max (Rp)
                    </label>
                    <div class="flex gap-2">
                        <input type="number"
                               name="harga_estimasi_max"
                               value="{{ old('harga_estimasi_max', 0) }}"
                               required min="0"
                               placeholder="0"
                               class="flex-1 bg-dark-700 border border-white/8 rounded-xl px-4 py-2.5
                                      text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                                      transition-colors" />
                        <button type="submit"
                                class="btn-primary px-5 py-2.5 rounded-xl text-sm font-semibold text-white whitespace-nowrap">
                            Simpan
                        </button>
                    </div>
                    @error('harga_estimasi_max')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </form>
    </div>

    {{-- ── Modal Edit ───────────────────────────────────────────────────────── --}}
    <div x-show="editId !== null"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
         @click.self="editId = null"
         @keydown.escape.window="editId = null">

        <div class="bg-dark-800 border border-white/10 rounded-3xl p-6 w-full max-w-md shadow-card">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-bold text-white">Edit Jenis Service</h3>
                <button @click="editId = null"
                        class="p-1.5 rounded-lg text-white/30 hover:text-white hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="form-edit"
                  method="POST"
                  @submit.prevent="submitEdit($el)"
                  class="space-y-4">
                @csrf
                <input type="hidden" name="_method" value="PATCH" />

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                        Nama Service
                    </label>
                    <input type="text"
                           name="nama_service"
                           x-model="editData.nama_service"
                           required
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3
                                  text-sm text-white/80 focus:outline-none focus:border-amber-500/40" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                            Harga Min (Rp)
                        </label>
                        <input type="number"
                               name="harga_estimasi_min"
                               x-model="editData.harga_min"
                               required min="0"
                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3
                                      text-sm text-white/80 focus:outline-none focus:border-amber-500/40" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                            Harga Max (Rp)
                        </label>
                        <input type="number"
                               name="harga_estimasi_max"
                               x-model="editData.harga_max"
                               required min="0"
                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3
                                      text-sm text-white/80 focus:outline-none focus:border-amber-500/40" />
                    </div>
                </div>

                {{-- Preview estimasi --}}
                <div class="flex items-center gap-2 p-3 rounded-xl bg-amber-500/8 border border-amber-500/15">
                    <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-xs text-amber-400/80">
                        Estimasi: <strong>Rp <span x-text="Number(editData.harga_min).toLocaleString('id-ID')">0</span></strong>
                        — <strong>Rp <span x-text="Number(editData.harga_max).toLocaleString('id-ID')">0</span></strong>
                    </p>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="button"
                            @click="editId = null"
                            class="flex-1 py-2.5 rounded-xl bg-white/5 hover:bg-white/10
                                   text-white/60 hover:text-white text-sm font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn-primary flex-1 py-2.5 rounded-xl text-sm font-semibold text-white">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Search ───────────────────────────────────────────────────────────── --}}
    <form method="GET" class="flex gap-3 mb-5 animate-slide-up" style="animation-delay:.06s">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/25 pointer-events-none"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama service..."
                   class="w-full bg-dark-700 border border-white/8 rounded-xl pl-10 pr-4 py-2.5
                          text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                          placeholder:text-white/25" />
        </div>
        <button type="submit"
                class="bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/20
                       text-amber-400 rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors">
            Cari
        </button>
        @if(request('search'))
        <a href="{{ route('jenis-service.index') }}"
           class="bg-white/5 hover:bg-white/10 border border-white/8 text-white/50 hover:text-white
                  rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors">
            Reset
        </a>
        @endif
    </form>

    {{-- ── Tabel ────────────────────────────────────────────────────────────── --}}
    <div class="bg-dark-800 border border-white/5 rounded-3xl overflow-hidden shadow-card animate-slide-up"
         style="animation-delay:.1s">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">#</th>
                        <th class="px-5 py-3.5 text-left text-[10px] font-semibold uppercase tracking-widest text-white/30">Nama Service</th>
                        <th class="px-5 py-3.5 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Harga Min</th>
                        <th class="px-5 py-3.5 text-right text-[10px] font-semibold uppercase tracking-widest text-white/30">Harga Max</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Dipakai</th>
                        <th class="px-5 py-3.5 text-center text-[10px] font-semibold uppercase tracking-widest text-white/30">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($services as $s)
                    <tr class="hover:bg-white/[0.03] transition-colors group">
                        <td class="px-5 py-3.5 text-white/40 font-mono text-xs">{{ $s->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="text-white/80 font-medium">{{ $s->nama_service }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right text-white/60 font-mono text-xs">
                            Rp {{ number_format($s->harga_estimasi_min, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-right text-white/60 font-mono text-xs">
                            Rp {{ number_format($s->harga_estimasi_max, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($s->booking_details_count > 0)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg
                                             bg-green-500/15 text-green-400 text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                    {{ $s->booking_details_count }}x
                                </span>
                            @else
                                <span class="text-white/20 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        @click="openEdit({{ $s->id }}, '{{ addslashes($s->nama_service) }}', {{ $s->harga_estimasi_min }}, {{ $s->harga_estimasi_max }})"
                                        class="px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500/20
                                               text-amber-400 text-xs font-semibold transition-colors">
                                    Edit
                                </button>
                                <form action="{{ route('jenis-service.destroy', $s->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus jenis service \'{{ addslashes($s->nama_service) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20
                                                   text-red-400 text-xs font-semibold transition-colors
                                                   {{ $s->booking_details_count > 0 ? 'opacity-40 cursor-not-allowed' : '' }}"
                                            {{ $s->booking_details_count > 0 ? 'disabled title=Tidak bisa dihapus karena sudah dipakai' : '' }}>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-14 text-center">
                            <div class="flex flex-col items-center gap-3 text-white/25">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <div>
                                    <p class="text-sm font-medium">Belum ada jenis service</p>
                                    <p class="text-xs mt-1">Klik "Tambah Jenis Service" untuk menambahkan</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
        <div class="px-5 py-4 border-t border-white/5">
            {{ $services->links() }}
        </div>
        @endif
    </div>

    {{-- Info koneksi ke Service Order --}}
    <div class="mt-4 flex items-start gap-3 p-4 rounded-2xl bg-dark-700 border border-white/5 animate-slide-up"
         style="animation-delay:.15s">
        <svg class="w-4 h-4 text-amber-400/60 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-xs text-white/35 leading-relaxed">
            Jenis service yang ditambahkan di sini akan otomatis tersedia sebagai pilihan saat membuat
            <a href="{{ route('service-orders.create') }}" class="text-amber-400/70 hover:text-amber-400 underline transition-colors">
                Service Order baru
            </a>.
        </p>
    </div>

</div>

<style>[x-cloak] { display: none !important; }</style>

@push('scripts')
<script>
function jenisServicePage() {
    return {
        showForm: {{ $errors->has('nama_service') || $errors->has('harga_estimasi_min') || $errors->has('harga_estimasi_max') ? 'true' : 'false' }},
        editId: null,
        editData: {
            nama_service: '',
            harga_min: 0,
            harga_max: 0,
        },

        openEdit(id, nama, hargaMin, hargaMax) {
            this.editId = id;
            this.editData = {
                nama_service: nama,
                harga_min: hargaMin,
                harga_max: hargaMax,
            };
        },

        submitEdit(form) {
            if (!this.editId) return;
            form.action = '/jenis-service/' + this.editId;
            form.submit();
        },
    };
}
</script>
@endpush

</x-app-layout>
