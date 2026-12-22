@extends('layouts.app')

@section('title', 'Keranjang')

@push('styles')
<style>
    .page { padding: 32px 0 24px; }
    .page-head { margin-bottom: 24px; }
    .kicker { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .title { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; color: var(--ink); margin-bottom: 8px; }
    .sub { color: var(--ink-muted); }
    .cart-grid { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(0, 0.8fr); gap: 24px; align-items: start; }
    .panel { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 24px; box-shadow: var(--shadow-soft); }
    .cart-item { display: grid; grid-template-columns: 1fr auto; gap: 16px; padding: 18px 0; border-bottom: 1px solid #efeae5; }
    .cart-item:last-child { border-bottom: none; padding-bottom: 0; }
    .cart-item:first-of-type { padding-top: 0; }
    .item-name { font-weight: 600; color: var(--ink); margin-bottom: 4px; font-size: 1rem; }
    .item-price { color: var(--ink-muted); font-size: 0.9rem; }
    .item-note { margin-top: 8px; font-size: 0.82rem; color: #8a6a5d; background: #fbf7f5; display: inline-block; padding: 5px 10px; border-radius: 8px; }
    .item-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }
    .qty-form { display: inline-flex; align-items: center; gap: 8px; }
    .qty-form input[type="number"] { width: 72px; padding: 10px 10px; border-radius: 10px; border: 1px solid var(--line); background: #fcfaf8; text-align: center; }
    .btn-sm { padding: 10px 14px; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink); font-size: 0.82rem; font-weight: 600; cursor: pointer; }
    .btn-sm:hover { background: #f8f5f2; }
    .btn-danger { border-color: #ecd7d4; background: #fbf3f2; color: #9a4a42; }
    .summary-title { font-family: 'Playfair Display', Georgia, serif; font-size: 1.6rem; margin-bottom: 18px; color: var(--ink); }
    .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; color: #5f5b57; font-size: 0.94rem; }
    .summary-row.total { border-top: 1px solid #ece7e1; margin-top: 8px; padding-top: 16px; font-weight: 700; color: var(--ink); font-size: 1.05rem; }
    .btn-primary { display: inline-flex; justify-content: center; align-items: center; width: 100%; padding: 14px 20px; border-radius: 999px; border: none; background: var(--ink); color: #fff; font-weight: 600; text-decoration: none; cursor: pointer; margin-top: 18px; }
    .btn-primary:hover { opacity: 0.92; }
    .btn-link { display: inline-block; margin-top: 14px; color: var(--ink-muted); font-size: 0.88rem; text-decoration: underline; }
    .empty { text-align: center; padding: 40px 20px; color: var(--ink-muted); }
    .empty h3 { font-family: 'Playfair Display', Georgia, serif; font-size: 1.8rem; color: var(--ink); margin-bottom: 8px; }
    @media (max-width: 900px) { .cart-grid { grid-template-columns: 1fr; } }
    @media (max-width: 640px) { .cart-item { grid-template-columns: 1fr; } .item-actions { justify-content: flex-start; } }
</style>
@endpush

@section('content')
<div class="page">
    <div class="container">
        <div class="page-head">
            <p class="kicker">Pesanan Anda</p>
            <h1 class="title">Keranjang</h1>
            <p class="sub">Periksa item sebelum lanjut ke checkout.</p>
        </div>

        <div class="cart-grid">
            <div class="panel">
                @if(empty($cart))
                    <div class="empty">
                        <h3>Keranjang masih kosong</h3>
                        <p>Yuk pilih menu favoritmu dulu.</p>
                        <a href="{{ route('home') }}" class="btn-link">Kembali ke menu</a>
                    </div>
                @else
                    @foreach($cart as $item)
                        <div class="cart-item">
                            <div>
                                <p class="item-name">{{ $item['name'] }}</p>
                                <p class="item-price">Rp {{ number_format($item['price'], 0, ',', '.') }} / porsi</p>
                                @if(!empty($item['notes']))
                                    <p class="item-note">Catatan: {{ $item['notes'] }}</p>
                                @endif
                            </div>
                            <div class="item-actions">
                                <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST" class="qty-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" aria-label="Jumlah {{ $item['name'] }}">
                                    <button type="submit" class="btn-sm">Update</button>
                                </form>
                                <form action="{{ route('cart.remove', $item['menu_id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="panel">
                <h2 class="summary-title">Ringkasan</h2>
                <div class="summary-row">
                    <span>Jumlah item</span>
                    <span>{{ collect($cart)->sum('quantity') }}</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                @if(!empty($cart))
                    <a href="{{ route('checkout.create') }}" class="btn-primary">Lanjut ke Checkout</a>
                @else
                    <a href="{{ route('home') }}" class="btn-primary">Pilih Menu</a>
                @endif
                <a href="{{ route('home') }}" class="btn-link">Tambah menu lain</a>
            </div>
        </div>
    </div>
</div>
@endsection