<x-filament-panels::page.simple>

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
/* ─── Reset & Base ─────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; -webkit-font-smoothing: antialiased; }

body {
    font-family: 'Inter', sans-serif !important;
    min-height: 100vh;
    overflow: hidden;
    position: relative;

    /* Warm cream-to-amber gradient — tidak terlalu gelap */
    background:
        radial-gradient(ellipse 80% 60% at 15% 10%,  rgba(200,98,26,0.22)  0%, transparent 55%),
        radial-gradient(ellipse 60% 50% at 85% 90%,  rgba(212,168,67,0.18) 0%, transparent 55%),
        radial-gradient(ellipse 50% 40% at 50% 50%,  rgba(245,237,216,0.08) 0%, transparent 70%),
        linear-gradient(160deg, #2a2118 0%, #1e1a14 35%, #16130e 65%, #0f0e0d 100%) !important;
}

/* ─── Grid overlay ─────────────────────────────────────────── */
body::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(245,237,216,0.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(245,237,216,0.025) 1px, transparent 1px);
    background-size: 48px 48px;
    mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
    pointer-events: none;
    z-index: 0;
}

/* ─── Floating orbs ────────────────────────────────────────── */
body::after {
    content: '';
    position: absolute;
    width: 700px; height: 700px;
    background: radial-gradient(circle, rgba(200,98,26,0.10) 0%, transparent 65%);
    top: -250px; right: -200px;
    filter: blur(60px);
    animation: orbFloat 12s ease-in-out infinite alternate;
    pointer-events: none;
    z-index: 0;
}

@keyframes orbFloat {
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(-60px, 80px) scale(1.12); }
}

/* ─── Perlebar container card ──────────────────────────────── */
.fi-simple-layout {
    position: relative;
    z-index: 1;
    width: 100% !important;
    max-width: 520px !important;
    margin: 0 auto !important;
}

/* Override semua container Filament yang membatasi lebar */
.fi-simple-layout,
.fi-simple-layout > *,
.fi-simple-main,
[class*="fi-simple"],
.fi-page,
.fi-page > div,
.fi-simple-page {
    width: 100% !important;
    max-width: 520px !important;
}

/* Pastikan form di dalamnya juga full width */
.fi-simple-main form,
.fi-simple-main .fi-form,
.fi-simple-main [class*="form"] {
    width: 100% !important;
}

/* ─── Login Card ───────────────────────────────────────────── */
.fi-simple-main {
    position: relative;
    overflow: hidden;
    background: rgba(30, 26, 20, 0.82) !important;
    backdrop-filter: blur(32px) saturate(1.4) !important;
    -webkit-backdrop-filter: blur(32px) saturate(1.4) !important;
    border: 1px solid rgba(245,237,216,0.10) !important;
    border-radius: 28px !important;
    padding: 2.5rem !important;
    box-shadow:
        0 40px 80px rgba(0,0,0,0.55),
        0 0 0 1px rgba(200,98,26,0.12),
        inset 0 1px 0 rgba(245,237,216,0.07) !important;
    animation: cardIn 0.7s cubic-bezier(0.16,1,0.3,1) both;
}

/* Shine sweep */
.fi-simple-main::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(115deg, transparent 35%, rgba(245,237,216,0.04) 50%, transparent 65%);
    background-size: 250% 100%;
    animation: shineSweep 7s linear infinite;
    pointer-events: none;
    border-radius: inherit;
}

/* Top edge glow */
.fi-simple-main::after {
    content: '';
    position: absolute;
    top: 0; left: 10%; right: 10%;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(200,98,26,0.5), rgba(212,168,67,0.4), transparent);
    border-radius: 999px;
}

@keyframes cardIn {
    from { opacity: 0; transform: translateY(28px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes shineSweep {
    from { background-position: -250% 0; }
    to   { background-position: 250% 0; }
}

/* ─── Input fields ─────────────────────────────────────────── */
.fi-input {
    background: rgba(245,237,216,0.05) !important;
    border: 1px solid rgba(245,237,216,0.12) !important;
    border-radius: 14px !important;
    color: rgba(245,237,216,0.9) !important;
    min-height: 50px !important;
    font-size: 0.9rem !important;
    font-weight: 500 !important;
    transition: all 0.22s ease !important;
    padding-left: 1rem !important;
    padding-right: 1rem !important;
}
.fi-input::placeholder { color: rgba(245,237,216,0.25) !important; }
.fi-input:focus {
    border-color: rgba(200,98,26,0.65) !important;
    background: rgba(245,237,216,0.08) !important;
    box-shadow: 0 0 0 3px rgba(200,98,26,0.15), 0 8px 24px rgba(200,98,26,0.12) !important;
    outline: none !important;
}

/* ─── Field wrapper ────────────────────────────────────────── */
.fi-fo-field-wrp { margin-bottom: 1.1rem !important; }

/* ─── Labels ───────────────────────────────────────────────── */
.fi-fo-field-wrp-label label {
    color: rgba(245,237,216,0.45) !important;
    font-size: 0.68rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.13em !important;
    text-transform: uppercase !important;
    margin-bottom: 6px !important;
    display: block !important;
}

/* ─── Primary button ───────────────────────────────────────── */
.fi-btn-primary {
    position: relative !important;
    overflow: hidden !important;
    background: linear-gradient(135deg, #c8621a 0%, #e8953a 50%, #d4a843 100%) !important;
    background-size: 200% auto !important;
    border: none !important;
    border-radius: 14px !important;
    min-height: 50px !important;
    font-weight: 800 !important;
    font-size: 0.9rem !important;
    letter-spacing: 0.04em !important;
    color: white !important;
    transition: all 0.28s ease !important;
    box-shadow: 0 8px 28px rgba(200,98,26,0.38) !important;
    margin-top: 0.5rem !important;
}
.fi-btn-primary:hover {
    background-position: right center !important;
    box-shadow: 0 12px 36px rgba(200,98,26,0.55) !important;
    transform: translateY(-2px) !important;
}
.fi-btn-primary:active { transform: translateY(0) !important; }

/* Shine on hover */
.fi-btn-primary::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.22), transparent);
    transition: 0.55s ease;
}
.fi-btn-primary:hover::before { left: 100%; }

/* ─── Checkbox ─────────────────────────────────────────────── */
.fi-checkbox-input { accent-color: #e8953a !important; }

/* ─── Error messages ───────────────────────────────────────── */
.fi-fo-field-wrp-error-message {
    color: #fca5a5 !important;
    font-size: 0.75rem !important;
    margin-top: 4px !important;
}

/* ─── Validation error banner ──────────────────────────────── */
.fi-simple-main .fi-fo-field-wrp-error-message,
[data-validation-error] {
    background: rgba(239,68,68,0.1) !important;
    border: 1px solid rgba(239,68,68,0.2) !important;
    border-radius: 10px !important;
    padding: 8px 12px !important;
    color: #fca5a5 !important;
}

/* ─── Mobile ───────────────────────────────────────────────── */
@media (max-width: 640px) {
    .fi-simple-main {
        padding: 1.75rem !important;
        border-radius: 22px !important;
    }
}

/* ─── FORCE OVERRIDE semua teks Filament ──────────────────── */

/* Judul "Sign In" / heading halaman */
.fi-simple-header h1,
.fi-simple-header .fi-header-heading,
h1.fi-header-heading,
.fi-page-header-heading,
[class*="fi-simple"] h1,
[class*="fi-simple"] h2 {
    color: rgba(245,237,216,0.95) !important;
    font-weight: 800 !important;
}

/* Semua teks di dalam card */
.fi-simple-main,
.fi-simple-main * {
    color: rgba(245,237,216,0.85);
}

/* Label email, password, remember me */
.fi-simple-main label,
.fi-simple-main .fi-fo-field-wrp-label,
.fi-simple-main .fi-fo-field-wrp-label label,
.fi-simple-main [class*="label"],
.fi-simple-main .fi-checkbox-label,
.fi-simple-main span {
    color: rgba(245,237,216,0.75) !important;
}

/* Input teks yang diketik */
.fi-simple-main input,
.fi-simple-main input[type="email"],
.fi-simple-main input[type="password"],
.fi-simple-main input[type="text"],
.fi-simple-main .fi-input,
.fi-simple-main [class*="fi-input"] {
    color: rgba(245,237,216,0.92) !important;
    background: rgba(245,237,216,0.06) !important;
    border-color: rgba(245,237,216,0.14) !important;
    border-radius: 14px !important;
    min-height: 50px !important;
    font-size: 0.9rem !important;
    font-weight: 500 !important;
}

.fi-simple-main input::placeholder {
    color: rgba(245,237,216,0.22) !important;
}

.fi-simple-main input:focus {
    border-color: rgba(200,98,26,0.7) !important;
    background: rgba(245,237,216,0.09) !important;
    box-shadow: 0 0 0 3px rgba(200,98,26,0.18) !important;
    outline: none !important;
}

/* Remember me checkbox label */
.fi-simple-main .fi-checkbox-label,
.fi-simple-main [class*="checkbox"] label,
.fi-simple-main [class*="checkbox"] span {
    color: rgba(245,237,216,0.65) !important;
    font-size: 0.85rem !important;
}

/* Teks "Forgot password?" atau link lainnya */
.fi-simple-main a,
.fi-simple-main [class*="link"] {
    color: rgba(200,98,26,0.85) !important;
}
.fi-simple-main a:hover {
    color: #e8953a !important;
}

/* Semua SVG icon di dalam card */
.fi-simple-main svg {
    color: rgba(245,237,216,0.5) !important;
}

/* Input wrapper border */
.fi-simple-main .fi-input-wrapper,
.fi-simple-main [class*="input-wrapper"] {
    border-radius: 14px !important;
    overflow: hidden;
}

/* ─── FIX: Input background putih dari Tailwind ───────────── */
/* Filament pakai bg-white di input — override paksa */
.fi-simple-main input[type="email"],
.fi-simple-main input[type="password"],
.fi-simple-main input[type="text"],
.fi-simple-main input[type="search"] {
    background-color: rgba(36, 32, 26, 0.7) !important;
    color: rgba(245,237,216,0.92) !important;
    border: 1px solid rgba(245,237,216,0.14) !important;
    border-radius: 12px !important;
    box-shadow: none !important;
}

/* ─── FIX: Toggle password button (kotak gelap) ───────────── */
/* Tombol show/hide password Filament */
.fi-simple-main button[type="button"],
.fi-simple-main .fi-input-suffix-action,
.fi-simple-main [class*="suffix"] button,
.fi-simple-main [class*="password"] button {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: rgba(245,237,216,0.45) !important;
    border-radius: 8px !important;
    padding: 6px !important;
}
.fi-simple-main button[type="button"]:hover {
    background: rgba(245,237,216,0.08) !important;
    color: rgba(245,237,216,0.75) !important;
}

/* ─── FIX: Checkbox ukuran normal ─────────────────────────── */
.fi-simple-main input[type="checkbox"] {
    width: 16px !important;
    height: 16px !important;
    min-height: unset !important;
    border-radius: 4px !important;
    accent-color: #e8953a !important;
    background: rgba(36,32,26,0.7) !important;
    border: 1px solid rgba(245,237,216,0.2) !important;
}

/* ─── FIX: Input wrapper background ───────────────────────── */
.fi-simple-main .fi-input-wrapper,
.fi-simple-main [class*="fi-input-wrp"],
.fi-simple-main [class*="input-wrp"] {
    background: rgba(36, 32, 26, 0.7) !important;
    border: 1px solid rgba(245,237,216,0.12) !important;
    border-radius: 12px !important;
    overflow: hidden !important;
}
.fi-simple-main .fi-input-wrapper:focus-within,
.fi-simple-main [class*="fi-input-wrp"]:focus-within {
    border-color: rgba(200,98,26,0.6) !important;
    box-shadow: 0 0 0 3px rgba(200,98,26,0.15) !important;
}

</style>
@endpush


{{-- ── LOGO SLOT ──────────────────────────────────────────────── --}}
<x-slot name="logo">
<div style="display:flex; flex-direction:column; align-items:center; gap:0; margin-bottom:8px;">

    {{-- Icon logo --}}
    <div style="position:relative; margin-bottom:20px;">
        {{-- Outer glow ring --}}
        <div style="
            position:absolute; inset:-6px;
            border-radius:36px;
            background: linear-gradient(135deg, rgba(200,98,26,0.3), rgba(212,168,67,0.2));
            filter: blur(12px);
            z-index:0;
        "></div>

        {{-- Icon box --}}
        <div style="
            position:relative; z-index:1;
            width:76px; height:76px;
            border-radius:24px;
            display:flex; align-items:center; justify-content:center;
            background: linear-gradient(145deg, #c8621a 0%, #d4a843 100%);
            box-shadow:
                0 0 0 1px rgba(245,237,216,0.15),
                0 20px 40px rgba(200,98,26,0.4),
                inset 0 1px 0 rgba(255,255,255,0.2);
        ">
            <svg width="38" height="38" fill="none" viewBox="0 0 24 24"
                 stroke="white" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
    </div>

    {{-- Brand name --}}
    <div style="text-align:center; margin-bottom:6px;">
        <h1 style="
            font-family:'Inter',sans-serif;
            font-size:1.9rem;
            font-weight:900;
            line-height:1;
            letter-spacing:-0.02em;
            color:rgba(245,237,216,0.95);
            margin:0;
        ">
            AZZAM
            <span style="
                background: linear-gradient(90deg, #e8953a 0%, #d4a843 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            ">BENGKEL</span>
        </h1>

        <p style="
            margin: 8px 0 0;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(245,237,216,0.3);
        ">Automotive Workshop Management System</p>
    </div>

    {{-- Divider --}}
    <div style="
        width:100%; height:1px; margin:22px 0 20px;
        background: linear-gradient(90deg, transparent, rgba(200,98,26,0.4), rgba(212,168,67,0.3), transparent);
    "></div>

    {{-- Welcome --}}
    <div style="width:100%; text-align:left;">
        <p style="
            font-family:'Inter',sans-serif;
            font-size:1.1rem;
            font-weight:800;
            color:rgba(245,237,216,0.92);
            margin:0 0 4px;
        ">Selamat Datang 👋</p>
        <p style="
            font-size:0.82rem;
            color:rgba(245,237,216,0.38);
            margin:0;
            font-weight:400;
        ">Masuk ke panel admin bengkel Anda</p>
    </div>

</div>
</x-slot>


{{-- ── FORM (Filament handles this) ──────────────────────────── --}}
{{ $this->form }}

<x-filament-panels::form.actions
    :actions="$this->getCachedFormActions()"
    :full-width="$this->hasFullWidthFormActions()"
/>


{{-- ── FOOTER ──────────────────────────────────────────────────── --}}
<div style="
    margin-top:24px;
    padding-top:16px;
    border-top:1px solid rgba(245,237,216,0.07);
    display:flex;
    align-items:center;
    justify-content:space-between;
">
    {{-- Status --}}
    <div style="display:flex; align-items:center; gap:7px;">
        <span style="
            display:inline-block;
            width:7px; height:7px;
            border-radius:50%;
            background:#4ade80;
            box-shadow:0 0 8px rgba(74,222,128,0.7);
            animation:pulseDot 2.2s ease-in-out infinite;
        "></span>
        <span style="
            font-size:0.68rem;
            font-weight:600;
            color:rgba(245,237,216,0.28);
            letter-spacing:0.05em;
        ">System Online</span>
    </div>

    {{-- Version --}}
    <span style="
        font-size:0.65rem;
        color:rgba(245,237,216,0.18);
        font-weight:500;
    ">v2.0 &bull; 2026</span>
</div>

<style>
@keyframes pulseDot {
    0%,100% { transform:scale(1);   opacity:1;   }
    50%      { transform:scale(1.6); opacity:0.5; }
}
</style>

</x-filament-panels::page.simple>
