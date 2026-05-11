{{-- ── Top Navbar ───────────────────────────────────────────────────────────── --}}
<header class="navbar-glass sticky top-0 z-10 flex items-center gap-4 px-6 py-3.5">

    {{-- Mobile hamburger --}}
    <button onclick="toggleSidebar()"
            class="lg:hidden p-2 rounded-lg text-white/50 hover:text-white hover:bg-white/8 transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    {{-- Logo (mobile only) --}}
    <div class="lg:hidden flex items-center gap-2">
        <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-amber-500 to-gold-400 flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <span class="text-sm font-bold text-white">{{ $bengkel->nama_bengkel ?? 'eBengkel' }}</span>
    </div>

    {{-- Search Bar --}}
    <div class="flex-1 max-w-xl mx-auto hidden sm:block">
        <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/30 pointer-events-none"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text"
                   placeholder="Search orders, parts, or VIN..."
                   class="search-input w-full bg-dark-700 border border-white/8 rounded-xl
                          pl-10 pr-4 py-2.5 text-sm text-white/80
                          focus:outline-none focus:border-amber-500/50 focus:bg-dark-600
                          transition-all duration-200 placeholder:text-white/25" />
        </div>
    </div>

    {{-- Right Actions --}}
    <div class="flex items-center gap-1 ml-auto">

        {{-- Search icon mobile --}}
        <button class="sm:hidden p-2 rounded-lg text-white/50 hover:text-white hover:bg-white/8 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </button>

        {{-- Notifications --}}
        <button class="relative p-2 rounded-lg text-white/50 hover:text-white hover:bg-white/8 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span class="notif-dot absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full border-2 border-dark-900"></span>
        </button>

        {{-- Settings --}}
        <button class="p-2 rounded-lg text-white/50 hover:text-white hover:bg-white/8 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </button>

        {{-- Divider --}}
        <div class="w-px h-5 bg-white/10 mx-1"></div>

        {{-- Avatar --}}
        <button class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-xl hover:bg-white/8 transition-colors group">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-500 to-gold-400
                        flex items-center justify-center shadow-glow">
                <span class="text-xs font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
            </div>
            <span class="hidden md:block text-sm font-medium text-white/70 group-hover:text-white transition-colors">
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
            <svg class="hidden md:block w-3.5 h-3.5 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

    </div>
</header>
