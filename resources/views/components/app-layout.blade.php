@php
    $bengkel = \App\Models\setting::first();
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full" x-data="appShell()" :class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? ($bengkel->nama_bengkel ?? 'Azzam Bengkel') }} — Workshop Management</title>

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
            {{-- Avatar profile admin --}}
            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 relative"
                 style="background: linear-gradient(135deg, #c8621a 0%, #d4a843 100%);
                        box-shadow: 0 0 20px rgba(200,98,26,0.35);">
                <span class="text-sm font-extrabold text-white tracking-wide">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
                {{-- Online dot --}}
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-green-400 border-2 border-dark-800"></span>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-white truncate leading-tight">{{ $bengkel->nama_bengkel ?? 'Azzam Bengkel' }}</p>
                <p class="text-[10px] text-white/35 truncate font-medium">Admin</p>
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
                @php $orderPending = \App\Models\orders::where('status','pending')->count(); @endphp
                @if($orderPending > 0)
                    <span class="ml-auto bg-blue-500/20 text-blue-400 text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $orderPending }}</span>
                @endif
            </a>

            <a href="{{ route('shipping.index') }}"
               class="sidebar-item {{ request()->routeIs('shipping.*') ? 'active' : '' }}
                      flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/55 cursor-pointer no-underline">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Pengiriman</span>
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
            {{-- Info user --}}
            <div class="flex items-center gap-3 px-2 py-2 rounded-xl">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-gold-400 flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-white/75 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[10px] text-white/30 truncate">Administrator</p>
                </div>
            </div>

            {{-- Tombol Logout --}}
            <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="mt-1">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl
                               text-sm font-medium text-red-400/70 hover:text-red-400
                               hover:bg-red-500/10 transition-all duration-200 group">
                    <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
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
                <span class="text-sm font-bold text-white">{{ $bengkel->nama_bengkel ?? 'Azzam Bengkel' }}</span>
            </div>

            {{-- Judul Bengkel — Premium Animated Title --}}
            <div class="flex-1 flex justify-center items-center">
                <div class="relative flex items-center gap-3 px-5 py-2 rounded-2xl overflow-hidden"
                     style="background: rgba(200,98,26,0.06); border: 1px solid rgba(200,98,26,0.15);">

                    {{-- Shimmer sweep animation --}}
                    <div class="absolute inset-0 pointer-events-none"
                         style="background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,0.04) 50%, transparent 60%);
                                background-size: 200% 100%;
                                animation: shimmer 3s ease-in-out infinite;"></div>

                    {{-- Icon gear berputar saat hover --}}
                    <div class="relative flex-shrink-0 group">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                             style="background: linear-gradient(135deg, #c8621a, #d4a843);
                                    box-shadow: 0 0 12px rgba(200,98,26,0.4);">
                            <svg class="w-4 h-4 text-white transition-transform duration-700 group-hover:rotate-180"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>

                    {{-- Teks utama --}}
                    <div class="flex flex-col leading-none">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.25em] text-white/35 mb-0.5">
                            Workshop Management
                        </span>
                        <span class="text-base font-black tracking-[0.12em] uppercase hidden sm:block"
                              style="background: linear-gradient(90deg, #f5d4a8 0%, #e8953a 35%, #d4a843 65%, #f5d4a8 100%);
                                     background-size: 200% auto;
                                     -webkit-background-clip: text;
                                     -webkit-text-fill-color: transparent;
                                     background-clip: text;
                                     animation: textShine 4s linear infinite;">
                            Azzam Bengkel
                        </span>
                        <span class="text-sm font-black tracking-wider uppercase sm:hidden"
                              style="background: linear-gradient(90deg, #f5d4a8, #e8953a, #d4a843);
                                     -webkit-background-clip: text;
                                     -webkit-text-fill-color: transparent;
                                     background-clip: text;">
                            Azzam Bengkel
                        </span>
                    </div>

                    {{-- Badge "OPEN" --}}
                    <div class="hidden md:flex items-center gap-1 px-2 py-0.5 rounded-full flex-shrink-0"
                         style="background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.2);">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 flex-shrink-0"
                              style="animation: pulse 2s ease-in-out infinite;"></span>
                        <span class="text-[9px] font-bold uppercase tracking-widest text-green-400">Open</span>
                    </div>

                </div>

                {{-- CSS Animations --}}
                <style>
                    @keyframes shimmer {
                        0%   { background-position: -200% 0; }
                        100% { background-position: 200% 0; }
                    }
                    @keyframes textShine {
                        0%   { background-position: 0% center; }
                        100% { background-position: 200% center; }
                    }
                    @keyframes pulse {
                        0%, 100% { opacity: 1; transform: scale(1); }
                        50%       { opacity: 0.5; transform: scale(1.3); }
                    }
                </style>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-0.5 ml-auto" x-data="notifPanel()">

                {{-- ── Notifikasi ─────────────────────────────────────────── --}}
                <div class="relative">
                    <button @click="toggle()"
                            class="relative p-2 rounded-lg text-white/45 hover:text-white hover:bg-white/[0.07] transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        {{-- Badge jumlah notif --}}
                        <span x-show="unread > 0"
                              class="notif-dot absolute top-1 right-1 min-w-[16px] h-4 px-1
                                     bg-amber-500 rounded-full border-2 border-dark-900
                                     flex items-center justify-center">
                            <span class="text-[9px] font-bold text-white leading-none" x-text="unread > 9 ? '9+' : unread"></span>
                        </span>
                    </button>

                    {{-- Dropdown Panel --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         @click.outside="open = false"
                         class="absolute right-0 top-full mt-2 w-80 z-50
                                bg-dark-800 border border-white/10 rounded-2xl shadow-card overflow-hidden">

                        {{-- Header --}}
                        <div class="flex items-center justify-between px-4 py-3 border-b border-white/5">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-semibold text-white">Notifikasi</h3>
                                <span x-show="unread > 0"
                                      class="px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 text-[10px] font-bold"
                                      x-text="unread + ' baru'"></span>
                            </div>
                            <button @click="markAllRead()"
                                    x-show="unread > 0"
                                    class="text-[10px] font-semibold text-amber-400/70 hover:text-amber-400 transition-colors">
                                Tandai semua dibaca
                            </button>
                        </div>

                        {{-- List Notifikasi --}}
                        <div class="max-h-80 overflow-y-auto divide-y divide-white/[0.04]">
                            <template x-for="notif in notifications" :key="notif.id">
                                <div @click="readNotif(notif)"
                                     class="flex items-start gap-3 px-4 py-3 cursor-pointer transition-colors"
                                     :class="notif.read ? 'hover:bg-white/[0.02]' : 'bg-amber-500/5 hover:bg-amber-500/8'">

                                    {{-- Icon --}}
                                    <div class="flex-shrink-0 w-8 h-8 rounded-xl flex items-center justify-center mt-0.5"
                                         :class="{
                                             'bg-amber-500/15': notif.type === 'order',
                                             'bg-blue-500/15':  notif.type === 'service',
                                             'bg-red-500/15':   notif.type === 'alert',
                                             'bg-green-500/15': notif.type === 'success',
                                         }">
                                        {{-- Order icon --}}
                                        <template x-if="notif.type === 'order'">
                                            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                            </svg>
                                        </template>
                                        {{-- Service icon --}}
                                        <template x-if="notif.type === 'service'">
                                            <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </template>
                                        {{-- Alert icon --}}
                                        <template x-if="notif.type === 'alert'">
                                            <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </template>
                                        {{-- Success icon --}}
                                        <template x-if="notif.type === 'success'">
                                            <svg class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </template>
                                    </div>

                                    {{-- Konten --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-xs font-semibold leading-tight"
                                               :class="notif.read ? 'text-white/60' : 'text-white'"
                                               x-text="notif.title"></p>
                                            <span x-show="!notif.read"
                                                  class="flex-shrink-0 w-1.5 h-1.5 rounded-full bg-amber-400 mt-1"></span>
                                        </div>
                                        <p class="text-[11px] text-white/40 mt-0.5 leading-relaxed line-clamp-2"
                                           x-text="notif.message"></p>
                                        <p class="text-[10px] text-white/25 mt-1 uppercase tracking-wide"
                                           x-text="notif.time"></p>
                                    </div>
                                </div>
                            </template>

                            {{-- Empty state --}}
                            <div x-show="notifications.length === 0"
                                 class="py-10 text-center">
                                <svg class="w-10 h-10 mx-auto mb-2 text-white/10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <p class="text-xs text-white/25">Tidak ada notifikasi</p>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div x-show="notifications.length > 0"
                             class="px-4 py-3 border-t border-white/5 text-center">
                            <button @click="clearAll()"
                                    class="text-[11px] text-white/30 hover:text-white/60 transition-colors">
                                Hapus semua notifikasi
                            </button>
                        </div>
                    </div>
                </div>

                <div class="w-px h-5 bg-white/[0.08] mx-1.5"></div>

                {{-- Nama admin tanpa avatar --}}
                <span class="hidden md:block text-sm font-medium text-white/50 px-2">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>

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

    function notifPanel() {
        return {
            open: false,
            notifications: [
                {
                    id: 1,
                    type: 'order',
                    title: 'Order Baru Masuk',
                    message: 'Ada order baru dari pelanggan yang menunggu konfirmasi.',
                    time: 'Baru saja',
                    read: false,
                    url: '/orders',
                },
                {
                    id: 2,
                    type: 'service',
                    title: 'Booking Service Baru',
                    message: 'Booking service kendaraan baru menunggu diproses.',
                    time: '5 menit lalu',
                    read: false,
                    url: '/service-orders',
                },
                {
                    id: 3,
                    type: 'alert',
                    title: 'Stok Produk Menipis',
                    message: 'Beberapa produk memiliki stok di bawah 5 unit.',
                    time: '1 jam lalu',
                    read: false,
                    url: '/produk',
                },
                {
                    id: 4,
                    type: 'success',
                    title: 'Pembayaran Diterima',
                    message: 'Pembayaran order telah dikonfirmasi oleh Midtrans.',
                    time: '2 jam lalu',
                    read: true,
                    url: '/orders',
                },
            ],

            get unread() {
                return this.notifications.filter(n => !n.read).length;
            },

            toggle() {
                this.open = !this.open;
            },

            readNotif(notif) {
                notif.read = true;
                if (notif.url) {
                    window.location.href = notif.url;
                }
            },

            markAllRead() {
                this.notifications.forEach(n => n.read = true);
            },

            clearAll() {
                this.notifications = [];
                this.open = false;
            },
        };
    }
</script>

@stack('scripts')
</body>
</html>
