{{-- ── Sidebar ──────────────────────────────────────────────────────────────── --}}

{{-- Mobile overlay --}}
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/60 z-20 lg:hidden hidden"
     onclick="toggleSidebar()"></div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col
              bg-dark-800 border-r border-white/5
              transform -translate-x-full lg:translate-x-0
              transition-transform duration-300 ease-in-out
              lg:relative lg:z-auto">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/5">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center
                    bg-gradient-to-br from-amber-500 to-gold-400 shadow-glow flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-bold text-white truncate leading-tight">
                {{ $bengkel->nama_bengkel ?? 'eBengkel' }}
            </p>
            <p class="text-xs text-white/40 truncate">Workshop System</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">

        {{-- Main --}}
        <p class="px-3 pt-2 pb-1 text-[10px] font-semibold uppercase tracking-widest text-white/25">Main</p>

        <a href="{{ route('dashboard') }}"
           class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}
                  flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-4.5 h-4.5 flex-shrink-0 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="#"
           class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <span>Service Orders</span>
            <span class="ml-auto bg-amber-500/20 text-amber-400 text-[10px] font-semibold px-1.5 py-0.5 rounded-full">
                {{ \App\Models\Booking::where('status','on_progress')->count() }}
            </span>
        </a>

        <a href="#"
           class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span>Orders</span>
        </a>

        <a href="#"
           class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Customers</span>
        </a>

        {{-- Inventory --}}
        <p class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-white/25">Inventory</p>

        <a href="#"
           class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>Produk</span>
        </a>

        <a href="#"
           class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <span>Kategori</span>
        </a>

        {{-- Reports --}}
        <p class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-white/25">Reports</p>

        <a href="{{ route('laporan.penjualan') ?? '#' }}"
           class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/60 cursor-pointer">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>Laporan Penjualan</span>
        </a>

    </nav>

    {{-- User Footer --}}
    <div class="px-4 py-4 border-t border-white/5">
        <div class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-white/5 transition-colors cursor-pointer">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-500 to-gold-400 flex items-center justify-center flex-shrink-0">
                <span class="text-xs font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-white/80 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[10px] text-white/35 truncate">Administrator</p>
            </div>
            <svg class="w-4 h-4 text-white/30 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
            </svg>
        </div>
    </div>

</aside>

<script>
    function toggleSidebar() {
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('sidebar-overlay');
        const isHidden = sidebar.classList.contains('-translate-x-full');
        sidebar.classList.toggle('-translate-x-full', !isHidden);
        overlay.classList.toggle('hidden', !isHidden);
    }
</script>
