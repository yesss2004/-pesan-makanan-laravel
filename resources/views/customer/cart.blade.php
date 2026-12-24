@extends('layouts.app')
@section('title', 'Keranjang')
@push('styles')
<style>
.c{width:min(1200px,calc(100% - 48px));margin:0 auto;padding:12px 0 72px}
.steps{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:600;color:var(--color-ink-soft);margin:20px 0 24px;flex-wrap:wrap}.steps span{display:flex;align-items:center;gap:8px}.steps i{font-style:normal;width:28px;height:28px;border-radius:50%;border:1.5px solid var(--color-ink-soft);display:flex;align-items:center;justify-content:center;font-size:13px;flex:none}.steps .on{color:var(--color-ink)}.steps .on i{background:var(--color-ink);border-color:var(--color-ink);color:var(--color-surface)}.steps hr{width:56px;border:0;border-top:1.5px solid var(--color-line);flex:none}
h1.page-title{font:800 60px/1.1 var(--font-display);letter-spacing:-.04em;color:var(--color-olive);margin-bottom:24px}
.grid{display:grid;grid-template-columns:minmax(0,1fr) 400px;gap:28px;align-items:start}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px}
.item{display:grid;grid-template-columns:104px minmax(0,1fr) 160px 120px 52px;column-gap:20px;row-gap:8px;align-items:center;padding:22px 0;border-bottom:1px solid var(--color-line)}.item:first-child{padding-top:0}.item:last-child{border-bottom:0;padding-bottom:0}
.item img,.item .ph{width:104px;height:104px;border-radius:16px;object-fit:cover;grid-row:span 2;align-self:start;background:#efe9e3}
.item .ph{display:flex;align-items:center;justify-content:center;color:#a79d94;font-size:12px;text-align:center}
.item h3{font:800 20px/1.3 var(--font-display);overflow-wrap:anywhere}.unit{font-size:14px;color:var(--color-ink-soft)}
.qty{display:flex;align-items:center;justify-content:space-between;border:1.5px solid var(--color-ink);border-radius:999px;padding:2px;width:140px;max-width:100%}.qty button{width:44px;height:44px;border:0;border-radius:50%;background:none;font-size:22px;cursor:pointer;flex:none}.qty button:hover{background:var(--color-yellow-soft)}.qty b{font-size:16px;min-width:20px;text-align:center}
.line{text-align:right;font-weight:700;font-size:16px;white-space:nowrap}
.del{width:44px;height:44px;border-radius:50%;border:1px solid var(--color-line);background:none;display:flex;align-items:center;justify-content:center;cursor:pointer}.del:hover{background:var(--color-yellow-soft)}
.more{display:inline-block;margin-top:20px;font-weight:600;color:var(--color-olive-dark)}
.row{display:flex;justify-content:space-between;font-size:15px;padding:6px 0;gap:12px}.total{border-top:1px solid var(--color-line);margin-top:10px;padding-top:16px;align-items:center}.total b{font:800 32px/1.2 var(--font-display)}
.paybtn{display:flex;align-items:center;justify-content:center;width:100%;margin-top:20px;padding:18px;border:0;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-weight:700;font-size:16px;text-decoration:none;text-align:center}.paybtn:hover{opacity:.92}
.hint{text-align:center;margin-top:12px;font-size:13px;color:var(--color-ink-soft)}
.empty{padding:24px 0;text-align:center;color:var(--color-ink-soft)}
.note{font-size:13px;color:var(--color-ink-soft);margin-top:4px;overflow-wrap:anywhere}
@media (max-width: 1000px){
  .grid{grid-template-columns:1fr}
  .item{grid-template-columns:96px minmax(0,1fr) auto;grid-template-areas:"img info del" "img qty line";column-gap:16px;align-items:start}
  .item img,.item .ph{grid-area:img;grid-row:auto;width:96px;height:96px}
  .item > div:nth-child(2){grid-area:info}
  .item > div:nth-child(3){grid-area:qty}
  .item .line{grid-area:line;align-self:center}
  .item .del-wrap{grid-area:del;justify-self:end}
}
@media (max-width: 640px){
  .c{width:min(1200px,calc(100% - 32px));padding:8px 0 48px}
  .steps{gap:8px;font-size:13px;margin:14px 0 18px}.steps hr{width:24px}
  h1.page-title{font-size:40px;margin-bottom:18px}
  .card{padding:20px;border-radius:20px}
  .item{grid-template-columns:84px minmax(0,1fr) 44px;grid-template-areas:"img info del" "qty qty line";gap:12px;padding:18px 0}
  .item img,.item .ph{width:84px;height:84px}
  .item h3{font-size:18px}
  .qty{width:100%;max-width:160px}
  .line{text-align:right;font-size:15px}
  .total b{font-size:28px}
}
@media (max-width: 420px){
  .item{grid-template-columns:76px minmax(0,1fr) 44px;grid-template-areas:"img info del" "qty qty qty" "line line line"}
  .item img,.item .ph{width:76px;height:76px}
  .line{text-align:left}
  .qty{max-width:180px}
}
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
                                <div class="ph">Foto belum tersedia</div>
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
