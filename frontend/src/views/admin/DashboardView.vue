<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>
    <div v-if="loading" class="text-center py-16 text-gray-400">Loading...</div>
    <div v-else>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="card p-5 text-center"><p class="text-3xl font-bold text-blue-600">{{ stats.total_products }}</p><p class="text-sm text-gray-500 mt-1">Products</p></div>
        <div class="card p-5 text-center"><p class="text-3xl font-bold text-green-600">{{ stats.total_orders }}</p><p class="text-sm text-gray-500 mt-1">Total Orders</p></div>
        <div class="card p-5 text-center"><p class="text-3xl font-bold text-yellow-600">{{ stats.pending_orders }}</p><p class="text-sm text-gray-500 mt-1">Pending</p></div>
        <div class="card p-5 text-center"><p class="text-3xl font-bold text-purple-600">{{ stats.total_customers }}</p><p class="text-sm text-gray-500 mt-1">Customers</p></div>
      </div>
      <div class="grid md:grid-cols-2 gap-6">
        <div class="card p-5">
          <h2 class="font-semibold text-gray-700 mb-4">This Month's Sales</h2>
          <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Gross Sales</span><span class="font-medium">ETB {{ Number(stats.sales_summary?.gross_sales || 0).toLocaleString() }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Discounts</span><span class="font-medium text-red-500">-ETB {{ Number(stats.sales_summary?.discounts || 0).toLocaleString() }}</span></div>
            <div class="flex justify-between border-t pt-2"><span class="font-semibold">Net Sales</span><span class="font-bold text-green-600">ETB {{ Number(stats.sales_summary?.net_sales || 0).toLocaleString() }}</span></div>
          </div>
        </div>
        <div class="card p-5">
          <h2 class="font-semibold text-gray-700 mb-4">Top Products</h2>
          <div class="space-y-2">
            <div v-for="p in stats.top_products" :key="p.product_name" class="flex justify-between text-sm">
              <span class="text-gray-700 truncate">{{ p.product_name }}</span>
              <span class="text-gray-500 ml-2 shrink-0">{{ p.units_sold }} sold</span>
            </div>
            <p v-if="!stats.top_products?.length" class="text-gray-400 text-sm">No sales yet.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
const stats   = ref({})
const loading = ref(false)
onMounted(async () => { loading.value = true; const { data } = await api.get('/admin/dashboard'); stats.value = data.data; loading.value = false })
</script>
