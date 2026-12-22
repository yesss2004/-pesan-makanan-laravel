@extends('layouts.app')
@section('content')
  <h2>Keranjang Belanja</h2>
  @forelse($cart as $id => $item)
    <div class="card" style="margin-bottom:10px">
      <strong>{{ $item['name'] }}</strong> — Rp {{ number_format($item['price'], 0, ',', '.') }}
      @if(!empty($item['notes'])) <div><small>Catatan: {{ $item['notes'] }}</small></div> @endif
      <form method="POST" action="{{ route('cart.update', $id) }}" style="display:inline">
        @csrf @method('PATCH')
        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" style="width:60px">
        <button type="submit">Ubah</button>
      </form>
      <form method="POST" action="{{ route('cart.remove', $id) }}" style="display:inline">
        @csrf @method('DELETE')
        <button type="submit">Hapus</button>
      </form>
    </div>
  @empty
    <p>Keranjang kosong.</p>
  @endforelse

  @if(!empty($cart))
    <h3>Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>
    <a href="{{ route('checkout.create') }}">Lanjut ke Checkout</a>
  @endif
@endsection