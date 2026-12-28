<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
const props = defineProps({
  todayOrders:Number, todayRevenue:Number, menuCount:Number, latestOrders:Array,
  pendingCount:Number, cookingCount:Number, readyCount:Number
})
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
</script>
<template>
  <Head title="Dashboard" />
  <AdminLayout page="Ringkasan" :pending-count="pendingCount">
    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:24px">
      <div class="card"><p class="label">Pesanan hari ini</p><p class="value">{{ todayOrders }}</p></div>
      <div class="card"><p class="label">Omzet hari ini</p><p class="value">{{ rp(todayRevenue) }}</p></div>
      <div class="card"><p class="label">Total menu</p><p class="value">{{ menuCount }}</p></div>
      <div class="card"><p class="label">Perlu diproses</p><p class="value">{{ pendingCount }}</p></div>
    </div>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px"><h2 style="font-size:18px;font-weight:800">Pesanan terbaru</h2><Link href="/admin/orders" style="color:var(--color-admin-primary);font-weight:700;font-size:13px">Lihat semua</Link></div>
      <div style="overflow:auto">
        <table style="width:100%;border-collapse:collapse;font-size:14px">
          <thead><tr style="text-align:left;color:var(--color-admin-muted)"><th style="padding:10px 8px">Kode</th><th style="padding:10px 8px">Pelanggan</th><th style="padding:10px 8px">Total</th><th style="padding:10px 8px">Status</th></tr></thead>
          <tbody>
            <tr v-for="o in latestOrders" :key="o.id" style="border-top:1px solid var(--color-admin-line)">
              <td style="padding:12px 8px;font-weight:700">{{ o.order_code }}</td>
              <td style="padding:12px 8px">{{ o.customer_name }}</td>
              <td style="padding:12px 8px">{{ rp(o.total_price) }}</td>
              <td style="padding:12px 8px"><span class="badge">{{ o.status }}</span></td>
            </tr>
            <tr v-if="!latestOrders?.length"><td colspan="4" style="padding:16px 8px;color:var(--color-admin-muted)">Belum ada pesanan.</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>
<style scoped>
.card{background:#fff;border:1px solid var(--color-admin-line);border-radius:16px;padding:20px}
.label{font-size:13px;color:var(--color-admin-muted);margin-bottom:8px}
.value{font-size:28px;font-weight:800;color:var(--color-admin-text)}
.badge{display:inline-block;padding:6px 10px;border-radius:999px;background:var(--color-admin-primary-soft);color:var(--color-admin-primary);font-size:12px;font-weight:700;text-transform:capitalize}
@media (max-width:900px){div[style*="grid-template-columns:repeat(4"]{grid-template-columns:repeat(2,minmax(0,1fr)) !important}}
</style>
