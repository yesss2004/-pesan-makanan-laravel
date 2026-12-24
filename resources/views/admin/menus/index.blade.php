@extends('layouts.admin')
@section('title', 'Kelola Menu')
@push('styles')
<style>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px;flex-wrap:wrap}
h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em}
.head p{font-size:13px;color:var(--color-admin-muted)}
.add{height:36px;padding:0 16px;border:0;border-radius:10px;background:var(--color-admin-primary);color:var(--color-admin-surface);font-size:12px;font-weight:700}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.form-card{display:none}.form-card.open{display:block}
form.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;padding:20px}
form.form-grid label{font-size:12px;font-weight:700}
form.form-grid input,form.form-grid select,form.form-grid textarea{display:block;width:100%;height:44px;margin-top:6px;padding:0 12px;border-radius:10px;border:1px solid var(--color-admin-line);background:var(--color-admin-head);font:400 13px var(--font-admin);color:var(--color-admin-text)}
form.form-grid textarea{height:auto;min-height:80px;padding:10px 12px;resize:vertical}
form.form-grid .full{grid-column:1/-1}
.ctitle{display:flex;align-items:center;padding:0 20px;height:56px}
.ctitle h2{font-size:15px;font-weight:800}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;table-layout:fixed;min-width:780px;border-collapse:collapse;font-size:13px}
th,td{width:16.666%;padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line);overflow-wrap:anywhere}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)}
td{height:72px}
.prod{display:flex;align-items:center;gap:10px;min-width:0}
.prod img,.thumb-fallback{flex:none;width:40px;height:40px;border-radius:50%;object-fit:cover;background:var(--color-admin-head)}
.thumb-fallback{display:flex;align-items:center;justify-content:center;color:var(--color-admin-muted);font-size:10px}
.price{width:100%;max-width:120px;height:36px;padding:0 12px;border-radius:8px;border:1px solid var(--color-admin-line);font:600 13px var(--font-admin);color:var(--color-admin-text);background:var(--color-admin-surface)}
.stat{position:relative;height:36px;padding-left:46px;border:0;background:none;text-align:left;font-size:12px;font-weight:700}
.stat::before{content:"";position:absolute;left:0;top:8px;width:36px;height:20px;border-radius:999px;background:var(--color-admin-success)}
.stat::after{content:"";position:absolute;left:18px;top:10px;width:16px;height:16px;border-radius:50%;background:var(--color-admin-surface)}
.stat[aria-pressed=false]{color:var(--color-admin-muted)}
.stat[aria-pressed=false]::before{background:var(--color-admin-muted)}
.stat[aria-pressed=false]::after{left:2px}
.del{width:100%;height:32px;border:0;border-radius:8px;background:var(--color-admin-danger);color:var(--color-admin-surface);font-size:12px;font-weight:700}
.err{background:var(--color-admin-danger-soft);border:1px solid #fecaca;color:var(--color-admin-danger);border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:13px}.err ul{margin:6px 0 0;padding-left:18px}
.check{display:flex;gap:10px;align-items:center;margin-top:8px;font-size:13px;font-weight:700}.check input{width:16px;height:16px;accent-color:var(--color-admin-primary)}
@media (max-width: 1000px){form.form-grid{grid-template-columns:1fr}form.form-grid .full{grid-column:auto}}
@media (max-width: 640px){.head .add{width:100%}}
</style>
@endpush
@section('content')
<div class="head">
    <div><h1>Menu</h1><p>Atur harga, tambahan, dan ketersediaan. Menu "Habis" tidak bisa dipesan.</p></div>
    <button type="button" class="add" id="addBtn" aria-expanded="false">+ Tambah menu</button>
</div>

@if($errors->any())
    <div class="err"><strong>Periksa kembali input Anda:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card form-card" id="formCard">
    <form id="menuForm" class="form-grid" action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nama menu<input name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Contoh: Risol Keju"></label>
        <label>Kategori<select name="category_id" required><option value="">-- Pilih kategori --</option>@foreach($categories as $category)<option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>@endforeach</select></label>
        <label>Harga (Rp)<input name="price" type="number" min="1000" step="1" required value="{{ old('price') }}" placeholder="12000"></label>
        <label>Tambahan / Deskripsi<input name="description" value="{{ old('description') }}" maxlength="1000" placeholder="Contoh: Saus sambal, Keju parut"></label>
        <label>Foto menu (opsional)<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" style="height:auto;padding:10px 12px"></label>
        <label>Ketersediaan
            <input type="hidden" name="is_available" value="0">
            <label class="check"><input type="checkbox" name="is_available" value="1" {{ old('is_available','1') == '1' ? 'checked' : '' }}> <span>Tersedia untuk dijual</span></label>
        </label>
        <div class="full"><button class="add" type="submit">Simpan menu</button></div>
    </form>
</div>

<section class="card" style="margin-bottom:0">
    <div class="ctitle"><h2>Daftar menu</h2></div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Menu</th><th>Kategori</th><th>Harga (Rp)</th><th>Tambahan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($menus as $menu)
                @php
                    $img = null;
                    if ($menu->image) {
                        if (\Illuminate\Support\Str::startsWith($menu->image, ['http://','https://'])) $img = $menu->image;
                        elseif (\Illuminate\Support\Str::startsWith($menu->image, ['images/','storage/','/'])) $img = asset(ltrim($menu->image,'/'));
                        else $img = asset('images/menus/'.$menu->image);
                    }
                @endphp
                <tr>
                    <td><div class="prod">@if($img)<img src="{{ $img }}" alt="{{ $menu->name }}">@else<div class="thumb-fallback">No img</div>@endif<b>{{ $menu->name }}</b></div></td>
                    <td>{{ $menu->category->name ?? '-' }}</td>
                    <td>
                        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" class="price-form">@csrf @method('PUT')
                            <input type="hidden" name="is_available" value="{{ $menu->is_available ? 1 : 0 }}">
                            <input class="price" type="number" name="price" value="{{ old('price', $menu->price) }}" min="1000" step="1" required aria-label="Harga {{ $menu->name }}">
                        </form>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($menu->description, 60) ?: '-' }}</td>
                    <td>
                        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" onsubmit="return confirm('Ubah status menu &quot;{{ e($menu->name) }}&quot;?');">@csrf @method('PUT')
                            <input type="hidden" name="price" value="{{ $menu->price }}">
                            <input type="hidden" name="is_available" value="{{ $menu->is_available ? 0 : 1 }}">
                            <button type="submit" class="stat" aria-pressed="{{ $menu->is_available ? 'true' : 'false' }}">{{ $menu->is_available ? 'Tersedia' : 'Habis' }}</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu &quot;{{ e($menu->name) }}&quot;?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="del">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="padding:24px 20px;color:var(--color-admin-muted);text-align:center">Belum ada menu.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</section>
@endsection
@push('scripts')
<script>
(function(){
  const btn=document.getElementById('addBtn'), card=document.getElementById('formCard'), form=document.getElementById('menuForm');
  btn?.addEventListener('click',()=>{const open=card.classList.toggle('open');btn.setAttribute('aria-expanded',open)});
  @if($errors->any()) card.classList.add('open'); btn?.setAttribute('aria-expanded','true'); @endif
  document.querySelectorAll('.price-form .price').forEach(input=>{
    input.addEventListener('change',()=>{ if(input.reportValidity()) input.form.submit(); });
  });
})();
</script>
@endpush
