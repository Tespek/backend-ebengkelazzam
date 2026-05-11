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
                <h1 class="text-2xl font-extrabold text-white">New Service Order</h1>
                <p class="text-sm text-white/40 mt-0.5">Buat booking service kendaraan baru</p>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('service-orders.store') }}" method="POST"
              class="bg-dark-800 border border-white/5 rounded-3xl p-6 shadow-card space-y-5">
            @csrf

            {{-- Validation errors --}}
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

            {{-- Customer --}}
            <div>
                <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Customer</label>
                <select name="customer_id" required
                        class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                               focus:outline-none focus:border-amber-500/40 transition-colors">
                    <option value="">— Pilih Customer —</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id')==$c->id ? 'selected':'' }}>
                            {{ $c->name }} ({{ $c->no_hp ?? $c->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">Tanggal Service</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                       class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 text-sm text-white/80
                              focus:outline-none focus:border-amber-500/40 transition-colors" />
            </div>

            {{-- Jenis Service --}}
            <div>
                <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                    Jenis Service <span class="text-amber-500/60">(pilih satu atau lebih)</span>
                </label>
                <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                    @foreach($services as $s)
                    <label class="flex items-center gap-3 p-3 rounded-xl bg-dark-700 border border-white/5
                                  hover:border-amber-500/30 cursor-pointer transition-colors group">
                        <input type="checkbox" name="services[]" value="{{ $s->id }}"
                               {{ in_array($s->id, old('services', [])) ? 'checked':'' }}
                               class="w-4 h-4 rounded accent-amber-500" />
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white/80 group-hover:text-white transition-colors">{{ $s->nama_service }}</p>
                            @if($s->harga_estimasi_min || $s->harga_estimasi_max)
                            <p class="text-xs text-white/35 mt-0.5">
                                Estimasi: Rp {{ number_format($s->harga_estimasi_min,0,',','.') }}
                                @if($s->harga_estimasi_max) — Rp {{ number_format($s->harga_estimasi_max,0,',','.') }} @endif
                            </p>
                            @endif
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Booking Fee info --}}
            <div class="flex items-center gap-3 p-3 rounded-xl bg-amber-500/8 border border-amber-500/15">
                <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-xs text-amber-400/80">Booking fee sebesar <strong>Rp 20.000</strong> akan dikenakan untuk setiap booking.</p>
            </div>

            {{-- Submit --}}
            <div class="flex gap-3 pt-2">
                <a href="{{ route('service-orders.index') }}"
                   class="flex-1 text-center py-3 rounded-2xl bg-white/5 hover:bg-white/10 text-white/60 hover:text-white text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="btn-primary flex-1 py-3 rounded-2xl text-sm font-semibold text-white">
                    Buat Service Order
                </button>
            </div>
        </form>
    </div>

</x-app-layout>
