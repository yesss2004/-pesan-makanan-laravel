@extends('layouts.app')

@section('title', 'Kelola Menu')

@push('styles')
<style>
    .admin-page { padding: 32px 0 24px; }
    .admin-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
    .admin-kicker { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .admin-title { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; color: var(--ink); }
    .admin-sub { color: var(--ink-muted); margin-top: 8px; }
    .admin-nav { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
    .admin-nav a { padding: 10px 18px; border-radius: 999px; border: 1px solid var(--line); background: #fff; font-size: 0.86rem; color: var(--ink-muted); text-decoration: none; }
    .admin-nav a.is-active { background: var(--ink); color: #fff; border-color: var(--ink); }
    .panel { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 24px; box-shadow: var(--shadow-soft); margin-bottom: 24px; }
    .panel-title { font-family: 'Playfair Display', Georgia, serif; font-size: 1.5rem; margin-bottom: 6px; color: var(--ink); }
    .panel-sub { color: var(--ink-muted); font-size: 0.9rem; margin-bottom: 20px; }
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .field { margin-bottom: 0; }
    .field.full { grid-column: 1 / -1; }
    .field label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 8px; color: var(--ink); }
    .field input[type="text"], .field input[type="number"], .field input[type="file"], .field select, .field textarea {
        width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--line); background: #FCFAF8; outline: none; font: inherit;
    }
    .field textarea { min-height: 96px; resize: vertical; }
    .field input:focus, .field select:focus, .field textarea:focus { border-color: #d1c7be; box-shadow: 0 0 0 4px rgba(232,207,194,0.18); }
    .field-error { margin-top: 8px; color: #A14A42; font-size: 0.8rem; }
    .check-row { display: inline-flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--ink); margin-top: 8px; }
    .check-row input { width: 16px; height: 16px; accent-color: #9CAF97; }
    .btn-primary { padding: 12px 22px; border-radius: 999px; border: none; background: var(--ink); color: #fff; font-weight: 600; cursor: pointer; }
    .btn-primary:hover { opacity: 0.92; }
    .btn-danger { padding: 10px 16px; border-radius: 999px; border: 1px solid #ecd7d4; background: #fbf3f2; color: #9a4a42; font-weight: 600; cursor: pointer; font-size: 0.84rem; }
    .btn-secondary { padding: 10px 16px; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink); font-weight: 600; cursor: pointer; font-size: 0.84rem; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 860px; }
    th, td { padding: 14px 12px; border-bottom: 1px solid #efeae5; text-align: left; vertical-align: middle; font-size: 0.9rem; }
    th { font-size: 0.76rem; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-muted); font-weight: 700; }
    .menu-cell { display: flex; align-items: center; gap: 14px; }
    .menu-thumb { width: 56px; height: 56px; border-radius: 14px; object-fit: cover; background: #f0ebe6; flex-shrink: 0; }
    .menu-thumb-fallback { width: 56px; height: 56px; border-radius: 14px; background: #f0ebe6; display: flex; align-items: center; justify-content: center; color: #a8a19a; font-size: 0.75rem; flex-shrink: 0; }
    .menu-name { font-weight: 600; color: var(--ink); margin-bottom: 3px; }
    .menu-meta { font-size: 0.8rem; color: var(--ink-muted); }
    .badge { display: inline-flex; align-items: center; padding: 6px 10px; border-radius: 999px; font-size: 0.74rem; font-weight: 700; }
    .badge-green { background: #eef6f1; color: #4f7a63; }
    .badge-gray { background: #f3f0ec; color: #7a7672; }
    .inline-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .inline-form input[type="number"] { width: 130px; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: #fcfaf8; }
    .inline-form select { padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: #fcfaf8; }
    .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
    .errors-box { background: #fbf3f2; border: 1px solid #f0ddda; color: #8a4b42; border-radius: 16px; padding: 14px 16px; margin-bottom: 18px; }
    .errors-box ul { margin: 8px 0 0; padding-left: 18px; }
    @media (max-width: 800px) { .form-grid { grid-template-columns: 1fr; } .field.full { grid-column: auto; } }
</style>
@endpush

@section('content')
<div class="admin-page">
    <div class="container">
        <div class="admin-head">
            <div>
                <p class="admin-kicker">Panel Admin</p>
                <h1 class="admin-title">Kelola Menu</h1>
                <p class="admin-sub">Tambah menu baru, ubah harga/ketersediaan, atau hapus menu.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-secondary">Keluar</button>
            </form>
        </div>

        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.menus.index') }}" class="is-active">Kelola Menu</a>
            <a href="{{ route('admin.orders.index') }}">Kelola Pesanan</a>
        </nav>

        <div class="panel">
            <h2 class="panel-title">Tambah Menu</h2>
            <p class="panel-sub">Gambar akan disimpan ke <code>public/images/menus</code>.</p>

            @if($errors->any())
                <div class="errors-box">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama menu</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Contoh: Nasi Goreng Signature">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="category_id">Kategori</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">-- Pilih kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" required min="1000" step="1" placeholder="25000">
                        @error('price') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="image">Foto menu (opsional)</label>
                        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/*">
                        @error('image') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field full">
                        <label for="description">Deskripsi (opsional)</label>
                        <textarea id="description" name="description" maxlength="1000" placeholder="Deskripsi singkat menu...">{{ old('description') }}</textarea>
                        @error('description') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field full">
                        <input type="hidden" name="is_available" value="0">
                        <label class="check-row">
                            <input type="checkbox" name="is_available" value="1" {{ old('is_available', '1') == '1' ? 'checked' : '' }}>
                            <span>Tersedia untuk dijual</span>
                        </label>
                        @error('is_available') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-primary">Simpan Menu</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <h2 class="panel-title">Daftar Menu</h2>
            <p class="panel-sub">Total {{ $menus->count() }} menu.</p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th>Harga & Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            @php
                                $img = null;
                                if ($menu->image) {
                                    if (\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://'])) $img = $menu->image;
                                    elseif (\Illuminate\Support\Str::startsWith($menu->image, ['images/', 'storage/', '/'])) $img = asset(ltrim($menu->image, '/'));
                                    else $img = asset('images/menus/' . $menu->image);
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div class="menu-cell">
                                        @if($img)
                                            <img src="{{ $img }}" alt="{{ $menu->name }}" class="menu-thumb">
                                        @else
                                            <div class="menu-thumb-fallback">No img</div>
                                        @endif
                                        <div>
                                            <p class="menu-name">{{ $menu->name }}</p>
                                            <p class="menu-meta">{{ \Illuminate\Support\Str::limit($menu->description, 50) ?: 'Tanpa deskripsi' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $menu->category->name ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('admin.menus.update', $menu) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="price" value="{{ old('price', $menu->price) }}" min="1000" step="1" required aria-label="Harga {{ $menu->name }}">
                                        <input type="hidden" name="is_available" value="0">
                                        <select name="is_available" aria-label="Status {{ $menu->name }}">
                                            <option value="1" {{ $menu->is_available ? 'selected' : '' }}>Tersedia</option>
                                            <option value="0" {{ !$menu->is_available ? 'selected' : '' }}>Habis</option>
                                        </select>
                                        <button type="submit" class="btn-secondary">Simpan</button>
                                    </form>
                                </td>
                                <td>
                                    <div class="actions">
                                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu \"{{ e($menu->name) }}\"?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 28px 12px; color: var(--ink-muted);">Belum ada menu. Tambahkan menu pertama di atas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection