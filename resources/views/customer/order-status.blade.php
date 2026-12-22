@extends('layouts.app')

@section('title', 'Status Pesanan')

@push('styles')
<style>
    .page { padding: 32px 0 24px; }
    .page-head { margin-bottom: 24px; }
    .kicker { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .title { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; color: var(--ink); margin-bottom: 8px; }
    .sub { color: var(--ink-muted); }
    .status-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 0.9fr); gap: 24px; align-items: start; }
    .panel { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 24px; box-shadow: var(--shadow-soft); }
    .panel-title { font-family: 'Playfair Display', Georgia, serif; font-size: 1.6rem; margin-bottom: 18px; color: var(--ink); }
    .status-badge { display: inline-flex; align-items: center; padding: 8px 14px; border-radius: 999px; font-size: 0.76rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; margin-bottom: 18px; }
    .status-pending { background: #fbf4e8; color: #9a7a3f; }
    .status-cooking { background: #f2f6fb; color: #5f7696; }
    .status-ready { background: #eef6f1; color: #567a65; }
    .status-completed { background: #edf3ee; color: #4f6f5b; }
    .status-cancelled { background: #fbf3f2; color: #9a4a42; }
    .meta-row { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #efeae5; font-size: 0.92rem; }
    .meta-row:last-child { border-bottom: none; }
    .meta-label { color: var(--ink-muted); }
    .meta-value { color: var(--ink); font-weight: 500; text-align: right; }
    .item { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid #efeae5; }
    .item:last-of-type { border-bottom: none; }
    .item-name { font-weight: 600; color: var(--ink); margin-bottom: 4px; }
    .item-meta { font-size: 0.84rem; color: var(--ink-muted); }
    .item-note { margin-top: 6px; font-size: 0.8rem; color: #8a6a5d; }
    .item-price { font-weight: 600; color: var(--ink); white-space: nowrap; }
    .total-row { display: flex; justify-content: space-between; gap: 12px; padding-top: 16px; margin-top: 8px; border-top: 1px solid #ece7e1; font-weight: 700; color: var(--ink); font-size: 1.05rem; }
    .btn-link { display: inline-block; margin-top: 18px; padding: 12px 20px; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink); text-decoration: none; font-size: 0.88rem; font-weight: 600; }
    @media (max-width: 900px) { .status-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="page">
    <div class="container">
        <div class="page-head">
            <p class="kicker">Pesanan Berhasil Dibuat</p>
            <h1 class="title">Status Pesanan</h1>
            <p class="sub">Simpan kode pesanan Anda untuk mengecek status.</p>
        </div>

        @php
            $statusLabels = [
                'pending' => 'Pending',
                'cooking' => 'Cooking',
                'ready' => 'Ready',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ];

            $waUrl = session('whatsapp_admin_url');
            if (!$waUrl) {
                $adminWhatsapp = preg_replace('/\D+/', '', (string) env('ADMIN_WHATSAPP', ''));
                if ($adminWhatsapp !== '') {
                    $lines = [];
                    $lines[] = "Halo Admin, ada pesanan baru.";
                    $lines[] = "Kode: {$order->order_code}";
                    $lines[] = "Nama: {$order->customer_name}";
                    $lines[] = "No. HP: {$order->phone}";
                    $lines[] = "Alamat/Meja: {$order->address_or_table}";
                    $lines[] = "Pembayaran: {$order->payment_method}";
                    $lines[] = "Item:";
                    foreach ($order->items as $item) {
                        $menuName = $item->menu->name ?? 'Menu';
                        $subtotal = $item->price_at_time * $item->quantity;
                        $note = $item->notes ? " ({$item->notes})" : '';
                        $lines[] = "- {$menuName} x{$item->quantity} (Rp " . number_format($subtotal, 0, ',', '.') . ")" . $note;
                    }
                    $lines[] = "Total: Rp " . number_format($order->total_price, 0, ',', '.');
                    $waUrl = 'https://wa.me/' . $adminWhatsapp . '?text=' . rawurlencode(implode("\n", $lines));
                }
            }
        @endphp

        <div class="status-grid">
            <div class="panel">
                <h2 class="panel-title">Detail Pesanan</h2>
                <span class="status-badge status-{{ $order->status }}">{{ $statusLabels[$order->status] ?? $order->status }}</span>

                <div class="meta-row">
                    <span class="meta-label">Kode Pesanan</span>
                    <span class="meta-value">{{ $order->order_code }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Nama</span>
                    <span class="meta-value">{{ $order->customer_name }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">No. HP</span>
                    <span class="meta-value">{{ $order->phone }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Alamat / Meja</span>
                    <span class="meta-value">{{ $order->address_or_table }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Pembayaran</span>
                    <span class="meta-value">{{ $order->payment_method }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Waktu Pesan</span>
                    <span class="meta-value">{{ $order->created_at?->format('d M Y, H:i') }}</span>
                </div>

                @if($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-link" style="background:#25D366;border-color:#25D366;color:#fff;margin-right:8px;">Kirim Notifikasi ke Admin (WhatsApp)</a>
                @else
                    <p style="margin-top:16px;font-size:0.82rem;color:#8a7672;">Nomor WhatsApp admin belum diatur (<code>ADMIN_WHATSAPP</code> di <code>.env</code>).</p>
                @endif
                <a href="{{ route('home') }}" class="btn-link">Pesan Lagi</a>
            </div>

            <div class="panel">
                <h2 class="panel-title">Item Pesanan</h2>
                @foreach($order->items as $item)
                    <div class="item">
                        <div>
                            <p class="item-name">{{ $item->menu->name ?? 'Menu' }}</p>
                            <p class="item-meta">{{ $item->quantity }} x Rp {{ number_format($item->price_at_time, 0, ',', '.') }}</p>
                            @if($item->notes)
                                <p class="item-note">Catatan: {{ $item->notes }}</p>
                            @endif
                        </div>
                        <p class="item-price">Rp {{ number_format($item->price_at_time * $item->quantity, 0, ',', '.') }}</p>
                    </div>
                @endforeach
                <div class="total-row">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection