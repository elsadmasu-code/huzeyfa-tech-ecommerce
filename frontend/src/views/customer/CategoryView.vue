<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 capitalize">{{ route.params.slug.replace(/-/g, ' ') }}</h1>
    <div v-if="loading" class="text-center py-16 text-gray-400">Loading...</div>
    <div v-else-if="!products.length" class="text-center py-16 text-gray-400">No products in this category.</div>
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
      <ProductCard v-for="p in products" :key="p.id" :product="p" />
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { useCategoryStore } from '@/stores/categoryStore'
import { useProductStore } from '@/stores/productStore'
import ProductCard from '@/components/products/ProductCard.vue'

const route    = useRoute()
const catStore = useCategoryStore()
const pStore   = useProductStore()
const products = ref([])
const loading  = ref(false)

async function load() {
  loading.value = true
  await catStore.fetch()
  const cat = catStore.categories.find(c => c.slug === route.params.slug)
  if (cat) {
    await pStore.fetchList({ category: cat.id })
    products.value = pStore.products
  }
  loading.value = false
}
onMounted(load)
watch(() => route.params.slug, load)
</script>
