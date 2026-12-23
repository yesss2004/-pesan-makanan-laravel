@extends('layouts.app')
@section('title', 'Keranjang')
@push('styles')
<style>
.c{width:min(1200px,calc(100% - 48px));margin:0 auto;padding:12px 0 72px}
.steps{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:600;color:var(--color-ink-soft);margin:20px 0 24px;flex-wrap:wrap}.steps span{display:flex;align-items:center;gap:8px}.steps i{font-style:normal;width:28px;height:28px;border-radius:50%;border:1.5px solid var(--color-ink-soft);display:flex;align-items:center;justify-content:center;font-size:13px}.steps .on{color:var(--color-ink)}.steps .on i{background:var(--color-ink);border-color:var(--color-ink);color:var(--color-surface)}.steps hr{width:56px;border:0;border-top:1.5px solid var(--color-line)}
h1.page-title{font:800 60px/1.1 var(--font-display);letter-spacing:-.04em;color:var(--color-olive);margin-bottom:24px}
.grid{display:grid;grid-template-columns:1fr 400px;gap:28px;align-items:start}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px}
.item{display:grid;grid-template-columns:104px 1fr 160px 120px 52px;column-gap:20px;row-gap:8px;align-items:center;padding:22px 0;border-bottom:1px solid var(--color-line)}.item:first-child{padding-top:0}.item:last-child{border-bottom:0;padding-bottom:0}
.item img,.item .ph{width:104px;height:104px;border-radius:16px;object-fit:cover;grid-row:span 2;align-self:start;background:#efe9e3}
.item .ph{display:flex;align-items:center;justify-content:center;color:#a79d94;font-size:12px;text-align:center}
.item h3{font:800 20px/1.3 var(--font-display)}.unit{font-size:14px;color:var(--color-ink-soft)}
.qty{display:flex;align-items:center;justify-content:space-between;border:1.5px solid var(--color-ink);border-radius:999px;padding:2px;width:140px}.qty button{width:44px;height:44px;border:0;border-radius:50%;background:none;font-size:22px;cursor:pointer}.qty button:hover{background:var(--color-yellow-soft)}.qty b{font-size:16px;min-width:20px;text-align:center}
.line{text-align:right;font-weight:700;font-size:16px}
.del{width:44px;height:44px;border-radius:50%;border:1px solid var(--color-line);background:none;display:flex;align-items:center;justify-content:center;cursor:pointer}.del:hover{background:var(--color-yellow-soft)}
.more{display:inline-block;margin-top:20px;font-weight:600;color:var(--color-olive-dark)}
.row{display:flex;justify-content:space-between;font-size:15px;padding:6px 0;gap:12px}.total{border-top:1px solid var(--color-line);margin-top:10px;padding-top:16px;align-items:center}.total b{font:800 32px/1.2 var(--font-display)}
.paybtn{display:flex;align-items:center;justify-content:center;width:100%;margin-top:20px;padding:18px;border:0;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-weight:700;font-size:16px;text-decoration:none}.paybtn:hover{opacity:.92}
.hint{text-align:center;margin-top:12px;font-size:13px;color:var(--color-ink-soft)}
.empty{padding:24px 0;text-align:center;color:var(--color-ink-soft)}
.note{font-size:13px;color:var(--color-ink-soft);margin-top:4px}
@media (max-width: 1000px){.grid{grid-template-columns:1fr}.item{grid-template-columns:90px 1fr;}.item .qty,.item .line,.item .del-wrap{grid-column:2}}
@media (max-width: 640px){.c{width:min(1200px,calc(100% - 40px))}h1.page-title{font-size:42px}.item{grid-template-columns:80px 1fr}.item img,.item .ph{width:80px;height:80px;grid-row:auto}.item .qty,.item .line,.item .del-wrap{grid-column:1/-1}.item .line{text-align:left}}
</style>
@endpush
@section('content')
@php
    $resolveImage = function ($image) {
        if (!$image) return null;
        if (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])) return $image;
        if (\Illuminate\Support\Str::startsWith($image, ['images/', 'storage/', '/'])) return asset(ltrim($image, '/'));
        return asset('images/menus/' . $image);
    };
@endphp
<main class="c">
    <div class="steps"><span class="on"><i>1</i>Keranjang</span><hr><span><i>2</i>Data &amp; Pembayaran</span><hr><span><i>3</i>Selesai</span></div>
    <h1 class="page-title">Keranjang Kamu</h1>
    <div class="grid">
        <div>
            <div class="card">
                @if(empty($cart))
                    <div class="empty">
                        <p style="font:800 24px/1.3 var(--font-display);margin-bottom:8px;color:var(--color-ink)">Keranjang masih kosong</p>
                        <p>Yuk pilih menu favoritmu dulu.</p>
                    </div>
                @else
                    @foreach($cart as $item)
                        @php $img = $resolveImage($item['image'] ?? null); @endphp
                        <div class="item">
                            @if($img)
                                <img src="{{ $img }}" alt="{{ $item['name'] }}">
                            @else
                                <div class="ph">No image</div>
                            @endif
                            <div>
                                <h3>{{ $item['name'] }}</h3>
                                <p class="unit">Rp {{ number_format($item['price'], 0, ',', '.') }} / porsi</p>
                                @if(!empty($item['notes']))<p class="note">Catatan: {{ $item['notes'] }}</p>@endif
                            </div>
                            <div>
                                <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST" class="qty" style="margin:0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(0, $item['quantity'] - 1) }}" aria-label="Kurangi">−</button>
                                    <b>{{ $item['quantity'] }}</b>
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" aria-label="Tambah">+</button>
                                </form>
                            </div>
                            <div class="line">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                            <div class="del-wrap">
                                <form action="{{ route('cart.remove', $item['menu_id']) }}" method="POST" style="margin:0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="del" type="submit" aria-label="Hapus {{ $item['name'] }}">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <a class="more" href="{{ route('home') }}#menu-list">+ Tambah menu lain</a>
        </div>
        <aside class="card">
            <h2 style="font:800 24px/1.3 var(--font-display);margin-bottom:16px">Ringkasan</h2>
            <div class="row"><span>Jumlah porsi</span><span>{{ collect($cart)->sum('quantity') }}</span></div>
            <div class="row"><span>Harga menu</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
            <div class="row total"><span>Total</span><b>Rp {{ number_format($total, 0, ',', '.') }}</b></div>
            @if(!empty($cart))
                <a class="paybtn" href="{{ route('checkout.create') }}">Lanjut ke Pembayaran →</a>
            @else
                <a class="paybtn" href="{{ route('home') }}">Pilih Menu</a>
            @endif
            <p class="hint">Metode bayar dipilih di langkah berikutnya</p>
        </aside>
    </div>
</main>
@endsection
