@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-page { padding: 32px 0 24px; }
    .admin-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
    .admin-kicker { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .admin-title { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; color: var(--ink); }
    .admin-sub { color: var(--ink-muted); margin-top: 8px; }
    .admin-nav { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
    .admin-nav a {
        padding: 10px 18px; border-radius: 999px; border: 1px solid var(--line); background: #fff;
        font-size: 0.86rem; color: var(--ink-muted); text-decoration: none;
    }
    .admin-nav a.is-active { background: var(--ink); color: #fff; border-color: var(--ink); }
    .stats-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .stat-card {
        background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 24px;
        box-shadow: var(--shadow-soft);
    }
    .stat-label { font-size: 0.82rem; color: var(--ink-muted); margin-bottom: 10px; }
    .stat-value { font-family: 'Playfair Display', Georgia, serif; font-size: 2.2rem; color: var(--ink); line-height: 1; }
    .stat-note { margin-top: 10px; font-size: 0.8rem; color: #8a8580; }
    .admin-actions { margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-outline {
        display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 999px;
        border: 1px solid var(--line); background: #fff; color: var(--ink); font-size: 0.88rem; text-decoration: none;
    }
    .btn-outline:hover { background: #f8f5f2; }
    @media (max-width: 800px) { .stats-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="admin-page">
    <div class="container">
        <div class="admin-head">
            <div>
                <p class="admin-kicker">Panel Admin</p>
                <h1 class="admin-title">Dashboard</h1>
                <p class="admin-sub">Ringkasan operasional hari ini.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-outline">Keluar</button>
            </form>
        </div>

        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}" class="is-active">Dashboard</a>
            <a href="{{ route('admin.menus.index') }}">Kelola Menu</a>
            <a href="{{ route('admin.orders.index') }}">Kelola Pesanan</a>
        </nav>

        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-label">Pesanan hari ini</p>
                <p class="stat-value">{{ $todayOrders }}</p>
                <p class="stat-note">Total order masuk tanggal {{ now()->format('d M Y') }}</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Pendapatan hari ini</p>
                <p class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                <p class="stat-note">Tidak termasuk pesanan dibatalkan</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total menu</p>
                <p class="stat-value">{{ $menuCount }}</p>
                <p class="stat-note">Menu terdaftar di sistem</p>
            </div>
        </div>

        <div class="admin-actions">
            <a class="btn-outline" href="{{ route('admin.menus.index') }}">Kelola Menu</a>
            <a class="btn-outline" href="{{ route('admin.orders.index') }}">Lihat Pesanan</a>
            <a class="btn-outline" href="{{ route('home') }}">Lihat Halaman Customer</a>
        </div>
    </div>
</div>
@endsection