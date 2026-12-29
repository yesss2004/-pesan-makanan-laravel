<script setup>
import { computed, onBeforeUnmount, onMounted } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({ order: Object })
const page = usePage()
const wa = computed(() => page.props.flash?.whatsapp_admin_url)
let poll = null

const steps = [
  { key: 'pending', label: 'Pesanan dibuat' },
  { key: 'accepted', label: 'Diterima toko' },
  { key: 'cooking', label: 'Disiapkan' },
  { key: 'ready', label: 'Siap / diantar' },
  { key: 'completed', label: 'Selesai' },
]

function rankOf(status) {
  if (status === 'pending') return 0
  if (status === 'cooking') return 2
  if (status === 'ready') return 3
  if (status === 'completed') return 4
  if (status === 'cancelled') return -1
  return 0
}
function stepState(key) {
  if (props.order.status === 'cancelled') return key === 'pending' ? 'done' : 'todo'
  const cur = rankOf(props.order.status)
  const k = { pending: 0, accepted: 1, cooking: 2, ready: 3, completed: 4 }[key]
  if (props.order.status === 'pending') return k === 0 ? 'now' : 'todo'
  if (props.order.status === 'cooking') return k <= 1 ? 'done' : (k === 2 ? 'now' : 'todo')
  if (props.order.status === 'ready') return k <= 2 ? 'done' : (k === 3 ? 'now' : 'todo')
  if (props.order.status === 'completed') return 'done'
  return k <= cur ? 'done' : 'todo'
}

const title = computed(() => {
  const s = props.order.status
  if (s === 'pending') return 'Pesananmu sudah diterima'
  if (s === 'cooking') return 'Pesananmu sedang disiapkan'
  if (s === 'ready') return 'Pesananmu siap'
  if (s === 'completed') return 'Pesananmu selesai'
  if (s === 'cancelled') return 'Pesananmu dibatalkan'
  return 'Status pesananmu'
})

const estimate = computed(() => {
  const base = props.order.created_at ? new Date(props.order.created_at) : new Date()
  const ready = new Date(base.getTime() + 15 * 60000)
  return ready.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', '.')
})
const createdTime = computed(() => {
  const base = props.order.created_at ? new Date(props.order.created_at) : null
  return base ? base.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '-'
})

function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function itemLine(it){
  const name = it.menu?.name || 'Menu'
  return `${it.quantity} × ${name}`
}

onMounted(() => {
  if (['pending', 'cooking', 'ready'].includes(props.order.status)) {
    poll = setInterval(() => {
      router.reload({ only: ['order'], preserveScroll: true, preserveState: true })
    }, 10000)
  }
})
onBeforeUnmount(() => { if (poll) clearInterval(poll) })
</script>

<template>
  <Head :title="`Pesanan ${order.order_code}`" />
  <CustomerLayout>
    <main class="s">
      <div class="top">
        <div>
          <p class="code">Pesanan {{ order.order_code }}</p>
          <h1>{{ title }}</h1>
          <p class="sub">Pesanan otomatis masuk ke dapur kami. Halaman ini diperbarui sendiri, tidak perlu dimuat ulang.</p>
        </div>
        <div class="eta" v-if="!['completed','cancelled'].includes(order.status)">
          <span class="eta-label">Perkiraan siap</span>
          <b class="eta-time">{{ estimate }}</b>
          <span class="eta-note">± 15 menit lagi</span>
        </div>
      </div>

      <div class="tracker card">
        <div v-for="(st, idx) in steps" :key="st.key" class="step" :class="stepState(st.key)">
          <div class="dot">
            <span v-if="stepState(st.key) === 'done'">✓</span>
            <span v-else-if="stepState(st.key) === 'now'" class="pulse"></span>
            <span v-else class="ring"></span>
          </div>
          <div class="step-body">
            <div class="step-label">{{ st.label }}</div>
            <div class="step-time">
              <span v-if="idx === 0">{{ createdTime }}</span>
              <span v-else-if="stepState(st.key) === 'now'">Sedang berlangsung</span>
              <span v-else-if="stepState(st.key) === 'done'">Selesai</span>
              <span v-else>Menunggu</span>
            </div>
          </div>
        </div>
      </div>

      <div class="grid">
        <section class="card">
          <h2>Detail pemesan</h2>
          <div class="detail"><span class="k">Nama</span><span class="v">{{ order.customer_name }}</span></div>
          <div class="detail"><span class="k">No. HP</span><span class="v">{{ order.phone }}</span></div>
          <div class="detail"><span class="k">Terima pesanan</span><span class="v">{{ order.address_or_table }}</span></div>
          <div class="detail"><span class="k">Pembayaran</span><span class="v">{{ order.payment_method }}{{ order.payment_method === 'COD' ? ', bayar saat diterima' : '' }}</span></div>
        </section>

        <section class="card">
          <h2>Pesananmu</h2>
          <div class="items">
            <div v-for="it in (order.items || [])" :key="it.id" class="item">
              <div class="item-main">
                <div class="item-name">{{ itemLine(it) }}</div>
                <div v-if="it.notes" class="item-note">+ {{ it.notes }}</div>
              </div>
              <div class="item-price">{{ rp(it.price_at_time * it.quantity) }}</div>
            </div>
          </div>
          <div class="total"><span>Total</span><b>{{ rp(order.total_price) }}</b></div>
          <div class="actions">
            <a v-if="wa" :href="wa" target="_blank" rel="noopener" class="btn-outline">Hubungi toko</a>
            <Link href="/menu" class="btn-primary">Pesan lagi</Link>
          </div>
        </section>
      </div>
    </main>
  </CustomerLayout>
</template>

<style scoped>
.s{max-width:1200px;margin:0 auto;padding:28px 24px 10px;color:var(--color-ink)}
.top{display:flex;justify-content:space-between;gap:24px;align-items:flex-start;margin-bottom:24px;flex-wrap:wrap}
.code{margin:0 0 8px;font-size:13px;font-weight:700;letter-spacing:.04em;color:var(--color-olive);text-transform:uppercase}
h1{font:800 52px/1.05 var(--font-display);letter-spacing:-.03em;margin:0 0 12px;max-width:760px}
.sub{margin:0;font-size:15px;line-height:1.8;color:var(--color-ink-soft);max-width:720px}
.eta{min-width:180px;padding:18px 20px;border-radius:18px;background:#fbf8f4;border:1px solid #efe6d8}
.eta-label{display:block;font-size:12px;color:#8a827c;margin-bottom:6px}
.eta-time{display:block;font:800 40px/1 var(--font-display);color:var(--color-ink);margin-bottom:6px}
.eta-note{display:block;font-size:13px;color:var(--color-olive);font-weight:600}
.card{background:#fff;border:1px solid var(--color-line);border-radius:22px;box-shadow:0 6px 20px rgba(74,55,40,.04)}
.tracker{padding:24px;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin-bottom:24px}
.step{min-width:0}
.dot{width:34px;height:34px;border-radius:999px;background:#efe9e3;color:#8a827c;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:12px;position:relative}
.step.done .dot{background:#e8efe2;color:var(--color-olive)}
.step.now .dot{background:var(--color-yellow);color:var(--color-ink)}
.pulse{width:10px;height:10px;border-radius:999px;background:var(--color-ink);display:block}
.ring{width:10px;height:10px;border-radius:999px;border:2px solid #cfc6bc;display:block}
.step-label{font-size:14px;font-weight:700;color:var(--color-ink);margin-bottom:4px;line-height:1.4}
.step-time{font-size:12px;color:var(--color-ink-soft);line-height:1.5}
.step.todo .step-label{color:#9a928c}
.grid{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);gap:24px}
.grid .card{padding:24px}
h2{font:800 30px/1.15 var(--font-display);margin:0 0 18px;color:var(--color-ink)}
.detail{display:flex;justify-content:space-between;gap:16px;padding:12px 0;border-bottom:1px solid #f0ece8;font-size:14px}
.detail:last-child{border-bottom:0}
.k{color:#8a827c}
.v{color:var(--color-ink);font-weight:600;text-align:right}
.items{display:flex;flex-direction:column}
.item{display:flex;justify-content:space-between;gap:16px;padding:14px 0;border-bottom:1px solid #f0ece8}
.item-name{font-size:15px;font-weight:700;color:var(--color-ink);margin-bottom:4px}
.item-note{font-size:13px;color:var(--color-ink-soft)}
.item-price{font-size:15px;font-weight:700;color:var(--color-ink);white-space:nowrap}
.total{display:flex;justify-content:space-between;gap:16px;align-items:baseline;padding-top:18px;font-size:18px;font-weight:700}
.total b{font-size:30px;font-weight:800}
.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:20px}
.btn-outline,.btn-primary{min-height:48px;padding:12px 22px;border-radius:999px;font-size:14px;font-weight:700;display:inline-flex;align-items:center;justify-content:center}
.btn-outline{border:1.5px solid #ddd5cd;color:var(--color-ink);background:#fff}
.btn-primary{background:var(--color-yellow);color:var(--color-ink);border:1.5px solid var(--color-yellow)}
@media (max-width:980px){.grid{grid-template-columns:1fr}.tracker{grid-template-columns:1fr;gap:14px}.step{display:flex;gap:14px;align-items:flex-start}.dot{margin-bottom:0;flex:none}}
@media (max-width:700px){.s{padding:20px 16px 8px}h1{font-size:40px}.grid .card,.tracker{padding:20px}.total b{font-size:26px}.actions{flex-direction:column}.btn-outline,.btn-primary{width:100%}}
</style>
