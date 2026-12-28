<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  cart: Object,
  total: Number,
  direct: Boolean,
  direct_menu: Number,
})

const items = computed(() => Object.values(props.cart || {}))
const form = useForm({
  customer_name: '',
  phone: '',
  address_or_table: '',
  payment_method: 'COD',
  direct_menu: props.direct_menu ?? null,
})
const receive = ref('meja')

function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
function submit() {
  form.post('/checkout')
}
</script>

<template>
  <Head title="Checkout" />
  <CustomerLayout>
    <main class="c">
      <div v-if="direct" class="steps-direct">Pesan langsung · 1 Data &amp; Pembayaran → 2 Selesai</div>
      <div v-else class="steps"><span class="ok"><i>✓</i>Keranjang</span><hr><span class="on"><i>2</i>Data &amp; Pembayaran</span><hr><span><i>3</i>Selesai</span></div>
      <h1>Checkout</h1>
      <p v-if="direct" class="info">Hanya item ini yang dipesan. Isi keranjangmu tidak berubah.</p>
      <form class="grid" @submit.prevent="submit">
        <div>
          <div class="card">
            <h2>Data pemesan</h2>
            <div class="two">
              <label class="f" :class="{bad: !!form.errors.customer_name}">
                Nama pemesan
                <input v-model="form.customer_name" name="nama" autocomplete="name" placeholder="Nama kamu" required>
                <span class="help">{{ form.errors.customer_name || 'Untuk memanggil pesananmu' }}</span>
              </label>
              <label class="f" :class="{bad: !!form.errors.phone}">
                No. HP
                <input v-model="form.phone" name="hp" type="tel" inputmode="numeric" autocomplete="tel" placeholder="08xxxxxxxxxx" required>
                <span class="help">{{ form.errors.phone || 'Dipakai kalau kami perlu menghubungimu' }}</span>
              </label>
            </div>
          </div>

          <div class="card">
            <h2>Terima pesanan</h2>
            <div class="choice" style="--n:2">
              <label class="opt"><input type="radio" name="terima" value="meja" v-model="receive"><span><b>Makan di tempat</b><small>Diantar ke mejamu</small></span></label>
              <label class="opt"><input type="radio" name="terima" value="antar" v-model="receive"><span><b>Diantar ke alamat</b><small>Tulis alamat lengkap</small></span></label>
            </div>
            <label class="f" :class="{bad: !!form.errors.address_or_table}">
              <span>{{ receive === 'antar' ? 'Alamat pengiriman' : 'Nomor meja' }}</span>
              <input v-model="form.address_or_table" :placeholder="receive === 'antar' ? 'Nama jalan, nomor rumah, patokan' : 'Contoh: Meja 5'" required>
              <span class="help">{{ form.errors.address_or_table || (receive === 'antar' ? 'Sertakan patokan agar mudah ditemukan' : 'Lihat angka di mejamu') }}</span>
            </label>
          </div>

          <div class="card">
            <h2>Metode pembayaran</h2>
            <div class="choice" style="--n:3;margin:0">
              <label class="opt"><input type="radio" name="bayar" value="COD" v-model="form.payment_method"><span><b>COD</b><small>Bayar saat pesanan diterima</small></span></label>
              <label class="opt"><input type="radio" name="bayar" value="QRIS" v-model="form.payment_method"><span><b>QRIS</b><small>Scan dari e-wallet atau m-banking</small></span></label>
              <label class="opt"><input type="radio" name="bayar" value="Transfer" v-model="form.payment_method"><span><b>Transfer</b><small>Transfer ke rekening bank</small></span></label>
            </div>
            <span v-if="form.errors.payment_method" class="field-error">{{ form.errors.payment_method }}</span>
          </div>
        </div>

        <aside class="card" style="margin-bottom:0">
          <div style="display:flex;justify-content:space-between;align-items:baseline">
            <h2 style="margin-bottom:6px">Pesananmu</h2>
            <Link v-if="!direct" href="/cart" style="font-size:14px;font-weight:600;color:var(--color-olive-dark)">Ubah</Link>
            <Link v-else :href="`/menu/${direct_menu}`" style="font-size:14px;font-weight:600;color:var(--color-olive-dark)">Kembali</Link>
          </div>
          <div v-for="item in items" :key="item.menu_id" class="s">
            <img v-if="resolveImage(item.image)" :src="resolveImage(item.image)" :alt="item.name">
            <div v-else class="ph">Foto</div>
            <div>
              <b>{{ item.name }}</b>
              <small>{{ item.quantity }} × {{ rp(item.price) }}<template v-if="item.notes"> · {{ item.notes }}</template></small>
            </div>
            <b>{{ rp(item.price * item.quantity) }}</b>
          </div>
          <div class="total"><span>Total bayar</span><b>{{ rp(total) }}</b></div>
          <button class="paybtn" type="submit" :disabled="form.processing">{{ form.processing ? 'Memproses...' : `Buat Pesanan · ${rp(total)}` }}</button>
          <p class="hint" id="msg" role="alert" v-if="form.hasErrors">Masih ada data yang belum lengkap.</p>
          <p class="hint">Status pesanan bisa dipantau setelah ini</p>
        </aside>
      </form>
    </main>
  </CustomerLayout>
</template>

<style scoped>
.c{width:1200px;max-width:calc(100% - 48px);margin:0 auto;padding:12px 0 72px}
.steps{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:600;color:var(--color-ink-soft);margin-bottom:24px;flex-wrap:wrap}.steps span{display:flex;align-items:center;gap:8px}.steps i{font-style:normal;width:28px;height:28px;border-radius:50%;border:1.5px solid var(--color-ink-soft);display:flex;align-items:center;justify-content:center;font-size:13px;flex:none}.steps .on{color:var(--color-ink)}.steps .on i{background:var(--color-ink);border-color:var(--color-ink);color:var(--color-surface)}.steps .ok i{background:var(--color-olive);border-color:var(--color-olive);color:var(--color-surface)}.steps hr{width:56px;border:0;border-top:1.5px solid var(--color-line);flex:none}
h1{font:800 60px/1.1 var(--font-display);letter-spacing:-.04em;color:var(--color-olive);margin-bottom:24px}
.steps-direct{font-size:14px;font-weight:700;color:var(--color-ink-soft);margin-bottom:12px}
.steps-direct + h1{margin-bottom:12px}
.info{display:inline-block;margin-bottom:20px;padding:10px 16px;border-radius:12px;background:var(--color-yellow-soft);font-size:14px;font-weight:600}
.grid{display:grid;grid-template-columns:1fr 400px;gap:28px;align-items:start}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px;margin-bottom:20px}
h2{font:800 22px/1.3 var(--font-display);margin-bottom:18px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:16px}
label.f{display:block;font-size:14px;font-weight:600}
label.f input,label.f textarea{display:block;width:100%;margin-top:8px;padding:14px 16px;border-radius:12px;border:1.5px solid var(--color-line);background:var(--color-field);font:400 15px var(--font-body);color:var(--color-ink);resize:none}
input:focus,textarea:focus{outline:3px solid var(--color-yellow);outline-offset:1px}
.help{display:block;margin-top:6px;font-weight:400;font-size:13px;color:var(--color-ink-soft)}
.bad input,.bad textarea{border-color:#a4332a!important}.bad .help{color:#a4332a;font-weight:600}
.field-error{margin-top:8px;color:#a4332a;font-size:13px;font-weight:600}
.choice{display:grid;grid-template-columns:repeat(var(--n),1fr);gap:12px;margin-bottom:18px}
.opt{display:flex;gap:12px;align-items:flex-start;padding:16px;border-radius:14px;border:1.5px solid var(--color-line);cursor:pointer;min-width:0}.opt input{flex:none;margin-top:4px;width:18px;height:18px;accent-color:var(--color-ink)}.opt b{display:block;font-size:15px}.opt small{font-size:13px;color:var(--color-ink-soft);display:block;line-height:1.4}.opt:has(input:checked){border-color:var(--color-ink);background:var(--color-yellow-soft)}
.s{display:grid;grid-template-columns:56px 1fr auto;gap:14px;align-items:center;padding:12px 0;border-bottom:1px solid var(--color-line);font-size:14px}.s img,.ph{width:56px;height:56px;border-radius:12px;object-fit:cover;background:#efe9e3}.ph{display:flex;align-items:center;justify-content:center;font-size:10px;color:#a79d94}.s small{display:block;color:var(--color-ink-soft)}.s b{overflow-wrap:anywhere}
.total{display:flex;justify-content:space-between;align-items:center;padding-top:16px;gap:12px}.total b{font:800 32px/1.2 var(--font-display);text-align:right}
.paybtn{width:100%;margin-top:20px;padding:18px;border:0;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-weight:700;font-size:16px;cursor:pointer}
.hint{text-align:center;margin-top:12px;font-size:13px;color:var(--color-ink-soft)}#msg{font-weight:600;color:#a4332a}
@media (max-width: 1000px){.grid{grid-template-columns:1fr}}
@media (max-width: 700px){.c{max-width:calc(100% - 32px);padding:8px 0 48px}h1{font-size:40px}.card{padding:20px;border-radius:20px}.two{grid-template-columns:1fr}.choice{grid-template-columns:1fr !important}.total b{font-size:28px}}
</style>
