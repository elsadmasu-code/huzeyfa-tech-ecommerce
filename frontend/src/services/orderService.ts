import api from './api'
import type { AxiosResponse } from 'axios'
import type { ApiResponse, Order, Paginated } from '@/types'

export interface PlaceOrderPayload {
  shipping_address?: string
  shipping_city?: string
  phone?: string
  notes?: string
  payment_method?: string
  [key: string]: unknown
}

export const orderService = {
  list: (): Promise<AxiosResponse<ApiResponse<Paginated<Order> | Order[]>>> =>
    api.get('/orders'),

  show: (id: number | string): Promise<AxiosResponse<ApiResponse<Order>>> =>
    api.get(`/orders/${id}`),

  place: (data: PlaceOrderPayload): Promise<AxiosResponse<ApiResponse<Order>>> =>
    api.post('/orders', data),
}
