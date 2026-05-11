@if(session('success') || session('error'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-2"
     class="fixed top-5 right-5 z-50 max-w-sm w-full">
    @if(session('success'))
    <div class="flex items-start gap-3 bg-dark-700 border border-green-500/30 rounded-2xl p-4 shadow-card">
        <div class="w-8 h-8 rounded-xl bg-green-500/15 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white">Berhasil</p>
            <p class="text-xs text-white/55 mt-0.5">{{ session('success') }}</p>
        </div>
        <button @click="show = false" class="text-white/30 hover:text-white/60 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-start gap-3 bg-dark-700 border border-red-500/30 rounded-2xl p-4 shadow-card">
        <div class="w-8 h-8 rounded-xl bg-red-500/15 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white">Gagal</p>
            <p class="text-xs text-white/55 mt-0.5">{{ session('error') }}</p>
        </div>
        <button @click="show = false" class="text-white/30 hover:text-white/60 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    @endif
</div>
@endif
