<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'
const form = useForm({ email:'', password:'', remember:false })
function submit(){ form.post('/login', { onFinish: () => form.reset('password') }) }
</script>
<template>
  <Head title="Masuk" />
  <CustomerLayout>
    <main style="max-width:520px;margin:40px auto;padding:0 16px 60px">
      <div style="background:#fff;border:1px solid var(--color-line);border-radius:24px;padding:32px">
        <h1 style="font:800 36px/1.1 var(--font-display);color:var(--color-olive);margin-bottom:8px">Masuk</h1>
        <p style="color:var(--color-ink-soft);margin-bottom:24px">Masuk ke akun kamu.</p>
        <form @submit.prevent="submit">
          <label style="display:block;font-size:14px;font-weight:600;margin-bottom:14px">Email
            <input v-model="form.email" type="email" required style="display:block;width:100%;margin-top:8px;padding:14px 16px;border-radius:12px;border:1.5px solid var(--color-line);background:var(--color-field)">
            <span v-if="form.errors.email" style="display:block;margin-top:6px;color:#a4332a;font-size:13px">{{ form.errors.email }}</span>
          </label>
          <label style="display:block;font-size:14px;font-weight:600;margin-bottom:14px">Password
            <input v-model="form.password" type="password" required style="display:block;width:100%;margin-top:8px;padding:14px 16px;border-radius:12px;border:1.5px solid var(--color-line);background:var(--color-field)">
          </label>
          <label style="display:flex;gap:10px;align-items:center;font-size:14px;color:var(--color-ink-soft);margin-bottom:20px"><input type="checkbox" v-model="form.remember"> Ingat saya</label>
          <button type="submit" :disabled="form.processing" style="width:100%;padding:16px;border:0;border-radius:999px;background:var(--color-ink);color:#fff;font-weight:700;font-size:16px">{{ form.processing ? 'Memproses...' : 'Masuk' }}</button>
        </form>
      </div>
    </main>
  </CustomerLayout>
</template>
