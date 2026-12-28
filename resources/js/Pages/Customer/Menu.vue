<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  categories: Array,
  menus: Array,
  filters: Object,
})

function img(src) {
  if (!src) return '/images/menus/risol-mayo.jpg'
  if (/^https?:\/\//.test(src)) return src
  return '/' + String(src).replace(/^\/+/, '')
}
function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID') }
function add(menu) {
  router.post(`/cart/add/${menu.id}`, {}, { preserveScroll: true })
}
function openDetail(menu) {
  router.get(`/menu/${menu.id}`)
}
function filterBy(cat) {
  router.get('/menu', { category: cat || undefined, search: props.filters?.search || undefined }, { preserveState: true, preserveScroll: true })
}
function search(e) {
  const q = new FormData(e.target).get('search')
  router.get('/menu', { search: q || undefined, category: props.filters?.category || undefined }, { preserveState: true, preserveScroll: true })
}
</script>

<template>
  <Head title="Menu" />
  <CustomerLayout>
    <section class="menu-page">
      <div class="menu-head">
        <div>
          <p class="eyebrow">Dapur Cerita</p>
          <h1>Semua menu</h1>
          <p class="sub">Pilih jajanan favoritmu, lalu tambahkan ke keranjang.</p>
        </div>
        <form class="search" @submit.prevent="search">
          <input name="search" :value="filters?.search || ''" type="search" placeholder="Cari menu..." aria-label="Cari menu">
          <button type="submit">Cari</button>
        </form>
      </div>

      <div class="cats">
        <button class="cat" :class="{ on: !filters?.category }" @click="filterBy('')">Semua</button>
        <button v-for="c in categories" :key="c.id" class="cat" :class="{ on: filters?.category === c.slug }" @click="filterBy(c.slug)">{{ c.name }}</button>
      </div>

      <div class="grid">
        <article v-for="m in menus" :key="m.id" class="card" :class="{ off: !m.is_available }" role="button" tabindex="0" @click="openDetail(m)" @keydown.enter.prevent="openDetail(m)" @keydown.space.prevent="openDetail(m)">
          <div class="photo-wrap">
            <img :src="img(m.image)" :alt="m.name" class="photo">
            <span v-if="!m.is_available" class="badge-off">Habis</span>
          </div>
          <div class="body">
            <div class="top">
              <h3>{{ m.name }}</h3>
              <p class="desc">{{ m.description || 'Menu lezat dari Dapur Cerita.' }}</p>
            </div>
            <div class="bottom">
              <div>
                <p class="price">{{ rp(m.price) }}</p>
                <p class="meta">{{ m.category?.name || 'Menu' }}</p>
              </div>
              <button v-if="m.is_available" type="button" class="add" @click.stop="add(m)">+ Tambah</button>
              <span v-else class="add disabled">Habis</span>
            </div>
          </div>
        </article>
      </div>

      <div v-if="!menus?.length" class="empty">
        <h3>Menu tidak ditemukan</h3>
        <p>Coba kata kunci lain atau pilih kategori berbeda.</p>
      </div>
    </section>
  </CustomerLayout>
</template>

<style scoped>
.menu-page{max-width:1200px;margin:0 auto;padding:24px 16px 56px}
.menu-head{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin:10px 0 22px;flex-wrap:wrap}
.eyebrow{font-size:13px;font-weight:700;color:var(--color-olive);margin:0 0 8px;letter-spacing:.02em}
h1{margin:0;font:800 48px/1.1 var(--font-display);color:var(--color-olive);letter-spacing:-.03em}
.sub{margin:10px 0 0;color:var(--color-ink-soft);font-size:15px}
.search{display:flex;gap:10px;align-items:center}
.search input{width:min(320px,70vw);height:48px;padding:0 16px;border-radius:12px;border:1px solid var(--color-line);background:var(--color-field);font:inherit;color:var(--color-ink)}
.search button{height:48px;padding:0 20px;border:0;border-radius:12px;background:var(--color-ink);color:#fff;font:700 14px/1 var(--font-body);cursor:pointer}
.cats{display:flex;gap:10px;flex-wrap:wrap;margin:0 0 24px}
.cat{height:40px;padding:0 16px;border-radius:999px;border:1px solid var(--color-line);background:#fff;color:var(--color-ink-soft);font:600 13px/1 var(--font-body);cursor:pointer}
.cat.on{background:var(--color-olive);border-color:var(--color-olive);color:#fff}
.grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.card{background:var(--color-surface);border:1px solid rgba(24,21,17,.06);border-radius:24px;overflow:hidden;display:flex;flex-direction:column;min-width:0;cursor:pointer}
.photo-wrap{position:relative;background:#efe5d8;aspect-ratio:1/1;overflow:hidden}
.photo{width:100%;height:100%;object-fit:cover;display:block}
.card.off .photo{filter:grayscale(.15) brightness(.92)}
.badge-off{position:absolute;top:14px;left:14px;padding:8px 12px;border-radius:999px;background:rgba(24,21,17,.78);color:#fff;font-size:12px;font-weight:700}
.body{padding:18px 18px 20px;display:flex;flex-direction:column;gap:18px;flex:1}
.top h3{margin:0;font:700 28px/1.15 var(--font-display);color:var(--color-ink);letter-spacing:-.02em}
.desc{margin:8px 0 0;font-size:14px;line-height:1.7;color:var(--color-ink-soft);min-height:44px}
.bottom{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-top:auto}
.price{margin:0;font-size:22px;font-weight:800;color:var(--color-ink)}
.meta{margin:4px 0 0;font-size:12px;color:var(--color-ink-soft)}
.add{height:44px;padding:0 18px;border:0;border-radius:999px;background:var(--color-olive);color:#fff;font:700 14px/1 var(--font-body);cursor:pointer;white-space:nowrap}
.add:hover{filter:brightness(.96)}
.add.disabled{display:inline-flex;align-items:center;background:#e8e1d8;color:#7a746c;cursor:default}
.empty{padding:48px 20px;text-align:center;color:var(--color-ink-soft)}
.empty h3{margin:0 0 8px;color:var(--color-ink);font:700 24px/1.2 var(--font-display)}
@media (max-width:1100px){.grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media (max-width:800px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}h1{font-size:40px}}
@media (max-width:560px){.grid{grid-template-columns:1fr}.menu-head{align-items:flex-start}.search{width:100%}.search input{width:100%;flex:1}h1{font-size:36px}}
</style>