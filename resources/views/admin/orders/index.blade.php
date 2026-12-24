@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@push('styles')
<style>
.head{margin-bottom:20px}
h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em}
.head p{font-size:13px;color:var(--color-admin-muted)}
.tabs{display:inline-flex;gap:2px;padding:4px;margin-bottom:16px;background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:12px;flex-wrap:wrap}
.tabs button{height:32px;padding:0 16px;border:0;border-radius:8px;background:none;font-size:12px;font-weight:700;color:var(--color-admin-muted)}
.tabs button[aria-pressed=true]{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.ctitle{display:flex;align-items:center;padding:0 20px;height:56px}
.ctitle h2{font-size:15px;font-weight:800}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;table-layout:fixed;min-width:780px;border-collapse:collapse;font-size:13px}
th,td{width:16.666%;padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line);overflow-wrap:anywhere}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)}
td{height:76px}td small{display:block;font-size:12px;color:var(--color-admin-muted)}
tbody tr{cursor:pointer}tbody tr.sel{background:var(--color-admin-head)}
.empty td{text-align:center;color:var(--color-admin-muted)}
.pill{display:inline-block;width:100px;padding:4px 0;text-align:center;border-radius:999px;font-size:12px;font-weight:700}
.pill::before{content:"";display:inline-block;width:6px;height:6px;margin-right:6px;vertical-align:2px;border-radius:50%;background:currentColor}
.baru{background:var(--color-admin-warn-soft);color:var(--color-admin-warn)}
.disiapkan,.diantar{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.selesai{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
.ditolak{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
.btn{display:block;width:100%;height:32px;border:0;border-radius:8px;font-size:12px;font-weight:700;color:var(--color-admin-surface)}
.ok{background:var(--color-admin-success)}.no{background:var(--color-admin-danger);margin-top:6px;height:28px}.pri{background:var(--color-admin-primary)}
.detail{display:grid;grid-template-columns:repeat(3,1fr);margin-bottom:0;font-size:13px}
.detail>div{padding:18px 20px;border-left:1px solid var(--color-admin-line)}
.detail>div:first-child{border-left:0}
.detail h3{font-size:14px;font-weight:800;margin-bottom:6px}
.note{margin-top:4px;color:var(--color-admin-warn);background:var(--color-admin-warn-soft);display:inline-block;padding:2px 8px;border-radius:6px;font-size:11px}
.err{background:var(--color-admin-danger-soft);border:1px solid #fecaca;color:var(--color-admin-danger);border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:13px}.err ul{margin:6px 0 0;padding-left:18px}
@media (max-width: 640px){.detail{grid-template-columns:1fr}.detail>div{border-left:0;border-top:1px solid var(--color-admin-line)}.detail>div:first-child{border-top:0}}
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
    $query = trim((string) request('q', ''));
    $filteredOrders = $query === ''
        ? $orders
        : $orders->filter(fn($o) => stripos($o->order_code.' '.$o->customer_name.' '.$o->phone.' '.$o->address_or_table, $query) !== false)->values();
@endphp
<div class="head"><h1>Pesanan</h1><p>Pesanan masuk otomatis. Cukup tekan tombol aksi untuk memajukan status.</p></div>

@if($errors->any())
    <div class="err"><strong>Gagal memperbarui status:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="tabs" id="tabs">
    <button type="button" data-f="semua" aria-pressed="true">Semua</button>
    <button type="button" data-f="baru" aria-pressed="false">Baru</button>
    <button type="button" data-f="disiapkan" aria-pressed="false">Disiapkan</button>
    <button type="button" data-f="diantar" aria-pressed="false">Diantar</button>
    <button type="button" data-f="selesai" aria-pressed="false">Selesai</button>
    <button type="button" data-f="ditolak" aria-pressed="false">Ditolak</button>
</div>

<section class="card">
    <div class="ctitle"><h2>Daftar pesanan</h2></div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="rows">
            @forelse($filteredOrders as $index => $order)
                @php
                    [$label,$cls] = $statusMap[$order->status] ?? [ucfirst($order->status),''];
                    $act = $nextAction[$order->status] ?? null;
                    $itemsText = $order->items->map(fn($it) => $it->quantity.'× '.($it->menu->name ?? 'Menu'))->implode(', ');
                @endphp
                <tr data-k="{{ $index }}" data-s="{{ $cls }}" tabindex="0" class="{{ $index === 0 ? 'sel' : '' }}"
                    data-code="{{ $order->order_code }}" data-phone="{{ $order->phone }}" data-place="{{ $order->address_or_table }}"
                    data-payment="{{ $order->payment_method }}" data-note="{{ $order->items->pluck('notes')->filter()->implode('; ') ?: '-' }}"
                    data-total="Rp {{ number_format($order->total_price, 0, ',', '.') }}"
                    data-items="{{ $order->items->map(fn($it) => $it->quantity.'× '.($it->menu->name ?? 'Menu').($it->notes ? ' (+ '.$it->notes.')' : ''))->implode('|') }}">
                    <td><b>{{ $order->order_code }}</b><small>{{ $order->created_at?->format('H.i') }}</small></td>
                    <td>{{ $order->customer_name }}<small>{{ $order->address_or_table }}</small></td>
                    <td>{{ \Illuminate\Support\Str::limit($itemsText, 60) }}</td>
                    <td><b>Rp {{ number_format($order->total_price, 0, ',', '.') }}</b></td>
                    <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
                    <td>
                        @if($act)
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $act[0] }}"><button type="submit" class="btn go {{ $act[2] }}">{{ $act[1] }}</button></form>
                        @else — @endif
                        @if($order->status === 'pending')
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" onsubmit="return confirm('Tolak pesanan {{ e($order->order_code) }}?');">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button type="submit" class="btn no">Tolak</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr class="empty"><td colspan="6">Belum ada pesanan{{ $query ? ' yang cocok dengan "'.$query.'"' : '' }}.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</section>

@if($filteredOrders->count())
<section class="card detail" id="detail" aria-live="polite"></section>
@endif
@endsection
@push('scripts')
<script>
(function(){
  var tbody=document.getElementById('rows'), tabs=document.getElementById('tabs'), detail=document.getElementById('detail');
  var sel=0, f='semua';
  var rows=[].slice.call(tbody.querySelectorAll('tr[data-k]'));
  function esc(s){return String(s||'').replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
  function draw(){
    rows.forEach(function(r,i){r.style.display=(f==='semua'||r.dataset.s===f)?'':'none';r.classList.toggle('sel',i===sel)});
    if(!detail)return;
    var r=rows[sel]; if(!r)return;
    var items=(r.dataset.items||'').split('|').filter(Boolean).map(function(s){return esc(s.replace(/\s*\(\+\s*([^)]+)\)/g,' <span class="note">Catatan: $1</span>'))}).join('<br>') || '-';
    detail.innerHTML='<div><h3>'+esc(r.dataset.code)+'</h3>'+esc(r.querySelector('td:nth-child(2)').childNodes[0].textContent)+'<br>'+esc(r.dataset.phone)+'<br>'+esc(r.dataset.place)+' · '+esc(r.dataset.payment)+'</div>'+
      '<div><h3>Item</h3>'+items+'</div>'+
      '<div><h3>Catatan</h3>'+esc(r.dataset.note)+'<br><br><b>Total '+esc(r.dataset.total)+'</b></div>';
  }
  tbody.addEventListener('click',function(e){
    var r=e.target.closest('tr[data-k]'); if(!r)return;
    sel=+r.dataset.k; draw();
  });
  tbody.addEventListener('keydown',function(e){if(e.key==='Enter'&&e.target.dataset.k){sel=+e.target.dataset.k;draw()}});
  tabs.addEventListener('click',function(e){
    var b=e.target.closest('button'); if(!b)return;
    f=b.dataset.f;
    [].forEach.call(this.children,function(c){c.setAttribute('aria-pressed',c===b)});
    var first=rows.find(function(r){return f==='semua'||r.dataset.s===f});
    if(first)sel=+first.dataset.k;
    draw();
  });
  draw();
})();
</script>
@endpush
