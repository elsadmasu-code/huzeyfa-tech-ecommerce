<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Products</h1>
      <RouterLink v-if="can('create.products')" to="/admin/products/create" class="btn-primary">+ Add Product</RouterLink>
    </div>
    <div class="card overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b"><tr>
          <th class="text-left px-4 py-3 text-gray-600">Product</th>
          <th class="text-left px-4 py-3 text-gray-600">SKU</th>
          <th class="text-left px-4 py-3 text-gray-600">Price</th>
          <th class="text-left px-4 py-3 text-gray-600">Stock</th>
          <th class="text-left px-4 py-3 text-gray-600">Status</th>
          <th class="px-4 py-3"></th>
        </tr></thead>
        <tbody>
          <tr v-for="p in products" :key="p.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-medium text-gray-800">{{ p.name }}</td>
            <td class="px-4 py-3 text-gray-500">{{ p.sku }}</td>
            <td class="px-4 py-3">ETB {{ Number(p.price).toLocaleString() }}</td>
            <td class="px-4 py-3" :class="p.stock <= 5 ? 'text-red-500 font-medium' : ''">{{ p.stock }}</td>
            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs capitalize" :class="p.status==='published'?'bg-green-100 text-green-700':'bg-gray-100 text-gray-600'">{{ p.status }}</span></td>
            <td class="px-4 py-3 text-right">
              <RouterLink v-if="can('edit.products')" :to="`/admin/products/${p.id}/edit`" class="text-blue-500 hover:underline mr-3">Edit</RouterLink>
              <button v-if="can('delete.products')" @click="del(p)" class="text-red-400 hover:text-red-600">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import { useCan } from '@/composables/useCan'
const { can } = useCan()
const products = ref([])
onMounted(async () => { const { data } = await api.get('/admin/products'); products.value = data.data.data })
async function del(p) {
  if (!confirm(`Delete "${p.name}"?`)) return
  await api.delete(`/admin/products/${p.id}`)
  products.value = products.value.filter(x => x.id !== p.id)
}
</script>
