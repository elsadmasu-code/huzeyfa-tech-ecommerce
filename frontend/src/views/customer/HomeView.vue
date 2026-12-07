<template>
  <div>
    <!-- Hero -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20 px-4">
      <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Your Technology, Your Lifestyle</h1>
        <p class="text-blue-100 text-lg mb-8">Smartphones, tablets, smart watches, and accessories in Addis Ababa</p>
        <RouterLink to="/shop" class="bg-white text-blue-600 font-bold px-8 py-3 rounded-full hover:bg-blue-50 transition-colors">Shop Now</RouterLink>
      </div>
    </section>

    <!-- Categories -->
    <section class="max-w-7xl mx-auto px-4 py-12">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">Shop by Category</h2>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <RouterLink
          v-for="cat in categories"
          :key="cat.id"
          :to="`/category/${cat.slug}`"
          class="card p-4 text-center hover:shadow-md transition-shadow"
        >
          <div class="text-3xl mb-2">📱</div>
          <p class="text-sm font-medium text-gray-700">{{ cat.name }}</p>
          <p class="text-xs text-gray-400">{{ cat.products_count }} items</p>
        </RouterLink>
      </div>
    </section>

    <!-- Featured Products -->
    <section class="max-w-7xl mx-auto px-4 py-8">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Featured Products</h2>
        <RouterLink to="/shop" class="text-blue-600 hover:underline text-sm">View all →</RouterLink>
      </div>
      <div v-if="productStore.loading" class="text-center py-12 text-gray-400">Loading...</div>
      <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
        <ProductCard v-for="p in productStore.featured" :key="p.id" :product="p" />
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useCategoryStore } from '@/stores/categoryStore'
import { useProductStore } from '@/stores/productStore'
import ProductCard from '@/components/products/ProductCard.vue'

const catStore     = useCategoryStore()
const productStore = useProductStore()
const categories   = catStore.categories

onMounted(async () => {
  await Promise.all([catStore.fetch(), productStore.fetchFeatured()])
})
</script>
