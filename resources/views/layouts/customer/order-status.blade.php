@extends('layouts.app')
@section('content')
  <h2>Status Pesanan: {{ $order->order_code }}</h2>
  <p>Pemesan: {{ $order->customer_name }} | Status: <strong>{{ strtoupper($order->status) }}</strong></p>
  <ul>
    @foreach($order->items as $item)
      <li>{{ $item->menu->name }} x{{ $item->quantity }} — Rp {{ number_format($item->price_at_time * $item->quantity, 0, ',', '.') }}</li>
    @endforeach
  </ul>
  <p><strong>Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
@endsection