@extends('layouts.admin')
@section('title', 'Kelola Menu')
@push('styles')
<style>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;gap:16px;flex-wrap:wrap}h1{font:800 40px/1.2 var(--font-display);letter-spacing:-.035em;color:var(--color-ink)}.head p{font-size:14px;color:var(--color-ink-soft)}
.add{min-height:48px;padding:10px 24px;border-radius:8px;border:0;background:var(--admin-primary);color:#fff;font-size:14px;font-weight:700}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:12px;overflow:hidden;margin-bottom:24px}
.form-grid{display:none;grid-template-columns:1fr 1fr;gap:16px;padding:24px}.form-grid.open{display:grid}
.form-grid label{font-size:13px;font-weight:600;display:block}
.form-grid input,.form-grid select,.form-grid textarea{display:block;width:100%;min-height:48px;margin-top:8px;padding:10px 14px;border-radius:12px;border:1.5px solid var(--color-line);background:var(--color-field);font:400 14px var(--font-body);color:var(--color-ink)}
.form-grid textarea{min-height:90px;resize:vertical}
.form-grid .full{grid-column:1/-1}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;min-width:860px;border-collapse:collapse;font-size:13px}th,td{padding:14px 16px;text-align:left;vertical-align:middle;border-bottom:1px solid var(--color-line)}th{font-size:12px;font-weight:700;color:var(--color-ink-soft);background:#f9fafb;white-space:nowrap}tbody tr:last-child td{border-bottom:0}
.prod{display:flex;align-items:center;gap:10px;min-width:220px}.prod img,.thumb-fallback{flex:none;width:44px;height:44px;border-radius:10px;object-fit:cover;background:#f3f4f6}.thumb-fallback{display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:10px}
.price{width:100%;max-width:120px;min-height:40px;padding:0 12px;border-radius:10px;border:1.5px solid var(--color-line);font:600 13px var(--font-body);color:var(--color-ink);background:#fff}
.stat{width:100%;max-width:110px;min-height:40px;border-radius:8px;border:0;background:var(--admin-success-soft);color:var(--admin-success);font-size:12px;font-weight:700}
.stat.off{background:#e5e7eb;color:#6b7280}
.del{min-width:84px;min-height:40px;padding:0 12px;border-radius:8px;border:1px solid #fecaca;background:#fff;color:var(--admin-danger);font-size:12px;font-weight:700}
.save{min-width:84px;min-height:40px;padding:0 12px;border-radius:8px;border:1px solid var(--color-line);background:#fff;color:var(--color-ink);font-size:12px;font-weight:700}
.inline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:12px;padding:14px 16px;margin-bottom:18px}.err ul{margin:8px 0 0;padding-left:18px}
.check{display:flex;gap:10px;align-items:center;margin-top:8px;font-size:14px}.check input{width:16px;height:16px}
@media (max-width: 1000px){.form-grid{grid-template-columns:1fr}.form-grid .full{grid-column:auto}}
@media (max-width: 640px){h1{font-size:32px}.form-grid{padding:16px}.head .add{width:100%}}
</style>
@endpush
@section('content')
<div class="head">
    <div>
        <h1>Menu</h1>
        <p>Atur harga, ketersediaan, dan detail menu. Menu "Habis" tidak bisa dipesan.</p>
    </div>
    <button type="button" class="add" id="addBtn" aria-expanded="false">+ Tambah menu</button>
</div>

@if($errors->any())
    <div class="err"><strong>Periksa kembali input Anda:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card">
    <form id="menuForm" class="form-grid" action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nama menu<input name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Contoh: Risol Keju"></label>
        <label>Kategori
            <select name="category_id" required>
                <option value="">-- Pilih kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Harga (Rp)<input name="price" type="number" min="1000" step="1" required value="{{ old('price') }}" placeholder="12000"></label>
        <label>Foto menu (opsional)<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" style="padding-top:12px"></label>
        <label class="full">Deskripsi (opsional)<textarea name="description" placeholder="Deskripsi singkat menu">{{ old('description') }}</textarea></label>
        <div class="full">
            <input type="hidden" name="is_available" value="0">
            <label class="check"><input type="checkbox" name="is_available" value="1" {{ old('is_available','1') == '1' ? 'checked' : '' }}> <span>Tersedia untuk dijual</span></label>
        </div>
        <div class="full"><button class="add" type="submit">Simpan menu</button></div>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>Menu</th><th>Kategori</th><th>Harga (Rp)</th><th>Status</th><th>Aksi</th></tr></thead>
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
                    <td>
                        <div class="prod">
                            @if($img)<img src="{{ $img }}" alt="{{ $menu->name }}">@else<div class="thumb-fallback">No img</div>@endif
                            <div><b>{{ $menu->name }}</b><div style="color:var(--color-ink-soft);font-size:12px;margin-top:2px">{{ \Illuminate\Support\Str::limit($menu->description, 45) ?: 'Tanpa deskripsi' }}</div></div>
                        </div>
                    </td>
                    <td>{{ $menu->category->name ?? '-' }}</td>
                    <td>
                        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <input class="price" type="number" name="price" value="{{ old('price', $menu->price) }}" min="1000" step="1" required aria-label="Harga {{ $menu->name }}">
                            <input type="hidden" name="is_available" value="0">
                            <select name="is_available" class="price" style="max-width:110px" aria-label="Status {{ $menu->name }}">
                                <option value="1" {{ $menu->is_available ? 'selected' : '' }}>Tersedia</option>
                                <option value="0" {{ !$menu->is_available ? 'selected' : '' }}>Habis</option>
                            </select>
                            <button type="submit" class="save">Simpan</button>
                        </form>
                    </td>
                    <td>
                        @if($menu->is_available)
                            <span class="stat" style="display:inline-flex;align-items:center;justify-content:center">Tersedia</span>
                        @else
                            <span class="stat off" style="display:inline-flex;align-items:center;justify-content:center">Habis</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu \"{{ e($menu->name) }}\"?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="del">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:24px 16px;color:var(--color-ink-soft)">Belum ada menu.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
(function(){
  const btn=document.getElementById('addBtn'); const form=document.getElementById('menuForm');
  btn?.addEventListener('click', ()=>{ const open=form.classList.toggle('open'); btn.setAttribute('aria-expanded', open); });
  @if($errors->any()) form.classList.add('open'); btn?.setAttribute('aria-expanded','true'); @endif
})();
</script>
@endpush
