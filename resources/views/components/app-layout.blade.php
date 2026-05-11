@php
    $bengkel = \App\Models\setting::first();
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? ($bengkel->nama_bengkel ?? 'eBengkel') }} — Workshop Management</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        dark:  { DEFAULT: '#0f0e0d', 900: '#0f0e0d', 800: '#1a1917', 700: '#242220', 600: '#2e2b28', 500: '#3a3632' },
                        amber: { DEFAULT: '#c8621a', 50: '#fdf6ee', 100: '#faecd8', 200: '#f5d4a8', 300: '#efb86e', 400: '#e8953a', 500: '#c8621a', 600: '#b05215', 700: '#8f4012', 800: '#733414', 900: '#5e2c13' },
                        cream: { DEFAULT: '#f5edd8', 50: '#fdfaf4', 100: '#f9f3e4', 200: '#f5edd8', 300: '#eddfc0', 400: '#e2cc9e', 500: '#d4b47a' },
                        gold:  { DEFAULT: '#d4a843', 50: '#fdf8ec', 100: '#faefd0', 200: '#f5dca0', 300: '#edc460', 400: '#d4a843', 500: '#b88c2e' },
                    },
                    boxShadow: {
                        'soft': '0 2px 20px rgba(0,0,0,0.25)',
                        'card': '0 4px 32px rgba(0,0,0,0.35)',
                        'glow': '0 0 24px rgba(200,98,26,0.25)',
                    },
                    borderRadius: { '2xl': '1rem', '3xl': '1.5rem', '4xl': '2rem' },
                    animation: {
                        'fade-in':  'fadeIn 0.4s ease-out both',
                        'slide-up': 'slideUp 0.45s ease-out both',
                    },
                    keyframes: {
                        fadeIn:  { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        slideUp: { '0%': { opacity: '0', transform: 'translateY(14px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                    },
                },
            },
        }
    </script>

    <style>
        * { -webkit-font-smoothing: antialiased; box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body { background-color: #0f0e0d; font-family: 'Inter', sans-serif; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #1a1917; }
        ::-webkit-scrollbar-thumb { background: #3a3632; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #c8621a; }

        /* Card hover */
        .card-hover { transition: transform 0.22s cubic-bezier(.4,0,.2,1), box-shadow 0.22s cubic-bezier(.4,0,.2,1); }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 40px rgba(0,0,0,0.5); }

        /* Navbar glass */
        .navbar-glass {
            background: rgba(15,14,13,0.94);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.055);
        }

        /* Stat card cream gradient */
        .stat-card { background: linear-gradient(145deg, #f9f3e4 0%, #eddfc0 100%); }

        /* Chart card */
        .chart-card { background: linear-gradient(145deg, #f9f3e4 0%, #eddfc0 100%); }

        /* Activity card */
        .activity-card { background: linear-gradient(145deg, #faecd8 0%, #f5edd8 100%); }

        /* Sidebar item */
        .sidebar-item {
            transition: background 0.18s, color 0.18s, padding-left 0.18s;
            border-right: 3px solid transparent;
        }
        .sidebar-item:hover { background: rgba(200,98,26,0.10); color: #e8953a; padding-left: 1.25rem; }
        .sidebar-item.active { background: rgba(200,98,26,0.16); color: #e8953a; border-right-color: #c8621a; }

        /* Primary button */
        .btn-primary {
            background: linear-gradient(135deg, #c8621a 0%, #e8953a 100%);
            box-shadow: 0 4px 16px rgba(200,98,26,0.35);
            transition: all 0.22s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #b05215 0%, #c8621a 100%);
            box-shadow: 0 6px 24px rgba(200,98,26,0.5);
            transform: translateY(-1px);
        }
        .btn-primary:active { transform: translateY(0); }

        /* Toggle */
        .toggle-btn { transition: background 0.18s, color 0.18s; color: #6b5a48; }
        .toggle-btn.active { background: #c8621a; color: #fff; }

        /* Notification pulse */
        @keyframes notifPulse {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.65; transform:scale(1.2); }
        }
        .notif-dot { animation: notifPulse 2s ease-in-out infinite; }
    </style>

    @stack('head')
</head>

<body class="h-full text-white antialiased">

<div class="flex h-full min-h-screen">

    {{-- ── Sidebar ─────────────────────────────────────────────────────────── --}}
    {{-- Mobile overlay --}}
    <div id="sidebar-overlay"
         class="fixed inset-0 bg-black/60 z-20 lg:hidden hidden"
         onclick="toggleSidebar()"></div>

    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col
                  bg-dark-800 border-r border-white/[0.05]
                  transform -translate-x-full lg:translate-x-0
                  transition-transform duration-300 ease-in-out
                  lg:relative lg:z-auto lg:flex-shrink-0">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b border-white/[0.05]">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0
                        bg-gradient-to-br from-amber-400 to-gold-400"
                 style="box-shadow:0 0 20px rgba(200,98,26,0.3)">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-white truncate leading-tight">{{ $bengkel->nama_bengkel ?? 'eBengkel' }}</p>
                <p class="text-[10px] text-white/35 truncate font-medium">Workshop System</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">

            <p class="px-3 pt-1 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-white/20">Main</p>

            <a href="{{ route('dashboard') }}"
               class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('service-orders.index') }}"
               class="sidebar-item {{ request()->routeIs('service-orders.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>Service Orders</span>
                @php $aktif = \App\Models\Booking::where('status','on_progress')->count(); @endphp
                @if($aktif > 0)
                    <span class="ml-auto bg-amber-500/20 text-amber-400 text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $aktif }}</span>
                @endif
            </a>

            <a href="{{ route('orders.index') }}"
               class="sidebar-item {{ request()->routeIs('orders.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Orders</span>
            </a>

            <a href="{{ route('customers.index') }}"
               class="sidebar-item {{ request()->routeIs('customers.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Customers</span>
            </a>

            <p class="px-3 pt-4 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-white/20">Inventory</p>

            <a href="{{ route('produk.index') }}"
               class="sidebar-item {{ request()->routeIs('produk.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>Produk</span>
            </a>

            <a href="{{ route('kategori.index') }}"
               class="sidebar-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>Kategori</span>
            </a>

            <a href="{{ route('jenis-service.index') }}"
               class="sidebar-item {{ request()->routeIs('jenis-service.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Jenis Service</span>
                @php $totalService = \App\Models\JenisService::count(); @endphp
                @if($totalService > 0)
                    <span class="ml-auto bg-white/8 text-white/40 text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                        {{ $totalService }}
                    </span>
                @endif
            </a>

            <p class="px-3 pt-4 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-white/20">Reports</p>

            <a href="{{ route('laporan.index') }}"
               class="sidebar-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>Laporan Penjualan</span>
            </a>

        </nav>

        {{-- User --}}
        <div class="px-4 py-4 border-t border-white/[0.05]">
            <div class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-white/[0.05] transition-colors cursor-pointer">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-white/75 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[10px] text-white/30 truncate">Administrator</p>
                </div>
                <svg class="w-3.5 h-3.5 text-white/25 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                </svg>
            </div>
        </div>

    </aside>

    {{-- ── Main Area ────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

        {{-- Navbar --}}
        <header class="navbar-glass sticky top-0 z-10 flex items-center gap-3 px-5 py-3.5">

            {{-- Hamburger --}}
            <button onclick="toggleSidebar()"
                    class="lg:hidden p-2 rounded-lg text-white/45 hover:text-white hover:bg-white/[0.07] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- Mobile logo --}}
            <div class="lg:hidden flex items-center gap-2 mr-2">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="text-sm font-bold text-white">{{ $bengkel->nama_bengkel ?? 'eBengkel' }}</span>
            </div>

            {{-- Search --}}
            <div class="flex-1 max-w-lg mx-auto hidden sm:block">
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/25 pointer-events-none"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           placeholder="Search orders, parts, or VIN..."
                           class="w-full bg-dark-700 border border-white/[0.07] rounded-xl
                                  pl-10 pr-4 py-2.5 text-sm text-white/75
                                  focus:outline-none focus:border-amber-500/40 focus:bg-dark-600
                                  transition-all duration-200 placeholder:text-white/22" />
                </div>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-0.5 ml-auto">

                <button class="sm:hidden p-2 rounded-lg text-white/45 hover:text-white hover:bg-white/[0.07] transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <button class="relative p-2 rounded-lg text-white/45 hover:text-white hover:bg-white/[0.07] transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="notif-dot absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full border-2 border-dark-900"></span>
                </button>

                <button class="p-2 rounded-lg text-white/45 hover:text-white hover:bg-white/[0.07] transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>

                <div class="w-px h-5 bg-white/[0.08] mx-1.5"></div>

                <button class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-xl hover:bg-white/[0.07] transition-colors group">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center"
                         style="box-shadow:0 0 14px rgba(200,98,26,0.3)">
                        <span class="text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                    </div>
                    <span class="hidden md:block text-sm font-medium text-white/60 group-hover:text-white/90 transition-colors">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <svg class="hidden md:block w-3.5 h-3.5 text-white/25" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto bg-dark-900 p-6 lg:p-8">
            <x-flash-alert />
            {{ $slot }}
        </main>

    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('sidebar-overlay');
        const isHidden = sidebar.classList.contains('-translate-x-full');
        sidebar.classList.toggle('-translate-x-full', !isHidden);
        overlay.classList.toggle('hidden', !isHidden);
    }
</script>

@stack('scripts')
</body>
</html>
