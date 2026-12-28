<template>
  <div class="max-w-3xl">
    <RouterLink to="/admin/orders" class="text-sm text-blue-500 hover:underline">← Orders</RouterLink>
    <div v-if="order" class="mt-6 space-y-6">
      <div class="card p-5 flex justify-between items-start">
        <div><h1 class="text-xl font-bold">{{ order.order_number }}</h1>
          <p class="text-sm text-gray-500">{{ order.recipient_name }} · {{ order.recipient_phone }}</p></div>
        <span class="px-3 py-1 rounded-full text-sm capitalize bg-blue-100 text-blue-700">{{ order.status }}</span>
      </div>
      <div class="card p-5">
        <h2 class="font-semibold mb-3">Items</h2>
        <div v-for="item in order.items" :key="item.id" class="flex justify-between py-2 border-b last:border-0 text-sm">
          <span>{{ item.product_name }} × {{ item.quantity }}</span>
          <span>ETB {{ Number(item.subtotal).toLocaleString() }}</span>
        </div>
        <div class="flex justify-between font-bold mt-3 pt-3 border-t">
          <span>Total</span><span class="text-blue-600">ETB {{ Number(order.total).toLocaleString() }}</span>
        </div>
      </div>
      <div v-if="can('manage.order-status')" class="card p-5">
        <h2 class="font-semibold mb-3">Update Status</h2>
        <div class="flex gap-3">
          <select v-model="newStatus" class="border rounded-lg px-3 py-2 text-sm flex-1">
            <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
          </select>
          <button @click="updateStatus" class="btn-primary text-sm px-4">Update</button>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/services/api'
import { useNotificationStore } from '@/stores/notificationStore'
import { useCan } from '@/composables/useCan'
const { can } = useCan()
const route     = useRoute(); const notify = useNotificationStore()
const order     = ref(null); const newStatus = ref('')
const statuses  = ['confirmed','processing','shipped','delivered','cancelled']
onMounted(async () => { const { data } = await api.get(`/admin/orders/${route.params.id}`); order.value = data.data; newStatus.value = data.data.status })
async function updateStatus() {
  try { const { data } = await api.patch(`/admin/orders/${route.params.id}/status`, { status: newStatus.value }); order.value = data.data; notify.success('Status updated!') }
  catch(e) { notify.error(e.response?.data?.message || 'Error') }
}
</script>
