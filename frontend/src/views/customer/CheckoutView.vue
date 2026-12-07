<template>
  <div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Checkout</h1>
    <form @submit.prevent="placeOrder" class="space-y-6">
      <div class="card p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Delivery Information</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
            <input v-model="form.recipient_name" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
            <input v-model="form.recipient_phone" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
          </div>
          <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
            <input v-model="form.shipping_address.line1" required placeholder="Street address" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
            <input v-model="form.shipping_address.city" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Method *</label>
            <select v-model="form.delivery_method" class="w-full border rounded-lg px-3 py-2 text-sm">
              <option value="delivery">Home Delivery (+50 ETB)</option>
              <option value="pickup">Pickup (Free)</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Payment Method</h2>
        <div class="space-y-2">
          <label v-for="pm in paymentMethods" :key="pm.value" class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer" :class="form.payment_method === pm.value ? 'border-blue-500 bg-blue-50' : ''">
            <input type="radio" v-model="form.payment_method" :value="pm.value" />
            <span class="text-sm font-medium">{{ pm.label }}</span>
          </label>
        </div>
      </div>

      <div class="card p-6">
        <div class="flex justify-between font-bold text-lg mb-4">
          <span>Total</span>
          <span class="text-blue-600">ETB {{ total.toLocaleString() }}</span>
        </div>
        <button type="submit" :disabled="submitting" class="btn-primary w-full py-3 text-base disabled:opacity-50">
          {{ submitting ? 'Placing order...' : 'Place Order' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cartStore'
import { useNotificationStore } from '@/stores/notificationStore'
import { orderService } from '@/services/orderService'

const cart      = useCartStore()
const notify    = useNotificationStore()
const router    = useRouter()
const submitting = ref(false)
const total     = computed(() => cart.total + (form.value.delivery_method === 'delivery' ? 50 : 0))

const form = ref({
  recipient_name: '', recipient_phone: '', recipient_email: '',
  shipping_address: { line1: '', city: 'Addis Ababa' },
  delivery_method: 'delivery',
  payment_method: 'cod',
})

const paymentMethods = [
  { value: 'cod',       label: '💵 Cash on Delivery' },
  { value: 'telebirr',  label: '📱 Telebirr' },
  { value: 'cbe',       label: '🏦 CBE Birr' },
  { value: 'bank',      label: '🏦 Bank Transfer' },
]

async function placeOrder() {
  submitting.value = true
  try {
    const { data } = await orderService.place(form.value)
    await cart.fetch()
    notify.success(`Order ${data.data.order_number} placed successfully!`)
    router.push({ name: 'my-orders' })
  } catch (e) {
    notify.error(e.response?.data?.message || 'Failed to place order')
  } finally { submitting.value = false }
}
</script>
