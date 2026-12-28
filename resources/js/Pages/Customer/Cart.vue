<script setup>
import { computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  cart: Object,
  total: Number,
})

const items = computed(() => Object.values(props.cart || {}))
const count = computed(() => items.value.reduce((s, i) => s + Number(i.quantity || 0), 0))

function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function updateQty(id, qty){ router.patch(`/cart/${id}`, { quantity: qty }, { preserveScroll: true }) }
function removeItem(id){ router.delete(`/cart/${id}`, { preserveScroll: true }) }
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
            <div id="list">
              <div v-if="!items.length" class="empty">Keranjang masih kosong. Yuk pilih menu dulu.</div>
              <div v-for="item in items" :key="item.menu_id" class="item">
                <img v-if="resolveImage(item.image)" :src="resolveImage(item.image)" :alt="item.name">
                <div v-else class="ph">Foto</div>
                <div>
                  <h3>{{ item.name }}</h3>
                  <p class="unit">{{ rp(item.price) }} / porsi</p>
                  <p v-if="item.notes" class="note">Catatan: {{ item.notes }}</p>
                </div>
                <div class="qty">
                  <button type="button" :data-d="-1" aria-label="Kurangi" @click="updateQty(item.menu_id, Number(item.quantity)-1)">−</button>
                  <b>{{ item.quantity }}</b>
                  <button type="button" :data-d="1" aria-label="Tambah" @click="updateQty(item.menu_id, Number(item.quantity)+1)">+</button>
                </div>
                <div class="line">{{ rp(item.price * item.quantity) }}</div>
                <button class="del" type="button" :aria-label="`Hapus ${item.name}`" @click="removeItem(item.menu_id)">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>
                </button>
              </div>
            </div>
            <Link class="more" href="/#menu-list">+ Tambah menu lain</Link>
          </div>
        </div>

        <aside class="card">
          <h2 class="sum-title">Ringkasan</h2>
          <div class="row"><span>Jumlah porsi</span><span id="count">{{ count }}</span></div>
          <div class="row"><span>Harga menu</span><span id="base">{{ rp(total) }}</span></div>
          <div class="row"><span>Tambahan</span><span id="extra">Rp 0</span></div>
          <div class="row total"><span>Total</span><b id="total">{{ rp(total) }}</b></div>
          <Link v-if="items.length" class="paybtn" href="/checkout">Lanjut ke Pembayaran →</Link>
          <button v-else class="paybtn" type="button" disabled>Lanjut ke Pembayaran →</button>
          <p class="hint">Metode bayar dipilih di langkah berikutnya</p>
        </aside>
      </div>
    </main>
  </CustomerLayout>
</template>

<style scoped>
.c{width:1200px;max-width:calc(100% - 48px);margin:0 auto;padding:12px 0 72px}
.steps{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:600;color:var(--color-ink-soft);margin-bottom:24px;flex-wrap:wrap}.steps span{display:flex;align-items:center;gap:8px}.steps i{font-style:normal;width:28px;height:28px;border-radius:50%;border:1.5px solid var(--color-ink-soft);display:flex;align-items:center;justify-content:center;font-size:13px;flex:none}.steps .on{color:var(--color-ink)}.steps .on i{background:var(--color-ink);border-color:var(--color-ink);color:var(--color-surface)}.steps hr{width:56px;border:0;border-top:1.5px solid var(--color-line);flex:none}
h1{font:800 60px/1.1 var(--font-display);letter-spacing:-.04em;color:var(--color-olive);margin-bottom:24px}
.grid{display:grid;grid-template-columns:1fr 400px;gap:28px;align-items:start}
.card{background:var(--color-surface);border:1px solid var(--color-line);border-radius:24px;padding:28px}
.item{display:grid;grid-template-columns:104px 1fr 140px 110px 44px;column-gap:20px;row-gap:12px;align-items:center;padding:22px 0;border-bottom:1px solid var(--color-line)}.item:first-child{padding-top:0}.item:last-child{border-bottom:0}
.item img,.ph{width:104px;height:104px;border-radius:16px;object-fit:cover;grid-row:span 2;align-self:start;background:#efe9e3}
.ph{display:flex;align-items:center;justify-content:center;color:#a79d94;font-size:12px}
.item h3{font:800 20px/1.3 var(--font-display);margin:0}.unit{font-size:14px;color:var(--color-ink-soft);margin:0}
.note{font-size:13px;color:var(--color-ink-soft);margin-top:6px}
.qty{display:flex;align-items:center;justify-content:space-between;border:1.5px solid var(--color-ink);border-radius:999px;padding:2px}.qty button{width:44px;height:44px;border:0;border-radius:50%;background:none;font-size:22px;cursor:pointer}.qty button:hover{background:var(--color-yellow-soft)}.qty b{font-size:16px;min-width:20px;text-align:center}
.line{text-align:right;font-weight:700;font-size:16px;white-space:nowrap}
.del{width:44px;height:44px;border-radius:50%;border:1px solid var(--color-line);background:none;display:flex;align-items:center;justify-content:center;cursor:pointer}.del:hover{background:var(--color-yellow-soft)}
.more{display:inline-block;margin-top:20px;font-weight:600;color:var(--color-olive-dark)}
.sum-title{font:800 24px/1.3 var(--font-display);margin-bottom:16px}
.row{display:flex;justify-content:space-between;font-size:15px;padding:6px 0;gap:12px}
.total{border-top:1px solid var(--color-line);margin-top:10px;padding-top:16px;align-items:center}.total b{font:800 32px/1.2 var(--font-display)}
.paybtn{display:flex;align-items:center;justify-content:center;width:100%;margin-top:20px;padding:18px;border:0;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-weight:700;font-size:16px;text-decoration:none;text-align:center;cursor:pointer}.paybtn:disabled{opacity:.4;cursor:default}
.hint{text-align:center;margin-top:12px;font-size:13px;color:var(--color-ink-soft)}
.empty{padding:24px 0;font-weight:600;color:var(--color-ink-soft)}
@media (max-width: 1000px){
  .grid{grid-template-columns:1fr}
  .item{grid-template-columns:96px minmax(0,1fr) auto;grid-template-areas:"img info del" "img qty line";column-gap:16px;align-items:start}
  .item img,.ph{grid-area:img;grid-row:auto;width:96px;height:96px}
  .item > div:nth-child(2){grid-area:info}
  .qty{grid-area:qty}
  .line{grid-area:line;align-self:center;text-align:right}
  .del{grid-area:del;justify-self:end}
}
@media (max-width: 640px){
  .c{max-width:calc(100% - 32px);padding:8px 0 48px}
  h1{font-size:40px}
  .card{padding:20px;border-radius:20px}
  .item{grid-template-columns:84px minmax(0,1fr) 44px;grid-template-areas:"img info del" "qty qty line";gap:12px;padding:18px 0}
  .item img,.ph{width:84px;height:84px}
  .qty{width:100%;max-width:160px}
  .line{font-size:15px}
  .total b{font-size:28px}
}
</style>
