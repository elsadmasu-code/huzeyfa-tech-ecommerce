import { defineStore } from 'pinia'
import { ref } from 'vue'
import { categoryService } from '@/services/categoryService'

export const useCategoryStore = defineStore('categories', () => {
  const categories = ref([])

  async function fetch() {
    const { data } = await categoryService.list()
    categories.value = data.data
  }

  return { categories, fetch }
})
