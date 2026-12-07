import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authService } from '@/services/authService'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref(JSON.parse(localStorage.getItem('user') || 'null'))
  const token = ref(localStorage.getItem('token') || null)

  const isLoggedIn = computed(() => !!token.value)
  const isAdmin    = computed(() => user.value?.role === 'admin')

  async function login(credentials) {
    const { data } = await authService.login(credentials)
    token.value = data.data.token
    user.value  = data.data.user
    localStorage.setItem('token', token.value)
    localStorage.setItem('user', JSON.stringify(user.value))
  }

  async function register(payload) {
    const { data } = await authService.register(payload)
    token.value = data.data.token
    user.value  = data.data.user
    localStorage.setItem('token', token.value)
    localStorage.setItem('user', JSON.stringify(user.value))
  }

  async function logout() {
    try { await authService.logout() } catch {}
    token.value = null
    user.value  = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  async function fetchMe() {
    try {
      const { data } = await authService.me()
      user.value = data.data
      localStorage.setItem('user', JSON.stringify(user.value))
    } catch { logout() }
  }

  return { user, token, isLoggedIn, isAdmin, login, register, logout, fetchMe }
})
