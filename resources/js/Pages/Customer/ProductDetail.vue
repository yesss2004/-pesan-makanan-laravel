<script setup>
import { computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  menu: Object,
})

function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}

function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID') }

const menu = computed(() => props.menu || {})
const image = computed(() => resolveImage(menu.value.image))
const price = computed(() => rp(menu.value.price))
const oldPrice = computed(() => rp(Math.round(Number(menu.value.price || 0) * 1.2)))
const sold = computed(() => 31 + (Number(menu.value.id || 1) * 7) % 60)
const available = computed(() => Boolean(menu.value.is_available))
const description = computed(() => menu.value.description || 'Dibuat segar dengan bahan pilihan, pas untuk teman santai.')
const category = computed(() => menu.value.category?.name || 'Menu')

function addToCart() {
  if (!available.value) return
  router.post(`/cart/add/${menu.value.id}`, {}, { preserveScroll: true })
}

function orderNow() {
  if (!available.value) return
  router.get(`/checkout?menu=${menu.value.id}`)
}
</script>

<template>
  <Head :title="menu.name || 'Detail Produk'" />
  <CustomerLayout>
    <main class="c">
      <p class="bc"><Link href="/" class="back">Home</Link> › <Link href="/menu" class="back">Menu</Link> › {{ menu.name }}</p>

      <div class="pd" :data-state="available ? 'ready' : 'habis'">
        <div class="ph">
          <img v-if="image" :src="image" :alt="menu.name">
          <div v-else class="ph-empty">Foto segera hadir</div>
          <span v-if="!available" class="sold-out">Habis</span>
        </div>
        <div>
          <h1>{{ menu.name }}</h1>
          <p class="meta"><span><b>4.8</b> ★★★★★</span><span><b>{{ sold }}</b> terjual</span></p>
          <p class="price">{{ price }}<s v-if="available">{{ oldPrice }}</s></p>

          <dl>
            <dt>Deskripsi</dt><dd>{{ description }}</dd>
            <dt>Tambahan</dt><dd>Saus sambal, saus mayo, keju parut (dipilih di langkah berikutnya)</dd>
            <dt>Kategori</dt><dd>{{ category }}</dd>
            <dt>Terima</dt><dd>Makan di tempat atau diantar ke alamat</dd>
            <dt>Pembayaran</dt><dd>COD, QRIS, atau Transfer</dd>
          </dl>

          <div v-if="available" class="act">
            <button type="button" @click="addToCart">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2 2h2l2.7 12.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L22 7H5"/></svg>
              Masukkan ke Keranjang
            </button>
            <button class="p" type="button" @click="orderNow">Pesan Sekarang</button>
          </div>

          <template v-else>
            <p class="warn">Menu ini sedang habis dan belum bisa dipesan.</p>
            <div class="act">
              <Link class="p other" href="/menu">Lihat menu lain</Link>
            </div>
          </template>
        </div>
      </div>
    </main>
  </CustomerLayout>
</template>

<style scoped>
.c { width:1200px; max-width:calc(100% - 48px); margin:0 auto; padding:12px 0 64px; }
.bc { font-size:13px; color:var(--color-ink-soft); margin-bottom:16px; }
.back { color:inherit; text-decoration:none; cursor:pointer; }
.back:hover { color:var(--color-olive-dark); }
.pd { display:grid; grid-template-columns:480px 1fr; gap:40px; padding:24px; background:var(--color-surface); border:1px solid var(--color-line); border-radius:24px; }
.pd .ph { position:relative; width:480px; height:480px; border-radius:16px; overflow:hidden; background:#efe9e3; }
.pd .ph img { display:block; width:100%; height:100%; object-fit:cover; }
.ph-empty { display:flex; align-items:center; justify-content:center; width:100%; height:100%; color:#a79d94; font-size:16px; }
.sold-out { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; background:rgba(74,55,40,.65); color:var(--color-surface); font:800 20px var(--font-display); }
h1 { font:800 40px/1.2 var(--font-display); }
.meta { display:flex; gap:16px; font-size:14px; color:var(--color-ink-soft); margin:8px 0 16px; }
.meta b { color:var(--color-ink); }
.price { padding:16px 20px; border-radius:14px; background:var(--color-yellow-soft); font:800 34px/1.2 var(--font-display); }
.price s { font:400 15px var(--font-body); color:var(--color-ink-soft); margin-left:12px; }
dl { display:grid; grid-template-columns:120px 1fr; gap:14px 16px; margin:22px 0 28px; font-size:14px; }
dt { color:var(--color-ink-soft); }
.act { display:flex; gap:12px; flex-wrap:wrap; }
button, .other { height:56px; padding:0 32px; border-radius:999px; border:1.5px solid var(--color-ink); background:var(--color-surface); color:var(--color-ink); font:700 15px var(--font-body); cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:10px; text-decoration:none; }
button.p, .other.p { background:var(--color-ink); color:var(--color-surface); min-width:240px; }
.warn { padding:12px 16px; border-radius:12px; background:var(--color-admin-danger-soft); color:var(--color-admin-danger); font-size:13px; font-weight:700; margin-bottom:20px; }
@media (max-width: 1100px) {
  .pd { grid-template-columns:1fr; gap:24px; }
  .pd .ph { width:100%; height:360px; }
}
@media (max-width: 640px) {
  .c { max-width:calc(100% - 32px); padding:8px 0 48px; }
  .pd { padding:16px; }
  .pd .ph { height:280px; }
  h1 { font-size:30px; }
  .price { font-size:28px; }
  dl { grid-template-columns:96px 1fr; }
  .act button, .act .other { width:100%; }
}
</style>
