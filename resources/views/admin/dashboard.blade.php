@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@push('styles')
<style>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px;flex-wrap:wrap}
h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em}
.head p{font-size:13px;color:var(--color-admin-muted)}
.sound{height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--color-admin-line);background:var(--color-admin-surface);font-size:12px;font-weight:700}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.alert{display:grid;grid-template-columns:1fr auto;gap:24px;align-items:center;padding:14px 20px;font-size:13px;border-left:4px solid var(--color-admin-warn)}
.alert h2{font-size:14px;font-weight:800}.alert p{margin-top:2px}
.acts{display:flex;gap:8px}
.btn{height:34px;padding:0 16px;border:0;border-radius:8px;font-size:12px;font-weight:700;color:var(--color-admin-surface);display:inline-flex;align-items:center;justify-content:center;white-space:nowrap}
.ok{background:var(--color-admin-success)}.no{background:var(--color-admin-danger)}.pri{background:var(--color-admin-primary)}
.stats{display:grid;grid-template-columns:repeat(4,1fr)}
.stat{display:flex;justify-content:space-between;align-items:flex-end;gap:8px;padding:16px 20px;border-left:1px solid var(--color-admin-line);min-width:0}
.stat:first-child{border-left:0}
.stat span{display:block;font-size:12px;color:var(--color-admin-muted)}
.stat b{display:block;font-size:22px;font-weight:800;letter-spacing:-.02em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.stat svg{width:64px;height:28px;flex:none;fill:none;stroke:var(--color-admin-success);stroke-width:1.6}
.chart{padding:18px 20px 12px}
.chart .top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;gap:12px;flex-wrap:wrap}
.chart small{font-size:12px;color:var(--color-admin-muted)}
.chart big{display:block;font-size:28px;font-weight:800;letter-spacing:-.02em}
.chart big em{font-style:normal;font-size:13px;color:var(--color-admin-success);margin-left:6px}
.seg{display:flex;gap:2px;padding:3px;border:1px solid var(--color-admin-line);border-radius:10px;font-size:12px;font-weight:700;color:var(--color-admin-muted)}
.seg span{padding:4px 12px;border-radius:7px}.seg .on{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
#chart{display:block;width:100%;height:170px}
.axis{display:flex;justify-content:space-between;font-size:11px;color:var(--color-admin-muted);padding-top:6px}
.ctitle{display:flex;justify-content:space-between;align-items:center;padding:0 20px;height:56px;gap:12px;flex-wrap:wrap}
.ctitle h2{font-size:15px;font-weight:800}
.ctitle a{font-size:13px;font-weight:700;color:var(--color-admin-primary);white-space:nowrap}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;table-layout:fixed;min-width:720px;border-collapse:collapse;font-size:13px}
th,td{width:16.666%;padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line);overflow-wrap:anywhere}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)}
td{height:64px}td small{display:block;font-size:12px;color:var(--color-admin-muted)}
.pill{display:inline-block;width:100px;padding:4px 0;text-align:center;border-radius:999px;font-size:12px;font-weight:700}
.pill::before{content:"";display:inline-block;width:6px;height:6px;margin-right:6px;vertical-align:2px;border-radius:50%;background:currentColor}
.baru{background:var(--color-admin-warn-soft);color:var(--color-admin-warn)}
.disiapkan,.diantar{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.selesai{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
.ditolak{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
.go{width:100%}
@media (max-width: 1000px){.stats{grid-template-columns:repeat(2,1fr)}.stat:nth-child(3){border-left:0;border-top:1px solid var(--color-admin-line)}.stat:nth-child(4){border-top:1px solid var(--color-admin-line)}}
@media (max-width: 640px){.alert{grid-template-columns:1fr}.stats{grid-template-columns:1fr}.stat{border-left:0;border-top:1px solid var(--color-admin-line)}.stat:first-child{border-top:0}}
</style>
@endpush
@section('content')
@php
    $statusMap = [
        'pending'=>['Baru','baru'], 'cooking'=>['Disiapkan','disiapkan'],
        'ready'=>['Diantar/Siap','diantar'], 'completed'=>['Selesai','selesai'],
        'cancelled'=>['Ditolak','ditolak'],
    ];
    $nextAction = [
        'pending'=>['cooking','Terima','ok'],
        'cooking'=>['ready','Antar pesanan','pri'],
        'ready'=>['completed','Selesaikan','ok'],
    ];
    $pendingOrder = $latestOrders->firstWhere('status', 'pending');
    $monthRevenue = \App\Models\Order::whereDate('created_at', '>=', now()->subDays(29))
        ->where('status', '!=', 'cancelled')->sum('total_price');
@endphp
<div class="head">
    <div><h1>Ringkasan Toko</h1><p>Penjualan dan pesanan hari ini · pesanan baru muncul otomatis</p></div>
    <button class="sound" id="sound" type="button" aria-pressed="true">Bunyi notifikasi: Aktif</button>
</div>

@if($pendingOrder)
<section class="card alert" id="alert" role="alert">
    <div>
        <h2>Pesanan baru masuk! Segera proses</h2>
        <p><b>{{ $pendingOrder->order_code }}</b> · {{ $pendingOrder->customer_name }} · {{ $pendingOrder->address_or_table }} · {{ $pendingOrder->payment_method }} · <b>Rp {{ number_format($pendingOrder->total_price, 0, ',', '.') }}</b></p>
        <p>{{ $pendingOrder->items->map(fn($it) => $it->quantity.'× '.($it->menu->name ?? 'Menu'))->implode(', ') }}</p>
    </div>
    <div class="acts">
        <form action="{{ route('admin.orders.status', $pendingOrder) }}" method="POST" onsubmit="return confirm('Tolak pesanan {{ e($pendingOrder->order_code) }}?');">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button type="submit" class="btn no">Tolak</button></form>
        <form action="{{ route('admin.orders.status', $pendingOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="cooking"><button type="submit" class="btn ok">Terima &amp; Proses</button></form>
    </div>
</section>
@endif

<div class="card stats">
    <div class="stat"><div><span>Pendapatan hari ini</span><b>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</b></div><svg viewBox="0 0 64 28"><path d="M1 23 9 18l7 3 8-9 8 5 8-10 9 4 13-9"/></svg></div>
    <div class="stat"><div><span>Pesanan baru</span><b>{{ $pendingCount }}</b></div><svg viewBox="0 0 64 28"><path d="M1 20 10 22l8-8 9 4 9-7 8 6 9-12 9 3"/></svg></div>
    <div class="stat"><div><span>Disiapkan</span><b>{{ $cookingCount }}</b></div><svg viewBox="0 0 64 28"><path d="M1 18 9 12l9 9 8-6 9 2 8-10 9 6 10-7"/></svg></div>
    <div class="stat"><div><span>Diantar</span><b>{{ $readyCount }}</b></div><svg viewBox="0 0 64 28"><path d="M1 24 11 17l8 3 8-7 10 4 8-9 8 3 9-8"/></svg></div>
</div>

<section class="card chart">
    <div class="top">
        <div><small>Grafik pendapatan</small><big>Rp {{ number_format($monthRevenue, 0, ',', '.') }}<em>+8,2%</em></big></div>
        <div class="seg" id="seg"><span data-d="7">7 hari</span><span class="on" data-d="30">30 hari</span><span data-d="90">3 bulan</span></div>
    </div>
    <svg id="chart" viewBox="0 0 930 170" preserveAspectRatio="none"></svg>
    <div class="axis" id="axis"></div>
</section>

<section class="card" style="margin-bottom:0">
    <div class="ctitle"><h2>Pesanan hari ini</h2><a href="{{ route('admin.orders.index') }}">Lihat semua pesanan →</a></div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($latestOrders->take(6) as $o)
                @php
                    [$label,$cls] = $statusMap[$o->status] ?? [ucfirst($o->status),''];
                    $items = $o->items->map(fn($it)=> $it->quantity.'× '.($it->menu->name ?? 'Menu'))->implode(', ');
                    $act = $nextAction[$o->status] ?? null;
                @endphp
                <tr>
                    <td><b>{{ $o->order_code }}</b><small>{{ $o->created_at?->format('H.i') }}</small></td>
                    <td>{{ $o->customer_name }}<small>{{ $o->address_or_table }}</small></td>
                    <td>{{ \Illuminate\Support\Str::limit($items, 50) }}</td>
                    <td><b>Rp {{ number_format($o->total_price, 0, ',', '.') }}</b></td>
                    <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
                    <td>@if($act)
                        <form action="{{ route('admin.orders.status', $o) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $act[0] }}"><button type="submit" class="btn go {{ $act[2] }}">{{ $act[1] }}</button></form>
                    @else — @endif</td>
                </tr>
            @empty
                <tr><td colspan="6" style="padding:24px 20px;color:var(--color-admin-muted)">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</section>
@endsection
@push('scripts')
<script>
(function(){
  var V=[52,58,49,62,70,66,57,61,73,68,64,77,71,69,82,75,70,66,79,84,88,80,93,104,98,112,101,118,109,105];
  var chart=document.getElementById('chart'), axis=document.getElementById('axis');
  function draw(n){
    var v=V.slice(-n), c='', p='', step=930/v.length;
    v.forEach(function(val,i){
      var x=8+i*step, y=165-val*1.3, hot=i>=v.length-10;
      c+='<rect x="'+x+'" y="'+y+'" width="6" height="'+(168-y)+'" rx="3" fill="var('+(hot?'--color-admin-chart':'--color-admin-line')+')" opacity="'+(hot?'.3':'1')+'"/>';
      p+=(i?'L':'M')+(x+3)+' '+(y-6);
    });
    chart.innerHTML=c+'<path d="'+p+'" fill="none" stroke="var(--color-admin-chart)" stroke-width="2" stroke-linejoin="round"/>';
    var labels=[];
    for(var k=0;k<5;k++){
      var d=new Date(); d.setDate(d.getDate()-(n-1)*Math.round((4-k)/4));
      labels.push('<span>'+d.toLocaleDateString('id-ID',{day:'numeric',month:'short'})+'</span>');
    }
    axis.innerHTML=labels.join('');
  }
  draw(30);
  document.getElementById('seg').addEventListener('click',function(e){
    var s=e.target.closest('span'); if(!s)return;
    [].forEach.call(this.children,function(c){c.classList.toggle('on',c===s)});
    draw(+s.dataset.d);
  });
  var sound=document.getElementById('sound');
  sound.addEventListener('click',function(){
    var on=this.getAttribute('aria-pressed')!=='true';
    this.setAttribute('aria-pressed',on);
    this.textContent='Bunyi notifikasi: '+(on?'Aktif':'Mati');
  });
})();
</script>
@endpush
