<script setup>
import { Head, useForm, router } from '@inertiajs/vue3'
import AdminLayout from '../../../Layouts/AdminLayout.vue'
const props = defineProps({ menus: Array, categories: Array })
const form = useForm({ category_id:'', name:'', description:'', price:'', image:null, is_available:true })
function submit(){
  form.post('/admin/menus', { forceFormData: true, onSuccess: () => form.reset('name','description','price','image') })
}
function updateMenu(menu){
  router.patch(`/admin/menus/${menu.id}`, { price: menu.price, is_available: menu.is_available ? 1 : 0 }, { preserveScroll:true })
}
function destroyMenu(menu){
  if(confirm(`Hapus menu "${menu.name}"?`)) router.delete(`/admin/menus/${menu.id}`, { preserveScroll:true })
}
function rp(n){ return 'Rp ' + Number(n||0).toLocaleString('id-ID') }
</script>
<template>
  <Head title="Kelola Menu" />
  <AdminLayout page="Menu" :pending-count="0">
    <div style="display:grid;grid-template-columns:380px minmax(0,1fr);gap:20px;align-items:start">
      <div class="card">
        <h2 style="font-size:18px;font-weight:800;margin-bottom:16px">Tambah Menu</h2>
        <form @submit.prevent="submit">
          <label class="f">Kategori
            <select v-model="form.category_id" required>
              <option value="">Pilih kategori</option>
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </label>
          <label class="f">Nama menu<input v-model="form.name" required></label>
          <label class="f">Deskripsi<textarea v-model="form.description" rows="3"></textarea></label>
          <label class="f">Harga (Rp)<input v-model="form.price" type="number" min="1000" required></label>
          <label class="f">Foto<input type="file" accept="image/*" @change="form.image = $event.target.files[0]"></label>
          <label style="display:flex;gap:10px;align-items:center;font-size:14px;margin:10px 0 18px"><input type="checkbox" v-model="form.is_available"> Tersedia</label>
          <div v-if="form.errors && Object.keys(form.errors).length" style="margin-bottom:12px;color:#b91c1c;font-size:13px">{{ Object.values(form.errors)[0] }}</div>
          <button class="btn" type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan...' : 'Simpan Menu' }}</button>
        </form>
      </div>
      <div class="card">
        <h2 style="font-size:18px;font-weight:800;margin-bottom:16px">Daftar Menu</h2>
        <div style="overflow:auto">
          <table style="width:100%;border-collapse:collapse;font-size:14px">
            <thead><tr style="text-align:left;color:var(--color-admin-muted)"><th style="padding:10px 8px">Menu</th><th style="padding:10px 8px">Kategori</th><th style="padding:10px 8px">Harga</th><th style="padding:10px 8px">Status</th><th style="padding:10px 8px">Aksi</th></tr></thead>
            <tbody>
              <tr v-for="m in menus" :key="m.id" style="border-top:1px solid var(--color-admin-line)">
                <td style="padding:12px 8px;font-weight:700">{{ m.name }}</td>
                <td style="padding:12px 8px">{{ m.category?.name || '-' }}</td>
                <td style="padding:12px 8px"><input type="number" v-model="m.price" min="1000" style="width:120px;padding:8px 10px;border-radius:8px;border:1px solid var(--color-admin-line)"></td>
                <td style="padding:12px 8px"><label style="display:flex;gap:8px;align-items:center"><input type="checkbox" v-model="m.is_available"> <span>{{ m.is_available ? 'Tersedia' : 'Habis' }}</span></label></td>
                <td style="padding:12px 8px;white-space:nowrap">
                  <button class="btn sm" @click="updateMenu(m)">Simpan</button>
                  <button class="btn sm danger" @click="destroyMenu(m)" style="margin-left:8px">Hapus</button>
                </td>
              </tr>
              <tr v-if="!menus?.length"><td colspan="5" style="padding:16px 8px;color:var(--color-admin-muted)">Belum ada menu.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
<style scoped>
.card{background:#fff;border:1px solid var(--color-admin-line);border-radius:16px;padding:20px}
.f{display:block;font-size:13px;font-weight:600;margin-bottom:12px}
.f input,.f select,.f textarea{display:block;width:100%;margin-top:6px;padding:12px 14px;border-radius:10px;border:1px solid var(--color-admin-line);background:#fff;font:inherit}
.btn{padding:12px 18px;border:0;border-radius:10px;background:var(--color-admin-primary);color:#fff;font-weight:700;cursor:pointer}
.btn.sm{padding:8px 12px;font-size:12px}
.btn.danger{background:#fee2e2;color:#b91c1c}
@media (max-width:1000px){div[style*="grid-template-columns:380px"]{grid-template-columns:1fr !important}}
</style>

