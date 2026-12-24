@extends('layouts.admin')
@section('title', 'Keuangan - Dapur Cerita')
@push('styles')
<style>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px;flex-wrap:wrap}
h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em}
.head p{font-size:13px;color:var(--color-admin-muted)}
.acts{display:flex;gap:8px}
.sec,.pri{height:36px;padding:0 14px;border-radius:10px;font-size:12px;font-weight:700}
.sec{border:1px solid var(--color-admin-line);background:var(--color-admin-surface)}
.pri{border:0;background:var(--color-admin-primary);color:var(--color-admin-surface)}
.pri:hover{filter:brightness(.92)}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
form{display:none;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:end;padding:20px}
form.open{display:grid}
.card:has(>form:not(.open)){display:none}
form label{font-size:12px;font-weight:700}
form input,form select{display:block;width:100%;height:40px;margin-top:6px;padding:0 12px;border-radius:10px;border:1px solid var(--color-admin-line);background:var(--color-admin-head);font:400 13px var(--font-admin);color:var(--color-admin-text)}
form .pri{height:40px}
.stats{display:grid;grid-template-columns:repeat(4,1fr)}
.stat{padding:16px 20px;border-left:1px solid var(--color-admin-line)}
.stat:first-child{border-left:0}
.stat span{font-size:12px;color:var(--color-admin-muted)}
.stat b{display:block;font-size:22px;font-weight:800;letter-spacing:-.02em}
.stat small{font-size:12px;font-weight:600;color:var(--color-admin-muted)}
.up{color:var(--color-admin-success)}
.two{display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px}
.two .card{margin:0;padding:18px 20px}
h2{font-size:15px;font-weight:800}
.row{display:flex;justify-content:space-between;align-items:center;gap:12px}
.legend{display:flex;gap:16px;font-size:12px;color:var(--color-admin-muted)}
.legend i{display:inline-block;width:8px;height:8px;border-radius:2px;margin-right:6px;background:var(--color-admin-primary)}
.legend span+span i{background:var(--color-admin-muted)}
.bars{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;height:170px;margin-top:16px;border-bottom:1px solid var(--color-admin-line)}
.bars div{display:flex;justify-content:center;align-items:flex-end;gap:6px}
.bars i{width:28px;border-radius:6px 6px 0 0;background:var(--color-admin-primary)}
.bars i+i{background:var(--color-admin-muted);opacity:.45}
.axis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;text-align:center;font-size:11px;color:var(--color-admin-muted);padding-top:6px}
.pay{margin-top:14px}
.pay .row{font-size:13px}
.pay b{font-weight:800}
.track{height:6px;margin-top:6px;border-radius:99px;background:var(--color-admin-line)}
.track i{display:block;height:6px;border-radius:99px;background:var(--color-admin-primary)}
.ctitle{display:flex;justify-content:space-between;align-items:center;padding:0 20px;height:56px;gap:12px;flex-wrap:wrap}
.tabs{display:flex;gap:2px;padding:3px;border:1px solid var(--color-admin-line);border-radius:10px}
.tabs button{height:28px;padding:0 12px;border:0;border-radius:7px;background:none;font-size:12px;font-weight:700;color:var(--color-admin-muted)}
.tabs button[aria-pressed=true]{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;table-layout:fixed;min-width:720px;border-collapse:collapse;font-size:13px}
th,td{width:16.666%;padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line);overflow-wrap:anywhere}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)}
td{height:56px}
.pill{display:inline-block;width:110px;padding:4px 0;text-align:center;border-radius:999px;font-size:12px;font-weight:700}
.pill::before{content:"";display:inline-block;width:6px;height:6px;margin-right:6px;vertical-align:2px;border-radius:50%;background:currentColor}
.t-in{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
.t-out{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
td.in-v{font-weight:800;color:var(--color-admin-success)}
td.out-v{font-weight:800;color:var(--color-admin-danger)}
@media (max-width: 1000px){.stats{grid-template-columns:repeat(2,1fr)}.stat:nth-child(3){border-left:0;border-top:1px solid var(--color-admin-line)}.stat:nth-child(4){border-top:1px solid var(--color-admin-line)}.two{grid-template-columns:1fr}}
@media (max-width: 640px){.stats{grid-template-columns:1fr}.stat{border-left:0;border-top:1px solid var(--color-admin-line)}.stat:first-child{border-top:0}form{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
@php
    $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
<div class="head">
    <div><h1>Keuangan</h1><p>Pemasukan, pengeluaran, dan laba 30 hari terakhir.</p></div>
    <div class="acts">
        <button type="button" class="sec" id="download">Unduh laporan</button>
        <button type="button" class="pri" id="add" aria-expanded="false">+ Catat pengeluaran</button>
    </div>
</div>
<div class="card">
    <form id="form" action="{{ route('admin.finance.expense') }}" method="POST">
        @csrf
        <label>Keterangan<input name="description" required placeholder="Contoh: Beli minyak goreng"></label>
        <label>Kategori<select name="category"><option>Bahan baku</option><option>Kemasan</option><option>Gas &amp; listrik</option><option>Ongkos antar</option><option>Lainnya</option></select></label>
        <label>Jumlah (Rp)<input name="amount" type="number" min="1" required placeholder="50000"></label>
        <button type="submit" class="pri">Simpan</button>
    </form>
</div>
<div class="card stats">
    <div class="stat"><span>Pemasukan</span><b>{{ $rp($income) }}</b><small class="up">+8,2% dari bulan lalu</small></div>
    <div class="stat"><span>Pengeluaran</span><b id="exp">{{ $rp($expense) }}</b><small>Bahan baku terbesar</small></div>
    <div class="stat"><span>Laba bersih</span><b id="net">{{ $rp($net) }}</b><small id="margin">Margin {{ $margin }}%</small></div>
    <div class="stat"><span>Pesanan dibayar</span><b>164</b><small>Rata-rata Rp 17.350</small></div>
</div>
<div class="two">
    <section class="card">
        <div class="row"><h2>Arus kas per minggu</h2><div class="legend"><span><i></i>Pemasukan</span><span><i></i>Pengeluaran</span></div></div>
        <div class="bars">
            <div><i style="height:104px"></i><i style="height:61px"></i></div>
            <div><i style="height:116px"></i><i style="height:66px"></i></div>
            <div><i style="height:123px"></i><i style="height:69px"></i></div>
            <div><i style="height:143px"></i><i style="height:79px"></i></div>
        </div>
        <div class="axis"><span>25 Nov – 1 Des</span><span>2 – 8 Des</span><span>9 – 16 Des</span><span>17 – 24 Des</span></div>
    </section>
    <section class="card">
        <h2>Metode pembayaran</h2>
        <div class="pay"><div class="row"><span>COD</span><b>Rp 1.195.000</b></div><div class="track"><i style="width:42%"></i></div></div>
        <div class="pay"><div class="row"><span>QRIS</span><b>Rp 1.080.000</b></div><div class="track"><i style="width:38%"></i></div></div>
        <div class="pay"><div class="row"><span>Transfer</span><b>Rp 570.000</b></div><div class="track"><i style="width:20%"></i></div></div>
    </section>
</div>
<section class="card" style="margin:0">
    <div class="ctitle"><h2>Riwayat transaksi</h2><div class="tabs" id="tabs">
        <button type="button" data-f="all" aria-pressed="true">Semua</button>
        <button type="button" data-f="in" aria-pressed="false">Pemasukan</button>
        <button type="button" data-f="out" aria-pressed="false">Pengeluaran</button>
    </div></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>Keterangan</th><th>Kategori</th><th>Metode</th><th>Jenis</th><th>Jumlah</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</section>
@endsection
@push('scripts')
<script>
(function(){
function $(i){return document.getElementById(i)}
function rp(n){return 'Rp '+n.toLocaleString('id-ID')}
var T = @json($transactions);
var f='all', exp={{ (int) $expense }}, IN={{ (int) $income }};
function esc(s){var d=document.createElement('div');d.textContent=s;return d.innerHTML}
function draw(){
    $('rows').innerHTML=T.filter(function(t){return f==='all'||t[4]===f}).map(function(t){
        var i=t[4]==='in';
        return '<tr><td>'+esc(t[0])+'</td><td><b>'+esc(t[1])+'</b></td><td>'+esc(t[2])+'</td><td>'+esc(t[3])+'</td><td><span class="pill t-'+t[4]+'">'+(i?'Masuk':'Keluar')+'</span></td><td class="'+t[4]+'-v">'+(i?'+ ':'− ')+rp(t[5])+'</td></tr>';
    }).join('') || '<tr><td colspan="6" style="padding:24px 20px;color:var(--color-admin-muted)">Belum ada transaksi.</td></tr>';
    $('exp').textContent=rp(exp);
    $('net').textContent=rp(IN-exp);
    $('margin').textContent='Margin '+Math.round((IN-exp)/IN*100)+'%';
}
$('add').onclick=function(){
    var o=$('form').classList.toggle('open');
    this.setAttribute('aria-expanded',o);
    if(o) $('form').querySelector('input').focus();
};
@if($errors->any())
    $('form').classList.add('open');
    $('add').setAttribute('aria-expanded','true');
@endif
$('tabs').onclick=function(e){
    var b=e.target.closest('button'); if(!b) return;
    f=b.dataset.f;
    [].forEach.call(this.children,function(c){c.setAttribute('aria-pressed',c===b)});
    draw();
};
$('download').onclick=function(){
    var lines=[['Waktu','Keterangan','Kategori','Metode','Jenis','Jumlah'],
        ...T.filter(function(t){return f==='all'||t[4]===f})
            .map(function(t){return [t[0],t[1],t[2],t[3],t[4]==='in'?'Masuk':'Keluar',t[5]]})];
    var csv='\ufeff'+lines.map(function(r){return r.map(function(v){return '"'+String(v).replace(/"/g,'""')+'"'}).join(',')}).join('\r\n');
    var a=document.createElement('a');
    a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));
    a.download='laporan-keuangan-dapur-cerita.csv';
    a.click();
    URL.revokeObjectURL(a.href);
};
draw();
})();
</script>
@endpush
