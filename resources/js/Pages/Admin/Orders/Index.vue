<script setup>
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '../../../Layouts/AdminLayout.vue'
const props = defineProps({ orders: Array, filters: Object })
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function updateStatus(order, status) {
  router.patch(`/admin/orders/${order.id}/status`, { status }, { preserveScroll: true })
}
const statuses = ['pending','cooking','ready','completed','cancelled']
</script>
<template>
  <Head title="Kelola Pesanan" />
  <AdminLayout page="Pesanan" :pending-count="orders.filter(o=>o.status==='pending').length">
    <div class="card">
      <h2 style="font-size:18px;font-weight:800;margin-bottom:16px">Daftar Pesanan</h2>
      <div style="overflow:auto">
        <table style="width:100%;border-collapse:collapse;font-size:14px">
          <thead><tr style="text-align:left;color:var(--color-admin-muted)"><th style="padding:10px 8px">Kode</th><th style="padding:10px 8px">Pelanggan</th><th style="padding:10px 8px">Item</th><th style="padding:10px 8px">Total</th><th style="padding:10px 8px">Status</th></tr></thead>
          <tbody>
            <tr v-for="o in orders" :key="o.id" style="border-top:1px solid var(--color-admin-line);vertical-align:top">
              <td style="padding:12px 8px;font-weight:700;white-space:nowrap">{{ o.order_code }}<div style="font-size:12px;color:var(--color-admin-muted);font-weight:500">{{ o.payment_method }}</div></td>
              <td style="padding:12px 8px">{{ o.customer_name }}<div style="font-size:12px;color:var(--color-admin-muted)">{{ o.phone }}</div><div style="font-size:12px;color:var(--color-admin-muted)">{{ o.address_or_table }}</div></td>
              <td style="padding:12px 8px"><div v-for="it in o.items" :key="it.id" style="margin-bottom:4px">{{ it.quantity }}× {{ it.menu?.name || 'Menu' }}</div></td>
              <td style="padding:12px 8px;white-space:nowrap">{{ rp(o.total_price) }}</td>
              <td style="padding:12px 8px">
                <select :value="o.status" @change="updateStatus(o, $event.target.value)" style="padding:10px 12px;border-radius:10px;border:1px solid var(--color-admin-line);background:#fff;font:inherit">
                  <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                </select>
              </td>
            </tr>
            <tr v-if="!orders?.length"><td colspan="5" style="padding:16px 8px;color:var(--color-admin-muted)">Belum ada pesanan.</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>
<style scoped>
.card{background:#fff;border:1px solid var(--color-admin-line);border-radius:16px;padding:20px}
</style>

