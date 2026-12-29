<script setup>
import { computed, ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  cart: Object,
  total: Number,
})

const items = computed(() => Object.values(props.cart || {}))
const count = computed(() => items.value.reduce((s, i) => s + Number(i.quantity || 0), 0))
const menuTotal = computed(() => items.value.reduce((s, i) => s + Number(i.base_price ?? i.price) * Number(i.quantity || 0), 0))
const extraTotal = computed(() => items.value.reduce((s, i) => s + Number(i.extra_price || 0) * Number(i.quantity || 0), 0))
const lastRemoved = ref(null)
const note = ref('')

function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function keyOf(item){ return item.key ?? item.menu_id }
function updateQty(item, qty){
  const id = Object.keys(props.cart || {}).find(k => props.cart[k] === item) ?? item.menu_id
  router.patch(`/cart/${id}`, { quantity: qty }, { preserveScroll: true })
}
function removeItem(item){
  const id = Object.keys(props.cart || {}).find(k => props.cart[k] === item) ?? item.menu_id
  lastRemoved.value = { ...item, _key: id }
  router.delete(`/cart/${id}`, { preserveScroll: true })
}
function undoRemove(){
  const it = lastRemoved.value
  if (!it) return
  router.post(`/cart/add/${it.menu_id}`, {
    quantity: it.quantity,
    extra_price: it.extra_price || 0,
    notes: it.notes || null,
    stay: true,
  }, { preserveScroll: true, onSuccess: () => { lastRemoved.value = null } })
}
</script>

<template>
  <Head title="Keranjang" />
  <CustomerLayout>
    <main class="c">
      <div class="steps"><span class="on"><i>1</i>Keranjang</span><hr><span><i>2</i>Data &amp; Pembayaran</span><hr><span><i>3</i>Selesai</span></div>
      <h1>Keranjang Kamu</h1>

      <div class="grid">
        <div>
          <div class="card">
            <div v-if="items.length" class="list">
              <div v-for="it in items" :key="Object.keys(cart).find(k => cart[k]===it) || it.menu_id" class="item">
                <div class="thumb">
                  <img v-if="resolveImage(it.image)" :src="resolveImage(it.image)" :alt="it.name">
                  <div v-else class="ph"></div>
                </div>
                <div class="info">
                  <div class="top">
                    <div>
                      <h3>{{ it.name }}</h3>
                      <p class="per">{{ rp(it.base_price ?? it.price) }} / porsi</p>
                    </div>
                    <div class="line-total">{{ rp(it.price * it.quantity) }}</div>
                  </div>

                  <div class="controls">
                    <div class="qty">
                      <button type="button" class="qbtn" @click="updateQty(it, Number(it.quantity)-1)" aria-label="Kurangi">−</button>
                      <span class="qnum">{{ it.quantity }}</span>
                      <button type="button" class="qbtn" @click="updateQty(it, Number(it.quantity)+1)" aria-label="Tambah">+</button>
                    </div>
                    <button type="button" class="remove" @click="removeItem(it)">Hapus</button>
                  </div>

                  <div class="addons">
                    <p class="addons-title">Tambahan <span>(per porsi)</span></p>
                    <p v-if="it.notes" class="addons-note">+ {{ it.notes }} <span v-if="it.extra_price">(+{{ rp(it.extra_price) }})</span></p>
                    <p v-else class="addons-note muted">Tanpa tambahan</p>
                  </div>
                </div>
              </div>
            </div>

            <div v-else class="empty">
              <p>Keranjang masih kosong. Yuk pilih menu dulu.</p>
              <Link href="/menu" class="link-yellow">Lihat menu</Link>
            </div>

            <div class="card-foot">
              <Link href="/menu" class="add-more">+ Tambah menu lain</Link>
              <button v-if="lastRemoved" type="button" class="undo" @click="undoRemove">Urungkan</button>
            </div>
          </div>

          <div class="note-card">
            <label class="note-label" for="order-note">Catatan pesanan</label>
            <p class="note-help">Satu catatan untuk seluruh pesanan (opsional).</p>
            <textarea id="order-note" v-model="note" rows="3" placeholder="Contoh: pedas sedang, saus dipisah"></textarea>
          </div>
        </div>

        <aside class="sum">
          <h2>Ringkasan</h2>
          <div class="rows">
            <div class="row"><span>Jumlah porsi</span><b>{{ count }}</b></div>
            <div class="row"><span>Harga menu</span><b>{{ rp(menuTotal) }}</b></div>
            <div class="row"><span>Tambahan</span><b>{{ rp(extraTotal) }}</b></div>
            <div class="row total"><span>Total</span><b>{{ rp(total) }}</b></div>
          </div>
          <Link v-if="items.length" href="/checkout" class="pay">Lanjut ke Pembayaran →</Link>
          <button v-else type="button" class="pay disabled" disabled>Lanjut ke Pembayaran →</button>
          <p class="sum-note">Metode bayar dipilih di langkah berikutnya</p>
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
.steps hr{width:54px;border:0;border-top:1.5px solid #ddd5cd}
h1{font:800 52px/1.05 var(--font-display);letter-spacing:-.03em;margin:0 0 24px}
.grid{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(300px,.9fr);gap:28px;align-items:start}
.card,.sum,.note-card{background:#fff;border:1px solid var(--color-line);border-radius:22px;box-shadow:0 6px 20px rgba(74,55,40,.04)}
.list{padding:8px 22px}
.item{display:grid;grid-template-columns:118px minmax(0,1fr);gap:20px;padding:22px 0;border-bottom:1px solid var(--color-line)}
.item:last-child{border-bottom:0}
.thumb{width:118px;height:118px;border-radius:18px;overflow:hidden;background:#efe8df}
.thumb img,.ph{width:100%;height:100%;object-fit:cover;display:block}
.ph{background:linear-gradient(180deg,#eee7df,#ddd2c6)}
.top{display:flex;justify-content:space-between;gap:16px;align-items:flex-start}
h3{font:800 28px/1.15 var(--font-display);margin:0 0 4px;color:var(--color-ink)}
.per{margin:0;font-size:14px;color:var(--color-ink-soft)}
.line-total{font-size:20px;font-weight:800;color:var(--color-ink);white-space:nowrap}
.controls{display:flex;align-items:center;gap:16px;margin:14px 0 10px;flex-wrap:wrap}
.qty{display:inline-flex;align-items:center;gap:14px}
.qbtn{width:34px;height:34px;border-radius:10px;border:1.5px solid #ddd5cd;background:#fff;font-size:20px;line-height:1;color:var(--color-ink);display:flex;align-items:center;justify-content:center}
.qnum{min-width:16px;text-align:center;font-size:16px;font-weight:700}
.remove{font-size:13px;color:#a06a63;font-weight:600}
.remove:hover{text-decoration:underline}
.addons-title{font-size:14px;font-weight:700;margin:0 0 8px;color:var(--color-ink)}
.addons-title span{font-weight:500;color:var(--color-ink-soft)}
.addons-note{margin:0;font-size:14px;color:var(--color-ink-soft);line-height:1.7}
.addons-note.muted{color:#9a928c}
.card-foot{display:flex;justify-content:space-between;gap:16px;align-items:center;padding:18px 22px;border-top:1px solid var(--color-line);flex-wrap:wrap}
.add-more{font-size:14px;font-weight:700;color:var(--color-olive)}
.undo{font-size:14px;font-weight:600;color:var(--color-ink-soft);text-decoration:underline}
.empty{padding:34px 22px;color:var(--color-ink-soft)}
.link-yellow{display:inline-block;margin-top:12px;font-weight:700;color:var(--color-olive)}
.note-card{margin-top:20px;padding:22px}
.note-label{display:block;font:800 24px/1.2 var(--font-display);margin-bottom:6px;color:var(--color-ink)}
.note-help{margin:0 0 14px;font-size:14px;color:var(--color-ink-soft)}
.note-card textarea{width:100%;min-height:96px;border:1.5px solid #e3ddd7;border-radius:14px;padding:14px 16px;font:inherit;font-size:14px;color:var(--color-ink);background:var(--color-field);resize:vertical}
.note-card textarea:focus{outline:none;border-color:#cfc4b8}
.sum{padding:24px;position:sticky;top:20px}
.sum h2{font:800 34px/1.1 var(--font-display);margin:0 0 18px}
.rows{display:flex;flex-direction:column}
.row{display:flex;justify-content:space-between;gap:16px;padding:12px 0;font-size:15px;color:var(--color-ink-soft);border-bottom:1px solid #f0ece8}
.row b{color:var(--color-ink);font-weight:700}
.row.total{border-bottom:0;padding-top:16px;margin-top:4px;font-size:18px;color:var(--color-ink);font-weight:700}
.row.total b{font-size:28px;font-weight:800}
.pay{margin-top:18px;width:100%;min-height:52px;border-radius:999px;background:var(--color-yellow);color:var(--color-ink);font-size:15px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;border:0}
.pay.disabled{opacity:.55;cursor:not-allowed}
.sum-note{margin:14px 0 0;font-size:13px;color:#8a827c;text-align:center;line-height:1.7}
@media (max-width:980px){.grid{grid-template-columns:1fr}.sum{position:static}}
@media (max-width:700px){.c{padding:20px 16px 8px}h1{font-size:40px}.item{grid-template-columns:84px minmax(0,1fr);gap:14px}.thumb{width:84px;height:84px}.top{flex-direction:column;align-items:flex-start}h3{font-size:24px}.line-total{font-size:18px}.steps hr{width:24px}}
</style>
