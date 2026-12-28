import type { Directive } from 'vue'
import { useAuthStore } from '@/stores/authStore'

function updateVisibility(el: HTMLElement, value: string | string[]): void {
  const auth = useAuthStore()
  const allowed = Array.isArray(value)
    ? auth.hasAnyPermission(value)
    : auth.hasPermission(value)

  if (!allowed) {
    el.style.display = 'none'
  } else {
    el.style.display = ''
  }
}

export const vCan: Directive<HTMLElement, string | string[]> = {
  mounted(el, binding) {
    updateVisibility(el, binding.value)
  },
  updated(el, binding) {
    updateVisibility(el, binding.value)
  },
}
