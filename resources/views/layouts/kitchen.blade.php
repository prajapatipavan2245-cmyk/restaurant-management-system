<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kitchen Display') — RestaurantMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563EB'><path d='M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'/></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --ink:        #0F172A;
        --ink-2:      #334155;
        --ink-3:      #64748B;
        --ink-4:      #94A3B8;
        --line:       #E2E8F0;
        --line-2:     #F1F5F9;
        --surface:    #FFFFFF;
        --canvas:     #F8FAFC;
        --blue:       #2563EB;
        --blue-bg:    #EFF6FF;
        --blue-dim:   #DBEAFE;
        --green:      #059669;
        --green-bg:   #ECFDF5;
        --red:        #DC2626;
        --red-bg:     #FEF2F2;
        --amber:      #D97706;
        --amber-bg:   #FFFBEB;
        --purple:     #7C3AED;
        --purple-bg:  #F5F3FF;
        --font:       'Inter', system-ui, -apple-system, sans-serif;
        --mono:       'SF Mono', 'Fira Code', ui-monospace, monospace;
        --topbar-h:   52px;
    }

    html, body { height: 100%; background: var(--canvas); font-family: var(--font); color: var(--ink); font-size: 14px; line-height: 1.5; -webkit-font-smoothing: antialiased; }

    /* ─── TOPBAR ─── */
    .kd-topbar {
        height: var(--topbar-h);
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        position: sticky;
        top: 0;
        z-index: 40;
    }
    .kd-topbar-left { display:flex; align-items:center; gap:12px; }
    .kd-back {
        display: flex; align-items: center; gap: 6px;
        font-size: 12.5px; font-weight: 500; color: var(--ink-3);
        text-decoration: none;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid var(--line);
        transition: background .1s, border-color .1s;
    }
    .kd-back:hover { background: var(--canvas); border-color: var(--ink-4); color: var(--ink); }
    .kd-back svg { width: 13px; height: 13px; }

    .kd-divider { width: 1px; height: 20px; background: var(--line); }

    .kd-title-block { display:flex; align-items:center; gap:8px; }
    .kd-icon { width: 28px; height: 28px; background: var(--blue-bg); border-radius: 7px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .kd-icon svg { width: 15px; height: 15px; color: var(--blue); }
    .kd-title { font-size: 14px; font-weight: 600; color: var(--ink); letter-spacing: -0.01em; }
    .kd-subtitle { font-size: 11px; color: var(--ink-4); margin-top: 1px; }

    .kd-topbar-right { display:flex; align-items:center; gap:14px; }
    .kd-clock-block { text-align:right; }
    .kd-clock-label { font-size: 10px; color: var(--ink-4); text-transform: uppercase; letter-spacing: 0.04em; }
    .kd-clock-value { font-size: 13px; font-weight: 600; color: var(--green); font-family: var(--mono); display:flex; align-items:center; gap:5px; justify-content:flex-end; }
    .live-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--green); animation: livePulse 2s ease-in-out infinite; }
    @keyframes livePulse { 0%,100%{opacity:1} 50%{opacity:0.35} }

    /* ─── PAGE ─── */
    .kd-page { max-width: 1680px; margin: 0 auto; padding: 20px; }

    @stack('styles')
    </style>
</head>
<body>
    <header class="kd-topbar">
        <div class="kd-topbar-left">
            <a href="{{ route('dashboard') }}" class="kd-back">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Dashboard
            </a>
            <div class="kd-divider"></div>
            <div class="kd-title-block">
                <div class="kd-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <div class="kd-title">@yield('title', 'Kitchen Display')</div>
                    <div class="kd-subtitle">Real-time order management</div>
                </div>
            </div>
        </div>
        <div class="kd-topbar-right">
            <div class="kd-clock-block">
                <div class="kd-clock-label">Last updated</div>
                <div class="kd-clock-value"><span class="live-dot"></span><span id="lastUpdate">{{ now()->format('H:i:s') }}</span></div>
            </div>
        </div>
    </header>

    <div class="kd-page">
        @yield('content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const updateTime = document.getElementById('lastUpdate');
            if (updateTime) {
                setInterval(() => {
                    updateTime.textContent = new Date().toLocaleTimeString('en-IN', { hour12: false });
                }, 1000);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>