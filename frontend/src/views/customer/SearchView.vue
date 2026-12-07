<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Search: "{{ q }}"</h1>
    <p class="text-gray-500 text-sm mb-6">{{ productStore.meta.total }} results</p>
    <div v-if="productStore.loading" class="text-center py-16 text-gray-400">Searching...</div>
    <div v-else-if="!productStore.products.length" class="text-center py-16 text-gray-400">No results for "{{ q }}"</div>
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
      <ProductCard v-for="p in productStore.products" :key="p.id" :product="p" />
    </div>
  </div>
</template>
<script setup>
import { computed, watch, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useProductStore } from '@/stores/productStore'
import ProductCard from '@/components/products/ProductCard.vue'

const route        = useRoute()
const productStore = useProductStore()
const q            = computed(() => route.query.q || '')

function search() { productStore.fetchList({ search: q.value }) }
onMounted(search)
watch(q, search)
</script>
