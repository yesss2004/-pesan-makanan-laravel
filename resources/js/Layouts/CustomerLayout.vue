<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const cartCount = computed(() => page.props.cartCount ?? 0)
const flash = computed(() => page.props.flash || {})
const user = computed(() => page.props.auth?.user || null)
const current = computed(() => page.url)

function isHome() {
  return current.value === '/' || current.value.startsWith('/?')
}
</script>

<template>
  <div>
    <div class="shop-top">
      <span>Dibuat segar untukmu</span>
      <span class="y">·</span>
      <span class="y">Bayar COD, QRIS, atau Transfer</span>
      <span class="y">·</span>
      <span>Risol · Dimsum · Chikuwa</span>
      <span class="y">·</span>
      <span class="y">Pesan: 0858-0874-9693</span>
    </div>

    <header class="shop-bar">
      <Link href="/" class="shop-brand">
        <img src="/images/menus/Logo.jpeg" alt="Logo Dapur Cerita">
        <b>Dapur Cerita</b>
      </Link>
      <nav class="shop-nav">
        <Link href="/" :class="{ active: isHome() }">Home</Link>
        <Link href="/menu" :class="{ active: current.startsWith('/menu') }">Menu</Link>
        <Link href="/checkout" :class="{ active: current.startsWith('/checkout') }">Checkout</Link>
        <Link v-if="user?.is_admin" href="/admin/dashboard">Admin</Link>
      </nav>
      <Link href="/cart" class="shop-cart">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
        Keranjang <i>{{ cartCount }}</i>
      </Link>
    </header>

    <div v-if="flash.success || flash.error" class="flash-wrap">
      <div v-if="flash.success" class="flash flash-success">{{ flash.success }}</div>
      <div v-if="flash.error" class="flash flash-error">{{ flash.error }}</div>
    </div>

    <main>
      <slot />
    </main>

    <footer class="fb">
      <div class="cta">
        <h2>Lapar? Pesan sekarang.</h2>
        <Link class="go" href="/menu">Pesan via Website →</Link>
      </div>
      <div class="cols">
        <div class="br">
          <div class="lg"><img src="/images/menus/Logo.jpeg" alt="Logo Dapur Cerita"><span><b style="font:800 28px/1.2 var(--font-display);letter-spacing:-.045em">Dapur Cerita</b></span></div>
          <p>Jajanan kekinian: risol, dimsum, dan chikuwa yang dibuat segar.</p>
        </div>
        <div>
          <h4>Menu</h4>
          <p>Risol Mayo<br>Risol Ayam<br>Dimsum<br>Chikuwa</p>
        </div>
        <div>
          <h4>Jelajahi</h4>
          <p><Link href="/">Home</Link><br><Link href="/menu">Menu</Link><br><Link href="/cart">Keranjang</Link><br><Link href="/checkout">Checkout</Link></p>
        </div>
        <div>
          <h4>Kontak</h4>
          <p>0858-0874-9693<br>halo@dapurcerita.test<br>COD · QRIS · Transfer</p>
        </div>
      </div>
      <div class="big" style="padding-bottom:34px">Dapur Cerita</div>
      <div class="cp"><span>© 2026 Dapur Cerita. All rights reserved.</span><span>Food &amp; Drink</span></div>
    </footer>
  </div>
</template>