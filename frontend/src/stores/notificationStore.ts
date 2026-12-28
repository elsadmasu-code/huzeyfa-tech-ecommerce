import { defineStore } from 'pinia'
import { ref } from 'vue'

export type NotificationType = 'success' | 'error' | 'info'

export interface Notification {
  id: number
  message: string
  type: NotificationType
}

export const useNotificationStore = defineStore('notifications', () => {
  const notifications = ref<Notification[]>([])

  function add(message: string, type: NotificationType = 'success', duration = 3500): void {
    const id = Date.now()
    notifications.value.push({ id, message, type })
    setTimeout(() => remove(id), duration)
  }

  function remove(id: number): void {
    notifications.value = notifications.value.filter((n) => n.id !== id)
  }

  const success = (msg: string): void => add(msg, 'success')
  const error = (msg: string): void => add(msg, 'error')
  const info = (msg: string): void => add(msg, 'info')

  return { notifications, add, remove, success, error, info }
})
