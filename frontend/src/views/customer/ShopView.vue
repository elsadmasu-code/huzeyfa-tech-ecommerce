<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex gap-6">
      <!-- Filters sidebar -->
      <aside class="w-56 shrink-0 hidden md:block">
        <div class="card p-4 space-y-5">
          <div>
            <h3 class="font-semibold text-gray-700 mb-2">Category</h3>
            <ul class="space-y-1 text-sm">
              <li><button @click="filters.category = null" :class="!filters.category ? 'text-blue-600 font-medium' : 'text-gray-600'" class="hover:text-blue-600">All</button></li>
              <li v-for="c in catStore.categories" :key="c.id">
                <button @click="filters.category = c.id" :class="filters.category === c.id ? 'text-blue-600 font-medium' : 'text-gray-600'" class="hover:text-blue-600">{{ c.name }}</button>
              </li>
            </ul>
          </div>
          <div>
            <h3 class="font-semibold text-gray-700 mb-2">Condition</h3>
            <select v-model="filters.condition" class="w-full border rounded-lg px-2 py-1.5 text-sm">
              <option value="">Any</option>
              <option value="new">New</option>
              <option value="used">Used</option>
            </select>
          </div>
          <div>
            <h3 class="font-semibold text-gray-700 mb-2">Sort</h3>
            <select v-model="filters.sort" class="w-full border rounded-lg px-2 py-1.5 text-sm">
              <option value="latest">Latest</option>
              <option value="price_asc">Price ↑</option>
              <option value="price_desc">Price ↓</option>
            </select>
          </div>
        </div>
      </aside>

      <!-- Products grid -->
      <div class="flex-1">
        <div class="flex justify-between items-center mb-4">
          <h1 class="text-2xl font-bold text-gray-800">All Products</h1>
          <span class="text-sm text-gray-500">{{ productStore.meta.total }} products</span>
        </div>
        <div v-if="productStore.loading" class="text-center py-16 text-gray-400">Loading products...</div>
        <div v-else-if="!productStore.products.length" class="text-center py-16 text-gray-400">No products found.</div>
        <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
          <ProductCard v-for="p in productStore.products" :key="p.id" :product="p" />
        </div>
        <!-- Pagination -->
        <div v-if="productStore.meta.last_page > 1" class="flex justify-center gap-2 mt-8">
          <button v-for="page in productStore.meta.last_page" :key="page"
            @click="goToPage(page)"
            :class="page === currentPage ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 border'"
            class="w-9 h-9 rounded-lg text-sm font-medium hover:bg-blue-50"
          >{{ page }}</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, watch, onMounted } from 'vue'
import { useCategoryStore } from '@/stores/categoryStore'
import { useProductStore } from '@/stores/productStore'
import ProductCard from '@/components/products/ProductCard.vue'

const catStore     = useCategoryStore()
const productStore = useProductStore()
const currentPage  = ref(1)
const filters      = reactive({ category: null, condition: '', sort: 'latest' })

function load() {
  productStore.fetchList({ ...filters, page: currentPage.value })
}

function goToPage(p) { currentPage.value = p; load() }

watch(filters, () => { currentPage.value = 1; load() })
onMounted(() => { catStore.fetch(); load() })
</script>
