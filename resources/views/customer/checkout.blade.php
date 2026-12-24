@extends('layouts.app')
@section('title', 'Checkout')
@push('styles')
<style>
.c{width:min(1200px,calc(100% - 48px));margin:0 auto;padding:12px 0 72px}
.steps{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:600;color:var(--color-ink-soft);margin:20px 0 24px;flex-wrap:wrap}.steps span{display:flex;align-items:center;gap:8px}.steps i{font-style:normal;width:28px;height:28px;border-radius:50%;border:1.5px solid var(--color-ink-soft);display:flex;align-items:center;justify-content:center;font-size:13px;flex:none}.steps .on{color:var(--color-ink)}.steps .on i{background:var(--color-ink);border-color:var(--color-ink);color:var(--color-surface)}.steps .ok i{background:var(--color-olive);border-color:var(--color-olive);color:var(--color-surface)}.steps hr{width:56px;border:0;border-top:1.5px solid var(--color-line);flex:none}
h1.page-title{font:800 60px/1.1 var(--font-display);letter-spacing:-.04em;color:var(--color-olive);margin-bottom:24px}
.grid{display:grid;grid-template-columns:minmax(0,1fr) 400px;gap:28px;align-items:start}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px;margin-bottom:20px}
h2{font:800 22px/1.3 var(--font-display);margin-bottom:18px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:16px}
label.f{display:block;font-size:14px;font-weight:600}label.f input,label.f select,label.f textarea{display:block;width:100%;margin-top:8px;padding:14px 16px;border-radius:12px;border:1.5px solid var(--color-line);background:var(--color-field);font:400 15px var(--font-body);color:var(--color-ink);resize:none}
label.f input:focus,label.f select:focus,label.f textarea:focus{outline:3px solid var(--color-yellow);outline-offset:1px;border-color:#d8cfc6}
.help{display:block;margin-top:6px;font-weight:400;font-size:13px;color:var(--color-ink-soft)}
.field-error{margin-top:6px;color:#a4332a;font-size:13px;font-weight:600}
.choice{display:grid;grid-template-columns:repeat(var(--n),minmax(0,1fr));gap:12px;margin-bottom:18px}
.opt{display:flex;gap:12px;align-items:flex-start;padding:16px;border-radius:14px;border:1.5px solid var(--color-line);cursor:pointer;min-width:0}.opt input{flex:none;margin-top:4px;width:18px;height:18px;accent-color:var(--color-ink)}.opt b{display:block;font-size:15px}.opt small{font-size:13px;color:var(--color-ink-soft);display:block;line-height:1.4}.opt:has(input:checked){border-color:var(--color-ink);background:var(--color-yellow-soft)}
.s{display:grid;grid-template-columns:56px minmax(0,1fr) auto;gap:14px;align-items:center;padding:12px 0;border-bottom:1px solid var(--color-line);font-size:14px}.s img,.s .ph{width:56px;height:56px;border-radius:12px;object-fit:cover;background:#efe9e3}.s .ph{display:flex;align-items:center;justify-content:center;font-size:10px;color:#a79d94}.s small{display:block;color:var(--color-ink-soft)}.s b{overflow-wrap:anywhere}
.total{display:flex;justify-content:space-between;align-items:center;padding-top:16px;gap:12px}.total b{font:800 32px/1.2 var(--font-display);text-align:right}
.paybtn{width:100%;margin-top:20px;padding:18px;border:0;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-weight:700;font-size:16px;cursor:pointer}.paybtn:hover{opacity:.92}
.hint{text-align:center;margin-top:12px;font-size:13px;color:var(--color-ink-soft)}
.errors-box{background:#fbf3f2;border:1px solid #f0ddda;color:#8a4b42;border-radius:16px;padding:14px 16px;margin-bottom:18px}.errors-box ul{margin:8px 0 0;padding-left:18px}
@media (max-width: 1000px){.grid{grid-template-columns:1fr}.card[style*="margin-bottom:0"]{order:2}}
@media (max-width: 700px){
  .c{width:min(1200px,calc(100% - 32px));padding:8px 0 48px}
  .steps{gap:8px;font-size:13px;margin:14px 0 18px}.steps hr{width:24px}
  h1.page-title{font-size:40px;margin-bottom:18px}
  .card{padding:20px;border-radius:20px}
  .two{grid-template-columns:1fr}
  .choice{grid-template-columns:1fr !important}
  .total b{font-size:28px}
}
@media (max-width: 420px){
  .s{grid-template-columns:48px minmax(0,1fr);grid-template-areas:"img name" "price price"}
  .s img,.s .ph{grid-area:img;width:48px;height:48px}
  .s > div{grid-area:name}
  .s > b:last-child{grid-area:price;padding-left:62px}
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
    <div class="steps"><span class="ok"><i>✓</i>Keranjang</span><hr><span class="on"><i>2</i>Data &amp; Pembayaran</span><hr><span><i>3</i>Selesai</span></div>
    <h1 class="page-title">Checkout</h1>

    @if($errors->any())
        <div class="errors-box">
            <strong>Periksa kembali input Anda:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="grid" action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div>
            <div class="card">
                <h2>Data pemesan</h2>
                <div class="two">
                    <label class="f">Nama pemesan
                        <input name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" placeholder="Nama kamu" required maxlength="120">
                        <span class="help">Untuk memanggil pesananmu</span>
                        @error('customer_name')<p class="field-error">{{ $message }}</p>@enderror
                    </label>
                    <label class="f">No. HP
                        <input name="phone" value="{{ old('phone') }}" type="tel" inputmode="numeric" autocomplete="tel" placeholder="08xxxxxxxxxx" required minlength="9" maxlength="30">
                        <span class="help">Dipakai kalau kami perlu menghubungimu</span>
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </label>
                </div>
            </div>

            <div class="card">
                <h2>Terima pesanan</h2>
                <div class="choice" style="--n:2">
                    <label class="opt"><input type="radio" name="terima" value="meja" checked><span><b>Makan di tempat</b><small>Diantar ke mejamu</small></span></label>
                    <label class="opt"><input type="radio" name="terima" value="antar"><span><b>Diantar ke alamat</b><small>Tulis alamat lengkap</small></span></label>
                </div>
                <label class="f"><span id="alabel">Nomor meja / Alamat</span>
                    <input name="address_or_table" id="alamat" value="{{ old('address_or_table') }}" placeholder="Contoh: Meja 5" required maxlength="255">
                    <span class="help" id="ahelp">Tulis nomor meja, atau alamat jika ingin diantar</span>
                    @error('address_or_table')<p class="field-error">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="card">
                <h2>Metode pembayaran</h2>
                <div class="choice" style="--n:3;margin:0">
                    @foreach(['COD' => ['Bayar saat pesanan diterima', 'cod'], 'QRIS' => ['Scan dari e-wallet atau m-banking', 'qris'], 'Transfer' => ['Transfer ke rekening bank', 'tf']] as $method => [$desc, $val])
                        <label class="opt">
                            <input type="radio" name="payment_method" value="{{ $method }}" {{ old('payment_method', 'COD') === $method ? 'checked' : '' }} required>
                            <span><b>{{ $method }}</b><small>{{ $desc }}</small></span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<p class="field-error" style="margin-top:10px">{{ $message }}</p>@enderror
            </div>
        </div>

        <aside class="card" style="margin-bottom:0">
            <div style="display:flex;justify-content:space-between;align-items:baseline;gap:12px"><h2 style="margin-bottom:6px">Pesananmu</h2><a href="{{ route('cart.index') }}" style="font-size:14px;font-weight:600;color:var(--color-olive-dark)">Ubah</a></div>
            @foreach($cart as $item)
                @php $img = $resolveImage($item['image'] ?? null); @endphp
                <div class="s">
                    @if($img)<img src="{{ $img }}" alt="">@else<div class="ph">Foto belum tersedia</div>@endif
                    <div><b>{{ $item['name'] }}</b><small>{{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}</small>@if(!empty($item['notes']))<small>Catatan: {{ $item['notes'] }}</small>@endif</div>
                    <b>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</b>
                </div>
            @endforeach
            <div class="total"><span>Total bayar</span><b>Rp {{ number_format($total, 0, ',', '.') }}</b></div>
            <button class="paybtn" type="submit">Buat Pesanan · Rp {{ number_format($total, 0, ',', '.') }}</button>
            <p class="hint">Status pesanan bisa dipantau setelah ini</p>
        </aside>
    </form>
</main>
@endsection
@push('scripts')
<script>
(function(){
  const alamat = document.getElementById('alamat');
  const alabel = document.getElementById('alabel');
  const ahelp = document.getElementById('ahelp');
  document.querySelectorAll('input[name="terima"]').forEach(r => {
    r.addEventListener('change', () => {
      const a = r.value === 'antar';
      alabel.textContent = a ? 'Alamat pengiriman' : 'Nomor meja';
      alamat.placeholder = a ? 'Nama jalan, nomor rumah, patokan' : 'Contoh: Meja 5';
      ahelp.textContent = a ? 'Sertakan patokan agar mudah ditemukan' : 'Tulis nomor meja, atau alamat jika ingin diantar';
    });
  });
})();
</script>
@endpush
