@extends('layouts.app')
@section('content')
  <h2>Checkout</h2>
  <form method="POST" action="{{ route('checkout.store') }}">
    @csrf
    <p><label>Nama<br><input name="customer_name" required></label></p>
    <p><label>No. WhatsApp<br><input name="phone" required></label></p>
    <p><label>Alamat / No. Meja<br><input name="address_or_table" required></label></p>
    <p><label>Metode Pembayaran<br>
      <select name="payment_method">
        <option value="COD">COD</option>
        <option value="QRIS">QRIS</option>
        <option value="Transfer">Transfer</option>
      </select>
    </label></p>
    <p><strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
    <button type="submit">Buat Pesanan</button>
  </form>
@endsection