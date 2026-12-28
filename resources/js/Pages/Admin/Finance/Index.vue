<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../../Layouts/AdminLayout.vue'
const props = defineProps({ transactions:Array, income:Number, expense:Number, net:Number, margin:Number })
const form = useForm({ description:'', category:'Bahan baku', amount:'' })
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function submit(){ form.post('/admin/finance/expense', { onSuccess: () => form.reset('description','amount') }) }
</script>
<template>
  <Head title="Keuangan" />
  <AdminLayout page="Keuangan" :pending-count="0">
    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:24px">
      <div class="card"><p class="label">Pemasukan</p><p class="value">{{ rp(income) }}</p></div>
      <div class="card"><p class="label">Pengeluaran</p><p class="value">{{ rp(expense) }}</p></div>
      <div class="card"><p class="label">Bersih</p><p class="value">{{ rp(net) }}</p></div>
      <div class="card"><p class="label">Margin</p><p class="value">{{ margin }}%</p></div>
    </div>
    <div style="display:grid;grid-template-columns:360px minmax(0,1fr);gap:20px;align-items:start">
      <div class="card">
        <h2 style="font-size:18px;font-weight:800;margin-bottom:16px">Catat Pengeluaran</h2>
        <form @submit.prevent="submit">
          <label class="f">Keterangan<input v-model="form.description" required></label>
          <label class="f">Kategori
            <select v-model="form.category">
              <option>Bahan baku</option><option>Kemasan</option><option>Gas & listrik</option><option>Lainnya</option>
            </select>
          </label>
          <label class="f">Jumlah (Rp)<input v-model="form.amount" type="number" min="1" required></label>
          <div v-if="form.errors.amount" style="margin-bottom:10px;color:#b91c1c;font-size:13px">{{ form.errors.amount }}</div>
          <button class="btn" type="submit" :disabled="form.processing">Simpan</button>
        </form>
      </div>
      <div class="card">
        <h2 style="font-size:18px;font-weight:800;margin-bottom:16px">Transaksi</h2>
        <div style="overflow:auto">
          <table style="width:100%;border-collapse:collapse;font-size:14px">
            <thead><tr style="text-align:left;color:var(--color-admin-muted)"><th style="padding:10px 8px">Waktu</th><th style="padding:10px 8px">Keterangan</th><th style="padding:10px 8px">Kategori</th><th style="padding:10px 8px">Metode</th><th style="padding:10px 8px">Jumlah</th></tr></thead>
            <tbody>
              <tr v-for="(t,i) in transactions" :key="i" style="border-top:1px solid var(--color-admin-line)">
                <td style="padding:10px 8px">{{ t[0] }}</td><td style="padding:10px 8px">{{ t[1] }}</td><td style="padding:10px 8px">{{ t[2] }}</td><td style="padding:10px 8px">{{ t[3] }}</td>
                <td style="padding:10px 8px;font-weight:700" :style="{color: t[4]==='in' ? '#166534' : '#b91c1c'}">{{ t[4]==='in' ? '+' : '-' }}{{ rp(t[5]) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
<style scoped>
.card{background:#fff;border:1px solid var(--color-admin-line);border-radius:16px;padding:20px}
.label{font-size:13px;color:var(--color-admin-muted);margin-bottom:8px}
.value{font-size:28px;font-weight:800;color:var(--color-admin-text)}
.f{display:block;font-size:13px;font-weight:600;margin-bottom:12px}
.f input,.f select{display:block;width:100%;margin-top:6px;padding:12px 14px;border-radius:10px;border:1px solid var(--color-admin-line);background:#fff;font:inherit}
.btn{padding:12px 18px;border:0;border-radius:10px;background:var(--color-admin-primary);color:#fff;font-weight:700;cursor:pointer}
@media (max-width:1000px){div[style*="grid-template-columns:repeat(4"]{grid-template-columns:repeat(2,minmax(0,1fr)) !important}div[style*="grid-template-columns:360px"]{grid-template-columns:1fr !important}}
</style>

