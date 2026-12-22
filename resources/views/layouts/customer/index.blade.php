@extends('layouts.app')
@section('content')
  <form method="GET" style="display:flex;gap:8px;margin-bottom:16px">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu...">
    <select name="category">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
      @endforeach
    </select>
    <button type="submit">Filter</button>
  </form>

  <div class="grid">
    @foreach($menus as $menu)
      <div class="card">
        @if($menu->image)
          <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" style="width:100%;height:140px;object-fit:cover;border-radius:6px">
        @endif
        <h3>{{ $menu->name }}</h3>
        <p>{{ $menu->description }}</p>
        <strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
        <form method="POST" action="{{ route('cart.add', $menu) }}" style="margin-top:10px">
          @csrf
          <input type="text" name="notes" placeholder="Catatan (opsional)" style="width:100%;margin-bottom:6px">
          <button type="submit">+ Keranjang</button>
        </form>
      </div>
    @endforeach
  </div>
@endsection