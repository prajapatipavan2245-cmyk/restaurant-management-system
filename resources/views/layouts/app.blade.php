<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Restaurant MS')) — RestaurantMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563EB'><path d='M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'/></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --ink: #0F172A;
            --ink-2: #334155;
            --ink-3: #64748B;
            --ink-4: #94A3B8;
            --line: #E2E8F0;
            --line-2: #F1F5F9;
            --surface: #FFFFFF;
            --canvas: #F8FAFC;
            --blue: #2563EB;
            --blue-bg: #EFF6FF;
            --blue-dim: #DBEAFE;
            --green: #059669;
            --green-bg: #ECFDF5;
            --red: #DC2626;
            --red-bg: #FEF2F2;
            --amber: #D97706;
            --amber-bg: #FFFBEB;
            --purple: #7C3AED;
            --purple-bg: #F5F3FF;
            --font: 'Inter', system-ui, -apple-system, sans-serif;
            --mono: 'SF Mono', 'Fira Code', ui-monospace, monospace;
            --nav-w: 220px;
            --topbar-h: 44px;
        }

        html,
        body {
            height: 100%;
            background: var(--canvas);
            font-family: var(--font);
            color: var(--ink);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── LAYOUT SHELL ─── */
        .shell {
            display: flex;
            min-height: 100vh;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--nav-w);
            background: var(--surface);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            flex-shrink: 0;
        }

        .sidebar-logo {
            height: var(--topbar-h);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 16px;
            border-bottom: 1px solid var(--line);
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-icon {
            width: 26px;
            height: 26px;
            background: var(--blue);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .logo-icon svg {
            width: 14px;
            height: 14px;
            color: #fff;
        }

        .logo-text {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        .logo-text span {
            color: var(--blue);
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 8px 0;
        }

        .sidebar-nav::-webkit-scrollbar {
            display: none;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ink-4);
            padding: 12px 16px 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 400;
            color: var(--ink-3);
            text-decoration: none;
            border-radius: 0;
            transition: background 0.1s, color 0.1s;
            position: relative;
            white-space: nowrap;
        }

        .nav-item svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: var(--canvas);
            color: var(--ink);
        }

        .nav-item.active {
            color: var(--blue);
            font-weight: 500;
            background: var(--blue-bg);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 4px;
            bottom: 4px;
            width: 2px;
            background: var(--blue);
            border-radius: 0 2px 2px 0;
        }

        .nav-count {
            margin-left: auto;
            font-size: 10px;
            font-weight: 600;
            padding: 1px 5px;
            border-radius: 99px;
            font-family: var(--mono);
        }

        .nc-red {
            background: var(--red-bg);
            color: var(--red);
        }

        .nc-amber {
            background: var(--amber-bg);
            color: var(--amber);
        }

        .nc-green {
            background: var(--green-bg);
            color: var(--green);
        }

        .nc-blue {
            background: var(--blue-bg);
            color: var(--blue);
        }

        .nc-gray {
            background: var(--line-2);
            color: var(--ink-3);
        }

        .sidebar-divider {
            height: 1px;
            background: var(--line);
            margin: 8px 0;
        }

        .sidebar-footer {
            border-top: 1px solid var(--line);
            padding: 10px 12px;
            flex-shrink: 0;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.1s;
            position: relative;
        }

        .user-card:hover {
            background: var(--canvas);
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            background: var(--blue-bg);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            color: var(--blue);
            flex-shrink: 0;
        }

        .user-name {
            font-size: 12px;
            font-weight: 500;
            color: var(--ink);
        }

        .user-role {
            font-size: 11px;
            color: var(--ink-4);
            margin-top: 1px;
        }

        .user-chevron {
            margin-left: auto;
            color: var(--ink-4);
        }

        .user-chevron svg {
            width: 12px;
            height: 12px;
        }

        /* User dropdown */
        .user-dropdown-menu {
            position: absolute;
            bottom: calc(100% + 6px);
            left: 0;
            right: 0;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            z-index: 100;
            overflow: hidden;
        }

        .user-dropdown-header {
            padding: 10px 12px;
            border-bottom: 1px solid var(--line-2);
        }

        .user-dropdown-header p:first-child {
            font-size: 12px;
            font-weight: 600;
            color: var(--ink);
        }

        .user-dropdown-header p:last-child {
            font-size: 11px;
            color: var(--ink-4);
            margin-top: 1px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            font-size: 12px;
            color: var(--ink-2);
            text-decoration: none;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            transition: background 0.1s;
        }

        .dropdown-item svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .dropdown-item:hover {
            background: var(--canvas);
        }

        .dropdown-item.danger {
            color: var(--red);
        }

        .dropdown-item.danger:hover {
            background: var(--red-bg);
        }

        .dropdown-divider {
            height: 1px;
            background: var(--line);
        }

        /* ─── MAIN CONTENT ─── */
        .main {
            margin-left: var(--nav-w);
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* ─── TOPBAR ─── */
        .topbar {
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
            flex-shrink: 0;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-breadcrumb {
            font-size: 12px;
            color: var(--ink-4);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .topbar-breadcrumb span {
            color: var(--ink-3);
            font-weight: 500;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-status {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: var(--ink-4);
            padding: 4px 10px;
            border: 1px solid var(--line);
            border-radius: 99px;
            background: var(--canvas);
        }

        .live-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            animation: livePulse 2s ease-in-out infinite;
        }

        @keyframes livePulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.4
            }
        }

        .topbar-btn {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: 1px solid var(--line);
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink-3);
            cursor: pointer;
            transition: background 0.1s, border-color 0.1s;
            text-decoration: none;
            position: relative;
        }

        .topbar-btn svg {
            width: 14px;
            height: 14px;
        }

        .topbar-btn:hover {
            background: var(--canvas);
            border-color: var(--ink-4);
            color: var(--ink);
        }

        .notif-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 14px;
            height: 14px;
            background: var(--red);
            border-radius: 50%;
            font-size: 9px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--surface);
        }

        /* Notification dropdown */
        .notif-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 300px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            z-index: 200;
            overflow: hidden;
        }

        .notif-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-bottom: 1px solid var(--line);
        }

        .notif-header span {
            font-size: 12px;
            font-weight: 600;
            color: var(--ink);
        }

        .notif-header button {
            font-size: 11px;
            color: var(--blue);
            background: none;
            border: none;
            cursor: pointer;
        }

        .notif-item {
            display: block;
            padding: 10px 14px;
            border-bottom: 1px solid var(--line-2);
            text-decoration: none;
            transition: background 0.1s;
        }

        .notif-item:hover {
            background: var(--canvas);
        }

        .notif-item.unread {
            background: var(--blue-bg);
        }

        .notif-item .n-title {
            font-size: 12px;
            font-weight: 500;
            color: var(--ink);
        }

        .notif-item .n-msg {
            font-size: 11px;
            color: var(--ink-3);
            margin-top: 2px;
        }

        .notif-item .n-time {
            font-size: 10px;
            color: var(--ink-4);
            margin-top: 3px;
            font-family: var(--mono);
        }

        .notif-empty {
            padding: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--ink-4);
        }

        .notif-footer {
            padding: 8px 14px;
            border-top: 1px solid var(--line);
            text-align: center;
        }

        .notif-footer a {
            font-size: 11px;
            color: var(--blue);
            text-decoration: none;
        }

        /* ─── PAGE CONTENT ─── */
        .page-body {
            padding: 20px;
            flex: 1;
        }

        /* ─── FLASH MESSAGES ─── */
        .flash {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 6px;
            border: 1px solid;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .flash svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .flash-success {
            background: var(--green-bg);
            border-color: #A7F3D0;
            color: #065F46;
        }

        .flash-error {
            background: var(--red-bg);
            border-color: #FECACA;
            color: #991B1B;
        }

        .flash-warning {
            background: var(--amber-bg);
            border-color: #FDE68A;
            color: #92400E;
        }

        .flash-info {
            background: var(--blue-bg);
            border-color: var(--blue-dim);
            color: #1E40AF;
        }

        .flash-errors {
            background: var(--red-bg);
            border-color: #FECACA;
            color: #991B1B;
        }

        .flash-errors ul {
            margin: 6px 0 0 18px;
            list-style: disc;
            font-size: 12px;
        }

        /* ─── FOOTER ─── */
        .page-footer {
            border-top: 1px solid var(--line);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: var(--ink-4);
            background: var(--surface);
            flex-shrink: 0;
        }

        /*  MOBILE SIDEBAR TOGGLE  */
        .mobile-toggle {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 42px;
            height: 42px;
            background: var(--blue);
            border-radius: 10px;
            align-items: center;
            justify-content: center;
            z-index: 200;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .mobile-toggle svg {
            width: 18px;
            height: 18px;
            color: #fff;
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .mobile-toggle {
                display: flex;
            }
        }

        /* TOAST */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
        }

        .toast {
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #fff;
            border-left: 3px solid rgba(255, 255, 255, 0.3);
            min-width: 240px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="shell">

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="sidebar">
            <a href="{{ route('dashboard') }}" class="sidebar-logo">
                <!-- <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div> -->
                <img src="{{ asset('images/foodexa-logo.png') }}" alt="Foodexa" style="height:130px;width:auto;">
            </a>

            <nav class="sidebar-nav">
                @auth
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'manager')

                <div class="nav-section-label">Overview</div>

                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Dashboard
                    @php $activeCount = \App\Models\Order::whereIn('status',['pending','confirmed','preparing'])->count(); @endphp
                    @if($activeCount > 0)<span class="nav-count nc-red">{{ $activeCount }}</span>@endif
                </a>

                <a href="{{ route('analytics.index') }}" class="nav-item {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Analytics
                </a>

                <div class="sidebar-divider"></div>
                <div class="nav-section-label">Operations</div>

                <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Orders
                    @php $pending = \App\Models\Order::where('status','pending')->count(); @endphp
                    @if($pending > 0)<span class="nav-count nc-amber">{{ $pending }}</span>@endif
                </a>

                <a href="{{ route('kitchen.display') }}" class="nav-item {{ request()->routeIs('kitchen.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Kitchen
                    @php $kitchen = \App\Models\Order::whereIn('status',['pending','confirmed','preparing'])->count(); @endphp
                    @if($kitchen > 0)<span class="nav-count nc-amber">{{ $kitchen }}</span>@endif
                </a>

                <a href="{{ route('reservations.index') }}" class="nav-item {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Reservations
                </a>

                

                <a href="{{ route('tables.index') }}" class="nav-item {{ request()->routeIs('tables.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    Tables
                    @php $avail = \App\Models\Table::where('status','available')->count(); @endphp
                    <span class="nav-count nc-green">{{ $avail }}</span>
                </a>



                <div class="sidebar-divider"></div>
                <div class="nav-section-label">Catalogue</div>

                <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                    </svg>
                    Menu
                </a>


                



                <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Categories
                </a>
              

                @if(isset($lowStockCount) && $lowStockCount > 0)
                <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Inventory
                    <span class="nav-count nc-red">{{ $lowStockCount }}</span>
                </a>
                @endif

                {{-- ═══════════════════════════════════════════════════════════════════ --}}
                {{--  NEW: Smart Inventory link added here --}}
                {{-- ═══════════════════════════════════════════════════════════════════ --}}
                <a href="{{ route('inventory.index') }}" class="nav-item {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    Smart Inventory
                </a>

                @if(auth()->user()->role === 'admin')
                <div class="sidebar-divider"></div>
                <div class="nav-section-label">Admin</div>
                <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Users
                    @php $uCount = \App\Models\User::count(); @endphp
                    <span class="nav-count nc-gray">{{ $uCount }}</span>
                </a>
                @endif

                @endif
                @endauth
            </nav>

            {{-- User card --}}
            @auth
            <div class="sidebar-footer" x-data="{ open: false }">
                <div class="user-card" @click="open = !open">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                    <div class="user-chevron"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                        </svg></div>

                    <div x-show="open" @click.away="open = false" class="user-dropdown-menu">
                        <div class="user-dropdown-header">
                            <p>{{ auth()->user()->name }}</p>
                            <p>{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            My profile
                        </a>
                        <button onclick="openCustomerMenu()" class="dropdown-item">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                            </svg>
                            Customer view
                        </button>
                        <button onclick="generateAllQRCodes()" class="dropdown-item">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            Generate QR codes
                        </button>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth
        </aside>

        {{-- ─── MAIN ─── --}}
        <div class="main">
            {{-- Topbar --}}
            <header class="topbar">
                <div class="topbar-left">
                    <div class="topbar-breadcrumb">
                        {{ config('app.name', 'RestaurantMS') }}
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        <span>@yield('title', 'Dashboard')</span>
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="topbar-status">
                        <span class="live-dot"></span>
                        Live · <span id="live-clock" style="font-family:var(--mono);font-size:10px;"></span>
                    </div>

                    @auth
                    {{-- Notifications --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="topbar-btn" title="Notifications">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @php try { $unread = \App\Models\Notification::where('is_read',false)->count(); } catch(\Exception $e){ $unread=0; } @endphp
                            @if($unread > 0)<span class="notif-badge">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
                        </button>
                        <div x-show="open" @click.away="open = false" class="notif-dropdown">
                            <div class="notif-header">
                                <span>Notifications</span>
                                <button onclick="markAllRead()">Mark all read</button>
                            </div>
                            @php try { $notifs = \App\Models\Notification::latest()->limit(5)->get(); } catch(\Exception $e){ $notifs=collect([]); } @endphp
                            @forelse($notifs as $n)
                            <a href="{{ $n->link ?? '#' }}" class="notif-item {{ !$n->is_read ? 'unread' : '' }}">
                                <div class="n-title">{{ $n->title }}</div>
                                <div class="n-msg">{{ $n->message }}</div>
                                <div class="n-time">{{ $n->sent_at->diffForHumans() }}</div>
                            </a>
                            @empty
                            <div class="notif-empty">No notifications</div>
                            @endforelse
                            @if($notifs->count() > 0)
                            <div class="notif-footer"><a href="#">View all</a></div>
                            @endif
                        </div>
                    </div>

                    {{-- Quick new order --}}
                    <a href="{{ route('orders.create') }}" class="topbar-btn" title="New order" style="background:var(--blue);border-color:var(--blue);color:#fff;">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </a>
                    @endauth
                </div>
            </header>

            {{-- Page content --}}
            <div class="page-body">
                {{-- Flash messages --}}
                @if(session('success'))
                <div class="flash flash-success" role="alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="flash flash-error" role="alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('error') }}
                </div>
                @endif
                @if(session('warning'))
                <div class="flash flash-warning" role="alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    {{ session('warning') }}
                </div>
                @endif
                @if(session('info'))
                <div class="flash flash-info" role="alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('info') }}
                </div>
                @endif
                @if($errors->any())
                <div class="flash flash-errors" role="alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <div style="font-weight:500;margin-bottom:4px;">Please fix the following errors</div>
                        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                </div>
                @endif

                @yield('content')
            </div>

            <footer class="page-footer">
                <span>© {{ date('Y') }} {{ config('app.name','RestaurantMS') }} · All rights reserved</span>
                <span>v{{ config('app.version','1.0.0') }}</span>
            </footer>
        </div>
    </div>

    {{-- Mobile toggle --}}
    <button class="mobile-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    @stack('scripts')
    @livewireScripts

    <script>
        function updateClock() {
            const el = document.getElementById('live-clock');
            if (!el) return;
            const n = new Date();
            el.textContent = n.toLocaleTimeString('en-IN', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
        }
        updateClock();
        setInterval(updateClock, 1000);

        function openCustomerMenu() {
            fetch('/tables/first').then(r => r.json()).then(d => {
                if (d.id) window.open('/customer/menu/' + d.id, '_blank');
                else alert('No tables found. Please add a table first.');
            }).catch(() => {
                window.location.href = '{{ route("tables.index") }}';
            });
        }

        function generateAllQRCodes() {
            if (!confirm('Generate QR codes for all tables?')) return;
            fetch('/tables/generate-qr-all', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(r => r.json()).then(d => {
                    if (d.success) {
                        alert('QR codes generated!');
                        if (d.first_table_id) window.open('/qr/' + d.first_table_id, '_blank');
                    } else alert('Failed to generate QR codes.');
                }).catch(() => alert('An error occurred.'));
        }

        function markAllRead() {
            fetch('/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(r => r.json()).then(d => {
                    if (d.success) location.reload();
                });
        }

        function viewActiveOrders() {
            window.location.href = '{{ route("orders.index") }}?status=pending,confirmed,preparing,ready';
        }

        @if(session('toast'))
            (function() {
                const t = document.createElement('div');
                t.className = 'toast';
                const type = '{{ session("toast_type","success") }}';
                t.style.background = type === 'success' ? '#059669' : type === 'error' ? '#DC2626' : '#2563EB';
                t.textContent = '{{ session("toast") }}';
                const c = document.createElement('div');
                c.className = 'toast-container';
                c.appendChild(t);
                document.body.appendChild(c);
                setTimeout(() => {
                    c.style.opacity = '0';
                    c.style.transition = 'opacity 0.3s';
                    setTimeout(() => c.remove(), 300);
                }, 3000);
            })();
        @endif
    </script>

    @stack('loading')
</body>

</html>