<template>
  <div class="max-w-6xl mx-auto px-4 py-8">
    <div v-if="productStore.loading" class="text-center py-16 text-gray-400">Loading...</div>
    <div v-else-if="!product" class="text-center py-16 text-gray-400">Product not found.</div>
    <div v-else class="grid md:grid-cols-2 gap-10">
      <!-- Images -->
      <div>
        <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden mb-3">
          <img v-if="activeImage" :src="`/storage/${activeImage}`" :alt="product.name" class="w-full h-full object-cover" />
          <div v-else class="w-full h-full flex items-center justify-center text-5xl">📦</div>
        </div>
        <div class="flex gap-2 overflow-x-auto">
          <button v-for="img in product.images" :key="img.id" @click="activeImage = img.path"
            class="shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 transition-colors"
            :class="activeImage === img.path ? 'border-blue-500' : 'border-gray-200'"
          >
            <img :src="`/storage/${img.path}`" class="w-full h-full object-cover" />
          </button>
        </div>
      </div>

      <!-- Info -->
      <div>
        <p class="text-sm text-blue-500 mb-1">{{ product.category?.name }}</p>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ product.name }}</h1>
        <p class="text-sm text-gray-500 mb-4">SKU: {{ product.sku }} · Condition: <span class="capitalize">{{ product.condition }}</span></p>
        <div class="flex items-baseline gap-3 mb-4">
          <span class="text-3xl font-bold text-blue-600">ETB {{ Number(product.price).toLocaleString() }}</span>
          <span v-if="product.compare_price" class="text-lg text-gray-400 line-through">ETB {{ Number(product.compare_price).toLocaleString() }}</span>
        </div>
        <p class="text-sm" :class="product.stock ? 'text-green-600' : 'text-red-500'">{{ product.stock ? `✓ In Stock (${product.stock})` : '✗ Out of Stock' }}</p>

        <div class="flex gap-3 mt-6">
          <button @click="addToCart" :disabled="!product.stock" class="btn-primary flex-1 py-3 disabled:opacity-50">🛒 Add to Cart</button>
          <button @click="whatsapp" class="bg-green-500 hover:bg-green-600 text-white px-4 py-3 rounded-lg">WhatsApp</button>
        </div>

        <div class="mt-8 prose prose-sm text-gray-600">
          <h3 class="font-semibold text-gray-800 mb-2">Description</h3>
          <p>{{ product.description }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useProductStore } from '@/stores/productStore'
import { useCartStore } from '@/stores/cartStore'
import { useNotificationStore } from '@/stores/notificationStore'
import { productInquiry } from '@/services/whatsappService'

const route        = useRoute()
const productStore = useProductStore()
const cart         = useCartStore()
const notify       = useNotificationStore()
const product      = computed(() => productStore.current)
const activeImage  = ref(null)

onMounted(async () => {
  await productStore.fetchOne(route.params.slug)
  if (product.value?.images?.length) activeImage.value = product.value.images[0].path
})

async function addToCart() {
  try { await cart.add(product.value.id); notify.success('Added to cart!') }
  catch (e) { notify.error(e.response?.data?.message || 'Error') }
}

function whatsapp() { productInquiry(product.value) }
</script>
