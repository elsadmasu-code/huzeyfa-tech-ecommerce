import api, { csrfClient } from './api'
import type { AxiosResponse } from 'axios'
import type { ApiResponse, LoginCredentials, RegisterData, User } from '@/types'

export const authService = {
  csrf: (): Promise<AxiosResponse> =>
    csrfClient.get('/sanctum/csrf-cookie'),

  register: (data: RegisterData): Promise<AxiosResponse<ApiResponse<User>>> =>
    api.post('/register', data),

  login: (credentials: LoginCredentials): Promise<AxiosResponse<ApiResponse<User>>> =>
    api.post('/login', credentials),

  logout: (): Promise<AxiosResponse<{ message: string }>> =>
    api.post('/logout'),

  me: (): Promise<AxiosResponse<ApiResponse<User>>> =>
    api.get('/me'),
}
