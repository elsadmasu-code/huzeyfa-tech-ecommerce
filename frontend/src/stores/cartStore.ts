import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { cartService } from '@/services/cartService'
import type { Cart, CartItem } from '@/types'

export const useCartStore = defineStore('cart', () => {
  const cart = ref<Cart | null>(null)
  const items = computed<CartItem[]>(() => cart.value?.items ?? [])
  const count = computed<number>(() => items.value.reduce((s, i) => s + i.quantity, 0))
  const total = computed<number>(() => items.value.reduce((s, i) => s + i.price * i.quantity, 0))

  async function fetch(): Promise<void> {
    const { data } = await cartService.get()
    cart.value = data.data
  }

  async function add(productId: number, quantity = 1, variantId: number | null = null): Promise<void> {
    await cartService.add({ product_id: productId, quantity, product_variant_id: variantId })
    await fetch()
  }

  async function update(itemId: number, quantity: number): Promise<void> {
    await cartService.update(itemId, { quantity })
    await fetch()
  }

  async function remove(itemId: number): Promise<void> {
    await cartService.remove(itemId)
    await fetch()
  }

  async function clear(): Promise<void> {
    await cartService.clear()
    cart.value = null
  }

  return { cart, items, count, total, fetch, add, update, remove, clear }
})
