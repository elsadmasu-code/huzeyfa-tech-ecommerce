<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Payments</h1>
    <div class="card overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b"><tr>
          <th class="text-left px-4 py-3">Order</th><th class="text-left px-4 py-3">Method</th>
          <th class="text-left px-4 py-3">Amount</th><th class="text-left px-4 py-3">Status</th><th class="px-4 py-3">Action</th>
        </tr></thead>
        <tbody>
          <tr v-for="p in payments" :key="p.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-mono text-xs">{{ p.order?.order_number }}</td>
            <td class="px-4 py-3 capitalize">{{ p.method }}</td>
            <td class="px-4 py-3 font-medium">ETB {{ Number(p.amount).toLocaleString() }}</td>
            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs capitalize" :class="p.status==='paid'?'bg-green-100 text-green-700':p.status==='failed'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700'">{{ p.status }}</span></td>
            <td class="px-4 py-3 text-center">
              <div v-if="p.status === 'pending' && can('verify.payments')" class="flex gap-1 justify-center">
                <button @click="verify(p, true)" class="bg-green-500 text-white text-xs px-2 py-1 rounded">Approve</button>
                <button @click="verify(p, false)" class="bg-red-500 text-white text-xs px-2 py-1 rounded">Reject</button>
              </div>
              <span v-else class="text-gray-400 text-xs">—</span>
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
import { useCan } from '@/composables/useCan'
const { can } = useCan()
const payments = ref([]); const notify = useNotificationStore()
onMounted(async () => { const { data } = await api.get('/admin/payments'); payments.value = data.data.data })
async function verify(p, approve) {
  const { data } = await api.patch(`/admin/payments/${p.id}/verify`, { approve })
  p.status = data.data.status; notify.success(approve ? 'Payment approved' : 'Payment rejected')
}
</script>
