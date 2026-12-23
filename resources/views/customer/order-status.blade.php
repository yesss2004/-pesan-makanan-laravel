@extends('layouts.app')
@section('title', 'Status Pesanan')
@push('styles')
<style>
.c{width:min(1200px,calc(100% - 48px));margin:0 auto;padding:12px 0 72px}
.hero{display:flex;justify-content:space-between;align-items:center;gap:24px;background:var(--color-yellow-soft);border-radius:24px;padding:32px;margin:20px 0}.hero h1{font:800 44px/1.15 var(--font-display);letter-spacing:-.035em;margin:6px 0;overflow-wrap:anywhere}.eta{text-align:right;white-space:nowrap;flex:none}.eta b{display:block;font:800 48px/1.1 var(--font-display);color:var(--color-olive-dark)}
.box{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px}
.track{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));margin-bottom:20px;padding:28px 12px;list-style:none}
.st{position:relative;text-align:center;font-size:14px;font-weight:600;padding:0 8px;min-width:0}.st:before{content:"";position:absolute;top:21px;right:50%;width:100%;height:4px;background:var(--color-line)}.st:first-child:before{display:none}.st i{position:relative;z-index:1;display:flex;align-items:center;justify-content:center;width:46px;height:46px;margin:0 auto 12px;border-radius:50%;background:var(--color-surface);border:2px solid var(--color-line);font-style:normal}.st small{display:block;font-weight:400;font-size:12px;color:var(--color-ink-soft);margin-top:2px;overflow-wrap:anywhere}.st.done:before,.st.now:before{background:var(--color-olive)}.st.done i{background:var(--color-olive);border-color:var(--color-olive);color:var(--color-surface)}.st.now i{background:var(--color-yellow);border-color:var(--color-ink);box-shadow:0 0 0 6px var(--color-yellow-soft)}.st.cancel i{background:#fbf3f2;border-color:#a4332a;color:#a4332a}
.cols{display:grid;grid-template-columns:minmax(0,1fr) 420px;gap:20px;align-items:start}
h2{font:800 22px/1.3 var(--font-display);margin-bottom:16px}
.m{display:flex;justify-content:space-between;gap:16px;font-size:14px;padding:8px 0}.m span:first-child{color:var(--color-ink-soft);flex:none}.m span:last-child,.m b{text-align:right;overflow-wrap:anywhere}
.it{display:grid;grid-template-columns:52px minmax(0,1fr) auto;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--color-line);font-size:14px}.it img,.it .ph{width:52px;height:52px;border-radius:12px;object-fit:cover;background:#efe9e3}.it .ph{display:flex;align-items:center;justify-content:center;font-size:10px;color:#a79d94}.it small{display:block;color:var(--color-ink-soft)}.it b{overflow-wrap:anywhere}
.act{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap}.act a{flex:1;text-align:center;padding:15px;border-radius:999px;font-weight:700;font-size:14px;border:1.5px solid var(--color-ink);color:var(--color-ink);text-decoration:none;min-width:140px}.act a.main{background:var(--color-ink);color:var(--color-surface)}
@media (max-width: 1000px){
  .cols{grid-template-columns:1fr}
  .track{grid-template-columns:1fr;gap:4px;padding:20px}
  .st{text-align:left;display:flex;gap:12px;align-items:flex-start;padding:8px 0}
  .st:before{display:none}
  .st i{margin:0;flex:none;width:40px;height:40px}
  .st span,.st {font-size:14px}
}
@media (max-width: 700px){
  .c{width:min(1200px,calc(100% - 32px));padding:8px 0 48px}
  .hero{flex-direction:column;align-items:flex-start;padding:24px 20px}
  .eta{text-align:left;white-space:normal}
  .eta b{font-size:38px}
  .hero h1{font-size:32px}
  .box{padding:20px;border-radius:20px}
  .m{flex-direction:column;gap:4px}
  .m span:last-child,.m b{text-align:left}
}
@media (max-width: 420px){
  .it{grid-template-columns:48px minmax(0,1fr);grid-template-areas:"img name" "price price"}
  .it img,.it .ph{grid-area:img;width:48px;height:48px}
  .it > div{grid-area:name}
  .it > b:last-child{grid-area:price;padding-left:60px}
  .act a{min-width:100%}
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
    $statusMap = ['pending'=>0,'cooking'=>2,'ready'=>3,'completed'=>4,'cancelled'=>-1];
    $stepIndex = $statusMap[$order->status] ?? 0;
    $steps = [
        ['label'=>'Pesanan dibuat','sub'=>$order->created_at?->format('H.i')],
        ['label'=>'Diterima toko','sub'=>$stepIndex>=1 ? 'Diterima' : 'Menunggu'],
        ['label'=>'Disiapkan','sub'=>$stepIndex==2 ? 'Sedang berlangsung' : ($stepIndex>2 ? 'Selesai' : 'Menunggu')],
        ['label'=>'Siap / Diantar','sub'=>$stepIndex==3 ? 'Sedang berlangsung' : ($stepIndex>3 ? 'Selesai' : 'Menunggu')],
        ['label'=>'Selesai','sub'=>$stepIndex>=4 ? 'Selesai' : 'Menunggu'],
    ];
    $statusLabels = ['pending'=>'Menunggu konfirmasi','cooking'=>'Pesananmu sedang disiapkan','ready'=>'Pesananmu siap','completed'=>'Pesanan selesai','cancelled'=>'Pesanan dibatalkan'];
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
<main class="c">
    <section class="hero">
        <div>
            <p style="font-size:13px;font-weight:700">Pesanan {{ $order->order_code }}</p>
            <h1>{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</h1>
            <p style="font-size:15px">Simpan kode pesanan ini untuk mengecek status. Halaman ini bisa kamu muat ulang untuk melihat update.</p>
        </div>
        <div class="eta">
            <span style="font-size:13px;font-weight:600">Total</span>
            <b>Rp {{ number_format($order->total_price, 0, ',', '.') }}</b>
            <span style="font-size:13px">{{ $order->created_at?->format('d M Y, H:i') }}</span>
        </div>
    </section>

    <ol class="box track">
        @foreach($steps as $i => $s)
            @php
                $cls = '';
                if ($order->status === 'cancelled') { $cls = $i === 0 ? 'done' : ''; }
                elseif ($i < $stepIndex) $cls = 'done';
                elseif ($i === $stepIndex) $cls = 'now';
            @endphp
            <li class="st {{ $cls }}" @if($i === $stepIndex && $order->status !== 'cancelled') aria-current="step" @endif>
                <i>{{ $i < $stepIndex && $order->status !== 'cancelled' ? '✓' : ($i+1) }}</i>
                {{ $s['label'] }}<small>{{ $s['sub'] }}</small>
            </li>
        @endforeach
    </ol>
    @if($order->status === 'cancelled')
        <div class="box" style="margin-bottom:20px;border-color:#f0ddda;background:#fbf3f2;color:#9a4a42;font-weight:600">Pesanan ini dibatalkan.</div>
    @endif

    <div class="cols">
        <div>
            <div class="box">
                <h2>Detail pemesan</h2>
                <div class="m"><span>Nama</span><span>{{ $order->customer_name }}</span></div>
                <div class="m"><span>No. HP</span><span>{{ $order->phone }}</span></div>
                <div class="m"><span>Terima pesanan</span><span>{{ $order->address_or_table }}</span></div>
                <div class="m"><span>Pembayaran</span><span>{{ $order->payment_method }}</span></div>
                <div class="m"><span>Status</span><span style="font-weight:700">{{ $statusLabels[$order->status] ?? $order->status }}</span></div>
            </div>
        </div>
        <aside class="box">
            <h2>Pesananmu</h2>
            @foreach($order->items as $item)
                @php $img = $resolveImage($item->menu->image ?? null); @endphp
                <div class="it">
                    @if($img)<img src="{{ $img }}" alt="">@else<div class="ph">No img</div>@endif
                    <div><b>{{ $item->quantity }} × {{ $item->menu->name ?? 'Menu' }}</b>@if($item->notes)<small>{{ $item->notes }}</small>@endif</div>
                    <b>Rp {{ number_format($item->price_at_time * $item->quantity, 0, ',', '.') }}</b>
                </div>
            @endforeach
            <div class="m" style="align-items:center;padding-top:16px"><span>Total</span><b style="font:800 30px/1.2 var(--font-display)">Rp {{ number_format($order->total_price, 0, ',', '.') }}</b></div>
            <div class="act">
                @if($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener">Hubungi toko</a>
                @endif
                <a class="main" href="{{ route('home') }}">Pesan lagi</a>
            </div>
        </aside>
    </div>
</main>
@endsection
