<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  cart: Object,
  total: Number,
  direct: Boolean,
  direct_menu: Number,
  direct_qty: Number,
  direct_extra: Number,
  direct_notes: String,
})

const items = computed(() => Object.values(props.cart || {}))
const receive = ref('dinein')
const meja = ref('')
const alamat = ref('')

const form = useForm({
  customer_name: '',
  phone: '',
  address_or_table: '',
  payment_method: 'COD',
  direct_menu: props.direct_menu ?? null,
  direct_qty: props.direct_qty ?? null,
  direct_extra: props.direct_extra ?? null,
  direct_notes: props.direct_notes ?? null,
})

function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
function notesFor(item) {
  return item.notes || null
}
function submit() {
  form.address_or_table = receive.value === 'delivery'
    ? alamat.value.trim()
    : (meja.value.trim() ? `Makan di tempat - Meja ${meja.value.trim()}` : 'Makan di tempat')
  form.post('/checkout')
}
</script>

<template>
  <Head title="Checkout" />
  <CustomerLayout>
    <main class="c">
      <div v-if="direct" class="steps-direct">Pesan langsung · <b>1 Data &amp; Pembayaran</b> <span class="arr">→</span> <span class="muted">2 Selesai</span></div>
      <div v-else class="steps"><span class="ok"><i>✓</i>Keranjang</span><hr><span class="on"><i>2</i>Data &amp; Pembayaran</span><hr><span><i>3</i>Selesai</span></div>
      <h1>Checkout</h1>
      <p v-if="direct" class="direct-note">Hanya item ini yang dipesan. Isi keranjangmu tidak berubah.</p>

      <div class="grid">
        <form class="form" @submit.prevent="submit">
          <section class="card">
            <h2>Data pemesan</h2>
            <div class="field">
              <label for="name">Nama pemesan</label>
              <input id="name" v-model="form.customer_name" type="text" placeholder="Nama kamu" required>
              <p class="help">Untuk memanggil pesananmu</p>
              <p v-if="form.errors.customer_name" class="err">{{ form.errors.customer_name }}</p>
            </div>
            <div class="field">
              <label for="phone">No. HP</label>
              <input id="phone" v-model="form.phone" type="text" placeholder="08xxxxxxxxxx" required>
              <p class="help">Dipakai kalau kami perlu menghubungimu</p>
              <p v-if="form.errors.phone" class="err">{{ form.errors.phone }}</p>
            </div>
          </section>

          <section class="card">
            <h2>Terima pesanan</h2>
            <div class="choice-list">
              <label class="choice" :class="{active: receive==='dinein'}">
                <input type="radio" name="receive" value="dinein" v-model="receive">
                <span class="choice-body">
                  <span class="choice-title">Makan di tempat</span>
                  <span class="choice-sub">Diantar ke mejamu</span>
                </span>
              </label>
              <label class="choice" :class="{active: receive==='delivery'}">
                <input type="radio" name="receive" value="delivery" v-model="receive">
                <span class="choice-body">
                  <span class="choice-title">Diantar ke alamat</span>
                  <span class="choice-sub">Tulis alamat lengkap</span>
                </span>
              </label>
            </div>

            <div v-if="receive==='dinein'" class="field" style="margin-top:18px">
              <label for="meja">Nomor meja</label>
              <input id="meja" v-model="meja" type="text" placeholder="Contoh: 5">
              <p class="help">Lihat angka di mejamu</p>
            </div>
            <div v-else class="field" style="margin-top:18px">
              <label for="alamat">Alamat</label>
              <textarea id="alamat" v-model="alamat" rows="3" placeholder="Tulis alamat lengkap" required></textarea>
            </div>
            <p v-if="form.errors.address_or_table" class="err">{{ form.errors.address_or_table }}</p>
          </section>

          <section class="card">
            <h2>Metode pembayaran</h2>
            <div class="pay-list">
              <label class="pay-opt" :class="{active: form.payment_method==='COD'}">
                <input type="radio" name="payment" value="COD" v-model="form.payment_method">
                <span class="pay-body"><span class="pay-title">COD</span><span class="pay-sub">Bayar saat pesanan diterima</span></span>
              </label>
              <label class="pay-opt" :class="{active: form.payment_method==='QRIS'}">
                <input type="radio" name="payment" value="QRIS" v-model="form.payment_method">
                <span class="pay-body"><span class="pay-title">QRIS</span><span class="pay-sub">Scan dari e-wallet atau m-banking</span></span>
              </label>
              <label class="pay-opt" :class="{active: form.payment_method==='Transfer'}">
                <input type="radio" name="payment" value="Transfer" v-model="form.payment_method">
                <span class="pay-body"><span class="pay-title">Transfer</span><span class="pay-sub">Transfer ke rekening bank</span></span>
              </label>
            </div>
            <p v-if="form.errors.payment_method" class="err">{{ form.errors.payment_method }}</p>
          </section>

          <div class="mobile-submit">
            <button type="submit" class="submit" :disabled="form.processing">Buat Pesanan · {{ rp(total) }}</button>
          </div>
        </form>

        <aside class="sum">
          <div class="sum-head">
            <h2>Pesananmu</h2>
            <Link v-if="!direct" href="/cart" class="ubah">Ubah</Link>
          </div>

          <div class="sum-items">
            <div v-for="it in items" :key="it.menu_id + '-' + (it.notes||'')" class="sum-item">
              <img v-if="resolveImage(it.image)" :src="resolveImage(it.image)" :alt="it.name" class="sum-thumb">
              <div v-else class="sum-thumb ph"></div>
              <div class="sum-info">
                <div class="sum-name">{{ it.name }}</div>
                <div class="sum-meta">{{ it.quantity }} × {{ rp(it.price) }}<span v-if="notesFor(it)"> · + {{ notesFor(it) }}</span></div>
              </div>
              <div class="sum-price">{{ rp(it.price * it.quantity) }}</div>
            </div>
          </div>

          <div class="sum-total">
            <span>Total bayar</span>
            <b>{{ rp(total) }}</b>
          </div>

          <button type="button" class="submit desktop-submit" :disabled="form.processing" @click="submit">
            Buat Pesanan · {{ rp(total) }}
          </button>
          <p class="sum-note">Status pesanan bisa dipantau setelah ini</p>
          <Link v-if="direct" href="/" class="back-link">Kembali</Link>
        </aside>
      </div>
    </main>
  </CustomerLayout>
</template>

<style scoped>
.c{max-width:1200px;margin:0 auto;padding:28px 24px 10px;color:var(--color-ink)}
.steps{display:flex;align-items:center;gap:14px;margin-bottom:18px;font-size:14px;color:#a8a09a;flex-wrap:wrap}
.steps span{display:inline-flex;align-items:center;gap:10px}
.steps i{width:28px;height:28px;border-radius:999px;background:#ece7e1;color:#8a827c;display:inline-flex;align-items:center;justify-content:center;font-style:normal;font-weight:700;font-size:13px}
.steps .on{color:var(--color-ink);font-weight:700}
.steps .on i{background:var(--color-yellow);color:var(--color-ink)}
.steps .ok{color:#7a8a74}
.steps .ok i{background:#e7efe4;color:var(--color-olive)}
.steps hr{width:54px;border:0;border-top:1.5px solid #ddd5cd}
.steps-direct{margin-bottom:18px;font-size:14px;color:var(--color-ink-soft);display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.steps-direct b{color:var(--color-ink)}
.steps-direct .arr{color:#b8b0a8}
h1{font:800 52px/1.05 var(--font-display);letter-spacing:-.03em;margin:0 0 10px}
.direct-note{margin:0 0 22px;font-size:14px;color:var(--color-ink-soft);background:#fbf8f4;border:1px solid #efe8df;border-radius:12px;padding:12px 14px;max-width:760px}
.grid{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(320px,.9fr);gap:28px;align-items:start;margin-top:18px}
.form{display:flex;flex-direction:column;gap:20px}
.card,.sum{background:#fff;border:1px solid var(--color-line);border-radius:22px;box-shadow:0 6px 20px rgba(74,55,40,.04)}
.card{padding:24px}
.card h2,.sum h2{font:800 30px/1.15 var(--font-display);margin:0 0 18px;color:var(--color-ink)}
.field{margin-bottom:16px}
.field:last-child{margin-bottom:0}
.field label{display:block;font-size:14px;font-weight:700;color:var(--color-ink);margin-bottom:8px}
.field input,.field textarea{width:100%;min-height:50px;border:1.5px solid #e3ddd7;border-radius:14px;padding:12px 16px;font:inherit;font-size:14px;color:var(--color-ink);background:var(--color-field)}
.field textarea{min-height:96px;resize:vertical}
.field input:focus,.field textarea:focus{outline:none;border-color:#cfc4b8}
.help{margin:8px 0 0;font-size:12px;color:#8f877f}
.err{margin:8px 0 0;font-size:12px;color:#b85c5c}
.choice-list,.pay-list{display:flex;flex-direction:column;gap:12px}
.choice,.pay-opt{display:flex;gap:14px;align-items:flex-start;padding:14px 4px;cursor:pointer}
.choice input,.pay-opt input{width:18px;height:18px;margin-top:3px;accent-color:var(--color-olive);flex:none}
.choice-title,.pay-title{display:block;font-size:16px;font-weight:700;color:var(--color-ink);margin-bottom:2px}
.choice-sub,.pay-sub{display:block;font-size:13px;color:var(--color-ink-soft)}
.sum{padding:24px;position:sticky;top:20px}
.sum-head{display:flex;justify-content:space-between;gap:16px;align-items:center;margin-bottom:8px}
.ubah{font-size:14px;font-weight:700;color:var(--color-olive)}
.sum-items{display:flex;flex-direction:column}
.sum-item{display:grid;grid-template-columns:54px minmax(0,1fr) auto;gap:14px;align-items:start;padding:16px 0;border-bottom:1px solid #f0ece8}
.sum-thumb{width:54px;height:54px;border-radius:12px;object-fit:cover;background:#efe8df;display:block}
.ph{background:linear-gradient(180deg,#eee7df,#ddd2c6)}
.sum-name{font-size:15px;font-weight:700;color:var(--color-ink);margin-bottom:4px}
.sum-meta{font-size:13px;color:var(--color-ink-soft);line-height:1.7}
.sum-price{font-size:15px;font-weight:700;color:var(--color-ink);white-space:nowrap}
.sum-total{display:flex;justify-content:space-between;gap:16px;align-items:baseline;padding:18px 0 6px;font-size:18px;font-weight:700;color:var(--color-ink)}
.sum-total b{font-size:30px;font-weight:800}
.submit{width:100%;min-height:52px;border-radius:999px;background:var(--color-yellow);color:var(--color-ink);font-size:15px;font-weight:800;border:0;display:inline-flex;align-items:center;justify-content:center;margin-top:14px}
.submit:disabled{opacity:.7;cursor:not-allowed}
.sum-note{margin:14px 0 0;font-size:13px;color:#8a827c;text-align:center}
.back-link{display:inline-block;margin-top:14px;font-size:14px;font-weight:700;color:var(--color-olive)}
.mobile-submit{display:none}
@media (max-width:980px){.grid{grid-template-columns:1fr}.sum{position:static}.desktop-submit{display:none}.mobile-submit{display:block}}
@media (max-width:700px){.c{padding:20px 16px 8px}h1{font-size:40px}.card,.sum{padding:20px}.card h2,.sum h2{font-size:26px}.sum-item{grid-template-columns:48px minmax(0,1fr);}.sum-price{grid-column:2}}
</style>
