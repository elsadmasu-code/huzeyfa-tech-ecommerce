import api from './api'
import type { AxiosResponse } from 'axios'
import type { ApiResponse, Paginated, Product } from '@/types'

export interface ProductQueryParams {
  page?: number
  per_page?: number
  search?: string
  category?: string
  brand?: string
  min_price?: number
  max_price?: number
  sort?: string
  [key: string]: unknown
}

export const productService = {
  list: (params?: ProductQueryParams): Promise<AxiosResponse<ApiResponse<Paginated<Product>>>> =>
    api.get('/products', { params }),

  featured: (): Promise<AxiosResponse<ApiResponse<Product[]>>> =>
    api.get('/products/featured'),

  show: (slug: string): Promise<AxiosResponse<ApiResponse<Product>>> =>
    api.get(`/products/${slug}`),
}
