import axios, { type AxiosInstance, type AxiosError } from 'axios'

const apiOrigin = (import.meta.env.VITE_API_URL || '').replace(/\/+$/, '')

let onUnauthorized: (() => void) | null = null

export function setUnauthorizedHandler(handler: () => void): void {
  onUnauthorized = handler
}

export const csrfClient: AxiosInstance = axios.create({
  baseURL: apiOrigin || undefined,
  withCredentials: true,
  xsrfCookieName: 'XSRF-TOKEN',
  xsrfHeaderName: 'X-XSRF-TOKEN',
  headers: {
    Accept: 'application/json',
  },
})

const api: AxiosInstance = axios.create({
  baseURL: `${apiOrigin}/api/v1`,
  withCredentials: true,
  xsrfCookieName: 'XSRF-TOKEN',
  xsrfHeaderName: 'X-XSRF-TOKEN',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

api.interceptors.response.use(
  (res) => res,
  (err: AxiosError) => {
    const status = err.response?.status
    if (status === 401) {
      if (onUnauthorized) {
        onUnauthorized()
      }
    }
    // 403 (Forbidden) must NOT log the user out or clear auth state
    return Promise.reject(err)
  }
)

export default api
