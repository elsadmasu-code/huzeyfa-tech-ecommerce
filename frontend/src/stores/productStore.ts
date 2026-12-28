import { defineStore } from 'pinia'
import { ref } from 'vue'
import { productService, type ProductQueryParams } from '@/services/productService'
import type { Paginated, Product } from '@/types'

export const useProductStore = defineStore('products', () => {
  const products = ref<Product[]>([])
  const featured = ref<Product[]>([])
  const current = ref<Product | null>(null)
  const meta = ref<Partial<Paginated<Product>>>({})
  const loading = ref(false)

  async function fetchList(params: ProductQueryParams = {}): Promise<void> {
    loading.value = true
    try {
      const { data } = await productService.list(params)
      products.value = data.data.data
      meta.value = data.data
    } finally {
      loading.value = false
    }
  }

  async function fetchFeatured(): Promise<void> {
    const { data } = await productService.featured()
    featured.value = data.data
  }

  async function fetchOne(slug: string): Promise<void> {
    loading.value = true
    try {
      const { data } = await productService.show(slug)
      current.value = data.data
    } finally {
      loading.value = false
    }
  }

  return { products, featured, current, meta, loading, fetchList, fetchFeatured, fetchOne }
})
