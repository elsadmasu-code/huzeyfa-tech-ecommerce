<template>
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">My Orders</h1>
    <div v-if="loading" class="text-center py-16 text-gray-400">Loading...</div>
    <div v-else-if="!orders.length" class="text-center py-16 text-gray-400">No orders yet.</div>
    <div v-else class="space-y-4">
      <div v-for="order in orders" :key="order.id" class="card p-5 flex items-center justify-between">
        <div>
          <p class="font-semibold text-gray-800">{{ order.order_number }}</p>
          <p class="text-sm text-gray-500">{{ new Date(order.created_at).toLocaleDateString() }} · {{ order.items?.length }} items</p>
        </div>
        <div class="text-right">
          <p class="font-bold text-blue-600">ETB {{ Number(order.total).toLocaleString() }}</p>
          <span class="text-xs px-2 py-0.5 rounded-full capitalize" :class="statusColor(order.status)">{{ order.status }}</span>
        </div>
        <RouterLink :to="`/orders/${order.id}`" class="ml-4 text-sm text-blue-500 hover:underline">View →</RouterLink>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { orderService } from '@/services/orderService'
const orders  = ref([])
const loading = ref(false)
onMounted(async () => { loading.value = true; const { data } = await orderService.list(); orders.value = data.data.data; loading.value = false })
function statusColor(s) {
  const map = { pending:'bg-yellow-100 text-yellow-700', confirmed:'bg-blue-100 text-blue-700', delivered:'bg-green-100 text-green-700', cancelled:'bg-red-100 text-red-700' }
  return map[s] || 'bg-gray-100 text-gray-600'
}
</script>
