import { defineStore } from 'pinia'
import { ref } from 'vue'
import { productService } from '@/services/productService'

export const useProductStore = defineStore('products', () => {
  const products  = ref([])
  const featured  = ref([])
  const current   = ref(null)
  const meta      = ref({})
  const loading   = ref(false)

  async function fetchList(params = {}) {
    loading.value = true
    try {
      const { data } = await productService.list(params)
      products.value = data.data.data
      meta.value     = data.data
    } finally { loading.value = false }
  }

  async function fetchFeatured() {
    const { data } = await productService.featured()
    featured.value = data.data
  }

  async function fetchOne(slug) {
    loading.value = true
    try {
      const { data } = await productService.show(slug)
      current.value = data.data
    } finally { loading.value = false }
  }

  return { products, featured, current, meta, loading, fetchList, fetchFeatured, fetchOne }
})
