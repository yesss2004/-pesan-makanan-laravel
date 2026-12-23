@extends('layouts.app')
@section('title', 'Login Admin')
@push('head')<meta name="robots" content="noindex, nofollow">@endpush
@push('styles')
<style>
.auth-page{padding:48px 0 24px}.auth-card{max-width:480px;margin:0 auto;background:var(--color-surface);border:1px solid var(--color-line);border-radius:28px;padding:32px;box-shadow:0 10px 30px rgba(74,55,40,.08)}
.kicker{font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:var(--color-ink-soft);margin-bottom:10px}
.auth-title{font:800 32px/1.1 var(--font-body);margin-bottom:8px;color:var(--color-ink)}
.auth-sub{color:var(--color-ink-soft);font-size:15px;margin-bottom:24px;line-height:1.7}
.field{margin-bottom:16px}.field label{display:block;font-size:14px;font-weight:600;margin-bottom:8px;color:var(--color-ink)}
.field input{width:100%;padding:13px 16px;border-radius:14px;border:1px solid #e5ddd6;background:var(--color-field);font:400 15px var(--font-body)}
.field input:focus{outline:3px solid var(--color-yellow-soft);border-color:#d1c7be}
.err{margin-top:8px;color:#A14A42;font-size:13px}
.remember{display:flex;align-items:center;gap:10px;margin:6px 0 22px;font-size:14px;color:var(--color-ink-soft)}.remember input{width:16px;height:16px;accent-color:var(--color-olive)}
.btn{width:100%;padding:14px 20px;border-radius:999px;border:0;background:var(--color-olive);color:#fff;font-size:15px;font-weight:600;cursor:pointer}.btn:hover{background:var(--color-olive-dark)}
.note{margin-top:18px;font-size:13px;color:var(--color-ink-soft);line-height:1.7;text-align:center}
@media (max-width: 640px){.auth-page{padding:28px 0 16px}.auth-card{padding:24px 20px;border-radius:22px}.auth-title{font-size:28px}}
</style>
@endpush
@section('content')
<div class="auth-page"><div class="container"><div class="auth-card">
    <p class="kicker">Area Admin</p>
    <h1 class="auth-title">Masuk Admin</h1>
    <p class="auth-sub">Gunakan akun admin untuk mengelola menu dan pesanan.</p>
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@example.com">@error('email')<p class="err">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">@error('password')<p class="err">{{ $message }}</p>@enderror</div>
        <label class="remember"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}><span>Ingat saya</span></label>
        <button type="submit" class="btn">Masuk ke Dashboard</button>
    </form>
    <p class="note">Demo admin: <strong>admin@example.com</strong> / <strong>password</strong></p>
</div></div></div>
@endsection
