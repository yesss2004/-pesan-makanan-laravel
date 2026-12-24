<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Dapur Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --color-admin-bg:#fafafb; --color-admin-surface:#ffffff; --color-admin-head:#f9fafb;
            --color-admin-line:#e5e7eb; --color-admin-text:#111827; --color-admin-muted:#6b7280;
            --color-admin-primary:#5b50e6; --color-admin-primary-soft:#efeefd;
            --color-admin-warn:#92400e; --color-admin-warn-soft:#fef3c7;
            --color-admin-success:#166534; --color-admin-success-soft:#dcfce7;
            --color-admin-danger:#b91c1c; --color-admin-danger-soft:#fee2e2;
            --color-admin-chart:#ee8a1d;
            --font-admin:'Plus Jakarta Sans', system-ui, sans-serif;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:var(--font-admin);background:var(--color-admin-bg);color:var(--color-admin-text);line-height:1.5}
        a{color:inherit;text-decoration:none} button{font:inherit;color:inherit;cursor:pointer}
        img{max-width:100%;display:block}
        .shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh;align-items:stretch}

        .as{width:240px;min-height:100vh;height:100%;display:flex;flex-direction:column;padding:24px 16px;background:var(--color-admin-surface);border-right:1px solid var(--color-admin-line);color:var(--color-admin-text);font-family:var(--font-admin)}
        .as .brand{display:flex;align-items:center;gap:10px;height:auto;margin-bottom:20px;padding:0 4px}
        .as .brand img{width:32px;height:32px;border-radius:50%;object-fit:cover}
        .as .brand b{font:800 17px/1.2 var(--font-admin);letter-spacing:-.02em;white-space:nowrap}
        .as svg{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .as .find{display:flex;align-items:center;gap:8px;height:40px;padding:0 12px;border:1px solid var(--color-admin-line);border-radius:10px;font-size:13px;color:var(--color-admin-muted)}
        .as .find input{flex:1;min-width:0;border:0;outline:0;background:transparent;font:400 13px var(--font-admin);color:var(--color-admin-muted)}
        .as .find input::placeholder{color:var(--color-admin-muted);opacity:1}
        .as .cap{margin:24px 0 8px;padding:0 12px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--color-admin-muted)}
        .as nav{display:flex;flex-direction:column;gap:4px}
        .as a{display:flex;align-items:center;gap:10px;height:40px;padding:0 12px;border-radius:8px;font-size:14px;font-weight:600;color:var(--color-admin-muted);cursor:pointer}
        .as a:hover{background:var(--color-admin-head);color:var(--color-admin-text)}
        .as a span{flex:1}
        .as u{display:none}
        .as[data-active=home] .h,.as[data-active=orders] .o,.as[data-active=menu] .m,.as[data-active=finance] .k{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
        .as i{font-style:normal;min-width:20px;height:20px;border-radius:999px;background:var(--color-admin-danger);color:var(--color-admin-surface);font-size:11px;display:flex;align-items:center;justify-content:center;padding:0 5px}
        .as form.out{margin-top:auto}
        .as a.out,.as button.out{width:100%;display:flex;align-items:center;gap:10px;height:40px;padding:0 12px;border:1px solid var(--color-admin-line);border-radius:10px;font-size:14px;font-weight:600;color:var(--color-admin-muted);background:var(--color-admin-surface);text-align:left}
        .as a.out:hover,.as button.out:hover{background:var(--color-admin-head)}

        .at{display:flex;align-items:center;gap:16px;width:100%;height:64px;padding:0 32px;background:var(--color-admin-surface);border-bottom:1px solid var(--color-admin-line);font:500 13px/1.4 var(--font-admin);color:var(--color-admin-muted)}
        .at .crumb{flex:1}
        .at .crumb b{color:var(--color-admin-text);font-weight:700}
        .at .bell{position:relative;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border:1px solid var(--color-admin-line);border-radius:10px;color:var(--color-admin-text);flex:none;background:var(--color-admin-surface)}
        .at .bell svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .at .bell i{position:absolute;top:8px;right:9px;width:7px;height:7px;border-radius:50%;background:var(--color-admin-danger)}
        .at .me{display:flex;align-items:center;gap:8px;color:var(--color-admin-text);font-weight:700;white-space:nowrap}
        .at .me em{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:50%;background:var(--color-admin-primary-soft);color:var(--color-admin-primary);font:800 11px/1 var(--font-admin);font-style:normal}

        .main{padding:24px 32px 32px;min-width:0}
        .flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600}
        .flash-success{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
        .flash-error{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}

        @media (max-width: 900px){
            .shell{grid-template-columns:1fr;min-height:auto}
            .as{width:auto;min-height:auto;height:auto;border-right:0;border-bottom:1px solid var(--color-admin-line);padding:16px}
            .as .brand{margin-bottom:12px}
            .as .find{margin-bottom:4px}
            .as .cap{display:none}
            .as nav{flex-direction:row;flex-wrap:wrap;gap:4px;margin-top:8px}
            .as form.out{margin-top:12px;width:auto}
            .as a.out,.as button.out{width:auto;min-width:110px}
            .at{padding:0 16px}
            .at .date{display:none}
            .main{padding:20px 16px}
        }
        @media (max-width: 520px){
            .as nav{overflow-x:auto;flex-wrap:nowrap;white-space:nowrap;padding-bottom:2px;-webkit-overflow-scrolling:touch}
            .as nav a{flex:none}
            .at .crumb{font-size:12px}
            .main{padding:16px 14px}
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    \Carbon\Carbon::setLocale('id');
    $pendingCount = \App\Models\Order::where('status','pending')->count();
    $active = request()->routeIs('admin.dashboard') ? 'home' : (request()->routeIs('admin.orders.*') ? 'orders' : (request()->routeIs('admin.menus.*') ? 'menu' : (request()->routeIs('admin.finance.*') ? 'finance' : 'home')));
    $page = match($active) { 'orders' => 'Pesanan', 'menu' => 'Menu', 'finance' => 'Keuangan', default => 'Ringkasan' };
    $initials = collect(explode(' ', trim((string) (auth()->user()->name ?? 'Admin'))))
        ->filter()->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') ?: 'AD';
@endphp
<div class="shell">
    <aside class="as" data-active="{{ $active }}">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Dapur Cerita">
            <b>Dapur Cerita</b>
        </a>
        <form class="find" action="{{ route('admin.orders.index') }}" method="GET">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pesanan..." aria-label="Cari pesanan">
        </form>
        <p class="cap">Menu utama</p>
        <nav aria-label="Navigasi admin">
            <a class="h" href="{{ route('admin.dashboard') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"></path></svg>
                <span>Ringkasan</span><u></u>
            </a>
            <a class="o" href="{{ route('admin.orders.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"></path></svg>
                <span>Pesanan</span>@if($pendingCount > 0)<i id="navbadge">{{ $pendingCount }}</i>@endif<u></u>
            </a>
            <a class="m" href="{{ route('admin.menus.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v8M4 3v5a3 3 0 0 0 6 0V3M7 11v10M17 3c-2 1-3 4-3 8h3v10"></path></svg>
                <span>Menu</span><u></u>
            </a>
            <a class="k" href="{{ route('admin.finance.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM3 7l12-3v3M16 13h2"></path></svg>
                <span>Keuangan</span>
            </a>
        </nav>
        <p class="cap">Toko</p>
        <nav>
            <a href="{{ route('home') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9 6 4h12l2 5M5 9v11h14V9M9 20v-6h6v6"></path></svg>
                <span>Lihat toko</span>
            </a>
        </nav>
        <form class="out" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="out">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"></path></svg>
                <span>Keluar</span>
            </button>
        </form>
    </aside>
    <div>
        <header class="at">
            <span class="crumb">Dashboard / <b>{{ $page }}</b></span>
            <span class="date">{{ now()->translatedFormat('l, d F Y') }}</span>
            <a class="bell" href="{{ route('admin.orders.index') }}" aria-label="Notifikasi pesanan">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 16V10a6 6 0 0 1 12 0v6l2 2H4zM10 21h4"></path></svg>
                @if($pendingCount > 0)<i></i>@endif
            </a>
            <span class="me"><em>{{ $initials }}</em>{{ auth()->user()->name ?? 'Admin' }}</span>
        </header>
        <main class="main">
            @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="flash flash-error">{{ session('error') }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
