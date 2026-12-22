@extends('layouts.app')

@section('title', 'Login Admin')

@push('head')
<meta name="robots" content="noindex, nofollow">
@endpush

@push('styles')
<style>
    .auth-page { padding: 48px 0 24px; }
    .auth-card {
        max-width: 480px;
        margin: 0 auto;
        background: #fff;
        border: 1px solid #ece7e1;
        border-radius: 28px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(74, 55, 40, 0.08);
    }
    .auth-kicker {
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #6f6258;
        margin-bottom: 10px;
    }
    .auth-title {
        font-family: 'Poppins', sans-serif;
        font-size: 2rem;
        line-height: 1.1;
        margin-bottom: 8px;
        color: #4A3728;
        font-weight: 800;
    }
    .auth-sub { color: #6f6258; font-size: 0.94rem; margin-bottom: 24px; line-height: 1.7; }
    .field { margin-bottom: 16px; }
    .field label { display: block; font-size: 0.86rem; font-weight: 600; margin-bottom: 8px; color: #4A3728; }
    .field input[type="email"],
    .field input[type="password"] {
        width: 100%;
        padding: 13px 16px;
        border-radius: 14px;
        border: 1px solid #e5ddd6;
        background: #FCFAF8;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .field input:focus {
        border-color: #d1c7be;
        box-shadow: 0 0 0 4px rgba(244, 166, 35, 0.12);
    }
    .field-error { margin-top: 8px; color: #A14A42; font-size: 0.82rem; }
    .remember-row { display: flex; align-items: center; gap: 10px; margin: 6px 0 22px; font-size: 0.88rem; color: #6f6258; }
    .remember-row input { width: 16px; height: 16px; accent-color: #7A8B52; }
    .btn-primary {
        width: 100%;
        padding: 14px 20px;
        border-radius: 999px;
        border: none;
        background: #7A8B52;
        color: #fff;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 24px rgba(74,55,40,0.12); background: #667844; }
    .auth-note { margin-top: 18px; font-size: 0.82rem; color: #6f6258; line-height: 1.7; text-align: center; }
    @media (max-width: 640px) {
        .auth-card { padding: 24px 20px; }
        .auth-title { font-size: 1.8rem; }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="container">
        <div class="auth-card">
            <p class="auth-kicker">Area Admin</p>
            <h1 class="auth-title">Masuk Admin</h1>
            <p class="auth-sub">Gunakan akun admin untuk mengelola menu dan pesanan.</p>

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@example.com">
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="btn-primary">Masuk ke Dashboard</button>
            </form>

            <p class="auth-note">Demo admin: <strong>admin@example.com</strong> / <strong>password</strong></p>
        </div>
    </div>
</div>
@endsection
