<template>
  <div class="card hover:shadow-md transition-shadow group">
    <RouterLink :to="`/products/${product.slug}`">
      <div class="relative overflow-hidden aspect-square bg-gray-100">
        <img
          v-if="product.primary_image"
          :src="`/storage/${product.primary_image.path}`"
          :alt="product.name"
          class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
        />
        <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-4xl">📦</div>
        <span v-if="!product.stock" class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded">Out of Stock</span>
        <span v-else-if="product.compare_price" class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-0.5 rounded">Sale</span>
      </div>
    </RouterLink>
    <div class="p-4">
      <RouterLink :to="`/products/${product.slug}`">
        <h3 class="font-semibold text-gray-800 text-sm line-clamp-2 hover:text-blue-600">{{ product.name }}</h3>
      </RouterLink>
      <p class="text-xs text-gray-400 mt-1">{{ product.category?.name }}</p>
      <div class="flex items-center justify-between mt-3">
        <div>
          <span class="font-bold text-blue-600">ETB {{ Number(product.price).toLocaleString() }}</span>
          <span v-if="product.compare_price" class="text-xs text-gray-400 line-through ml-1">ETB {{ Number(product.compare_price).toLocaleString() }}</span>
        </div>
        <button
          @click.prevent="addToCart"
          :disabled="!product.stock"
          class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 text-white text-xs px-3 py-1.5 rounded-lg transition-colors"
        >Add</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCartStore } from '@/stores/cartStore'
import { useNotificationStore } from '@/stores/notificationStore'

const props  = defineProps({ product: Object })
const cart   = useCartStore()
const notify = useNotificationStore()

async function addToCart() {
  try {
    await cart.add(props.product.id)
    notify.success(`${props.product.name} added to cart!`)
  } catch (e) {
    notify.error(e.response?.data?.message || 'Could not add to cart')
  }
}
</script>
