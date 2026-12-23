@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@push('styles')
<style>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;gap:16px;flex-wrap:wrap}h1{font:800 40px/1.2 var(--font-display);letter-spacing:-.035em;color:var(--color-ink)}.head p{font-size:14px;color:var(--color-ink-soft)}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:24px}.stat{background:var(--color-surface);border:1px solid var(--color-line);border-radius:12px;padding:20px;min-width:0}.stat span{font-size:13px;color:var(--color-ink-soft)}.stat b{display:block;font:800 30px/1.3 var(--font-display);margin-top:4px;overflow-wrap:anywhere}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:12px;overflow:hidden}.ctitle{display:flex;justify-content:space-between;align-items:center;padding:16px;min-height:72px;gap:12px;flex-wrap:wrap}.ctitle h2{font:800 20px/1.3 var(--font-display)}.ctitle a{font-size:14px;font-weight:700;color:var(--admin-primary)}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;min-width:720px;border-collapse:collapse;font-size:13px}th,td{padding:14px 16px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-line)}th{font-size:12px;font-weight:700;color:var(--color-ink-soft);background:#f9fafb;white-space:nowrap}td small{display:block;color:var(--color-ink-soft);font-size:12px;margin-top:2px}
.pill{display:inline-block;min-width:96px;padding:5px 10px;text-align:center;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}.baru{background:var(--admin-warn-soft);color:var(--admin-warn)}.disiapkan{background:var(--admin-primary-soft);color:var(--admin-primary)}.diantar{background:var(--admin-move-soft);color:var(--admin-move)}.selesai{background:var(--admin-success-soft);color:var(--admin-success)}.ditolak{background:var(--admin-danger-soft);color:var(--admin-danger)}
@media (max-width: 1000px){.stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width: 640px){.stats{grid-template-columns:1fr} h1{font-size:32px} .stat b{font-size:26px}}
</style>
@endpush
@section('content')
<div class="head">
    <div>
        <h1>Ringkasan Hari Ini</h1>
        <p>{{ now()->translatedFormat('l, d F Y') }} · pesanan baru muncul otomatis</p>
    </div>
</div>

<div class="stats">
    <div class="stat"><span>Pesanan baru</span><b>{{ $pendingCount }}</b></div>
    <div class="stat"><span>Disiapkan</span><b>{{ $cookingCount }}</b></div>
    <div class="stat"><span>Siap/Diantar</span><b>{{ $readyCount }}</b></div>
    <div class="stat"><span>Pendapatan hari ini</span><b>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</b></div>
</div>

<section class="card">
    <div class="ctitle"><h2>Pesanan terbaru</h2><a href="{{ route('admin.orders.index') }}">Lihat semua pesanan →</a></div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($latestOrders as $o)
                @php
                    $map = ['pending'=>['Baru','baru'],'cooking'=>['Disiapkan','disiapkan'],'ready'=>['Diantar/Siap','diantar'],'completed'=>['Selesai','selesai'],'cancelled'=>['Ditolak','ditolak']];
                    [$label,$cls] = $map[$o->status] ?? [ucfirst($o->status),''];
                    $items = $o->items->map(fn($it)=> ($it->quantity.'× '.($it->menu->name ?? 'Menu')))->implode(', ');
                @endphp
                <tr>
                    <td><b>{{ $o->order_code }}</b><small>{{ $o->created_at?->format('H.i') }}</small></td>
                    <td>{{ $o->customer_name }}<small>{{ $o->address_or_table }}</small></td>
                    <td>{{ \Illuminate\Support\Str::limit($items, 50) }}</td>
                    <td><b>Rp {{ number_format($o->total_price, 0, ',', '.') }}</b></td>
                    <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:24px 16px;color:var(--color-ink-soft)">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</section>
@endsection
