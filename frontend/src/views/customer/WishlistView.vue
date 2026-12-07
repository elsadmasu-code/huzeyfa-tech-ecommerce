<template>
  <div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">My Wishlist</h1>
    <div v-if="!items.length" class="text-center py-16 text-gray-400">Your wishlist is empty.</div>
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
      <ProductCard v-for="item in items" :key="item.id" :product="item.product" />
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import ProductCard from '@/components/products/ProductCard.vue'

const items = ref([])
onMounted(async () => {
  const { data } = await api.get('/wishlist')
  items.value = data.data.items ?? []
})
</script>
