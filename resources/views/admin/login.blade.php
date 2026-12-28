<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin - Dapur Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@400;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --color-surface:#ffffff;--color-ink:#4A3728;--color-ink-soft:#6f6258;
            --color-line:#ece7e1;--color-field:#FCFAF8;--color-olive:#7A8B52;
            --color-olive-dark:#667844;--color-yellow:#F4A623;
            --font-body:'Poppins', system-ui, sans-serif;--font-display:'Parkinsans', sans-serif;
        }
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        body{font-family:var(--font-body);background:var(--color-surface);color:var(--color-ink);line-height:1.5}
        button{font:inherit;color:inherit;cursor:pointer}
        .split{display:flex;min-height:100vh;width:100%}
        main{width:640px;flex:1 1 640px;display:flex;align-items:center;justify-content:center;padding:40px 24px}
        .box{width:400px;max-width:100%}
        .brand{display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:40px}
        .brand img{width:56px;height:56px;border-radius:50%;object-fit:cover;border:1px solid var(--color-line)}
        .brand span{font:800 28px/1 var(--font-display);color:var(--color-olive);letter-spacing:-.02em}
        h1{font-size:24px;font-weight:700;margin-bottom:6px}
        .sub{font-size:14px;color:var(--color-ink-soft);margin-bottom:30px}
        label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
        .f{height:54px;display:flex;align-items:center;padding:0 18px;border-radius:12px;border:1px solid var(--color-line);background:var(--color-field);margin-bottom:14px;font-size:14px;color:var(--color-ink-soft)}
        .f input{flex:1;min-width:0;width:100%;height:100%;border:0;outline:0;background:transparent;font:400 14px var(--font-body);color:var(--color-ink)}
        .f input::placeholder{color:var(--color-ink-soft);opacity:1}
        .f:focus-within{border-color:var(--color-olive)}
        .err{margin:-6px 0 10px;color:#A14A42;font-size:12px}
        .remember{display:flex;gap:10px;align-items:center;margin:2px 0 22px;font-size:13px;color:var(--color-ink-soft);cursor:pointer}
        .remember input{appearance:none;-webkit-appearance:none;width:16px;height:16px;flex:none;border-radius:4px;background:var(--color-olive);cursor:pointer;position:relative}
        .remember input:checked::after{content:"";position:absolute;left:4px;top:1px;width:5px;height:9px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg)}
        .remember input:not(:checked){background:transparent;border:1.5px solid var(--color-line)}
        .btn{display:flex;align-items:center;justify-content:center;width:100%;height:54px;border:0;border-radius:12px;background:var(--color-olive);color:var(--color-surface);font:600 15px/1.6 var(--font-body)}
        .btn:hover{background:var(--color-olive-dark)}
        .or{display:flex;align-items:center;justify-content:center;gap:12px;font-size:12px;color:var(--color-ink-soft);margin:20px 0 18px}
        .or i{width:60px;height:1px;background:var(--color-line)}
        .soc{display:flex;justify-content:space-around;padding:0 24px}
        .soc span{display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600}
        .soc img{width:22px;height:22px}
        .back{margin-top:30px;font-size:13px;color:var(--color-ink-soft);text-align:center}
        .back a{color:var(--color-olive-dark);font-weight:600;text-decoration:underline}
        .demo{margin-top:8px;font-size:12px;color:var(--color-ink-soft);text-align:center}
        aside{position:relative;width:640px;flex:1 1 640px;height:880px;min-height:100vh;overflow:hidden;background:#000}
        aside>img{position:absolute;left:-40px;bottom:80px;width:720px;max-width:none;-webkit-mask-image:linear-gradient(to bottom,transparent,#000 22%,#000 84%,transparent);mask-image:linear-gradient(to bottom,transparent,#000 22%,#000 84%,transparent)}
        aside>svg{position:absolute;inset:0;width:640px;height:880px;pointer-events:none}
        .dots{position:absolute;left:0;right:0;bottom:44px;display:flex;justify-content:center;gap:12px}
        .dots i{width:10px;height:10px;border-radius:50%;background:rgba(255,255,255,.55)}
        .dots i.on{width:14px;height:14px;margin-top:-2px;background:#fff}
        @media (max-width: 900px){.split{flex-direction:column}main,aside{width:100%;flex:none}aside{min-height:360px;height:360px}aside>img{width:min(720px,110%);left:50%;transform:translateX(-50%)}aside>svg{width:100%;height:100%}}
        @media (max-width: 520px){main{padding:32px 20px}.brand{margin-bottom:28px}}
    </style>
</head>
<body>
<div class="split">
    <main>
        <div class="box">
            <div class="brand">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Dapur Cerita">
                <span>Dapur Cerita</span>
            </div>
            <h1>Masuk ke akun admin</h1>
            <p class="sub">Selamat datang kembali! Masuk dengan email.</p>
            <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
                @csrf
                <label for="email">Email</label>
                <div class="f"><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="Example@email.com"></div>
                @error('email')<p class="err">{{ $message }}</p>@enderror
                <label for="password">Password</label>
                <div class="f"><input type="password" id="password" name="password" required autocomplete="current-password" placeholder="*******"></div>
                @error('password')<p class="err">{{ $message }}</p>@enderror
                <label class="remember"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} checked><span>Ingat saya</span></label>
                <button type="submit" class="btn">Masuk</button>
            </form>
            <div class="or"><i></i>Atau pilih metode lain untuk masuk<i></i></div>
            <div class="soc">
                <span><img src="https://doop.folkastudio.com/icons/iconify/logos/google-icon.svg" alt="">Google</span>
                <span><img src="https://doop.folkastudio.com/icons/iconify/logos/facebook.svg" alt="">Facebook</span>
            </div>
            <p class="back">Bukan admin? <a href="{{ route('home') }}">Kembali ke beranda</a></p>
            <p class="demo">Demo: <strong>admin@example.com</strong> / <strong>password</strong></p>
        </div>
    </main>
    <aside>
        <img src="{{ asset('images/menus/risol-mayo.jpg') }}" alt="Risol mayo renyah dengan isian lumer">
        <svg viewBox="0 0 640 880" fill="none" aria-hidden="true">
            <defs><filter id="s" x="-60%" y="-20%" width="220%" height="140%"><feGaussianBlur stdDeviation="11"/></filter><radialGradient id="g"><stop offset="0" stop-color="#F4A623" stop-opacity=".38"/><stop offset="1" stop-color="#F4A623" stop-opacity="0"/></radialGradient></defs>
            <ellipse cx="470" cy="0" rx="340" ry="250" fill="url(#g)"/>
            <g filter="url(#s)" stroke="#fff" stroke-linecap="round">
                <path d="M300 360C250 300 350 260 310 190S280 90 340 40" stroke-width="22" opacity=".16"/>
                <path d="M350 370C400 310 300 250 360 180S390 100 350 30" stroke-width="14" opacity=".2"/>
                <path d="M270 390C230 330 290 290 262 240S250 180 275 140" stroke-width="10" opacity=".13"/>
            </g>
            <g fill="#F4A623"><circle cx="96" cy="250" r="3"/><circle cx="140" cy="318" r="2"/><circle cx="72" cy="380" r="4" opacity=".6"/><circle cx="520" cy="214" r="3.5"/><circle cx="560" cy="300" r="2"/><circle cx="498" cy="340" r="4.5" opacity=".7"/><circle cx="182" cy="196" r="2" opacity=".7"/><circle cx="436" cy="150" r="2.5" opacity=".8"/><circle cx="590" cy="410" r="3" opacity=".8"/><circle cx="46" cy="178" r="2" opacity=".5"/><circle cx="220" cy="286" r="1.6"/><circle cx="452" cy="272" r="1.6"/></g>
        </svg>
        <div class="dots"><i></i><i class="on"></i><i></i></div>
    </aside>
</div>
</body>
</html>
