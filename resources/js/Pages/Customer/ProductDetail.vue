<script setup>
import { computed, ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  menu: Object,
})

const menu = computed(() => props.menu || {})
const qty = ref(1)
const mode = ref(null) // 'cart' | 'buy'
const loading = ref(false)
const addons = ref([
  { name: 'Saus sambal', price: 2000, checked: false },
  { name: 'Saus mayo', price: 3000, checked: false },
  { name: 'Keju parut', price: 3000, checked: false },
])

function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID') }

const image = computed(() => resolveImage(menu.value.image))
const basePrice = computed(() => Number(menu.value.price || 0))
const oldPrice = computed(() => Math.round(basePrice.value * 1.2))
const rating = computed(() => (4.6 + ((Number(menu.value.id || 1) % 4) * 0.1)).toFixed(1))
const ulasan = computed(() => 40 + ((Number(menu.value.id || 1) * 13) % 80))
const available = computed(() => Boolean(menu.value.is_available))
const description = computed(() => menu.value.description || 'Dibuat segar dengan bahan pilihan, pas untuk teman santai.')
const category = computed(() => menu.value.category?.name || 'Menu')
const selectedAddons = computed(() => addons.value.filter(a => a.checked))
const extraPrice = computed(() => selectedAddons.value.reduce((s, a) => s + a.price, 0))
const unitTotal = computed(() => basePrice.value + extraPrice.value)
const modalTotal = computed(() => unitTotal.value * qty.value)
const notesText = computed(() => selectedAddons.value.map(a => a.name).join(', '))

function open(modeName) {
  if (!available.value) return
  mode.value = modeName
  qty.value = 1
  loading.value = false
  addons.value = addons.value.map(a => ({ ...a, checked: false }))
}
function close() { if (loading.value) return; mode.value = null }
function inc() { if (qty.value < 99) qty.value++ }
function dec() { if (qty.value > 1) qty.value-- }

function submitModal() {
  if (!available.value || loading.value) return
  loading.value = true
  if (mode.value === 'buy') {
    router.get('/checkout', {
      menu: menu.value.id,
      qty: qty.value,
      extra: extraPrice.value,
      notes: notesText.value || undefined,
    }, {
      onError: () => { loading.value = false },
      onFinish: () => { loading.value = false },
    })
    return
  }
  router.post(`/cart/add/${menu.value.id}`, {
    quantity: qty.value,
    extra_price: extraPrice.value,
    notes: notesText.value || null,
    stay: true,
  }, {
    preserveScroll: true,
    onSuccess: () => { close() },
    onError: () => { loading.value = false },
    onFinish: () => { loading.value = false },
  })
}
</script>

<template>
  <Head :title="menu.name || 'Detail Produk'" />
  <CustomerLayout>
    <main class="pd">
      <div class="crumb"><Link href="/">Home</Link> <span>/</span> <span>{{ menu.name }}</span></div>

      <section class="pd-grid">
        <div class="pd-media">
          <img v-if="image" :src="image" :alt="menu.name">
          <div v-else class="pd-ph"></div>
          <span class="pd-cat">{{ category }}</span>
        </div>

        <div class="pd-info">
          <p class="pd-kicker">Detail menu</p>
          <h1>{{ menu.name }}</h1>
          <div class="pd-rating">
            <span class="stars">★★★★★</span>
            <b>{{ rating }}</b>
            <span class="muted">({{ ulasan }} ulasan)</span>
          </div>
          <div class="pd-price">
            <span class="now">{{ rp(basePrice) }}</span>
            <span class="old">{{ rp(oldPrice) }}</span>
          </div>
          <p class="pd-desc">{{ description }}</p>
          <div class="pd-meta">
            <div><span class="label">Kategori</span><strong>{{ category }}</strong></div>
            <div><span class="label">Ketersediaan</span><strong :class="available ? 'ok' : 'no'">{{ available ? 'Siap dipesan' : 'Habis' }}</strong></div>
          </div>
          <div class="pd-actions">
            <button class="btn-primary" type="button" :disabled="!available" @click="open('cart')">Masukkan ke Keranjang</button>
            <button class="btn-outline" type="button" :disabled="!available" @click="open('buy')">Pesan Sekarang</button>
          </div>
          <p class="pd-note">Pilih porsi dan tambahan dulu sebelum lanjut.</p>
        </div>
      </section>
    </main>

    <div v-if="mode" class="modal-backdrop" @click.self="close">
      <div class="modal-card" role="dialog" aria-modal="true" aria-label="Pilih porsi">
        <div class="modal-head">
          <div>
            <h2>{{ menu.name }}</h2>
            <p>{{ rp(basePrice) }} / porsi</p>
          </div>
          <button type="button" class="modal-close" @click="close" aria-label="Tutup">×</button>
        </div>

        <div class="modal-body">
          <p class="addon-title">Tambahan <span>(per porsi)</span></p>
          <label v-for="(a, i) in addons" :key="a.name" class="addon-row">
            <span class="addon-left">
              <input type="checkbox" v-model="addons[i].checked">
              <span>{{ a.name }}</span>
            </span>
            <span class="addon-price">+{{ rp(a.price).replace('Rp ','Rp ') }}</span>
          </label>
        </div>

        <div class="modal-foot">
          <div class="qty-box">
            <button type="button" class="qty-btn" @click="dec" aria-label="Kurangi">−</button>
            <span class="qty-num">{{ qty }}</span>
            <button type="button" class="qty-btn" @click="inc" aria-label="Tambah">+</button>
          </div>
          <button type="button" class="modal-submit" :disabled="loading" @click="submitModal">
            <span v-if="loading">Memproses...</span>
            <span v-else-if="mode === 'cart'">Masukkan ke Keranjang</span>
            <span v-else>Lanjut ke Pembayaran →</span>
            <span class="modal-total">{{ rp(modalTotal) }}</span>
          </button>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<style scoped>
.pd{max-width:1200px;margin:0 auto;padding:28px 24px 10px;color:var(--color-ink)}
.crumb{display:flex;gap:8px;align-items:center;font-size:13px;color:var(--color-ink-soft);margin-bottom:20px}
.crumb a:hover{color:var(--color-olive)}
.pd-grid{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:40px;align-items:start}
.pd-media{position:relative;border-radius:28px;overflow:hidden;background:#efe8df;min-height:420px;box-shadow:var(--shadow)}
.pd-media img{width:100%;height:100%;min-height:420px;object-fit:cover;display:block}
.pd-ph{width:100%;min-height:420px;background:linear-gradient(180deg,#eee7df,#ddd2c6)}
.pd-cat{position:absolute;left:18px;top:18px;background:rgba(255,255,255,.94);color:var(--color-ink);padding:8px 14px;border-radius:999px;font-size:12px;font-weight:700}
.pd-kicker{font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--color-olive);margin:0 0 10px}
.pd-info h1{font:800 52px/1.05 var(--font-display);letter-spacing:-.03em;margin:0 0 14px}
.pd-rating{display:flex;align-items:center;gap:8px;margin-bottom:16px;font-size:14px}
.stars{color:var(--color-yellow);letter-spacing:2px}
.muted{color:var(--color-ink-soft)}
.pd-price{display:flex;align-items:baseline;gap:12px;margin-bottom:18px}
.pd-price .now{font-size:34px;font-weight:800;color:var(--color-olive)}
.pd-price .old{font-size:16px;color:#a8a09a;text-decoration:line-through}
.pd-desc{font-size:15px;line-height:1.9;color:var(--color-ink-soft);max-width:560px;margin:0 0 24px}
.pd-meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;padding:18px 0;border-top:1px solid var(--color-line);border-bottom:1px solid var(--color-line);margin-bottom:24px}
.label{display:block;font-size:12px;color:#8a827c;margin-bottom:4px}
.pd-meta strong{font-size:15px;color:var(--color-ink)}
.pd-meta strong.ok{color:var(--color-olive)}
.pd-meta strong.no{color:#b85c5c}
.pd-actions{display:flex;gap:14px;flex-wrap:wrap}
.btn-primary,.btn-outline{min-height:52px;padding:14px 28px;border-radius:999px;font-size:15px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;transition:transform .15s ease,opacity .15s ease}
.btn-primary{background:var(--color-yellow);color:var(--color-ink);border:1.5px solid var(--color-yellow)}
.btn-outline{background:transparent;color:var(--color-ink);border:1.5px solid #d8d1ca}
.btn-primary:hover,.btn-outline:hover{transform:translateY(-1px)}
.btn-primary:disabled,.btn-outline:disabled{opacity:.5;cursor:not-allowed;transform:none}
.pd-note{margin-top:14px;font-size:13px;color:var(--color-ink-soft)}

/* modal */
.modal-backdrop{position:fixed;inset:0;background:rgba(74,55,40,.28);display:flex;align-items:center;justify-content:center;padding:20px;z-index:1300}
.modal-card{width:min(480px,100%);background:#fff;border-radius:24px;box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden}
.modal-head{display:flex;justify-content:space-between;gap:16px;padding:24px 24px 18px;border-bottom:1px solid var(--color-line)}
.modal-head h2{font:800 34px/1.1 var(--font-display);margin:0 0 6px;color:var(--color-ink);letter-spacing:-.02em}
.modal-head p{margin:0;font-size:15px;color:var(--color-ink-soft)}
.modal-close{width:36px;height:36px;border-radius:10px;border:0;background:transparent;color:#8a827c;font-size:28px;line-height:1;display:flex;align-items:center;justify-content:center;flex:none}
.modal-close:hover{background:#f7f4f1;color:var(--color-ink)}
.modal-body{padding:20px 24px}
.addon-title{font-size:16px;font-weight:700;color:var(--color-ink);margin:0 0 14px}
.addon-title span{font-weight:500;color:var(--color-ink-soft)}
.addon-row{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 0;cursor:pointer;font-size:15px;color:var(--color-ink)}
.addon-row+.addon-row{border-top:1px solid #f0ece8}
.addon-left{display:flex;align-items:center;gap:14px}
.addon-left input{width:20px;height:20px;accent-color:var(--color-olive);flex:none}
.addon-price{color:var(--color-ink-soft);font-size:14px;white-space:nowrap}
.modal-foot{display:flex;align-items:center;gap:16px;padding:18px 24px 24px;border-top:1px solid var(--color-line);flex-wrap:wrap}
.qty-box{display:inline-flex;align-items:center;gap:16px;flex:none}
.qty-btn{width:40px;height:40px;border-radius:12px;border:1.5px solid #ddd5cd;background:#fff;color:var(--color-ink);font-size:22px;line-height:1;display:flex;align-items:center;justify-content:center}
.qty-num{min-width:18px;text-align:center;font-size:18px;font-weight:700;color:var(--color-ink)}
.modal-submit{margin-left:auto;min-height:52px;padding:14px 24px;border-radius:999px;border:0;background:var(--color-yellow);color:var(--color-ink);font-size:15px;font-weight:800;display:inline-flex;align-items:center;gap:18px}
.modal-submit:hover{filter:brightness(.98)}
.modal-submit:disabled{opacity:.7;cursor:not-allowed}
.modal-total{font-weight:800}

@media (max-width:980px){.pd-grid{grid-template-columns:1fr;gap:24px}.pd-media,.pd-media img,.pd-ph{min-height:340px}}
@media (max-width:700px){.pd{padding:20px 16px 8px}.pd-info h1{font-size:40px}.pd-price .now{font-size:30px}.pd-meta{grid-template-columns:1fr}.pd-actions{flex-direction:column;align-items:stretch}.btn-primary,.btn-outline{width:100%}.modal-head,.modal-body,.modal-foot{padding-left:18px;padding-right:18px}.modal-head h2{font-size:30px}.modal-submit{width:100%;margin-left:0;justify-content:space-between}}
</style>
