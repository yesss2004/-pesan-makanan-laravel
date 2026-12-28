<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
const form = useForm({ email:'', password:'', remember:false })
function submit(){ form.post('/admin/login', { onFinish: () => form.reset('password') }) }
</script>
<template>
  <Head title="Login Admin" />
  <div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--color-bg);padding:24px;font-family:var(--font-body)">
    <div style="width:min(440px,100%);background:#fff;border:1px solid var(--color-line);border-radius:24px;padding:32px">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <img src="/images/menus/Logo.jpeg" alt="Logo Dapur Cerita" style="width:52px;height:52px;border-radius:50%;object-fit:cover">
        <span style="font:800 28px/1 var(--font-display);color:var(--color-olive)">Dapur Cerita</span>
      </div>
      <h1 style="font-size:24px;font-weight:700;margin-bottom:6px;color:var(--color-ink)">Masuk ke akun admin</h1>
      <p style="font-size:14px;color:var(--color-ink-soft);margin-bottom:24px">Selamat datang kembali! Masuk dengan email.</p>
      <form @submit.prevent="submit">
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">Email</label>
        <input v-model="form.email" type="email" placeholder="admin@dapurcerita.com" required style="width:100%;height:50px;padding:0 16px;border-radius:12px;border:1px solid var(--color-line);background:var(--color-field);margin-bottom:14px;font-size:14px">
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">Password</label>
        <input v-model="form.password" type="password" placeholder="Password" required style="width:100%;height:50px;padding:0 16px;border-radius:12px;border:1px solid var(--color-line);background:var(--color-field);margin-bottom:10px;font-size:14px">
        <div v-if="form.errors.email" style="margin-bottom:12px;color:#a4332a;font-size:13px;font-weight:600">{{ form.errors.email }}</div>
        <label style="display:flex;gap:10px;align-items:center;margin:2px 0 20px;font-size:13px;color:var(--color-ink-soft)"><input type="checkbox" v-model="form.remember"> Ingat saya</label>
        <button type="submit" :disabled="form.processing" style="width:100%;height:50px;border:0;border-radius:12px;background:var(--color-olive);color:#fff;font-weight:700;font-size:15px;cursor:pointer">{{ form.processing ? 'Memproses...' : 'Masuk' }}</button>
      </form>
      <p style="margin-top:20px;font-size:13px;color:var(--color-ink-soft);text-align:center">Bukan admin? <Link href="/" style="color:var(--color-olive-dark);font-weight:600;text-decoration:underline">Kembali ke beranda</Link></p>
      <p style="margin-top:8px;font-size:12px;color:var(--color-ink-soft);text-align:center">Demo: <strong>admin@dapurcerita.com</strong> / <strong>Rahasia123</strong></p>
    </div>
  </div>
</template>
