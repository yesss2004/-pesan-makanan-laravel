<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: '',
  remember: true,
})

function submit() {
  form.post('/admin/login', {
    onFinish: () => form.reset('password'),
  })
}
</script>

<template>
  <Head title="Login Admin" />
  <div class="page">
    <main class="left">
      <div class="form-wrap">
        <div class="brand">
          <img src="/images/menus/Logo.jpeg" alt="Logo Dapur Cerita" class="brand-logo">
          <span class="brand-name">Dapur Cerita</span>
        </div>

        <h1>Masuk ke akun admin</h1>
        <p class="sub">Selamat datang kembali! Masuk dengan email.</p>

        <form @submit.prevent="submit">
          <label class="label" for="email">Email</label>
          <input id="email" v-model="form.email" class="f" type="email" placeholder="Example@email.com" autocomplete="email" required>

          <label class="label" for="password">Password</label>
          <input id="password" v-model="form.password" class="f" type="password" placeholder="*******" autocomplete="current-password" required>

          <div v-if="form.errors.email" class="err">{{ form.errors.email }}</div>

          <label class="remember">
            <input type="checkbox" v-model="form.remember" class="remember-input">
            <span class="remember-box" aria-hidden="true">
              <svg width="11" height="11" viewBox="0 0 12 12" fill="none"><path d="M2 6.5 4.8 9 10 3.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span>Ingat saya</span>
          </label>

          <button type="submit" class="btn-olive" :disabled="form.processing">
            {{ form.processing ? 'Memproses...' : 'Masuk' }}
          </button>
        </form>

        <div class="or"><i></i>Atau pilih metode lain untuk masuk<i></i></div>

        <div class="socials">
          <div class="soc">
            <img src="https://doop.folkastudio.com/icons/iconify/logos/google-icon.svg" alt="" style="width:22px;height:22px">
            Google
          </div>
          <div class="soc">
            <img src="https://doop.folkastudio.com/icons/iconify/logos/facebook.svg" alt="" style="width:22px;height:22px">
            Facebook
          </div>
        </div>

        <p class="back">Bukan admin? <Link href="/" class="back-link">Kembali ke beranda</Link></p>
        <p class="demo">Demo: <strong>admin@example.com</strong> / <strong>password</strong></p>
      </div>
    </main>

    <aside class="right">
      <img src="/images/menus/risol-mayo.jpg" alt="Risol mayo renyah dengan isian lumer" class="hero-photo">
      <svg class="hero-decor" width="640" height="880" viewBox="0 0 640 880" fill="none" aria-hidden="true">
        <defs>
          <filter id="s" x="-60%" y="-20%" width="220%" height="140%"><feGaussianBlur stdDeviation="11"></feGaussianBlur></filter>
          <radialGradient id="g"><stop offset="0" stop-color="#F4A623" stop-opacity=".38"></stop><stop offset="1" stop-color="#F4A623" stop-opacity="0"></stop></radialGradient>
        </defs>
        <ellipse cx="470" cy="0" rx="340" ry="250" fill="url(#g)"></ellipse>
        <g filter="url(#s)" stroke="#fff" stroke-linecap="round">
          <path d="M300 360C250 300 350 260 310 190S280 90 340 40" stroke-width="22" opacity=".16"></path>
          <path d="M350 370C400 310 300 250 360 180S390 100 350 30" stroke-width="14" opacity=".2"></path>
          <path d="M270 390C230 330 290 290 262 240S250 180 275 140" stroke-width="10" opacity=".13"></path>
        </g>
        <g fill="#F4A623">
          <circle cx="96" cy="250" r="3"></circle><circle cx="140" cy="318" r="2"></circle><circle cx="72" cy="380" r="4" opacity=".6"></circle>
          <circle cx="520" cy="214" r="3.5"></circle><circle cx="560" cy="300" r="2"></circle><circle cx="498" cy="340" r="4.5" opacity=".7"></circle>
          <circle cx="182" cy="196" r="2" opacity=".7"></circle><circle cx="436" cy="150" r="2.5" opacity=".8"></circle><circle cx="590" cy="410" r="3" opacity=".8"></circle>
          <circle cx="46" cy="178" r="2" opacity=".5"></circle><circle cx="220" cy="286" r="1.6"></circle><circle cx="452" cy="272" r="1.6"></circle>
        </g>
      </svg>
      <div class="dots" aria-hidden="true">
        <i></i><i class="active"></i><i></i>
      </div>
    </aside>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  min-height: 100vh;
  width: 100%;
  background: var(--color-surface);
  color: var(--color-ink);
  font-family: var(--font-body);
  line-height: 1.5;
}
.left {
  width: 50%;
  min-width: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 24px;
  background: var(--color-surface);
}
.form-wrap {
  width: 400px;
  max-width: 100%;
}
.brand {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-bottom: 40px;
}
.brand-logo {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  object-fit: cover;
  border: 1px solid var(--color-line);
}
.brand-name {
  font: 800 28px/1 var(--font-display);
  color: var(--color-olive);
  letter-spacing: -.02em;
}
h1 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 6px;
  color: var(--color-ink);
}
.sub {
  font-size: 14px;
  color: var(--color-ink-soft);
  margin: 0 0 30px;
}
.label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 6px;
  color: var(--color-ink);
}
.f {
  width: 100%;
  height: 54px;
  display: block;
  padding: 0 18px;
  border-radius: 12px;
  border: 1px solid var(--color-line);
  background: var(--color-field);
  margin-bottom: 14px;
  font-size: 14px;
  color: var(--color-ink);
  outline: none;
}
.f::placeholder { color: var(--color-ink-soft); }
.f:focus {
  border-color: var(--color-olive);
}
.err {
  margin: -4px 0 14px;
  color: #a4332a;
  font-size: 13px;
  font-weight: 600;
}
.remember {
  display: inline-flex;
  gap: 10px;
  align-items: center;
  margin: 2px 0 22px;
  font-size: 13px;
  color: var(--color-ink-soft);
  cursor: pointer;
  user-select: none;
}
.remember-input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}
.remember-box {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  background: #fff;
  border: 1px solid var(--color-line);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex: none;
}
.remember-input:checked + .remember-box {
  background: var(--color-olive);
  border-color: var(--color-olive);
}
.remember-input:focus-visible + .remember-box {
  outline: 2px solid rgba(122,139,82,.35);
  outline-offset: 2px;
}
.btn-olive {
  width: 100%;
  height: 54px;
  border: 0;
  border-radius: 12px;
  background: var(--color-olive);
  color: #fff;
  font: 600 15px/1.6 var(--font-body);
  cursor: pointer;
}
.btn-olive:disabled { opacity: .75; cursor: default; }
.or {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  font-size: 12px;
  color: var(--color-ink-soft);
  margin: 20px 0 18px;
}
.or i {
  width: 60px;
  height: 1px;
  background: var(--color-line);
  flex: none;
}
.socials {
  display: flex;
  justify-content: space-around;
  padding: 0 24px;
}
.soc {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  font-weight: 600;
  color: var(--color-ink);
}
.back {
  margin-top: 30px;
  font-size: 13px;
  color: var(--color-ink-soft);
  text-align: center;
}
.back-link {
  color: var(--color-olive-dark);
  font-weight: 600;
  text-decoration: underline;
}
.demo {
  margin-top: 8px;
  font-size: 12px;
  color: var(--color-ink-soft);
  text-align: center;
}
.right {
  position: relative;
  width: 50%;
  min-width: 0;
  min-height: 880px;
  overflow: hidden;
  background: #000;
}
.hero-photo {
  position: absolute;
  left: -40px;
  bottom: 80px;
  width: 720px;
  max-width: none;
  -webkit-mask-image: linear-gradient(to bottom, transparent, #000 22%, #000 84%, transparent);
  mask-image: linear-gradient(to bottom, transparent, #000 22%, #000 84%, transparent);
}
.hero-decor {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
}
.dots {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 44px;
  display: flex;
  justify-content: center;
  gap: 12px;
}
.dots i {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: rgba(255,255,255,.55);
}
.dots i.active {
  width: 14px;
  height: 14px;
  margin-top: -2px;
  background: #fff;
}
/* Tablet (Doop Tablet 5 — Login Admin) */
@media (max-width: 1000px) {
  .page { flex-direction: column; min-height: 100vh; }
  .right { order: -1; width: 100%; height: 440px; min-height: 440px; }
  .hero-photo { inset: 0; left: 0; bottom: 0; width: 100%; height: 100%; object-fit: cover; -webkit-mask-image: none; mask-image: none; }
  .hero-decor, .dots, .remember, .or, .demo { display: none; }
  .left { width: 100%; padding: 36px 24px 40px; }
  .form-wrap { width: 480px; }
  .brand { margin-bottom: 22px; }
  .brand-logo { width: 52px; height: 52px; }
  .brand-name { font: 800 28px/1 var(--font-display); }
  h1 { font-size: 24px; }
  .sub { font-size: 14px; margin-bottom: 18px; }
  .f { height: 54px; padding: 0 18px; margin-bottom: 14px; }
  .err { margin: -6px 0 10px; }
  .btn-olive { height: 54px; margin-top: 8px; }
  .socials { justify-content: center; gap: 60px; margin-top: 22px; padding: 0; }
  .soc img { width: 22px; height: 22px; }
  .back { margin-top: 22px; }
}
/* Mobile (Doop Mobile 5 — Login Admin) */
@media (max-width: 600px) {
  .right { height: 250px; min-height: 250px; }
  .left { position: relative; z-index: 1; margin-top: -24px; padding: 24px 24px 40px; border-radius: 24px 24px 0 0; }
  .form-wrap { width: 100%; }
  .brand { gap: 10px; margin-bottom: 16px; }
  .brand-logo { width: 40px; height: 40px; }
  .brand-name { font: 800 22px/1 var(--font-display); }
  h1 { font-size: 20px; }
  .sub { font-size: 13px; margin-bottom: 14px; }
  .f { height: 50px; padding: 0 16px; margin-bottom: 12px; }
  .btn-olive { height: 50px; margin-top: 6px; }
  .socials { gap: 40px; margin-top: 18px; }
  .soc img { width: 20px; height: 20px; }
  .back { margin-top: 18px; }
}
</style>
