<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Reports</h1>
    <div class="card p-5 mb-6 flex gap-4 items-end">
      <div><label class="block text-sm font-medium mb-1">From</label>
        <input v-model="from" type="date" class="border rounded-lg px-3 py-2 text-sm" /></div>
      <div><label class="block text-sm font-medium mb-1">To</label>
        <input v-model="to" type="date" class="border rounded-lg px-3 py-2 text-sm" /></div>
      <button @click="load" class="btn-primary text-sm">Generate</button>
    </div>
    <div v-if="report" class="grid md:grid-cols-3 gap-4">
      <div class="card p-5 text-center"><p class="text-2xl font-bold text-blue-600">{{ report.total_orders }}</p><p class="text-sm text-gray-500">Orders</p></div>
      <div class="card p-5 text-center"><p class="text-2xl font-bold text-green-600">ETB {{ Number(report.net_sales).toLocaleString() }}</p><p class="text-sm text-gray-500">Net Sales</p></div>
      <div class="card p-5 text-center"><p class="text-2xl font-bold text-purple-600">ETB {{ Number(report.avg_order).toLocaleString() }}</p><p class="text-sm text-gray-500">Avg Order</p></div>
    </div>
  </div>
</template>
<script setup>
import { ref } from 'vue'
import api from '@/services/api'
const from   = ref(new Date(Date.now()-30*86400000).toISOString().split('T')[0])
const to     = ref(new Date().toISOString().split('T')[0])
const report = ref(null)
async function load() { const { data } = await api.get('/admin/dashboard'); report.value = data.data.sales_summary }
</script>
