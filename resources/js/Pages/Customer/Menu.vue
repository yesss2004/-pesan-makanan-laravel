<script setup>
import { computed } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  categories: Array,
  menus: Array,
  filters: Object,
})

const tones = ['olive', 'yellow', 'ink', 'soft']
const badgeByName = {
  'risol mayo': '#1 Favorit',
  'risol ayam': 'Isi ayam',
  'dimsum': 'Kukus hangat',
  'chikuwa': 'Teman santai',
}

function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}
function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID') }

const items = computed(() => (props.menus || []).map((menu, index) => {
  const key = (menu.name || '').toLowerCase().trim()
  return {
    ...menu,
    image: resolveImage(menu.image),
    price_formatted: rp(menu.price),
    old_price_formatted: rp(Math.round(Number(menu.price) * 1.2)),
    badge: badgeByName[key] || ['Favorit', 'Gurih', 'Hangat', 'Spesial'][index % 4],
    description: menu.description || 'Dibuat segar dengan bahan pilihan, pas untuk teman santai.',
    category_name: menu.category?.name || 'Menu',
    category_slug: menu.category?.slug || '',
    tone: tones[index % 4],
    sold: menu.is_available ? (31 + (Number(menu.id || index + 1) * 7) % 40) + ' terjual' : 'Habis',
  }
}))

function staggerStyle(index) {
  const margins = [0, 36, 8, 44]
  const mt = margins[index % 4]
  return mt ? { marginTop: mt + 'px' } : undefined
}
function openDetail(menu) { router.get(`/menu/${menu.id}`) }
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
    <section class="menu-wrap">
      <div class="menu-head">
        <div class="menu-head-left">
          <div>
            <p class="eyebrow">Dapur Cerita</p>
            <h1>Pilihan Menu</h1>
            <p class="sub">Pilih jajanan favoritmu, lalu lihat detail untuk memesan.</p>
          </div>
          <span class="menu-count">{{ items.length }} menu</span>
        </div>
        <form class="search" @submit.prevent="search">
          <input name="search" :value="filters?.search || ''" type="search" placeholder="Cari menu..." aria-label="Cari menu">
          <button type="submit">Cari</button>
        </form>
      </div>

      <div class="pills">
        <button class="pill" :class="{ active: !filters?.category }" @click="filterBy('')">Semua</button>
        <button v-for="c in categories" :key="c.id" class="pill" :class="{ active: filters?.category === c.slug }" @click="filterBy(c.slug)">{{ c.name }}</button>
      </div>

      <div v-if="items.length" class="menu-grid">
        <article
          v-for="(menu, index) in items"
          :key="menu.id"
          class="lc"
          :data-tone="menu.tone"
          :style="staggerStyle(index)"
          @click="openDetail(menu)"
          role="button"
          tabindex="0"
          @keydown.enter.prevent="openDetail(menu)"
          @keydown.space.prevent="openDetail(menu)"
        >
          <div class="ph">
            <img v-if="menu.image" :src="menu.image" :alt="menu.name">
            <div v-else class="ph-empty">Foto segera hadir</div>
          </div>
          <span class="st"><b>{{ menu.badge }}</b></span>
          <p class="rt">★★★★★</p>
          <h3>{{ menu.name }}</h3>
          <p class="d">{{ menu.description }}</p>
          <div class="b">
            <div>
              <strong>{{ menu.price_formatted }}</strong>
              <s>{{ menu.old_price_formatted }}</s>
            </div>
            <span class="sold">{{ menu.sold }}</span>
          </div>
        </article>
      </div>

      <div v-else class="empty">
        <h3>Menu tidak ditemukan</h3>
        <p>Coba kata kunci lain atau pilih kategori berbeda.</p>
      </div>
    </section>
  </CustomerLayout>
</template>

<style scoped>
.menu-wrap { padding:44px 40px 56px; max-width:1280px; margin:0 auto; }
.menu-head { display:flex; justify-content:space-between; align-items:flex-end; gap:24px; margin-bottom:24px; flex-wrap:wrap; }
.menu-head-left { display:flex; align-items:flex-end; gap:20px; flex-wrap:wrap; }
.eyebrow { font-size:13px; font-weight:700; color:var(--color-olive); margin:0 0 8px; letter-spacing:.02em; }
h1 { margin:0; font:800 68px/1.1 var(--font-display); color:var(--color-olive); letter-spacing:-.035em; }
.sub { margin:10px 0 0; color:var(--color-ink-soft); font-size:15px; max-width:520px; }
.menu-count { padding:6px 14px; border-radius:999px; background:var(--color-yellow); font-size:14px; font-weight:700; transform:rotate(-5deg); white-space:nowrap; margin-bottom:10px; }
.search { display:flex; gap:10px; align-items:center; }
.search input { width:min(320px, 70vw); height:48px; padding:0 16px; border-radius:12px; border:1px solid var(--color-line); background:var(--color-field); font:inherit; color:var(--color-ink); }
.search input:focus { outline:3px solid var(--color-yellow-soft); outline-offset:1px; border-color:var(--color-yellow); }
.search button { height:48px; padding:0 20px; border:0; border-radius:12px; background:var(--color-ink); color:#fff; font:700 14px/1 var(--font-body); cursor:pointer; }
.pills { display:flex; gap:8px; flex-wrap:wrap; margin:0 0 28px; }
.pill { padding:9px 17px; border-radius:999px; border:1.5px solid var(--color-ink); font-size:13px; font-weight:600; background:transparent; color:var(--color-ink); cursor:pointer; }
.pill.active { background:var(--color-ink); color:var(--color-surface); }
.menu-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; align-items:start; }
/* LineupCard - same as Doop/Home */
.lc { position:relative; width:100%; padding:12px 12px 18px; border-radius:22px; background:var(--color-olive); color:var(--color-surface); font-family:var(--font-body); cursor:pointer; }
.lc p, .lc h3 { margin:0; }
.lc[data-tone="yellow"] { background:var(--color-yellow); color:var(--color-ink); }
.lc[data-tone="ink"] { background:var(--color-ink); }
.lc[data-tone="soft"] { background:var(--color-yellow-soft); color:var(--color-ink); }
.lc .ph { height:230px; border-radius:14px; overflow:hidden; background:var(--color-surface); margin-bottom:16px; }
.lc .ph img { width:100%; height:100%; object-fit:cover; display:block; }
.lc .ph-empty { width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#a79d94; font-size:13px; background:#f3eee9; }
.lc .st { position:absolute; top:-16px; right:-12px; width:82px; height:82px; display:flex; align-items:center; justify-content:center; text-align:center; background:var(--color-ink); color:var(--color-surface); clip-path:polygon(50% 0,59% 11%,73% 5%,77% 19%,92% 19%,89% 34%,100% 43%,91% 54%,98% 68%,84% 72%,83% 88%,68% 85%,59% 98%,48% 89%,35% 98%,29% 84%,13% 86%,14% 71%,1% 64%,10% 52%,0 39%,13% 32%,9% 17%,25% 17%,30% 3%,42% 11%); }
.lc .st b { font:700 13px/1.15 var(--font-display); transform:rotate(12deg); max-width:60px; display:block; }
.lc[data-tone="ink"] .st { background:var(--color-yellow); color:var(--color-ink); }
.lc .rt { font-size:12px; letter-spacing:2px; margin:0 6px 6px; }
.lc h3 { margin:0 6px 8px; font:800 25px/1.1 var(--font-display); letter-spacing:-.01em; }
.lc .d { margin:0 6px 16px; font-size:13px; line-height:1.55; min-height:40px; opacity:.9; }
.lc .b { display:flex; justify-content:space-between; align-items:flex-end; margin:0 6px; gap:10px; }
.lc strong { display:block; font:800 20px/1.3 var(--font-display); }
.lc s { display:block; font-size:12px; opacity:.75; }
.lc .sold { font-size:12px; font-weight:600; opacity:.85; }
.empty { padding:48px 20px; text-align:center; color:var(--color-ink-soft); background:var(--color-surface); border:1px solid var(--color-line); border-radius:20px; }
.empty h3 { margin:0 0 8px; color:var(--color-ink); font:700 24px/1.2 var(--font-display); }
@media (max-width: 1100px) {
  .menu-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media (max-width: 900px) {
  .menu-wrap { padding:36px 16px 48px; }
  h1 { font-size:52px; }
}
@media (max-width: 640px) {
  .menu-grid { grid-template-columns:1fr; }
  .menu-grid .lc { margin-top:0 !important; }
  h1 { font-size:44px; }
  .search { width:100%; }
  .search input { width:100%; flex:1; }
}
</style>
