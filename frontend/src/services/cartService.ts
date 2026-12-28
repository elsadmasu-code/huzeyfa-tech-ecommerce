import api from './api'
import type { AxiosResponse } from 'axios'
import type { ApiResponse, Cart } from '@/types'

export interface AddCartPayload {
  product_id: number
  quantity: number
  product_variant_id?: number | null
}

export interface UpdateCartPayload {
  quantity: number
}

export const cartService = {
  get: (): Promise<AxiosResponse<ApiResponse<Cart>>> =>
    api.get('/cart'),

  add: (data: AddCartPayload): Promise<AxiosResponse<ApiResponse<Cart>>> =>
    api.post('/cart', data),

  update: (id: number, data: UpdateCartPayload): Promise<AxiosResponse<ApiResponse<Cart>>> =>
    api.put(`/cart/${id}`, data),

  remove: (id: number): Promise<AxiosResponse<ApiResponse<Cart>>> =>
    api.delete(`/cart/${id}`),

  clear: (): Promise<AxiosResponse<{ message: string }>> =>
    api.delete('/cart'),
}
