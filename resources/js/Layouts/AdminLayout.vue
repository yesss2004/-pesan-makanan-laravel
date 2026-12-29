<script setup>
import { computed } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'

const props = defineProps({
  page: { type: String, default: 'Ringkasan' },
  pendingCount: { type: Number, default: 0 },
})

const pageState = usePage()
const user = computed(() => pageState.props.auth?.user)
const flash = computed(() => pageState.props.flash || {})
const url = computed(() => pageState.url)

const searchQuery = computed(() => {
  const queryString = url.value.split('?')[1] || ''
  return new URLSearchParams(queryString).get('q') || ''
})

const active = computed(() => {
  if (url.value.startsWith('/admin/orders')) return 'orders'
  if (url.value.startsWith('/admin/menus')) return 'menu'
  if (url.value.startsWith('/admin/finance')) return 'finance'
  return 'home'
})

const initials = computed(() => {
  const name = (user.value?.name || 'Admin').trim()
  return name.split(/\s+/).filter(Boolean).slice(0,2).map(w => w[0].toUpperCase()).join('') || 'AD'
})

const today = new Intl.DateTimeFormat('id-ID', { weekday:'long', day:'2-digit', month:'long', year:'numeric' }).format(new Date())

function logout() {
  router.post('/logout')
}

function doSearch(e) {
  const q = new FormData(e.target).get('q')
  router.get('/admin/orders', q ? { q } : {}, { preserveState: true })
}
</script>

<template>
  <div class="shell">
    <aside class="as" :data-active="active">
      <Link class="brand" href="/">
        <img src="/images/menus/Logo.jpeg" alt="Logo Dapur Cerita">
        <b>Dapur Cerita</b>
      </Link>
      <form class="find" @submit.prevent="doSearch">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
        <input type="search" name="q" :value="searchQuery" placeholder="Cari pesanan..." aria-label="Cari pesanan">
      </form>
      <p class="cap">Menu utama</p>
      <nav aria-label="Navigasi admin">
        <Link class="h" href="/admin/dashboard">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"></path></svg>
          <span>Ringkasan</span><u></u>
        </Link>
        <Link class="o" href="/admin/orders">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"></path></svg>
          <span>Pesanan</span><i v-if="pendingCount > 0" id="navbadge">{{ pendingCount }}</i><u></u>
        </Link>
        <Link class="m" href="/admin/menus">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v8M4 3v5a3 3 0 0 0 6 0V3M7 11v10M17 3c-2 1-3 4-3 8h3v10"></path></svg>
          <span>Menu</span><u></u>
        </Link>
        <Link class="k" href="/admin/finance">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM3 7l12-3v3M16 13h2"></path></svg>
          <span>Keuangan</span>
        </Link>
      </nav>
      <p class="cap">Toko</p>
      <nav>
        <Link href="/">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9 6 4h12l2 5M5 9v11h14V9M9 20v-6h6v6"></path></svg>
          <span>Lihat toko</span>
        </Link>
      </nav>
      <form class="out" @submit.prevent="logout">
        <button type="submit" class="out">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"></path></svg>
          <span>Keluar</span>
        </button>
      </form>
    </aside>
    <div>
      <header class="at">
        <span class="crumb">Dashboard / <b>{{ page }}</b></span>
        <span class="date">{{ today }}</span>
        <Link class="bell" href="/admin/orders" aria-label="Notifikasi pesanan">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 16V10a6 6 0 0 1 12 0v6l2 2H4zM10 21h4"></path></svg>
          <i v-if="pendingCount > 0"></i>
        </Link>
        <span class="me"><em>{{ initials }}</em>{{ user?.name || 'Admin' }}</span>
      </header>
      <main class="main">
        <div v-if="flash.success" class="flash flash-success">{{ flash.success }}</div>
        <div v-if="flash.error" class="flash flash-error">{{ flash.error }}</div>
        <slot />
      </main>
    </div>
  </div>
</template>

<style>
.shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh;align-items:stretch}
.as{width:240px;min-height:100vh;height:100%;display:flex;flex-direction:column;padding:24px 16px;background:var(--color-admin-surface);border-right:1px solid var(--color-admin-line);color:var(--color-admin-text);font-family:var(--font-admin)}
.as .brand{display:flex;align-items:center;gap:10px;height:auto;margin-bottom:20px;padding:0 4px}
.as .brand img{width:32px;height:32px;border-radius:50%;object-fit:cover}
.as .brand b{font:800 17px/1.2 var(--font-admin);letter-spacing:-.02em;white-space:nowrap}
.as svg{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.as .find{display:flex;align-items:center;gap:8px;height:40px;padding:0 12px;border:1px solid var(--color-admin-line);border-radius:10px;font-size:13px;color:var(--color-admin-muted);margin-bottom:8px}
.as .find input{border:0;outline:none;background:transparent;width:100%;font:inherit;color:inherit}
.as .cap{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--color-admin-muted);padding:10px 12px 6px}
.as nav{display:flex;flex-direction:column;gap:2px}
.as nav a{display:flex;align-items:center;gap:10px;min-height:40px;padding:8px 12px;border-radius:10px;font-size:14px;font-weight:600;color:var(--color-admin-muted)}
.as nav a:hover{background:var(--color-admin-head);color:var(--color-admin-text)}
.as u{display:none}
.as[data-active=home] .h,.as[data-active=orders] .o,.as[data-active=menu] .m,.as[data-active=finance] .k{background:var(--color-admin-primary-soft);color:var(--color-admin-primary)}
.as i{font-style:normal;min-width:20px;height:20px;border-radius:999px;background:var(--color-admin-danger);color:#fff;font-size:11px;display:flex;align-items:center;justify-content:center;padding:0 5px;margin-left:auto}
.as form.out{margin-top:auto}
.as a.out,.as button.out{width:100%;display:flex;align-items:center;gap:10px;height:40px;padding:0 12px;border:1px solid var(--color-admin-line);border-radius:10px;font-size:14px;font-weight:600;color:var(--color-admin-muted);background:var(--color-admin-surface);text-align:left}
.as a.out:hover,.as button.out:hover{background:var(--color-admin-head)}
.at{display:flex;align-items:center;gap:16px;width:100%;height:64px;padding:0 32px;background:var(--color-admin-surface);border-bottom:1px solid var(--color-admin-line);font:500 13px/1.4 var(--font-admin);color:var(--color-admin-muted)}
.at .crumb{flex:1}.at .crumb b{color:var(--color-admin-text);font-weight:700}
.at .bell{position:relative;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border:1px solid var(--color-admin-line);border-radius:10px;color:var(--color-admin-text);flex:none;background:var(--color-admin-surface)}
.at .bell svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.at .bell i{position:absolute;top:8px;right:9px;width:7px;height:7px;border-radius:50%;background:var(--color-admin-danger)}
.at .me{display:flex;align-items:center;gap:8px;color:var(--color-admin-text);font-weight:700;white-space:nowrap}
.at .me em{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:50%;background:var(--color-admin-primary-soft);color:var(--color-admin-primary);font:800 11px/1 var(--font-admin);font-style:normal}
.main{padding:24px 32px 32px;min-width:0}
.flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600}
.flash-success{background:var(--color-admin-success-soft);color:var(--color-admin-success)}
.flash-error{background:var(--color-admin-danger-soft);color:var(--color-admin-danger)}
@media (max-width: 900px){.shell{grid-template-columns:1fr;min-height:auto}.as{width:auto;min-height:auto;height:auto;border-right:0;border-bottom:1px solid var(--color-admin-line);padding:16px}.as nav{flex-direction:row;flex-wrap:wrap;gap:4px;margin-top:8px}.as form.out{margin-top:12px;width:auto}.as a.out,.as button.out{width:auto;min-width:110px}.at{padding:0 16px}.at .date{display:none}.main{padding:20px 16px}}
</style>
