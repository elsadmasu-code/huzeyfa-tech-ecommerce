<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Orders</h1>
    <div class="card overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b"><tr>
          <th class="text-left px-4 py-3">Order #</th><th class="text-left px-4 py-3">Customer</th>
          <th class="text-left px-4 py-3">Total</th><th class="text-left px-4 py-3">Status</th>
          <th class="text-left px-4 py-3">Date</th><th class="px-4 py-3"></th>
        </tr></thead>
        <tbody>
          <tr v-for="o in orders" :key="o.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-mono font-medium text-xs">{{ o.order_number }}</td>
            <td class="px-4 py-3">{{ o.recipient_name }}</td>
            <td class="px-4 py-3 font-medium">ETB {{ Number(o.total).toLocaleString() }}</td>
            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs capitalize" :class="statusColor(o.status)">{{ o.status }}</span></td>
            <td class="px-4 py-3 text-gray-500">{{ new Date(o.created_at).toLocaleDateString() }}</td>
            <td class="px-4 py-3"><RouterLink :to="`/admin/orders/${o.id}`" class="text-blue-500 hover:underline">View</RouterLink></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
const orders = ref([])
onMounted(async () => { const { data } = await api.get('/admin/orders'); orders.value = data.data.data })
function statusColor(s) {
  const m = { pending:'bg-yellow-100 text-yellow-700', confirmed:'bg-blue-100 text-blue-700', delivered:'bg-green-100 text-green-700', cancelled:'bg-red-100 text-red-700', shipped:'bg-indigo-100 text-indigo-700' }
  return m[s] || 'bg-gray-100 text-gray-600'
}
</script>
