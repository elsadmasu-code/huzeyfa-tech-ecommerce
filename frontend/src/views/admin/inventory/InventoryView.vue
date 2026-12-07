<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Inventory</h1>
    <div class="card overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b"><tr>
          <th class="text-left px-4 py-3">Product</th><th class="text-left px-4 py-3">SKU</th>
          <th class="text-left px-4 py-3">Stock</th><th class="px-4 py-3">Adjust</th>
        </tr></thead>
        <tbody>
          <tr v-for="p in products" :key="p.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-medium">{{ p.name }}</td>
            <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ p.sku }}</td>
            <td class="px-4 py-3 font-bold" :class="p.stock <= p.low_stock_threshold ? 'text-red-500' : 'text-green-600'">{{ p.stock }}</td>
            <td class="px-4 py-3">
              <div class="flex gap-2 items-center">
                <input v-model.number="adjustments[p.id]" type="number" min="0" :placeholder="p.stock" class="w-20 border rounded px-2 py-1 text-xs" />
                <button @click="adjust(p)" class="bg-blue-600 text-white text-xs px-3 py-1 rounded hover:bg-blue-700">Set</button>
              </div>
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
import { useNotificationStore } from '@/stores/notificationStore'
const products = ref([]); const adjustments = ref({}); const notify = useNotificationStore()
onMounted(async () => { const { data } = await api.get('/admin/inventory'); products.value = data.data.data })
async function adjust(p) {
  const val = adjustments.value[p.id]
  if (val === undefined || val === '') return
  await api.patch(`/admin/inventory/${p.id}/adjust`, { stock: val })
  p.stock = val; delete adjustments.value[p.id]; notify.success(`${p.name} stock updated to ${val}`)
}
</script>
