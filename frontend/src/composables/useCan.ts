import { useAuthStore } from '@/stores/authStore'

export function useCan() {
  const auth = useAuthStore()

  function can(permission: string): boolean {
    return auth.hasPermission(permission)
  }

  function canAny(permissions: string[]): boolean {
    return auth.hasAnyPermission(permissions)
  }

  return { can, canAny }
}
