import api from './api'
import type { AxiosResponse } from 'axios'
import type { ApiResponse, Category } from '@/types'

export const categoryService = {
  list: (): Promise<AxiosResponse<ApiResponse<Category[]>>> =>
    api.get('/categories'),

  show: (slug: string): Promise<AxiosResponse<ApiResponse<Category>>> =>
    api.get(`/categories/${slug}`),
}
