<x-app-layout>

    <div class="max-w-2xl mx-auto animate-slide-up">

        {{-- Header --}}
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('shipping.index') }}"
               class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white/50 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-white">Kalkulator Ongkir</h1>
                <p class="text-sm text-white/40 mt-0.5">Hitung estimasi biaya pengiriman dari Lhokseumawe</p>
            </div>
        </div>

        {{-- Info asal --}}
        <div class="flex items-center gap-3 p-4 rounded-2xl bg-amber-500/8 border border-amber-500/15 mb-5">
            <svg class="w-5 h-5 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <div>
                <p class="text-sm font-semibold text-amber-400">Asal: Lhokseumawe, Aceh</p>
                <p class="text-xs text-white/40 mt-0.5">Tarif dihitung berdasarkan berat dan kota tujuan</p>
            </div>
        </div>

        {{-- Form --}}
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-6 shadow-card mb-5">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-4">Input Data Pengiriman</p>

            <form action="{{ route('shipping.calculate') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                        Kota Tujuan
                    </label>
                    <input type="text"
                           name="kota_tujuan"
                           value="{{ old('kota_tujuan', $result['destination'] ?? '') }}"
                           required
                           placeholder="Contoh: Jakarta, Medan, Banda Aceh..."
                           class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3
                                  text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                                  placeholder:text-white/20 transition-colors" />
                    @error('kota_tujuan')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-white/50 uppercase tracking-widest mb-2">
                        Berat Paket (gram)
                    </label>
                    <div class="relative">
                        <input type="number"
                               name="berat_gram"
                               value="{{ old('berat_gram', $result['berat_gram'] ?? 1000) }}"
                               required min="1"
                               placeholder="1000"
                               class="w-full bg-dark-700 border border-white/8 rounded-xl px-4 py-3 pr-16
                                      text-sm text-white/80 focus:outline-none focus:border-amber-500/40
                                      transition-colors" />
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-white/30 font-semibold">gram</span>
                    </div>
                    <p class="text-[10px] text-white/25 mt-1">1 kg = 1000 gram. Berat minimum 1 kg untuk perhitungan.</p>
                    @error('berat_gram')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="btn-primary w-full py-3 rounded-2xl text-sm font-semibold text-white">
                    Hitung Ongkir
                </button>
            </form>
        </div>

        {{-- Hasil --}}
        @if($result)
        <div class="bg-dark-800 border border-white/5 rounded-3xl p-6 shadow-card animate-slide-up">
            <div class="flex items-center justify-between mb-5">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30">Hasil Kalkulasi</p>
                <div class="flex items-center gap-2 text-xs text-white/40">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                    Berat: {{ number_format($result['berat_gram'], 0, ',', '.') }} gram
                    ({{ $result['berat_kg'] }} kg)
                </div>
            </div>

            {{-- Rute --}}
            <div class="flex items-center gap-3 mb-5 p-3 rounded-xl bg-white/[0.03]">
                <div class="text-center">
                    <p class="text-xs font-bold text-amber-400">{{ $result['origin'] }}</p>
                    <p class="text-[10px] text-white/30">Asal</p>
                </div>
                <div class="flex-1 flex items-center gap-1">
                    <div class="flex-1 h-px bg-white/10"></div>
                    <svg class="w-4 h-4 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                    <div class="flex-1 h-px bg-white/10"></div>
                </div>
                <div class="text-center">
                    <p class="text-xs font-bold text-white/80">{{ $result['destination'] }}</p>
                    <p class="text-[10px] text-white/30">Tujuan</p>
                </div>
            </div>

            {{-- Opsi pengiriman --}}
            <div class="space-y-3">
                @foreach($result['options'] as $opt)
                @php $isLokal = in_array($opt['kurir'], ['MAXIM', 'GRAB']); @endphp
                <div class="flex items-center justify-between p-4 rounded-2xl bg-white/[0.03]
                            border border-white/5 hover:border-amber-500/20 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
                                    {{ $isLokal ? 'bg-green-500/10' : 'bg-blue-500/10' }}">
                            @if($opt['kurir'] === 'MAXIM' || $opt['kurir'] === 'GRAB')
                                <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-white">{{ $opt['kurir'] }}</span>
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-md uppercase
                                             {{ $isLokal ? 'bg-green-500/10 text-green-400' : 'bg-blue-500/10 text-blue-400' }}">
                                    {{ $opt['layanan'] }}
                                </span>
                                @if($isLokal)
                                    <span class="text-[9px] font-semibold px-1.5 py-0.5 rounded-md bg-white/5 text-white/30">
                                        Dalam Kota
                                    </span>
                                @else
                                    <span class="text-[9px] font-semibold px-1.5 py-0.5 rounded-md bg-white/5 text-white/30">
                                        Luar Kota
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-white/40 mt-0.5">{{ $opt['deskripsi'] }}</p>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-bold text-amber-400">
                            Rp {{ number_format($opt['harga'], 0, ',', '.') }}
                        </p>
                        <p class="text-[10px] text-white/35 mt-0.5">
                            Est. {{ $opt['estimasi'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Catatan --}}
            <div class="mt-4 p-3 rounded-xl bg-white/[0.02] border border-white/5">
                <p class="text-[10px] text-white/25 leading-relaxed">
                    * Harga di atas adalah estimasi. Harga aktual dapat berbeda tergantung dimensi paket,
                    kondisi jalan, dan kebijakan kurir. Tarif dihitung per kg (pembulatan ke atas).
                </p>
            </div>
        </div>
        @endif

        {{-- Daftar kota yang tersedia --}}
        <div class="mt-4 bg-dark-800 border border-white/5 rounded-3xl p-5 shadow-card">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-3">
                Kota yang Tersedia di Database
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach(['Lhokseumawe','Banda Aceh','Medan','Langsa','Bireuen','Meulaboh','Sigli','Takengon','Lhoksukon','Idi Rayeuk','Kutacane','Blangpidie','Calang','Sinabang','Jakarta','Surabaya','Bandung'] as $kota)
                <span class="px-2.5 py-1 rounded-lg bg-white/5 text-white/50 text-xs font-medium
                             {{ $kota === 'Lhokseumawe' ? 'bg-amber-500/15 text-amber-400' : '' }}">
                    {{ $kota }}
                </span>
                @endforeach
                <span class="px-2.5 py-1 rounded-lg bg-white/5 text-white/30 text-xs italic">
                    + kota lain (tarif default)
                </span>
            </div>
        </div>

    </div>

</x-app-layout>
