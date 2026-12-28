import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authService } from '@/services/authService'
import type { LoginCredentials, RegisterData, User } from '@/types'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const initialized = ref(false)

  const isLoggedIn = computed(() => user.value !== null)

  const roleNames = computed<string[]>(() => {
    const roles = user.value?.roles ?? []
    return roles.map((r) => r.name)
  })

  const permissionNames = computed<Set<string>>(() => {
    const perms = user.value?.permissions ?? []
    return new Set(perms.map((p) => p.name))
  })

  const isAdmin = computed(() => roleNames.value.includes('admin'))

  function hasRole(role: string): boolean {
    return roleNames.value.includes(role)
  }

  function hasPermission(permission: string): boolean {
    if (isAdmin.value) return true
    return permissionNames.value.has(permission)
  }

  function hasAnyPermission(permissions: string[]): boolean {
    if (permissions.length === 0) return true
    if (isAdmin.value) return true
    return permissions.some((p) => permissionNames.value.has(p))
  }

  async function login(credentials: LoginCredentials): Promise<void> {
    await authService.csrf()
    const { data } = await authService.login(credentials)
    user.value = data.data
    initialized.value = true
  }

  async function register(payload: RegisterData): Promise<void> {
    await authService.csrf()
    const { data } = await authService.register(payload)
    user.value = data.data
    initialized.value = true
  }

  async function logout(): Promise<void> {
    try {
      await authService.logout()
    } catch {
      // ignore errors on logout
    } finally {
      user.value = null
      initialized.value = true
    }
  }

  function clearAuth(): void {
    user.value = null
    initialized.value = true
  }

  async function fetchMe(): Promise<void> {
    try {
      const { data } = await authService.me()
      user.value = data.data
    } catch {
      user.value = null
    } finally {
      initialized.value = true
    }
  }

  return {
    user,
    initialized,
    isLoggedIn,
    isAdmin,
    hasRole,
    hasPermission,
    hasAnyPermission,
    login,
    register,
    logout,
    clearAuth,
    fetchMe,
  }
})
