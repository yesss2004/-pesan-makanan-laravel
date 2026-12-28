<script setup>
import { Head, useForm, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import AdminLayout from '../../../Layouts/AdminLayout.vue'

const props = defineProps({ menus: Array, categories: Array, pendingCount: Number })
const form = useForm({ category_id:'', name:'', description:'', price:'', image:null, is_available:true })

const menus = computed(() => props.menus || [])
const total = computed(() => menus.value.length)
const available = computed(() => menus.value.filter(m => m.is_available).length)
const unavailable = computed(() => total.value - available.value)

function img(src) {
  if (!src) return ''
  if (/^https?:\/\//.test(src)) return src
  return '/' + String(src).replace(/^\/+/, '')
}
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
function submit(){
  form.post('/admin/menus', { forceFormData: true, onSuccess: () => form.reset('name','description','price','image') })
}
function updateMenu(menu){
  router.patch(`/admin/menus/${menu.id}`, { price: menu.price, is_available: menu.is_available ? 1 : 0 }, { preserveScroll:true })
}
function destroyMenu(menu){
  if(confirm(`Hapus ${menu.name}?`)) router.delete(`/admin/menus/${menu.id}`, { preserveScroll:true })
}
</script>

<template>
  <Head title="Kelola Menu" />
  <AdminLayout page="Menu" :pending-count="pendingCount || 0">
    <div class="head">
      <div><h1>Menu</h1><p>Atur harga dan ketersediaan. Menu "Habis" tidak bisa dipesan.</p></div>
    </div>

    <div class="card kpi">
      <div><span>Total menu</span><b>{{ total }}</b></div>
      <div><span>Tersedia</span><b>{{ available }}</b></div>
      <div><span>Habis</span><b>{{ unavailable }}</b></div>
      <div><span>Kategori</span><b>{{ (categories||[]).length }}</b></div>
    </div>

    <div class="card">
      <div class="ctitle"><h2>Tambah menu baru</h2></div>
      <form class="form" @submit.prevent="submit">
        <label>Nama menu<input v-model="form.name" required placeholder="Contoh: Risol Keju"></label>
        <label>Kategori
          <select v-model="form.category_id" required>
            <option value="">Pilih kategori</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </label>
        <label>Harga (Rp)<input v-model="form.price" type="number" min="1000" required placeholder="12000"></label>
        <label>Foto menu (opsional)<input type="file" accept="image/*" @change="form.image = $event.target.files[0]"></label>
        <label style="grid-column:1/-1">Deskripsi (opsional)<input v-model="form.description" placeholder="Deskripsi singkat menu"></label>
        <label class="check"><input type="checkbox" v-model="form.is_available"> <span>Tersedia</span></label>
        <div v-if="form.errors && Object.keys(form.errors).length" class="err">{{ Object.values(form.errors)[0] }}</div>
        <button class="add" type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan...' : 'Simpan menu' }}</button>
      </form>
    </div>

    <section class="card" style="margin-bottom:0">
      <div class="ctitle"><h2>Daftar menu</h2></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Menu</th><th>Kategori</th><th>Harga (Rp)</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <tr v-for="m in menus" :key="m.id">
              <td>
                <div class="prod">
                  <img v-if="img(m.image)" :src="img(m.image)" :alt="m.name">
                  <span v-else class="ini">{{ (m.name||'?').slice(0,2).toUpperCase() }}</span>
                  <div><b>{{ m.name }}</b><small>{{ m.description || '-' }}</small></div>
                </div>
              </td>
              <td>{{ m.category?.name || '-' }}</td>
              <td><input class="price" type="number" min="1000" v-model="m.price" :aria-label="`Harga ${m.name}`"></td>
              <td>
                <button type="button" class="stat" :aria-pressed="m.is_available ? 'true' : 'false'" @click="m.is_available = !m.is_available">{{ m.is_available ? 'Tersedia' : 'Habis' }}</button>
              </td>
              <td>
                <div class="actions">
                  <button type="button" class="save" @click="updateMenu(m)">Simpan</button>
                  <button type="button" class="del" @click="destroyMenu(m)">Hapus</button>
                </div>
              </td>
            </tr>
            <tr v-if="!menus.length"><td colspan="5" style="padding:20px;color:var(--color-admin-muted)">Belum ada menu.</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </AdminLayout>
</template>

<style scoped>
.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px} h1{font:800 26px/1.3 var(--font-admin);letter-spacing:-.02em;margin:0;color:var(--color-admin-text)} .head p{font-size:13px;color:var(--color-admin-muted);margin:4px 0 0}
.card{background:var(--color-admin-surface);border:1px solid var(--color-admin-line);border-radius:14px;overflow:hidden;margin-bottom:16px}
.kpi{display:grid;grid-template-columns:repeat(4,1fr)} .kpi div{padding:16px 20px;border-left:1px solid var(--color-admin-line)} .kpi div:first-child{border-left:0}
.kpi span{font-size:12px;color:var(--color-admin-muted)} .kpi b{display:block;font-size:22px;font-weight:800;white-space:nowrap;color:var(--color-admin-text)}
.ctitle{display:flex;align-items:center;padding:0 20px;height:56px}.ctitle h2{font-size:15px;font-weight:800;margin:0;color:var(--color-admin-text)}
.form{display:grid;grid-template-columns:1fr 1fr;gap:16px;padding:20px}
.form label{font-size:12px;font-weight:700;color:var(--color-admin-text)}
.form input,.form select{display:block;width:100%;height:44px;margin-top:6px;padding:0 12px;border-radius:10px;border:1px solid var(--color-admin-line);background:var(--color-admin-head);font:400 13px var(--font-admin);color:var(--color-admin-text)}
.form input[type=file]{padding-top:10px}
.check{display:flex;align-items:center;gap:10px;font-size:13px !important;align-self:end;padding-bottom:10px}
.check input{width:16px;height:16px;margin:0}
.err{grid-column:1/-1;color:var(--color-admin-danger);font-size:13px;font-weight:600}
.add{height:40px;padding:0 18px;border:0;border-radius:10px;background:var(--color-admin-primary);color:var(--color-admin-surface);font-size:13px;font-weight:700;cursor:pointer;justify-self:start}
.add:hover{filter:brightness(.95)}
.table-wrap{overflow:auto}
table{width:100%;min-width:860px;table-layout:fixed;border-collapse:collapse;font-size:13px}
th,td{padding:0 20px;text-align:left;vertical-align:middle;border-top:1px solid var(--color-admin-line)}
th{height:40px;font-size:12px;font-weight:600;color:var(--color-admin-muted)} td{height:78px;color:var(--color-admin-text)}
.prod{display:flex;align-items:center;gap:10px}
.prod img,.ini{flex:none;width:40px;height:40px;border-radius:50%;object-fit:cover}
.ini{display:flex;align-items:center;justify-content:center;background:var(--color-admin-primary-soft);color:var(--color-admin-primary);font-size:12px;font-weight:800}
.prod small{display:block;font-size:12px;color:var(--color-admin-muted);margin-top:2px;max-width:240px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.price{width:100%;max-width:140px;height:36px;padding:0 12px;border-radius:8px;border:1px solid var(--color-admin-line);font:600 13px var(--font-admin);color:var(--color-admin-text);background:#fff}
.stat{position:relative;height:36px;padding-left:46px;border:0;background:none;text-align:left;font-size:12px;font-weight:700;cursor:pointer;color:var(--color-admin-text)}
.stat::before{content:"";position:absolute;left:0;top:8px;width:36px;height:20px;border-radius:999px;background:var(--color-admin-success)}
.stat::after{content:"";position:absolute;left:18px;top:10px;width:16px;height:16px;border-radius:50%;background:var(--color-admin-surface)}
.stat[aria-pressed=false]{color:var(--color-admin-muted)} .stat[aria-pressed=false]::before{background:#b9b4ad} .stat[aria-pressed=false]::after{left:2px}
.actions{display:flex;gap:8px}
.save,.del{height:32px;padding:0 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer}
.save{border:0;background:var(--color-admin-primary);color:#fff}
.del{background:var(--color-admin-surface);color:var(--color-admin-danger);border:1px solid var(--color-admin-danger)}
.del:hover{background:var(--color-admin-danger-soft)}
@media (max-width:1000px){.kpi{grid-template-columns:repeat(2,1fr)}.kpi div:nth-child(3){border-left:0;border-top:1px solid var(--color-admin-line)}.kpi div:nth-child(4){border-top:1px solid var(--color-admin-line)}.form{grid-template-columns:1fr}}
@media (max-width:640px){.kpi{grid-template-columns:1fr}.kpi div{border-left:0 !important;border-top:1px solid var(--color-admin-line)}.kpi div:first-child{border-top:0}}
</style>