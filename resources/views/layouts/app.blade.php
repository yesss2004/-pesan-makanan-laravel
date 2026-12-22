<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pesan Makanan') — Dapur Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f7f7;
            --white: #ffffff;
            --ink: #4A3728;
            --ink-soft: #6f6258;
            --olive: #7A8B52;
            --olive-dark: #667844;
            --yellow: #F4A623;
            --yellow-soft: #FBE8B8;
            --line: #ece7e1;
            --shadow: 0 10px 30px rgba(74, 55, 40, 0.08);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.6;
            overflow-x: hidden;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; background: none; border: none; padding: 0; cursor: pointer; }
        input, select, textarea { font: inherit; }
        p, h1, h2, h3, h4, h5, h6 { margin: 0; }
        ul { list-style: none; margin: 0; padding: 0; }

        .container { width: min(1200px, calc(100% - 48px)); margin: 0 auto; }

        /* Navbar */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(247, 247, 247, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(74, 55, 40, 0.06);
        }
        .nav-bar {
            width: min(1200px, calc(100% - 48px));
            margin: 0 auto;
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 0;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--yellow);
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 20px;
        }
        .brand-text { line-height: 1.1; }
        .brand-script {
            font-family: 'Pacifico', cursive;
            font-size: 1.7rem;
            color: var(--olive);
            display: block;
        }
        .brand-sub {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--ink-soft);
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }
        .nav-contact {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 0.86rem;
            color: var(--ink-soft);
        }
        .nav-contact span { display: inline-flex; align-items: center; gap: 8px; }
        .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--ink);
        }
        .cart-badge {
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            border-radius: 999px;
            background: var(--yellow);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-login {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border-radius: 999px;
            background: var(--olive);
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background 0.25s ease, transform 0.25s ease;
            white-space: nowrap;
        }
        .btn-login:hover { background: var(--olive-dark); transform: translateY(-1px); }

        /* Flash */
        .flash-wrap { width: min(1200px, calc(100% - 48px)); margin: 16px auto 0; display: grid; gap: 10px; }
        .flash { padding: 14px 18px; border-radius: 14px; font-size: 0.9rem; }
        .flash-success { background: #eef5ea; color: #5f7245; border: 1px solid #dbe7d2; }
        .flash-error { background: #fbf1ef; color: #9a4a42; border: 1px solid #f0ddda; }

        /* Footer */
        .site-footer {
            margin-top: 40px;
            background: #fff;
            border-top: 1px solid #ece7e1;
            padding: 28px 0;
        }
        .footer-inner {
            width: min(1200px, calc(100% - 48px));
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }
        .footer-links { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .footer-links a { font-size: 0.88rem; color: var(--ink-soft); }
        .footer-links a:hover { color: var(--olive); }
        .footer-copy { font-size: 0.84rem; color: #8a827b; }

        @media (max-width: 900px) {
            .nav-bar { flex-wrap: wrap; }
            .nav-right { width: 100%; justify-content: space-between; }
        }
        @media (max-width: 640px) {
            .container, .nav-bar, .flash-wrap, .footer-inner { width: min(1200px, calc(100% - 40px)); }
            .nav-contact { gap: 10px; font-size: 0.8rem; }
            .brand-script { font-size: 1.45rem; }
            .btn-login { padding: 10px 18px; }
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
    @endphp

    <header class="site-header">
        <div class="nav-bar">
            <a href="{{ route('home') }}" class="brand" aria-label="Beranda">
                <span class="brand-logo" aria-hidden="true">🍽</span>
                <span class="brand-text">
                    <span class="brand-script">Dapur Cerita</span>
                    <span class="brand-sub">Food &amp; Drink</span>
                </span>
            </a>

            <div class="nav-right">
                <div class="nav-contact">
                    <span>📞 {{ $contactPhone }}</span>
                    <span>✉ halo@dapurcerita.test</span>
                    <a href="{{ route('cart.index') }}" class="cart-link">
                        🛒 Keranjang <span class="cart-badge">{{ $cartCount }}</span>
                    </a>
                </div>

                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="btn-login">Dashboard Admin</a>
                    @else
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-login">Logout</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-login">Login Admin</a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="flash-wrap">
            @if(session('success'))
                <div class="flash flash-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash flash-error">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <a href="{{ route('checkout.create') }}">Checkout</a>
                <a href="{{ route('login') }}">Admin</a>
            </div>
            <p class="footer-copy">&copy; {{ date('Y') }} Dapur Cerita. All rights reserved.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
