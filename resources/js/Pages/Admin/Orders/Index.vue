<script setup>
import { Head, router } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'
import AdminLayout from '../../../Layouts/AdminLayout.vue'

const props = defineProps({ orders: Array, filters: Object })
const tab = ref('semua')
const selected = ref(0)

const labels = { pending:'Baru', cooking:'Disiapkan', ready:'Diantar', completed:'Selesai', cancelled:'Ditolak' }
const cls = { pending:'baru', cooking:'disiapkan', ready:'diantar', completed:'selesai', cancelled:'ditolak' }
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function nextAction(s){
  if (s==='pending') return { status:'cooking', label:'Terima', cls:'ok' }
  if (s==='cooking') return { status:'ready', label:'Antar pesanan', cls:'pri' }
  if (s==='ready') return { status:'completed', label:'Selesaikan', cls:'ok' }
  return null
}
function setStatus(order, status){
  router.patch(`/admin/orders/${order.id}/status`, { status }, { preserveScroll:true })
}
function reject(order){
  if (confirm(`Tolak pesanan ${order.order_code}?`)) setStatus(order, 'cancelled')
}
const filtered = computed(() => (props.orders||[]).filter(o => tab.value==='semua' ? true : o.status === tab.value))
watch(filtered, (list) => { if (selected.value >= list.length) selected.value = 0 })
const active = computed(() => filtered.value[selected.value] || filtered.value[0] || null)
const counts = computed(() => {
  const all = props.orders || []
  return {
    all: all.length,
    process: all.filter(o => ['cooking','ready'].includes(o.status)).length,
    done: all.filter(o => o.status==='completed').length,
    rejected: all.filter(o => o.status==='cancelled').length,
  }
})
function itemsText(o){ return (o.items||[]).map(it => `${it.quantity} × ${it.menu?.name || 'Menu'}`).join(', ') || '-' }
</script>

<template>
  <Head title="Kelola Pesanan" />
  <AdminLayout page="Pesanan" :pending-count="(orders||[]).filter(o=>o.status==='pending').length">
    <div class="head"><h1>Pesanan</h1><p>Pesanan masuk otomatis. Cukup tekan tombol aksi untuk memajukan status.</p></div>

    <div class="card kpi">
      <div><span>Pesanan hari ini</span><b>{{ counts.all }}</b></div>
      <div><span>Sedang diproses</span><b>{{ counts.process }}</b></div>
      <div><span>Selesai</span><b>{{ counts.done }}</b></div>
      <div><span>Ditolak</span><b>{{ counts.rejected }}</b></div>
    </div>

    <div class="tabs">
      <button v-for="t in [['semua','Semua'],['pending','Baru'],['cooking','Disiapkan'],['ready','Diantar'],['completed','Selesai'],['cancelled','Ditolak']]" :key="t[0]" type="button" :aria-pressed="tab===t[0]" @click="tab=t[0]; selected=0">{{ t[1] }}</button>
    </div>

    <section class="card">
      <div class="ctitle"><h2>Daftar pesanan</h2></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <tr v-for="(o,i) in filtered" :key="o.id" :class="{ sel: selected===i }" @click="selected=i">
              <td><b>{{ o.order_code }}</b><small>{{ new Date(o.created_at).toLocaleString('id-ID',{hour:'2-digit',minute:'2-digit', day:'2-digit', month:'short'}) }}</small></td>
              <td>{{ o.customer_name }}<small>{{ o.address_or_table || '-' }}</small></td>
              <td>{{ itemsText(o) }}</td>
              <td><b>{{ rp(o.total_price) }}</b></td>
              <td><span class="pill" :class="cls[o.status] || 'baru'">{{ labels[o.status] || o.status }}</span></td>
              <td>
                <div class="actions">
                  <button v-if="o.status==='pending'" type="button" class="btn no" @click.stop="reject(o)">Tolak</button>
                  <button v-if="nextAction(o.status)" type="button" class="btn" :class="nextAction(o.status).cls" @click.stop="setStatus(o, nextAction(o.status).status)">{{ nextAction(o.status).label }}</button>
                  <span v-if="!nextAction(o.status) && o.status!=='pending'" style="color:var(--color-admin-muted)">—</span>
                </div>
              </td>
            </tr>
            <tr v-if="!filtered.length"><td colspan="6" style="padding:20px;color:var(--color-admin-muted)">Belum ada pesanan dengan status ini.</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section v-if="active" class="card detail" aria-live="polite">
      <div>
        <h3>{{ active.order_code }}</h3>
        <p>{{ active.customer_name }}</p>
        <p>{{ active.phone || '-' }}</p>
        <p>{{ active.address_or_table || '-' }} · {{ active.payment_method || '-' }}</p>
      </div>
      <div>
        <h3>Item</h3>
        <p v-for="it in (active.items||[])" :key="it.id">{{ it.quantity }} × {{ it.menu?.name || 'Menu' }} <span v-if="it.notes" style="color:var(--color-admin-muted)">({{ it.notes }})</span></p>
        <p v-if="!(active.items||[]).length">-</p>
      </div>
      <div>
        <h3>Catatan</h3>
        <p>{{ active.notes || '-' }}</p>
        <p style="margin-top:14px"><b>Total {{ rp(active.total_price) }}</b></p>
      </div>
    </section>
  </AdminLayout>
</template>

<style scoped>
.head{margin-bottom:20px} h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em;margin:0;color:var(--color-admin-text)} .head p{font-size:13px;color:var(--color-admin-muted);margin:4px 0 0}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.kpi{display:grid;grid-template-columns:repeat(4,1fr)}
.kpi div{padding:16px 20px;border-left:1px solid var(--color-admin-line)} .kpi div:first-child{border-left:0}
.kpi span{font-size:12px;color:var(--color-admin-muted)} .kpi b{display:block;font-size:22px;font-weight:800;color:var(--color-admin-text)}
.tabs{display:inline-flex;gap:2px;padding:4px;margin-bottom:16px;background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:12px;flex-wrap:wrap}
.tabs button{height:32px;padding:0 16px;border:0;border-radius:8px;background:none;font-size:12px;font-weight:700;color:var(--color-admin-muted);cursor:pointer}
.tabs button[aria-pressed=true]{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.ctitle{display:flex;align-items:center;padding:0 20px;height:56px}.ctitle h2{font-size:15px;font-weight:800;margin:0;color:var(--color-admin-text)}
.table-wrap{overflow:auto}
table{width:100%;min-width:920px;table-layout:fixed;border-collapse:collapse;font-size:13px}
th,td{padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line)}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)} td{height:76px;color:var(--color-admin-text)}
td small{display:block;font-size:12px;color:var(--color-admin-muted);margin-top:2px}
tbody tr{cursor:pointer} tbody tr.sel{background:var(--color-admin-head)}
.pill{display:inline-block;min-width:100px;padding:4px 0;text-align:center;border-radius:999px;font-size:12px;font-weight:700}
.pill::before{content:"";display:inline-block;width:6px;height:6px;margin-right:6px;vertical-align:2px;border-radius:50%;background:currentColor}
.baru{background:var(--color-admin-warn-soft);color:var(--color-admin-warn)}
.disiapkan,.diantar{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.selesai{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
.ditolak{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
.actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
.btn{height:32px;padding:0 14px;border:0;border-radius:8px;font-size:12px;font-weight:700;color:#fff;cursor:pointer;white-space:nowrap}
.ok{background:var(--color-admin-success)} .pri{background:var(--color-admin-primary)}
.btn.no{background:var(--color-admin-surface);color:var(--color-admin-danger);border:1px solid var(--color-admin-danger)}
.btn.no:hover{background:var(--color-admin-danger-soft)}
.btn:hover{filter:brightness(.96)}
.detail{display:grid;grid-template-columns:repeat(3,1fr);margin-bottom:0;font-size:13px}
.detail>div{padding:18px 20px;border-left:1px solid var(--color-admin-line)} .detail>div:first-child{border-left:0}
.detail h3{font-size:14px;font-weight:800;margin:0 0 6px;color:var(--color-admin-text)} .detail p{margin:0 0 4px;color:var(--color-admin-text)}
@media (max-width:1000px){.kpi{grid-template-columns:repeat(2,1fr)}.kpi div:nth-child(3){border-left:0;border-top:1px solid var(--color-admin-line)}.kpi div:nth-child(4){border-top:1px solid var(--color-admin-line)}.detail{grid-template-columns:1fr}.detail>div{border-left:0;border-top:1px solid var(--color-admin-line)}.detail>div:first-child{border-top:0}}
@media (max-width:640px){.kpi{grid-template-columns:1fr}.kpi div{border-left:0 !important;border-top:1px solid var(--color-admin-line)}.kpi div:first-child{border-top:0}}
</style>