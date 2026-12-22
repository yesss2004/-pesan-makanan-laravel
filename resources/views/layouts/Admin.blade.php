<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Admin Pesan Makanan</title></head>
<body style="font-family:system-ui,sans-serif;max-width:1000px;margin:24px auto">
  <nav style="display:flex;gap:16px;margin-bottom:20px">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.menus.index') }}">Kelola Menu</a>
    <a href="{{ route('admin.orders.index') }}">Kelola Pesanan</a>
    <a href="{{ route('home') }}">Lihat Toko</a>
  </nav>
  @if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
  @yield('content')
</body>
</html>