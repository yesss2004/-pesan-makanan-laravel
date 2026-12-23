<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Dapur Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --color-bg:#f3f4f6; --color-surface:#ffffff; --color-ink:#111827; --color-ink-soft:#6b7280; --color-line:#e5e7eb; --color-field:#f9fafb;
            --color-olive:#7A8B52; --color-yellow:#F4A623; --color-yellow-soft:#FBE8B8;
            --admin-primary:#2563eb; --admin-primary-soft:#eff6ff; --admin-warn:#92400e; --admin-warn-soft:#fef3c7; --admin-success:#166534; --admin-success-soft:#dcfce7; --admin-danger:#b91c1c; --admin-danger-soft:#fee2e2; --admin-move:#6d28d9; --admin-move-soft:#ede9fe;
            --font-body:'Poppins',system-ui,sans-serif; --font-display:'Parkinsans',sans-serif;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:var(--font-body);background:var(--color-bg);color:var(--color-ink);line-height:1.5}
        a{color:inherit;text-decoration:none} button{font:inherit;color:inherit;cursor:pointer}
        .shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh;align-items:stretch}
        .as{width:240px;min-height:100vh;display:flex;flex-direction:column;padding:24px 16px;background:var(--color-surface);border-right:1px solid var(--color-line);color:var(--color-ink)}
        .as .brand{display:flex;align-items:center;gap:10px;margin-bottom:32px}.as .brand img{width:40px;height:40px;border-radius:50%;object-fit:cover}.as .brand b{font:800 20px/1.2 var(--font-display);letter-spacing:-.04em;white-space:nowrap}
        .as nav{display:flex;flex-direction:column;gap:8px}
        .as .nav-link{display:flex;align-items:center;justify-content:space-between;height:48px;padding:0 16px;border-radius:10px;font-size:14px;font-weight:600;color:var(--color-ink-soft);gap:10px}
        .as .nav-link:hover{background:#f9fafb}
        .as .nav-link.active{background:var(--admin-primary-soft);color:var(--admin-primary)}
        .as .badge{font-style:normal;min-width:22px;height:22px;border-radius:999px;background:var(--admin-primary);color:#fff;font-size:12px;display:inline-flex;align-items:center;justify-content:center;padding:0 6px}
        .as .out{margin-top:auto;border:1px solid var(--color-line);display:flex;align-items:center;height:48px;padding:0 16px;border-radius:10px;font-size:14px;font-weight:600;color:var(--color-ink-soft);background:#fff;width:100%}
        .main{padding:32px;min-width:0}
        .flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px}
        .flash-success{background:#ecfdf3;color:#166534;border:1px solid #bbf7d0}
        .flash-error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
        @media (max-width: 900px){
          .shell{grid-template-columns:1fr;min-height:auto}
          .as{width:auto;min-height:auto;border-right:0;border-bottom:1px solid var(--color-line);padding:16px}
          .as .brand{margin-bottom:16px}
          .as nav{flex-direction:row;flex-wrap:wrap;gap:8px}
          .as .nav-link{height:42px;padding:0 14px}
          .as .out{margin-top:12px;width:auto;min-width:120px}
          .main{padding:20px 16px}
        }
        @media (max-width: 520px){
          .as nav{overflow-x:auto;flex-wrap:nowrap;white-space:nowrap;padding-bottom:2px;-webkit-overflow-scrolling:touch}
          .as .nav-link{flex:none}
          .main{padding:16px 14px}
        }
    </style>
    @stack('styles')
</head>
<body>
    @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
    <div class="shell">
        <aside class="as">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Dapur Cerita">
                <b>Dapur Cerita</b>
            </a>
            <nav>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Ringkasan</a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Pesanan <span class="badge">{{ $pendingCount }}</span></a>
                <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">Menu</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST" style="margin-top:auto">
                @csrf
                <button type="submit" class="out">Keluar</button>
            </form>
        </aside>
        <main class="main">
            @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="flash flash-error">{{ session('error') }}</div>@endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
