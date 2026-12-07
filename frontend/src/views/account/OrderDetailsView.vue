<template>
  <div class="max-w-3xl mx-auto px-4 py-8">
    <RouterLink to="/orders" class="text-sm text-blue-500 hover:underline">← Back to Orders</RouterLink>
    <div v-if="loading" class="text-center py-16 text-gray-400">Loading...</div>
    <div v-else-if="order" class="mt-6 space-y-6">
      <div class="card p-5">
        <div class="flex justify-between items-start">
          <div><h1 class="text-xl font-bold">{{ order.order_number }}</h1>
            <p class="text-sm text-gray-500">{{ new Date(order.created_at).toLocaleDateString() }}</p></div>
          <span class="px-3 py-1 rounded-full text-sm capitalize bg-blue-100 text-blue-700">{{ order.status }}</span>
        </div>
      </div>
      <div class="card p-5">
        <h2 class="font-semibold mb-4">Items</h2>
        <div v-for="item in order.items" :key="item.id" class="flex justify-between py-2 border-b last:border-0 text-sm">
          <span>{{ item.product_name }} × {{ item.quantity }}</span>
          <span class="font-medium">ETB {{ Number(item.subtotal).toLocaleString() }}</span>
        </div>
        <div class="flex justify-between font-bold mt-3 pt-3 border-t">
          <span>Total</span><span class="text-blue-600">ETB {{ Number(order.total).toLocaleString() }}</span>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { orderService } from '@/services/orderService'
const route   = useRoute()
const order   = ref(null)
const loading = ref(false)
onMounted(async () => { loading.value = true; const { data } = await orderService.show(route.params.id); order.value = data.data; loading.value = false })
</script>
