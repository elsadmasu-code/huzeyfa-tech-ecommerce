import { defineStore } from 'pinia'
import { ref } from 'vue'
import { categoryService } from '@/services/categoryService'
import type { Category } from '@/types'

export const useCategoryStore = defineStore('categories', () => {
  const categories = ref<Category[]>([])

  async function fetch(): Promise<void> {
    const { data } = await categoryService.list()
    categories.value = data.data
  }

  return { categories, fetch }
})
