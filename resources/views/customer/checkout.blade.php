@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
<style>
    .page { padding: 32px 0 24px; }
    .page-head { margin-bottom: 24px; }
    .kicker { font-size: 0.76rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .title { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; color: var(--ink); margin-bottom: 8px; }
    .sub { color: var(--ink-muted); }
    .checkout-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 0.9fr); gap: 24px; align-items: start; }
    .panel { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 24px; box-shadow: var(--shadow-soft); }
    .panel-title { font-family: 'Playfair Display', Georgia, serif; font-size: 1.6rem; margin-bottom: 18px; color: var(--ink); }
    .field { margin-bottom: 16px; }
    .field label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 8px; color: var(--ink); }
    .field input, .field select, .field textarea {
        width: 100%; padding: 13px 14px; border-radius: 12px; border: 1px solid var(--line); background: #FCFAF8; font: inherit; outline: none;
    }
    .field input:focus, .field select:focus, .field textarea:focus { border-color: #d1c7be; box-shadow: 0 0 0 4px rgba(232,207,194,0.18); }
    .field-error { margin-top: 8px; color: #A14A42; font-size: 0.8rem; }
    .btn-primary { display: inline-flex; justify-content: center; align-items: center; width: 100%; padding: 14px 20px; border-radius: 999px; border: none; background: var(--ink); color: #fff; font-weight: 600; cursor: pointer; margin-top: 8px; }
    .btn-primary:hover { opacity: 0.92; }
    .summary-item { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid #efeae5; font-size: 0.92rem; }
    .summary-item:last-of-type { border-bottom: none; }
    .summary-name { color: var(--ink); font-weight: 500; }
    .summary-meta { color: var(--ink-muted); font-size: 0.82rem; margin-top: 3px; }
    .summary-total { display: flex; justify-content: space-between; gap: 12px; padding-top: 16px; margin-top: 8px; border-top: 1px solid #ece7e1; font-weight: 700; color: var(--ink); font-size: 1.05rem; }
    .errors-box { background: #fbf3f2; border: 1px solid #f0ddda; color: #8a4b42; border-radius: 16px; padding: 14px 16px; margin-bottom: 18px; }
    .errors-box ul { margin: 8px 0 0; padding-left: 18px; }
    @media (max-width: 900px) { .checkout-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="page">
    <div class="container">
        <div class="page-head">
            <p class="kicker">Langkah Terakhir</p>
            <h1 class="title">Checkout</h1>
            <p class="sub">Lengkapi data pemesan untuk menyelesaikan pesanan.</p>
        </div>

        <div class="checkout-grid">
            <div class="panel">
                <h2 class="panel-title">Data Pemesan</h2>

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

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="customer_name">Nama pemesan</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="120" placeholder="Nama lengkap">
                        @error('customer_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="phone">No. HP</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required maxlength="30" placeholder="08xxxxxxxxxx">
                        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="address_or_table">Alamat / Nomor Meja</label>
                        <input type="text" id="address_or_table" name="address_or_table" value="{{ old('address_or_table') }}" required maxlength="255" placeholder="Contoh: Meja 5 / Alamat pengiriman">
                        @error('address_or_table') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="payment_method">Metode pembayaran</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">-- Pilih metode --</option>
                            @foreach(['COD', 'QRIS', 'Transfer'] as $method)
                                <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                        @error('payment_method') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-primary">Buat Pesanan</button>
                </form>
            </div>

            <div class="panel">
                <h2 class="panel-title">Ringkasan Pesanan</h2>
                @foreach($cart as $item)
                    <div class="summary-item">
                        <div>
                            <p class="summary-name">{{ $item['name'] }}</p>
                            <p class="summary-meta">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            @if(!empty($item['notes']))
                                <p class="summary-meta">Catatan: {{ $item['notes'] }}</p>
                            @endif
                        </div>
                        <div style="font-weight:600; color:var(--ink); white-space:nowrap;">
                            Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
                <div class="summary-total">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection