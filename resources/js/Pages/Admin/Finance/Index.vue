<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import AdminLayout from '../../../Layouts/AdminLayout.vue'

const props = defineProps({ transactions:Array, income:Number, expense:Number, net:Number, margin:Number, pendingCount:Number })
const form = useForm({ description:'', category:'Bahan baku', amount:'' })
const tab = ref('all')
const showForm = ref(false)
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function submit(){ form.post('/admin/finance/expense', { onSuccess: () => { form.reset('description','amount'); showForm.value = false } }) }
const rows = computed(() => (props.transactions||[]).filter(t => tab.value==='all' ? true : t[4]===tab.value))
</script>

<template>
  <Head title="Keuangan" />
  <AdminLayout page="Keuangan" :pending-count="pendingCount || 0">
    <div class="head">
      <div><h1>Keuangan</h1><p>Pemasukan, pengeluaran, dan laba.</p></div>
      <div class="acts">
        <button type="button" class="pri" @click="showForm = !showForm" :aria-expanded="showForm ? 'true':'false'">+ Catat pengeluaran</button>
      </div>
    </div>

    <div class="card" v-show="showForm">
      <form class="form" @submit.prevent="submit">
        <label>Keterangan<input v-model="form.description" required placeholder="Contoh: Beli minyak goreng"></label>
        <label>Kategori
          <select v-model="form.category">
            <option>Bahan baku</option><option>Kemasan</option><option>Gas & listrik</option><option>Ongkos antar</option><option>Lainnya</option>
          </select>
        </label>
        <label>Jumlah (Rp)<input v-model="form.amount" type="number" min="1" required placeholder="50000"></label>
        <button type="submit" class="pri save" :disabled="form.processing">{{ form.processing ? 'Menyimpan...' : 'Simpan' }}</button>
      </form>
      <div v-if="form.errors && Object.keys(form.errors).length" class="err">{{ Object.values(form.errors)[0] }}</div>
    </div>

    <div class="card stats">
      <div class="stat"><span>Pemasukan</span><b>{{ rp(income) }}</b><small class="up">Total pemasukan</small></div>
      <div class="stat"><span>Pengeluaran</span><b>{{ rp(expense) }}</b><small>Total pengeluaran</small></div>
      <div class="stat"><span>Laba bersih</span><b>{{ rp(net) }}</b><small>Margin {{ margin }}%</small></div>
      <div class="stat"><span>Transaksi</span><b>{{ (transactions||[]).length }}</b><small>Riwayat tercatat</small></div>
    </div>

    <div class="two">
      <section class="card panel">
        <div class="row"><h2>Arus kas</h2><div class="legend"><span><i></i>Pemasukan</span><span><i class="muted"></i>Pengeluaran</span></div></div>
        <div class="bars">
          <div v-for="(h,i) in [[104,61],[116,66],[123,69],[143,79]]" :key="i"><i :style="{height:h[0]+'px'}"></i><i class="out" :style="{height:h[1]+'px'}"></i></div>
        </div>
        <div class="axis"><span>Minggu 1</span><span>Minggu 2</span><span>Minggu 3</span><span>Minggu 4</span></div>
      </section>
      <section class="card panel">
        <h2>Ringkasan</h2>
        <div class="pay"><div class="rowline"><span>Pemasukan</span><b>{{ rp(income) }}</b></div><div class="track"><i :style="{width: '100%', background:'var(--color-admin-success)'}"></i></div></div>
        <div class="pay"><div class="rowline"><span>Pengeluaran</span><b>{{ rp(expense) }}</b></div><div class="track"><i :style="{width: (income? Math.min(100, Math.round(expense/income*100)):0) + '%', background:'var(--color-admin-danger)'}"></i></div></div>
        <div class="pay"><div class="rowline"><span>Laba bersih</span><b>{{ rp(net) }}</b></div><div class="track"><i :style="{width: Math.max(0, margin) + '%', background:'var(--color-admin-primary)'}"></i></div></div>
      </section>
    </div>

    <section class="card" style="margin:0">
      <div class="ctitle row">
        <h2>Riwayat transaksi</h2>
        <div class="tabs">
          <button type="button" :aria-pressed="tab==='all'" @click="tab='all'">Semua</button>
          <button type="button" :aria-pressed="tab==='in'" @click="tab='in'">Pemasukan</button>
          <button type="button" :aria-pressed="tab==='out'" @click="tab='out'">Pengeluaran</button>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Waktu</th><th>Keterangan</th><th>Kategori</th><th>Metode</th><th>Jenis</th><th>Jumlah</th></tr></thead>
          <tbody>
            <tr v-for="(t,i) in rows" :key="i">
              <td>{{ t[0] }}</td>
              <td><b>{{ t[1] }}</b></td>
              <td>{{ t[2] }}</td>
              <td>{{ t[3] }}</td>
              <td><span class="pill" :class="t[4]==='in' ? 't-in':'t-out'">{{ t[4]==='in' ? 'Masuk' : 'Keluar' }}</span></td>
              <td :class="t[4]==='in' ? 'in-v':'out-v'">{{ t[4]==='in' ? '+ ' : '− ' }}{{ rp(t[5]) }}</td>
            </tr>
            <tr v-if="!rows.length"><td colspan="6" style="padding:20px;color:var(--color-admin-muted)">Belum ada transaksi.</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </AdminLayout>
</template>

<style scoped>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px;flex-wrap:wrap}
h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em;margin:0;color:var(--color-admin-text)}
.head p{font-size:13px;color:var(--color-admin-muted);margin:4px 0 0}
.acts{display:flex;gap:8px}
.pri{height:36px;padding:0 14px;border-radius:10px;border:0;background:var(--color-admin-primary);color:var(--color-admin-surface);font-size:12px;font-weight:700;cursor:pointer}
.pri:hover{filter:brightness(.95)}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.form{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:end;padding:20px}
.form label{font-size:12px;font-weight:700;color:var(--color-admin-text)}
.form input,.form select{display:block;width:100%;height:40px;margin-top:6px;padding:0 12px;border-radius:10px;border:1px solid var(--color-admin-line);background:var(--color-admin-head);font:400 13px var(--font-admin);color:var(--color-admin-text)}
.save{height:40px}
.err{padding:0 20px 16px;color:var(--color-admin-danger);font-size:13px}
.stats{display:grid;grid-template-columns:repeat(4,1fr)}
.stat{padding:16px 20px;border-left:1px solid var(--color-admin-line)} .stat:first-child{border-left:0}
.stat span{font-size:12px;color:var(--color-admin-muted)} .stat b{display:block;font-size:22px;font-weight:800;letter-spacing:-.02em;color:var(--color-admin-text)}
.stat small{font-size:12px;font-weight:600;color:var(--color-admin-muted)} .up{color:var(--color-admin-success)}
.two{display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px}.two .card{margin:0}.panel{padding:18px 20px}
h2{font-size:15px;font-weight:800;margin:0;color:var(--color-admin-text)}
.row{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.legend{display:flex;gap:16px;font-size:12px;color:var(--color-admin-muted)}
.legend i{display:inline-block;width:8px;height:8px;border-radius:2px;margin-right:6px;background:var(--color-admin-primary)}
.legend i.muted{background:var(--color-admin-muted);opacity:.45}
.bars{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;height:170px;margin-top:16px;border-bottom:1px solid var(--color-admin-line)}
.bars div{display:flex;justify-content:center;align-items:flex-end;gap:6px}
.bars i{width:28px;border-radius:6px 6px 0 0;background:var(--color-admin-primary)}
.bars i.out{background:var(--color-admin-muted);opacity:.45}
.axis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;text-align:center;font-size:11px;color:var(--color-admin-muted);padding-top:6px}
.pay{margin-top:14px}.rowline{display:flex;justify-content:space-between;font-size:13px;color:var(--color-admin-text)} .rowline b{font-weight:800}
.track{height:6px;margin-top:6px;border-radius:99px;background:var(--color-admin-line)} .track i{display:block;height:6px;border-radius:99px}
.ctitle{padding:0 20px;min-height:56px}
.tabs{display:flex;gap:2px;padding:3px;border:1px solid var(--color-admin-line);border-radius:10px}
.tabs button{height:28px;padding:0 12px;border:0;border-radius:7px;background:none;font-size:12px;font-weight:700;color:var(--color-admin-muted);cursor:pointer}
.tabs button[aria-pressed=true]{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.table-wrap{overflow:auto}
table{width:100%;min-width:860px;table-layout:fixed;border-collapse:collapse;font-size:13px}
th,td{padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line)}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)} td{height:56px;color:var(--color-admin-text)}
.pill{display:inline-block;min-width:110px;padding:4px 0;text-align:center;border-radius:999px;font-size:12px;font-weight:700}
.pill::before{content:"";display:inline-block;width:6px;height:6px;margin-right:6px;vertical-align:2px;border-radius:50%;background:currentColor}
.t-in{background:var(--color-admin-success-soft);color:var(--color-admin-success)} .t-out{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
td.in-v{font-weight:800;color:var(--color-admin-success)} td.out-v{font-weight:800;color:var(--color-admin-danger)}
@media (max-width:1000px){.stats{grid-template-columns:repeat(2,1fr)}.stat:nth-child(3){border-left:0;border-top:1px solid var(--color-admin-line)}.stat:nth-child(4){border-top:1px solid var(--color-admin-line)}.two{grid-template-columns:1fr}.form{grid-template-columns:1fr}}
@media (max-width:640px){.stats{grid-template-columns:1fr}.stat{border-left:0 !important;border-top:1px solid var(--color-admin-line)}.stat:first-child{border-top:0}}
</style>