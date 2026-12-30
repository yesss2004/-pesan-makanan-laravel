<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import CustomerLayout from '../../Layouts/CustomerLayout.vue'

const props = defineProps({
  categories: Array,
  menus: Array,
})

const activeCategory = ref('semua')
const current = ref(0)
let timer = null

const modalOpen = ref(false)
const modalMode = ref('cart')
const selected = ref(null)
const qty = ref(1)
const loading = ref(false)
const addons = ref([
  { name: 'Saus sambal', price: 2000, checked: false },
  { name: 'Saus mayo', price: 3000, checked: false },
  { name: 'Keju parut', price: 3000, checked: false },
])
const selectedAddons = computed(() => addons.value.filter(a => a.checked))
const extraPrice = computed(() => selectedAddons.value.reduce((s, a) => s + a.price, 0))
const modalTotal = computed(() => (Number(selected.value?.price || 0) + extraPrice.value) * qty.value)
const notesText = computed(() => selectedAddons.value.map(a => a.name).join(', '))
function openModal(item, mode) {
  if (!item?.is_available) return
  selected.value = item
  modalMode.value = mode
  qty.value = 1
  loading.value = false
  addons.value = addons.value.map(a => ({ ...a, checked: false }))
  modalOpen.value = true
}
function closeModal(){ if (loading.value) return; modalOpen.value = false; selected.value = null }
function inc(){ if (qty.value < 99) qty.value++ }
function dec(){ if (qty.value > 1) qty.value-- }
function submitModal() {
  if (!selected.value || loading.value) return
  loading.value = true
  if (modalMode.value === 'buy') {
    router.get('/checkout', {
      menu: selected.value.id,
      qty: qty.value,
      extra: extraPrice.value,
      notes: notesText.value || undefined,
    }, {
      onError: () => { loading.value = false },
      onFinish: () => { loading.value = false },
    })
    return
  }
  router.post(`/cart/add/${selected.value.id}`, {
    quantity: qty.value,
    extra_price: extraPrice.value,
    notes: notesText.value || null,
    stay: true,
  }, {
    preserveScroll: true,
    onSuccess: () => closeModal(),
    onError: () => { loading.value = false },
    onFinish: () => { loading.value = false },
  })
}

const badgeByName = {
  'risol mayo': '#1 Favorit',
  'risol ayam': 'Isi ayam',
  'dimsum': 'Kukus hangat',
  'chikuwa': 'Teman santai',
}

const tones = ['olive', 'yellow', 'ink', 'soft']

const items = computed(() => (props.menus || []).map((menu, index) => {
  const key = (menu.name || '').toLowerCase().trim()
  return {
    ...menu,
    image: resolveImage(menu.image),
    price_formatted: 'Rp ' + Number(menu.price).toLocaleString('id-ID'),
    old_price_formatted: 'Rp ' + Math.round(Number(menu.price) * 1.2).toLocaleString('id-ID'),
    badge: badgeByName[key] || ['Favorit', 'Gurih', 'Hangat', 'Spesial'][index % 4],
    description: menu.description || 'Dibuat segar dengan bahan pilihan, pas untuk teman santai.',
    category_name: menu.category?.name || 'Menu',
    category_slug: menu.category?.slug || '',
    tone: tones[index % 4],
    sold: menu.is_available ? (31 + (Number(menu.id || index + 1) * 7) % 40) + ' terjual' : 'Habis',
  }
}))

const featured = computed(() => items.value[current.value] || items.value[0] || null)

const filtered = computed(() => {
  if (activeCategory.value === 'semua') return items.value
  return items.value.filter(i => i.category_slug === activeCategory.value)
})

function resolveImage(image) {
  if (!image) return null
  if (/^https?:\/\//.test(image)) return image
  if (/^(images\/|storage\/|\/)/.test(image)) return '/' + image.replace(/^\//, '')
  return '/images/menus/' + image
}

function go(dir) {
  if (!items.value.length) return
  current.value = (current.value + dir + items.value.length) % items.value.length
}

function resetTimer() {
  if (timer) clearInterval(timer)
  if (items.value.length > 1) timer = setInterval(() => go(1), 4500)
}

function addToCart(menuId) {
  const item = items.value.find(m => m.id === menuId)
  if (item) return openModal(item, 'cart')
}
function orderNow(menuId) {
  const item = items.value.find(m => m.id === menuId)
  if (item) return openModal(item, 'buy')
}
function openDetail(menuId) {
  router.get(`/menu/${menuId}`)
}

function staggerStyle(index) {
  const margins = [0, 36, 8, 44]
  const mt = margins[index % 4]
  return mt ? { marginTop: mt + 'px' } : undefined
}

onMounted(() => { resetTimer() })
onBeforeUnmount(() => { if (timer) clearInterval(timer) })
</script>

<template>
  <Head title="Beranda" />
  <CustomerLayout>
    <section class="hero" id="hero" v-if="featured">
      <button class="arrow" id="prev" type="button" aria-label="Produk sebelumnya" style="left:40px" @click="go(-1); resetTimer()">‹</button>
      <button class="arrow" id="next" type="button" aria-label="Produk berikutnya" style="right:40px" @click="go(1); resetTimer()">›</button>
      <h1 class="hero-title">Super Renyah</h1>
      <div class="hero-shadow"></div>
      <img v-if="featured.image" :src="featured.image" :alt="featured.name" class="hero-shot" id="shot" />
      <div v-else class="hero-shot placeholder" id="shot">Foto menu</div>
      <div class="hero-badge"><span class="info" id="badge">{{ featured.badge }}</span></div>
      <div class="info hero-info">
        <p id="name" class="name">{{ featured.name }}</p>
        <p id="price" class="price">{{ featured.price_formatted }}</p>
        <p id="desc" class="desc">{{ featured.description }}</p>
        <p class="rating"><span class="stars">★★★★★</span> 4.8/5 · Favorit pelanggan</p>
      </div>
      <div class="hero-cta">
        <button class="btn" data-variant="dark" data-width="auto" type="button" :disabled="!featured.is_available" @click="orderNow(featured.id)"><span>Pesan Sekarang</span></button>
        <button class="btn" data-variant="soft" data-width="auto" type="button" :disabled="!featured.is_available" @click="addToCart(featured.id)"><span>Masukkan ke Keranjang</span></button>
      </div>
    </section>

    <div class="bands" aria-hidden="true">
      <div class="band" style="top:36px;transform:rotate(2.6deg);background:var(--color-yellow);color:var(--color-ink)">
        <div class="track">
          <div class="set"><span>Gurih</span><i>✶</i><span>Renyah</span><i>✶</i><span>Lumer</span><i>✶</i><span>Hangat</span><i>✶</i><span>Pedas &amp; Gurih</span><i>✶</i><span>Street Food</span><i>✶</i></div>
          <div class="set"><span>Gurih</span><i>✶</i><span>Renyah</span><i>✶</i><span>Lumer</span><i>✶</i><span>Hangat</span><i>✶</i><span>Pedas &amp; Gurih</span><i>✶</i><span>Street Food</span><i>✶</i></div>
        </div>
      </div>
      <div class="band" style="top:44px;transform:rotate(-2.6deg);background:var(--color-ink);color:var(--color-surface)">
        <div class="track">
          <div class="set"><span>Risol</span><i style="color:var(--color-yellow)">✶</i><span>Dimsum</span><i style="color:var(--color-yellow)">✶</i><span>Chikuwa</span><i style="color:var(--color-yellow)">✶</i><span>Jajanan Kekinian</span><i style="color:var(--color-yellow)">✶</i><span>Dibuat Segar</span><i style="color:var(--color-yellow)">✶</i></div>
          <div class="set"><span>Risol</span><i style="color:var(--color-yellow)">✶</i><span>Dimsum</span><i style="color:var(--color-yellow)">✶</i><span>Chikuwa</span><i style="color:var(--color-yellow)">✶</i><span>Jajanan Kekinian</span><i style="color:var(--color-yellow)">✶</i><span>Dibuat Segar</span><i style="color:var(--color-yellow)">✶</i></div>
        </div>
      </div>
    </div>

    <section class="menu-wrap" id="menu-list">
      <div class="menu-head">
        <div class="menu-head-left">
          <h2>Pilihan Menu</h2>
          <span class="menu-count">{{ items.length }} menu</span>
        </div>
        <div class="menu-filters">
          <button class="pill" :class="{active: activeCategory==='semua'}" @click="activeCategory='semua'">Semua</button>
          <button v-for="cat in categories" :key="cat.id" class="pill" :class="{active: activeCategory===cat.slug}" @click="activeCategory=cat.slug">{{ cat.name }}</button>
        </div>
      </div>
      <div class="menu-grid">
        <article
          v-for="(menu, index) in filtered"
          :key="menu.id"
          class="lc"
          :data-tone="menu.tone"
          :style="staggerStyle(index)"
          @click="openDetail(menu.id)"
          role="button"
          tabindex="0"
          @keydown.enter.prevent="openDetail(menu.id)"
          @keydown.space.prevent="openDetail(menu.id)"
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
    </section>

    <div v-if="modalOpen && selected" class="modal-backdrop" @click.self="closeModal">
      <div class="modal-card" role="dialog" aria-modal="true" aria-label="Pilih porsi">
        <div class="modal-head">
          <div>
            <h2>{{ selected.name }}</h2>
            <p>{{ selected.price_formatted }} / porsi</p>
          </div>
          <button type="button" class="modal-close" @click="closeModal" aria-label="Tutup">×</button>
        </div>
        <div class="modal-body">
          <p class="addon-title">Tambahan <span>(per porsi)</span></p>
          <label v-for="(a, i) in addons" :key="a.name" class="addon-row">
            <span class="addon-left">
              <input type="checkbox" v-model="addons[i].checked">
              <span>{{ a.name }}</span>
            </span>
            <span class="addon-price">+Rp {{ Number(a.price).toLocaleString('id-ID') }}</span>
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
            <span v-else-if="modalMode === 'cart'">Masukkan ke Keranjang</span>
            <span v-else>Lanjut ke Pembayaran →</span>
            <span class="modal-total">Rp {{ Number(modalTotal).toLocaleString('id-ID') }}</span>
          </button>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<style scoped>
.hero { position:relative; height:640px; max-width:1280px; margin:0 auto; overflow:hidden; }
.hero-title { position:absolute; top:0; left:0; width:100%; text-align:center; white-space:nowrap; font:800 176px/1.2 var(--font-display); letter-spacing:-.045em; color:var(--color-olive); }
.hero-shadow { position:absolute; left:410px; top:500px; width:460px; height:44px; border-radius:50%; background:radial-gradient(closest-side,rgba(74,55,40,.28),rgba(74,55,40,0)); }
.hero-shot { position:absolute; left:390px; top:128px; width:500px; height:500px; border-radius:50%; object-fit:cover; object-position:50% 50%; border:10px solid var(--color-surface); box-shadow:0 18px 40px rgba(74,55,40,.28); transition:opacity .22s,transform .3s; background:#efe9e3; }
.hero-shot.placeholder { display:flex; align-items:center; justify-content:center; color:#a79d94; font-size:16px; text-align:center; padding:24px; }
.hero-badge { position:absolute; left:832px; top:168px; width:136px; height:136px; background:var(--color-ink); color:var(--color-surface); display:flex; align-items:center; justify-content:center; text-align:center; clip-path:polygon(50% 0,59% 11%,73% 5%,77% 19%,92% 19%,89% 34%,100% 43%,91% 54%,98% 68%,84% 72%,83% 88%,68% 85%,59% 98%,48% 89%,35% 98%,29% 84%,13% 86%,14% 71%,1% 64%,10% 52%,0 39%,13% 32%,9% 17%,25% 17%,30% 3%,42% 11%); }
.hero-badge span { font:800 21px/1.1 var(--font-display); transform:rotate(12deg); max-width:100px; display:block; }
.hero-info { position:absolute; left:40px; top:430px; width:310px; transition:opacity .22s; }
.hero-info .name { font:800 27px/1.2 var(--font-display); }
.hero-info .price { font:800 27px/1.3 var(--font-display); color:var(--color-olive); margin-bottom:6px; }
.hero-info .desc { font-size:15px; line-height:1.6; min-height:48px; }
.hero-info .rating { margin-top:8px; font-size:13px; color:var(--color-ink-soft); }
.hero-info .stars { color:var(--color-yellow); letter-spacing:2px; }
.hero-cta { position:absolute; right:40px; top:440px; display:flex; flex-direction:column; align-items:flex-end; gap:12px; }
.btn { box-sizing:border-box; display:inline-flex; align-items:center; justify-content:center; padding:11px 20px; border-radius:999px; border:1px solid transparent; font:600 14px/1.6 var(--font-body); white-space:nowrap; background:var(--color-ink); color:var(--color-surface); cursor:pointer; }
.btn[data-variant="soft"] { background:var(--color-surface); border-color:var(--color-line); color:var(--color-ink); }
.btn:disabled { opacity:.45; cursor:not-allowed; }
.arrow { position:absolute; top:346px; width:60px; height:60px; border-radius:50%; border:1.5px solid var(--color-ink); background:var(--color-surface); color:var(--color-ink); font:600 30px/1 var(--font-body); cursor:pointer; z-index:3; }
.arrow:hover { background:var(--color-ink); color:var(--color-surface); }
.bands { position:relative; height:150px; overflow:hidden; }
.band { position:absolute; left:-60px; width:1400px; height:66px; display:flex; align-items:center; gap:26px; white-space:nowrap; font-family:var(--font-display); font-size:27px; font-weight:800; text-transform:uppercase; padding-left:0; overflow:hidden; }
.band i { font-style:normal; font-size:20px; }
.track,.set { display:flex; flex:none; align-items:center; gap:26px; }
.track { gap:0; animation:run 70s linear infinite; }
.set { padding-right:26px; }
.band+.band .track { animation-direction:reverse; }
@keyframes run { to { transform:translateX(-50%); } }
.menu-wrap { padding:44px 40px 56px; max-width:1280px; margin:0 auto; }
.menu-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:40px; gap:20px; flex-wrap:wrap; }
.menu-head-left { display:flex; align-items:center; gap:16px; flex-wrap:wrap; }
.menu-head h2 { font:800 68px/1.1 var(--font-display); letter-spacing:-.035em; margin:0; }
.menu-count { padding:6px 14px; border-radius:999px; background:var(--color-yellow); font-size:14px; font-weight:700; transform:rotate(-5deg); }
.menu-filters { display:flex; gap:8px; flex-wrap:wrap; }
.pill { padding:9px 17px; border-radius:999px; border:1.5px solid var(--color-ink); font-size:13px; font-weight:600; background:transparent; color:var(--color-ink); cursor:pointer; }
.pill.active { background:var(--color-ink); color:var(--color-surface); }
.menu-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; align-items:start; }
/* LineupCard */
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
.lc .b { display:flex; justify-content:space-between; align-items:flex-end; margin:0 6px; }
.lc strong { display:block; font:800 20px/1.3 var(--font-display); }
.lc s { display:block; font-size:12px; opacity:.75; }
.lc .sold { font-size:12px; font-weight:600; opacity:.85; }
@media (max-width: 1100px) {
  .menu-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
  .hero-title { font-size:120px; }
  .hero-shot { left:320px; width:420px; height:420px; }
  .hero-shadow { left:340px; width:380px; }
  .hero-badge { left:700px; }
}
@media (max-width: 900px) {
  .hero { height:auto; padding:24px 16px 0; display:flex; flex-direction:column; align-items:center; }
  .hero-title { position:static; font-size:72px; white-space:normal; line-height:1; }
  .hero-shadow, .hero-badge { display:none; }
  .hero-shot { position:static; width:min(78vw,420px); height:min(78vw,420px); margin:16px auto; }
  .hero-info { position:static; width:100%; max-width:420px; text-align:center; }
  .hero-cta { position:static; align-items:center; margin-top:18px; padding-bottom:8px; }
  .arrow { top:260px; width:48px; height:48px; }
  .menu-wrap { padding:36px 16px 48px; }
  .menu-head h2 { font-size:52px; }
}
@media (max-width: 640px) {
  .menu-grid { grid-template-columns:1fr; }
  .menu-grid .lc { margin-top:0 !important; }
  .menu-head h2 { font-size:44px; }
  .hero-title { font-size:56px; }
  .arrow { top:220px; }
}
@media (prefers-reduced-motion: reduce) { .track { animation:none; } }
/* modal */
.modal-backdrop{position:fixed;inset:0;background:rgba(74,55,40,.28);display:flex;align-items:center;justify-content:center;padding:20px;z-index:1300}
.modal-card{width:min(480px,100%);background:#fff;border-radius:24px;box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden;color:var(--color-ink);text-align:left}
.modal-head{display:flex;justify-content:space-between;gap:16px;padding:24px 24px 18px;border-bottom:1px solid var(--color-line)}
.modal-head h2{font:800 34px/1.1 var(--font-display);margin:0 0 6px;color:var(--color-ink);letter-spacing:-.02em}
.modal-head p{margin:0;font-size:15px;color:var(--color-ink-soft)}
.modal-close{width:36px;height:36px;border-radius:10px;border:0;background:transparent;color:#8a827c;font-size:28px;line-height:1;display:flex;align-items:center;justify-content:center;flex:none;cursor:pointer}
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
.qty-btn{width:40px;height:40px;border-radius:12px;border:1.5px solid #ddd5cd;background:#fff;color:var(--color-ink);font-size:22px;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer}
.qty-num{min-width:18px;text-align:center;font-size:18px;font-weight:700;color:var(--color-ink)}
.modal-submit{margin-left:auto;min-height:52px;padding:14px 24px;border-radius:999px;border:0;background:var(--color-yellow);color:var(--color-ink);font-size:15px;font-weight:800;display:inline-flex;align-items:center;gap:18px;cursor:pointer}
.modal-submit:disabled{opacity:.7;cursor:not-allowed}
.modal-total{font-weight:800}
@media (max-width:700px){.modal-head,.modal-body,.modal-foot{padding-left:18px;padding-right:18px}.modal-head h2{font-size:30px}.modal-submit{width:100%;margin-left:0;justify-content:space-between}}
</style>