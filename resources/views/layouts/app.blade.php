<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? ($bengkel->nama_bengkel ?? 'eBengkel') }} — Workshop Management</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        // Dark charcoal backgrounds
                        dark:    { DEFAULT: '#0f0e0d', 900: '#0f0e0d', 800: '#1a1917', 700: '#242220', 600: '#2e2b28', 500: '#3a3632' },
                        // Amber / brown-orange primary
                        amber:   { DEFAULT: '#c8621a', 50: '#fdf6ee', 100: '#faecd8', 200: '#f5d4a8', 300: '#efb86e', 400: '#e8953a', 500: '#c8621a', 600: '#b05215', 700: '#8f4012', 800: '#733414', 900: '#5e2c13' },
                        // Cream / beige cards
                        cream:   { DEFAULT: '#f5edd8', 50: '#fdfaf4', 100: '#f9f3e4', 200: '#f5edd8', 300: '#eddfc0', 400: '#e2cc9e', 500: '#d4b47a' },
                        // Warm gold accent
                        gold:    { DEFAULT: '#d4a843', 50: '#fdf8ec', 100: '#faefd0', 200: '#f5dca0', 300: '#edc460', 400: '#d4a843', 500: '#b88c2e' },
                    },
                    boxShadow: {
                        'soft':   '0 2px 20px rgba(0,0,0,0.25)',
                        'card':   '0 4px 32px rgba(0,0,0,0.35)',
                        'glow':   '0 0 24px rgba(200,98,26,0.25)',
                        'inner-soft': 'inset 0 1px 0 rgba(255,255,255,0.06)',
                    },
                    borderRadius: { '2xl': '1rem', '3xl': '1.5rem', '4xl': '2rem' },
                    animation: {
                        'fade-in':    'fadeIn 0.4s ease-out',
                        'slide-up':   'slideUp 0.4s ease-out',
                        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn:    { '0%': { opacity: '0' },                          '100%': { opacity: '1' } },
                        slideUp:   { '0%': { opacity: '0', transform: 'translateY(12px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        pulseSoft: { '0%,100%': { opacity: '1' },                     '50%': { opacity: '0.6' } },
                    },
                },
            },
        }
    </script>

    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { background-color: #0f0e0d; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #1a1917; }
        ::-webkit-scrollbar-thumb { background: #3a3632; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #c8621a; }

        /* Smooth transitions global */
        .transition-all { transition-property: all; transition-timing-function: cubic-bezier(.4,0,.2,1); }

        /* Card hover lift */
        .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 8px 40px rgba(0,0,0,0.45); }

        /* Gradient text */
        .text-gradient {
            background: linear-gradient(135deg, #e8953a 0%, #d4a843 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Navbar glass */
        .navbar-glass {
            background: rgba(15,14,13,0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        /* Search input */
        .search-input::placeholder { color: #6b6560; }

        /* Active nav item */
        .nav-active { color: #e8953a; }

        /* Stat card cream */
        .stat-card {
            background: linear-gradient(145deg, #f9f3e4 0%, #f0e6c8 100%);
        }

        /* Chart container */
        .chart-card {
            background: linear-gradient(145deg, #f9f3e4 0%, #eddfc0 100%);
        }

        /* Activity card */
        .activity-card {
            background: linear-gradient(145deg, #faecd8 0%, #f5edd8 100%);
        }

        /* Sidebar item hover */
        .sidebar-item { transition: background 0.2s, color 0.2s, padding-left 0.2s; }
        .sidebar-item:hover { background: rgba(200,98,26,0.12); color: #e8953a; padding-left: 1.25rem; }
        .sidebar-item.active { background: rgba(200,98,26,0.18); color: #e8953a; border-right: 3px solid #c8621a; }

        /* Button primary */
        .btn-primary {
            background: linear-gradient(135deg, #c8621a 0%, #e8953a 100%);
            transition: all 0.25s ease;
            box-shadow: 0 4px 16px rgba(200,98,26,0.35);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #b05215 0%, #c8621a 100%);
            box-shadow: 0 6px 24px rgba(200,98,26,0.5);
            transform: translateY(-1px);
        }
        .btn-primary:active { transform: translateY(0); }

        /* Toggle button */
        .toggle-btn { transition: background 0.2s, color 0.2s; }
        .toggle-btn.active { background: #c8621a; color: #fff; }

        /* Status badge */
        .badge-pending    { background: rgba(234,179,8,0.15);  color: #ca8a04; }
        .badge-done       { background: rgba(34,197,94,0.15);  color: #16a34a; }
        .badge-on_progress{ background: rgba(59,130,246,0.15); color: #2563eb; }

        /* Notification dot */
        .notif-dot { animation: pulseSoft 2s ease-in-out infinite; }

        @keyframes pulseSoft {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.7; transform:scale(1.15); }
        }
    </style>

    @stack('head')
</head>

<body class="h-full font-sans text-white antialiased">

    {{-- ── Layout Wrapper ──────────────────────────────────────────────────── --}}
    <div class="flex h-full min-h-screen">

        {{-- ── Sidebar ─────────────────────────────────────────────────────── --}}
        @include('components.sidebar')

        {{-- ── Main Area ───────────────────────────────────────────────────── --}}
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            {{-- Navbar --}}
            @include('components.navbar')

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto bg-dark-900 p-6 lg:p-8 animate-fade-in">
                {{ $slot }}
            </main>

        </div>
    </div>

    @stack('scripts')
</body>
</html>
