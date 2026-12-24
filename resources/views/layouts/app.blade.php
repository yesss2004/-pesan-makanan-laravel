<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('head')
    <title>@yield('title', 'Pesan Makanan') - Dapur Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Parkinsans:wght@400;600;700;800&family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-bg: #f7f7f7; --color-surface: #ffffff; --color-ink: #4A3728; --color-ink-soft: #6f6258;
            --color-line: #ece7e1; --color-field: #FCFAF8; --color-olive: #7A8B52; --color-olive-dark: #667844;
            --color-yellow: #F4A623; --color-yellow-soft: #FBE8B8;
            --font-body: 'Poppins', system-ui, sans-serif; --font-script: 'Pacifico', cursive;
            --font-serif: 'Playfair Display', Georgia, serif; --font-display: 'Parkinsans', sans-serif;
            --shadow: 0 10px 30px rgba(74, 55, 40, 0.08);
        }
        *, *::before, *::after { box-sizing: border-box; margin:0; padding:0; }
        html { scroll-behavior: smooth; -webkit-text-size-adjust:100%; }
        body { font-family: var(--font-body); background: var(--color-bg); color: var(--color-ink); line-height: 1.6; overflow-x: hidden; }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; background: none; border: none; padding: 0; cursor: pointer; }
        input, select, textarea { font: inherit; }
        ul { list-style: none; margin: 0; padding: 0; }
        .container { width: min(1200px, calc(100% - 48px)); margin: 0 auto; }

        .shop-top { display:flex; justify-content:space-between; gap:16px; padding:8px 24px; background:var(--color-ink); color:var(--color-surface); font-size:12px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; white-space:nowrap; overflow-x:auto; scrollbar-width:none; }
        .shop-top::-webkit-scrollbar{display:none}
        .shop-top .y { color: var(--color-yellow); }
        .shop-bar { display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:16px; padding:16px 40px; background:var(--color-bg); }
        .shop-brand { display:flex; align-items:center; gap:10px; justify-self:start; min-width:0; }
        .shop-brand img { width:52px; height:52px; border-radius:50%; object-fit:cover; background:#fff; flex:none; }
        .shop-brand b { font:800 28px/1.2 var(--font-display); letter-spacing:-.045em; color:var(--color-olive); white-space:nowrap; }
        .shop-nav { display:flex; gap:36px; font-size:14px; font-weight:600; justify-self:center; align-items:center; flex-wrap:wrap; }
        .shop-nav a { color:var(--color-ink); padding:4px 0; }
        .shop-nav a:hover, .shop-nav a.active { color:var(--color-olive); }
        .shop-cart { justify-self:end; display:inline-flex; align-items:center; gap:8px; padding:11px 20px; border-radius:999px; background:var(--color-yellow); font-size:14px; font-weight:700; color:var(--color-ink); white-space:nowrap; }
        .shop-cart i { font-style:normal; min-width:22px; height:22px; border-radius:999px; background:var(--color-ink); color:var(--color-surface); font-size:12px; display:flex; align-items:center; justify-content:center; padding:0 5px; }

        .flash-wrap { width:min(1200px, calc(100% - 48px)); margin:16px auto 0; display:grid; gap:10px; }
        .flash { padding:14px 18px; border-radius:14px; font-size:0.9rem; }
        .flash-success { background:#eef5ea; color:#5f7245; border:1px solid #dbe7d2; }
        .flash-error { background:#fbf1ef; color:#9a4a42; border:1px solid #f0ddda; }

        .fb { width:100%; background:var(--color-ink); color:var(--color-surface); font-family:var(--font-body); overflow:hidden; line-height:1.6; margin-top:40px; }
        .fb h2,.fb h4,.fb p{margin:0}
        .fb .cta{display:flex;justify-content:space-between;align-items:center;gap:24px;padding:34px 40px;background:var(--color-yellow);color:var(--color-ink)}
        .fb h2{font:800 42px/1.1 var(--font-display);letter-spacing:-.02em}
        .fb .go{padding:15px 28px;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-size:14px;font-weight:700;white-space:nowrap;display:inline-block}
        .fb .cols{display:grid;grid-template-columns:1.6fr 1fr 1fr 1.2fr;gap:32px;padding:44px 40px 24px;font-size:14px}
        .fb .lg{display:flex;align-items:center;gap:12px;margin-bottom:12px}
        .fb .lg img{width:56px;height:56px;border-radius:50%;object-fit:cover}
        .fb .lg span{font:400 26px/1.3 var(--font-script)}
        .fb .lg span b{font:800 28px/1.2 var(--font-display);letter-spacing:-.045em}
        .fb .br p{max-width:300px;opacity:.8}
        .fb h4{font:800 17px/1.3 var(--font-display);color:var(--color-yellow);margin-bottom:12px}
        .fb .cols p{line-height:2}
        .fb .big{text-align:center;white-space:nowrap;font:800 168px/1.15 var(--font-display);letter-spacing:-.045em;color:var(--color-olive);padding:0 0 34px}
        .fb .cp{display:flex;justify-content:space-between;gap:16px;padding:16px 40px 22px;border-top:1px solid rgba(255,255,255,.14);font-size:12px;opacity:.75;flex-wrap:wrap}

        @media (max-width: 1024px) {
            .shop-bar { grid-template-columns:1fr auto; grid-template-areas:"brand cart" "nav nav"; padding:16px 24px; gap:12px 16px; }
            .shop-brand { grid-area:brand; }
            .shop-nav { grid-area:nav; justify-self:start; gap:10px 20px; }
            .shop-cart { grid-area:cart; }
            .fb .cols { grid-template-columns:1fr 1fr; gap:24px; padding:36px 24px 20px; }
            .fb .big { font-size: 96px; }
            .fb .cta { padding:28px 24px; }
            .fb .cp { padding:16px 24px 22px; }
        }
        @media (max-width: 640px) {
            .container, .flash-wrap { width:min(1200px, calc(100% - 32px)); }
            .shop-top { font-size:10px; gap:10px; padding:8px 14px; }
            .shop-bar { grid-template-columns:1fr; grid-template-areas:"brand" "nav" "cart"; padding:14px 16px; gap:12px; }
            .shop-brand img { width:46px; height:46px; }
            .shop-brand b { font-size:24px; }
            .shop-nav { width:100%; overflow-x:auto; flex-wrap:nowrap; white-space:nowrap; gap:18px; padding-bottom:2px; scrollbar-width:none; }
            .shop-nav::-webkit-scrollbar{display:none}
            .shop-cart { justify-self:start; width:100%; justify-content:center; }
            .fb .cta { flex-direction:column; align-items:flex-start; padding:24px 16px; }
            .fb h2 { font-size:30px; }
            .fb .go { width:100%; text-align:center; }
            .fb .cols { grid-template-columns:1fr; padding:28px 16px 16px; gap:20px; }
            .fb .big { font-size:56px; white-space:normal; line-height:1; padding:0 16px 20px; }
            .fb .cp { flex-direction:column; padding:14px 16px 20px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $cartSession = session('cart', []);
        $cartCount = collect($cartSession)->sum('quantity');
        $adminWa = preg_replace('/\D+/', '', (string) env('ADMIN_WHATSAPP', ''));
        $contactPhone = $adminWa ? '0' . substr($adminWa, 2) : '0858-0874-9693';
        $waLink = $adminWa ? 'https://wa.me/' . $adminWa : '#';
    @endphp

    <header class="sh">
        <div class="shop-top">
            <span>Dibuat segar untukmu</span>
            <span class="y">✶</span>
            <span class="y">Bayar COD, QRIS, atau Transfer</span>
            <span class="y">✶</span>
            <span>Risol · Dimsum · Chikuwa</span>
            <span class="y">✶</span>
            <span class="y">Pesan: {{ $contactPhone }}</span>
        </div>
        <div class="shop-bar">
            <a href="{{ route('home') }}" class="shop-brand" aria-label="Beranda">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Dapur Cerita">
                <b>Dapur Cerita</b>
            </a>
            <nav class="shop-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('home') }}#menu-list">Menu</a>
                <a href="{{ route('checkout.create') }}" class="{{ request()->routeIs('checkout.*') || request()->routeIs('orders.*') || request()->routeIs('cart.*') ? 'active' : '' }}">Checkout</a>
                @if(auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                @endif
            </nav>
            <a href="{{ route('cart.index') }}" class="shop-cart" aria-label="Keranjang">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                Keranjang <i id="cartcount">{{ $cartCount }}</i>
            </a>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="flash-wrap">
            @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="flash flash-error">{{ session('error') }}</div>@endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="fb">
        <div class="cta">
            <h2>Lapar? Pesan sekarang.</h2>
            <a class="go" href="{{ route('home') }}#menu-list">Pesan via Website →</a>
        </div>
        <div class="cols">
            <div class="br">
                <div class="lg">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Dapur Cerita">
                    <span><b>Dapur Cerita</b></span>
                </div>
                <p>Jajanan kekinian: risol, dimsum, dan chikuwa yang dibuat segar.</p>
            </div>
            <div>
                <h4>Menu</h4>
                <p>Risol Mayo<br>Risol Ayam<br>Dimsum<br>Chikuwa</p>
            </div>
            <div>
                <h4>Jelajahi</h4>
                <p><a href="{{ route('home') }}">Home</a><br><a href="{{ route('cart.index') }}">Keranjang</a><br><a href="{{ route('checkout.create') }}">Checkout</a></p>
            </div>
            <div>
                <h4>Kontak</h4>
                <p>{{ $contactPhone }}<br>halo@dapurcerita.test<br>COD · QRIS · Transfer</p>
            </div>
        </div>
        <div class="big">Dapur Cerita</div>
        <div class="cp">
            <span>© {{ date('Y') }} Dapur Cerita. All rights reserved.</span>
            <span>Food &amp; Drink</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
