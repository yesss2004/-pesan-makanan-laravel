@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@push('styles')
<style>
h1{font:800 40px/1.2 var(--font-display);letter-spacing:-.035em;color:var(--color-ink)}.sub{font-size:14px;color:var(--color-ink-soft);margin:6px 0 24px}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:12px;overflow:hidden;margin-bottom:24px}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;min-width:980px;border-collapse:collapse;font-size:13px}th,td{padding:14px 16px;text-align:left;vertical-align:top;border-bottom:1px solid var(--color-line)}th{font-size:12px;font-weight:700;color:var(--color-ink-soft);background:#f9fafb;white-space:nowrap}tbody tr:last-child td{border-bottom:0}
td small{display:block;color:var(--color-ink-soft);font-size:12px;margin-top:2px}
.pill{display:inline-block;min-width:96px;padding:5px 10px;text-align:center;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}.baru{background:var(--admin-warn-soft);color:var(--admin-warn)}.disiapkan{background:var(--admin-primary-soft);color:var(--admin-primary)}.diantar{background:var(--admin-move-soft);color:var(--admin-move)}.selesai{background:var(--admin-success-soft);color:var(--admin-success)}.ditolak{background:var(--admin-danger-soft);color:var(--admin-danger)}
.actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
select.status{min-height:40px;padding:0 12px;border-radius:8px;border:1px solid var(--color-line);background:#fff;font:500 13px var(--font-body);min-width:140px}
.save{min-height:40px;padding:0 14px;border-radius:8px;border:0;background:var(--admin-primary);color:#fff;font-size:12px;font-weight:700;white-space:nowrap}
.note{margin-top:6px;font-size:12px;color:#92400e;background:#fffbeb;display:inline-block;padding:4px 8px;border-radius:8px}
.err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:12px;padding:14px 16px;margin-bottom:18px}.err ul{margin:8px 0 0;padding-left:18px}
@media (max-width: 640px){h1{font-size:32px}}
</style>
@endpush
@section('content')
<h1>Pesanan</h1>
<p class="sub">Pesanan masuk otomatis. Cek item/catatan lalu perbarui status.</p>

@if($errors->any())
    <div class="err"><strong>Gagal memperbarui status:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($orders as $order)
                @php
                    $map = ['pending'=>['Baru','baru'],'cooking'=>['Disiapkan','disiapkan'],'ready'=>['Diantar/Siap','diantar'],'completed'=>['Selesai','selesai'],'cancelled'=>['Ditolak','ditolak']];
                    [$label,$cls] = $map[$order->status] ?? [ucfirst($order->status),''];
                @endphp
                <tr>
                    <td><b>{{ $order->order_code }}</b><small>{{ $order->created_at?->format('d M Y, H.i') }}</small></td>
                    <td>{{ $order->customer_name }}<small>{{ $order->phone }} · {{ $order->address_or_table }}</small><small>Pembayaran: {{ $order->payment_method }}</small></td>
                    <td>
                        @foreach($order->items as $item)
                            <div>{{ $item->quantity }}× {{ $item->menu->name ?? 'Menu dihapus' }} @if($item->notes)<span class="note">Catatan: {{ $item->notes }}</span>@endif</div>
                        @endforeach
                    </td>
                    <td><b>Rp {{ number_format($order->total_price, 0, ',', '.') }}</b></td>
                    <td><span class="pill {{ $cls }}">{{ $label }}</span></td>
                    <td>
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="actions">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="status" aria-label="Status {{ $order->order_code }}">
                                @foreach(['pending'=>'Pending','cooking'=>'Cooking','ready'=>'Ready','completed'=>'Completed','cancelled'=>'Cancelled'] as $value => $text)
                                    <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="save">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="padding:24px 16px;color:var(--color-ink-soft)">Belum ada pesanan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
