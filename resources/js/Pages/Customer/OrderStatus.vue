<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({ order: Object })
const page = usePage()
const wa = computed(() => page.props.flash?.whatsapp_admin_url)

const steps = [
  { key: 'pending', label: 'Pesanan dibuat' },
  { key: 'accepted', label: 'Diterima toko' },
  { key: 'cooking', label: 'Disiapkan' },
  { key: 'ready', label: 'Siap / diantar' },
  { key: 'completed', label: 'Selesai' },
]

function stepState(key) {
  if (props.order.status === 'cancelled') return key === 'pending' ? 'done' : 'todo'
  const cur = props.order.status
  const rank = { pending: 0, cooking: 2, ready: 3, completed: 4 }
  const keyRank = { pending: 0, accepted: 1, cooking: 2, ready: 3, completed: 4 }
  const c = rank[cur] ?? 0
  const k = keyRank[key]
  if (cur === 'pending') {
    if (k === 0) return 'now'
    return 'todo'
  }
  if (cur === 'cooking') {
    if (k <= 1) return 'done'
    if (k === 2) return 'now'
    return 'todo'
  }
  if (cur === 'ready') {
    if (k <= 2) return 'done'
    if (k === 3) return 'now'
    return 'todo'
  }
  if (cur === 'completed') return 'done'
  return k <= c ? 'done' : 'todo'
}

function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
const statusLabel = computed(() => ({
  pending:'Menunggu konfirmasi', cooking:'Sedang disiapkan', ready:'Siap / diantar', completed:'Selesai', cancelled:'Dibatalkan'
}[props.order.status] || props.order.status))

const headline = computed(() => {
  if (props.order.status === 'cancelled') return 'Pesanan dibatalkan'
  if (props.order.status === 'completed') return 'Pesanan selesai'
  if (props.order.status === 'ready') return 'Pesananmu siap'
  if (props.order.status === 'cooking') return 'Pesananmu sedang disiapkan'
  return 'Pesananmu sudah diterima'
})

const subtext = computed(() => {
  if (props.order.status === 'cancelled') return 'Pesanan ini dibatalkan. Hubungi toko jika butuh bantuan.'
  if (props.order.status === 'completed') return 'Terima kasih sudah pesan di Dapur Cerita.'
  return 'Simpan kode pesanan ini untuk cek status. Kamu bisa hubungi toko jika ada pertanyaan.'
})
</script>

<template>
  <Head :title="`Pesanan ${order.order_code}`" />
  <CustomerLayout>
    <main class="c">
      <section class="hero">
        <div>
          <p style="font-size:13px;font-weight:700">Pesanan {{ order.order_code }}</p>
          <h1 aria-live="polite">{{ headline }}</h1>
          <p style="font-size:15px">{{ subtext }}</p>
          <a v-if="wa" :href="wa" target="_blank" rel="noopener" class="wa">Kirim detail ke WhatsApp Admin</a>
        </div>
        <div class="eta">
          <span style="font-size:13px;font-weight:600">Total bayar</span>
          <b>{{ rp(order.total_price) }}</b>
          <span style="font-size:13px">{{ order.payment_method }} · {{ statusLabel }}</span>
        </div>
      </section>

      <ol class="box track" style="list-style:none">
        <li v-for="(s, idx) in steps" :key="s.key" class="st" :class="stepState(s.key)" :aria-current="stepState(s.key)==='now' ? 'step' : undefined">
          <i>{{ stepState(s.key)==='done' ? '✓' : (idx + 1) }}</i>{{ s.label }}<small>{{ stepState(s.key)==='now' ? 'Sedang berlangsung' : stepState(s.key)==='done' ? 'Selesai' : 'Menunggu' }}</small>
        </li>
      </ol>

      <div class="cols">
        <div>
          <div class="box">
            <h2>Detail pemesan</h2>
            <div class="m"><span>Nama</span><span>{{ order.customer_name }}</span></div>
            <div class="m"><span>No. HP</span><span>{{ order.phone }}</span></div>
            <div class="m"><span>Terima pesanan</span><span>{{ order.address_or_table }}</span></div>
            <div class="m"><span>Pembayaran</span><span>{{ order.payment_method }}</span></div>
            <div class="m"><span>Status</span><span>{{ statusLabel }}</span></div>
          </div>
        </div>

        <aside class="box">
          <h2>Pesananmu</h2>
          <div v-for="it in order.items" :key="it.id" class="it">
            <img v-if="resolveImage(it.menu?.image)" :src="resolveImage(it.menu?.image)" :alt="it.menu?.name || 'Menu'">
            <div v-else class="ph">Foto</div>
            <div><b>{{ it.quantity }} × {{ it.menu?.name || 'Menu' }}</b><small v-if="it.notes">{{ it.notes }}</small></div>
            <b>{{ rp(it.price_at_time * it.quantity) }}</b>
          </div>
          <div class="m" style="align-items:center;padding-top:16px"><span>Total</span><b style="font:800 30px/1.2 var(--font-display)">{{ rp(order.total_price) }}</b></div>
          <div class="act">
            <a href="https://wa.me/6285808749693" target="_blank" rel="noopener">Hubungi toko</a>
            <Link class="main" href="/">Pesan lagi</Link>
          </div>
        </aside>
      </div>
    </main>
  </CustomerLayout>
</template>

<style scoped>
.c{width:1200px;max-width:calc(100% - 48px);margin:0 auto;padding:12px 0 72px}
.box{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px}
.hero{display:flex;justify-content:space-between;align-items:center;gap:24px;background:var(--color-yellow-soft);border-radius:24px;padding:32px;margin-bottom:20px}
.hero h1{font:800 44px/1.15 var(--font-display);letter-spacing:-.035em;margin:6px 0;overflow-wrap:anywhere}
.eta{text-align:right;white-space:nowrap;flex:none}.eta b{display:block;font:800 48px/1.1 var(--font-display);color:var(--color-olive-dark)}
.track{display:grid;grid-template-columns:repeat(5,1fr);margin-bottom:20px;padding:28px 12px}
.st{position:relative;text-align:center;font-size:14px;font-weight:600;padding:0 8px;min-width:0}.st:before{content:"";position:absolute;top:21px;right:50%;width:100%;height:4px;background:var(--color-line)}.st:first-child:before{display:none}.st i{position:relative;z-index:1;display:flex;align-items:center;justify-content:center;width:46px;height:46px;margin:0 auto 12px;border-radius:50%;background:var(--color-surface);border:2px solid var(--color-line);font-style:normal}.st small{display:block;font-weight:400;font-size:12px;color:var(--color-ink-soft);margin-top:2px;overflow-wrap:anywhere}.st.done:before,.st.now:before{background:var(--color-olive)}.st.done i{background:var(--color-olive);border-color:var(--color-olive);color:var(--color-surface)}.st.now i{background:var(--color-yellow);border-color:var(--color-ink);box-shadow:0 0 0 6px var(--color-yellow-soft)}
.cols{display:grid;grid-template-columns:1fr 420px;gap:20px;align-items:start}
h2{font:800 22px/1.3 var(--font-display);margin-bottom:16px}
.m{display:flex;justify-content:space-between;gap:16px;font-size:14px;padding:8px 0}.m span:first-child{color:var(--color-ink-soft);flex:none}.m span:last-child,.m b{text-align:right;overflow-wrap:anywhere}
.it{display:grid;grid-template-columns:52px 1fr auto;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--color-line);font-size:14px}.it img,.ph{width:52px;height:52px;border-radius:12px;object-fit:cover;background:#efe9e3}.ph{display:flex;align-items:center;justify-content:center;font-size:10px;color:#a79d94}.it small{display:block;color:var(--color-ink-soft)}
.act{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap}.act a{flex:1;text-align:center;padding:15px;border-radius:999px;font-weight:700;font-size:14px;border:1.5px solid var(--color-ink);color:var(--color-ink);text-decoration:none;min-width:140px}.act a.main{background:var(--color-ink);color:var(--color-surface)}
.wa{display:inline-block;margin-top:14px;padding:12px 18px;border-radius:999px;background:var(--color-olive);color:#fff;font-weight:700;font-size:14px}
@media (max-width: 1000px){.cols{grid-template-columns:1fr}.track{grid-template-columns:1fr;gap:4px;padding:20px}.st{text-align:left;display:flex;gap:12px;align-items:flex-start;padding:8px 0}.st:before{display:none}.st i{margin:0;flex:none;width:40px;height:40px}}
@media (max-width: 700px){.c{max-width:calc(100% - 32px);padding:8px 0 48px}.hero{flex-direction:column;align-items:flex-start;padding:24px 20px}.eta{text-align:left;white-space:normal}.eta b{font-size:38px}.hero h1{font-size:32px}.box{padding:20px;border-radius:20px}}
</style>
