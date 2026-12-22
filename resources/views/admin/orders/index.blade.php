@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@push('styles')
<style>
    .admin-page { padding: 32px 0 24px; }
    .admin-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
    .admin-kicker { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .admin-title { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; color: var(--ink); }
    .admin-sub { color: var(--ink-muted); margin-top: 8px; }
    .admin-nav { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
    .admin-nav a { padding: 10px 18px; border-radius: 999px; border: 1px solid var(--line); background: #fff; font-size: 0.86rem; color: var(--ink-muted); text-decoration: none; }
    .admin-nav a.is-active { background: var(--ink); color: #fff; border-color: var(--ink); }
    .btn-secondary { padding: 10px 16px; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink); font-weight: 600; cursor: pointer; font-size: 0.84rem; }
    .orders-list { display: grid; gap: 18px; }
    .order-card { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 22px; box-shadow: var(--shadow-soft); }
    .order-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 18px; flex-wrap: wrap; }
    .order-code { font-family: 'Playfair Display', Georgia, serif; font-size: 1.5rem; color: var(--ink); margin-bottom: 6px; }
    .order-meta { color: var(--ink-muted); font-size: 0.86rem; line-height: 1.7; }
    .status-badge { display: inline-flex; align-items: center; padding: 8px 12px; border-radius: 999px; font-size: 0.74rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; }
    .status-pending { background: #fbf4e8; color: #9a7a3f; }
    .status-cooking { background: #f2f6fb; color: #5f7696; }
    .status-ready { background: #eef6f1; color: #567a65; }
    .status-completed { background: #edf3ee; color: #4f6f5b; }
    .status-cancelled { background: #fbf3f2; color: #9a4a42; }
    .order-grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.8fr); gap: 20px; }
    .section-label { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 10px; }
    .items-table { width: 100%; border-collapse: collapse; }
    .items-table th, .items-table td { padding: 10px 8px; border-bottom: 1px solid #efeae5; text-align: left; vertical-align: top; font-size: 0.88rem; }
    .items-table th { font-size: 0.72rem; color: var(--ink-muted); text-transform: uppercase; letter-spacing: 0.06em; }
    .item-name { font-weight: 600; color: var(--ink); }
    .item-note { margin-top: 4px; font-size: 0.8rem; color: #8a5a52; background: #fbf6f5; display: inline-block; padding: 4px 8px; border-radius: 8px; }
    .summary-box { background: #fcfaf8; border: 1px solid #efeae5; border-radius: 18px; padding: 18px; }
    .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; font-size: 0.9rem; color: #5f5b57; }
    .summary-row strong { color: var(--ink); }
    .summary-total { border-top: 1px solid #ece7e1; margin-top: 8px; padding-top: 12px; font-weight: 700; color: var(--ink); }
    .status-form { margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; }
    .status-form label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--ink); margin-bottom: 8px; }
    .status-form select { padding: 11px 14px; border-radius: 12px; border: 1px solid var(--line); background: #fff; min-width: 180px; font: inherit; }
    .btn-primary { padding: 11px 18px; border-radius: 999px; border: none; background: var(--ink); color: #fff; font-weight: 600; cursor: pointer; font-size: 0.86rem; }
    .btn-primary:hover { opacity: 0.92; }
    .empty-state { padding: 40px 20px; text-align: center; color: var(--ink-muted); background: #fff; border: 1px solid var(--line); border-radius: 24px; }
    @media (max-width: 900px) { .order-grid { grid-template-columns: 1fr; } }
    @media (max-width: 640px) { .order-card { padding: 18px; } .status-form { flex-direction: column; align-items: stretch; } .status-form select, .btn-primary { width: 100%; } }
</style>
@endpush

@section('content')
<div class="admin-page">
    <div class="container">
        <div class="admin-head">
            <div>
                <p class="admin-kicker">Panel Admin</p>
                <h1 class="admin-title">Kelola Pesanan</h1>
                <p class="admin-sub">Pantau item pesanan, catatan pelanggan, dan perbarui status.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-secondary">Keluar</button>
            </form>
        </div>

        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.menus.index') }}">Kelola Menu</a>
            <a href="{{ route('admin.orders.index') }}" class="is-active">Kelola Pesanan</a>
        </nav>

        @if($errors->any())
            <div style="background:#fbf3f2;border:1px solid #f0ddda;color:#8a4b42;border-radius:16px;padding:14px 16px;margin-bottom:18px;">
                <strong>Gagal memperbarui status:</strong>
                <ul style="margin:8px 0 0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="orders-list">
            @forelse($orders as $order)
                @php
                    $statusClass = 'status-' . $order->status;
                    $statusLabels = [
                        'pending' => 'Pending',
                        'cooking' => 'Cooking',
                        'ready' => 'Ready',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ];
                @endphp
                <article class="order-card">
                    <div class="order-top">
                        <div>
                            <h2 class="order-code">{{ $order->order_code }}</h2>
                            <p class="order-meta">
                                <strong>{{ $order->customer_name }}</strong> · {{ $order->phone }}<br>
                                {{ $order->address_or_table }} · Pembayaran: {{ $order->payment_method }}<br>
                                {{ $order->created_at?->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <span class="status-badge {{ $statusClass }}">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                    </div>

                    <div class="order-grid">
                        <div>
                            <p class="section-label">Item Pesanan</p>
                            <div style="overflow-x:auto;">
                                <table class="items-table">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <th>Qty</th>
                                            <th>Harga</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr>
                                                <td>
                                                    <div class="item-name">{{ $item->menu->name ?? 'Menu dihapus' }}</div>
                                                    @if($item->notes)
                                                        <div class="item-note">Catatan: {{ $item->notes }}</div>
                                                    @endif
                                                </td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>Rp {{ number_format($item->price_at_time, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($item->price_at_time * $item->quantity, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div>
                            <p class="section-label">Ringkasan & Status</p>
                            <div class="summary-box">
                                <div class="summary-row">
                                    <span>Kode</span>
                                    <strong>{{ $order->order_code }}</strong>
                                </div>
                                <div class="summary-row">
                                    <span>Metode bayar</span>
                                    <strong>{{ $order->payment_method }}</strong>
                                </div>
                                <div class="summary-row summary-total">
                                    <span>Total</span>
                                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>

                                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <div style="flex:1; min-width: 180px;">
                                        <label for="status-{{ $order->id }}">Update status</label>
                                        <select name="status" id="status-{{ $order->id }}">
                                            @foreach(['pending', 'cooking', 'ready', 'completed', 'cancelled'] as $status)
                                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-primary">Simpan Status</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <p>Belum ada pesanan masuk.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection