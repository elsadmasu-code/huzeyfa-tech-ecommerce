<template>
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Shopping Cart</h1>
    <div v-if="!cart.items.length" class="text-center py-16">
      <p class="text-gray-400 text-lg mb-4">Your cart is empty</p>
      <RouterLink to="/shop" class="btn-primary">Continue Shopping</RouterLink>
    </div>
    <div v-else class="grid md:grid-cols-3 gap-6">
      <div class="md:col-span-2 space-y-3">
        <div v-for="item in cart.items" :key="item.id" class="card p-4 flex gap-4 items-center">
          <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden shrink-0">
            <img v-if="item.product?.primary_image" :src="`/storage/${item.product.primary_image.path}`" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center text-2xl">📦</div>
          </div>
          <div class="flex-1 min-w-0">
            <p class="font-medium text-gray-800 text-sm truncate">{{ item.product?.name }}</p>
            <p class="text-blue-600 font-semibold text-sm">ETB {{ Number(item.price).toLocaleString() }}</p>
          </div>
          <div class="flex items-center gap-2">
            <button @click="cart.update(item.id, item.quantity - 1)" :disabled="item.quantity <= 1" class="w-7 h-7 rounded-full border text-gray-600 hover:bg-gray-100 disabled:opacity-30">−</button>
            <span class="w-6 text-center text-sm font-medium">{{ item.quantity }}</span>
            <button @click="cart.update(item.id, item.quantity + 1)" class="w-7 h-7 rounded-full border text-gray-600 hover:bg-gray-100">+</button>
          </div>
          <button @click="cart.remove(item.id)" class="text-red-400 hover:text-red-600 ml-2">✕</button>
        </div>
      </div>
      <!-- Summary -->
      <div class="card p-5 h-fit">
        <h2 class="font-bold text-gray-800 mb-4">Order Summary</h2>
        <div class="flex justify-between text-sm mb-2"><span>Subtotal</span><span>ETB {{ Number(cart.total).toLocaleString() }}</span></div>
        <div class="flex justify-between text-sm mb-4"><span>Delivery</span><span class="text-gray-400">Calculated at checkout</span></div>
        <div class="border-t pt-4 flex justify-between font-bold"><span>Total</span><span class="text-blue-600">ETB {{ Number(cart.total).toLocaleString() }}</span></div>
        <RouterLink to="/checkout" class="btn-primary block text-center mt-4 py-3">Proceed to Checkout</RouterLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useCartStore } from '@/stores/cartStore'

const cart = useCartStore()
onMounted(() => cart.fetch())
</script>
