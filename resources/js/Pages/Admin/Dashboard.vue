<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import AdminLayout from '../../Layouts/AdminLayout.vue'

const props = defineProps({
  todayOrders: Number,
  todayRevenue: Number,
  menuCount: Number,
  latestOrders: Array,
  pendingCount: Number,
  cookingCount: Number,
  readyCount: Number,
})

function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
const statusLabel = { pending:'Baru', cooking:'Disiapkan', ready:'Diantar', completed:'Selesai', cancelled:'Ditolak' }
const statusClass = { pending:'baru', cooking:'disiapkan', ready:'diantar', completed:'selesai', cancelled:'ditolak' }
function nextAction(s){
  if (s==='pending') return { status:'cooking', label:'Terima', cls:'ok' }
  if (s==='cooking') return { status:'ready', label:'Antar pesanan', cls:'pri' }
  if (s==='ready') return { status:'completed', label:'Selesaikan', cls:'ok' }
  return null
}
function setStatus(order, status){
  router.patch(`/admin/orders/${order.id}/status`, { status }, { preserveScroll:true })
}
const rows = computed(() => (props.latestOrders || []).slice(0,10))
const bars = [52,58,49,62,70,66,57,61,73,68,64,77,71,69,82,75,70,66,79,84,88,80,93,104,98,112,101,118,109,105]
const chart = computed(() => {
  let c=''; let p='';
  bars.forEach((v,i)=>{
    const x=8+i*31.5, y=165-v*1.3, hot=i>=20
    c += `<rect x="${x}" y="${y}" width="6" height="${168-y}" rx="3" fill="var(${hot?'--color-admin-chart':'--color-admin-line'})" opacity="${hot?'.3':'1'}"/>`
    p += (i?'L':'M') + (x+3) + ' ' + (y-6)
  })
  return c + `<path d="${p}" fill="none" stroke="var(--color-admin-chart)" stroke-width="2" stroke-linejoin="round"/>`
})
</script>

<template>
  <Head title="Dashboard" />
  <AdminLayout page="Ringkasan" :pending-count="pendingCount">
    <div class="head">
      <div>
        <h1>Ringkasan Toko</h1>
        <p>Penjualan dan pesanan hari ini — pantau pesanan yang masuk.</p>
      </div>
      <div class="sound" aria-hidden="true">Bunyi notifikasi: Aktif</div>
    </div>

    <div class="card stats">
      <div class="stat"><div><span>Pendapatan hari ini</span><b>{{ rp(todayRevenue) }}</b></div><svg viewBox="0 0 64 28"><path d="M1 23 9 18l7 3 8-9 8 5 8-10 9 4 13-9"></path></svg></div>
      <div class="stat"><div><span>Pesanan baru</span><b>{{ pendingCount }}</b></div><svg viewBox="0 0 64 28"><path d="M1 20 10 22l8-8 9 4 9-7 8 6 9-12 9 3"></path></svg></div>
      <div class="stat"><div><span>Disiapkan</span><b>{{ cookingCount }}</b></div><svg viewBox="0 0 64 28"><path d="M1 18 9 12l9 9 8-6 9 2 8-10 9 6 10-7"></path></svg></div>
      <div class="stat"><div><span>Diantar</span><b>{{ readyCount }}</b></div><svg viewBox="0 0 64 28"><path d="M1 24 11 17l8 3 8-7 10 4 8-9 8 3 9-8"></path></svg></div>
    </div>

    <section class="card chart">
      <div class="top">
        <div><small>Grafik pendapatan</small><big>{{ rp(todayRevenue) }}<em>hari ini</em></big></div>
        <div class="seg"><span>7 hari</span><span class="on">30 hari</span><span>3 bulan</span></div>
      </div>
      <svg class="chart-svg" viewBox="0 0 930 170" preserveAspectRatio="none" v-html="chart"></svg>
      <div class="axis"><span>25 Nov</span><span>2 Des</span><span>9 Des</span><span>16 Des</span><span>24 Des</span></div>
    </section>

    <section class="card" style="margin-bottom:0">
      <div class="ctitle"><h2>Pesanan terbaru</h2><Link href="/admin/orders">Lihat semua pesanan &rarr;</Link></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <tr v-for="o in rows" :key="o.id">
              <td><b>{{ o.order_code }}</b><small>{{ new Date(o.created_at).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}) }}</small></td>
              <td>{{ o.customer_name }}<small>{{ o.address_or_table || '-' }}</small></td>
              <td>{{ (o.items||[]).map(it => `${it.quantity} Ã— ${it.menu?.name || 'Menu'}`).join(', ') || '-' }}</td>
              <td><b>{{ rp(o.total_price) }}</b></td>
              <td><span class="pill" :class="statusClass[o.status] || 'baru'">{{ statusLabel[o.status] || o.status }}</span></td>
              <td>
                <button v-if="nextAction(o.status)" type="button" class="btn" :class="nextAction(o.status).cls" @click="setStatus(o, nextAction(o.status).status)">{{ nextAction(o.status).label }}</button>
                <span v-else style="color:var(--color-admin-muted)">-</span>
              </td>
            </tr>
            <tr v-if="!rows.length"><td colspan="6" style="padding:20px;color:var(--color-admin-muted)">Belum ada pesanan.</td></tr>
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
.sound{height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--color-admin-line);background:var(--color-admin-surface);font-size:12px;font-weight:700;display:inline-flex;align-items:center;color:var(--color-admin-text)}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.stats{display:grid;grid-template-columns:repeat(4,1fr)}
.stat{display:flex;justify-content:space-between;align-items:flex-end;padding:16px 20px;border-left:1px solid var(--color-admin-line)}
.stat:first-child{border-left:0}
.stat span{display:block;font-size:12px;color:var(--color-admin-muted)}
.stat b{display:block;font-size:22px;font-weight:800;letter-spacing:-.02em;white-space:nowrap;color:var(--color-admin-text)}
.stat svg{width:64px;height:28px;fill:none;stroke:var(--color-admin-muted);stroke-width:1.6}
.chart{padding:18px 20px 12px}
.chart .top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;gap:16px;flex-wrap:wrap}
.chart small{font-size:12px;color:var(--color-admin-muted)}
.chart big{display:block;font-size:28px;font-weight:800;letter-spacing:-.02em;color:var(--color-admin-text)}
.chart big em{font-style:normal;font-size:13px;color:var(--color-admin-success);margin-left:6px;font-weight:700}
.seg{display:flex;gap:2px;padding:3px;border:1px solid var(--color-admin-line);border-radius:10px;font-size:12px;font-weight:700;color:var(--color-admin-muted)}
.seg span{padding:4px 12px;border-radius:7px}
.seg .on{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.chart-svg{display:block;width:100%;height:170px}
.axis{display:flex;justify-content:space-between;font-size:11px;color:var(--color-admin-muted);padding-top:6px}
.ctitle{display:flex;justify-content:space-between;align-items:center;padding:0 20px;height:56px;gap:12px}
.ctitle h2{font-size:15px;font-weight:800;margin:0;color:var(--color-admin-text)}
.ctitle a{font-size:13px;font-weight:700;color:var(--color-admin-primary);text-decoration:none}
.table-wrap{overflow:auto}
table{width:100%;min-width:860px;table-layout:fixed;border-collapse:collapse;font-size:13px}
th,td{padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line)}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)}
td{height:64px;color:var(--color-admin-text)}
td small{display:block;font-size:12px;color:var(--color-admin-muted);margin-top:2px}
.pill{display:inline-block;min-width:100px;padding:4px 0;text-align:center;border-radius:999px;font-size:12px;font-weight:700}
.pill::before{content:"";display:inline-block;width:6px;height:6px;margin-right:6px;vertical-align:2px;border-radius:50%;background:currentColor}
.baru{background:var(--color-admin-warn-soft);color:var(--color-admin-warn)}
.disiapkan,.diantar{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.selesai{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
.ditolak{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
.btn{height:34px;padding:0 16px;border:0;border-radius:8px;font-size:12px;font-weight:700;color:var(--color-admin-surface);cursor:pointer}
.ok{background:var(--color-admin-success)}.pri{background:var(--color-admin-primary)}
.btn:hover{filter:brightness(.92)}
@media (max-width:1000px){.stats{grid-template-columns:repeat(2,1fr)}.stat:nth-child(3){border-left:0;border-top:1px solid var(--color-admin-line)}.stat:nth-child(4){border-top:1px solid var(--color-admin-line)}}
@media (max-width:640px){.stats{grid-template-columns:1fr}.stat{border-left:0 !important;border-top:1px solid var(--color-admin-line)}.stat:first-child{border-top:0}}
</style>