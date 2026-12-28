<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Customers</h1>
    <div class="card overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b"><tr>
          <th class="text-left px-4 py-3">Name</th><th class="text-left px-4 py-3">Email</th>
          <th class="text-left px-4 py-3">Orders</th><th class="text-left px-4 py-3">Status</th><th class="px-4 py-3"></th>
        </tr></thead>
        <tbody>
          <tr v-for="c in customers" :key="c.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-medium">{{ c.name }}</td>
            <td class="px-4 py-3 text-gray-500">{{ c.email }}</td>
            <td class="px-4 py-3">{{ c.orders_count }}</td>
            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs" :class="c.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">{{ c.is_active ? 'Active' : 'Inactive' }}</span></td>
            <td class="px-4 py-3"><button v-if="can('toggle.customer-status')" @click="toggle(c)" class="text-sm text-blue-500 hover:underline">{{ c.is_active ? 'Deactivate' : 'Activate' }}</button></td>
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
const customers = ref([])
onMounted(async () => { const { data } = await api.get('/admin/customers'); customers.value = data.data.data })
async function toggle(c) { await api.patch(`/admin/customers/${c.id}/toggle-active`); c.is_active = !c.is_active }
</script>
