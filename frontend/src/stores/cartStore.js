import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { cartService } from '@/services/cartService'

export const useCartStore = defineStore('cart', () => {
  const cart  = ref(null)
  const items = computed(() => cart.value?.items ?? [])
  const count = computed(() => items.value.reduce((s, i) => s + i.quantity, 0))
  const total = computed(() => items.value.reduce((s, i) => s + i.price * i.quantity, 0))

  async function fetch() {
    const { data } = await cartService.get()
    cart.value = data.data
  }

  async function add(productId, quantity = 1, variantId = null) {
    await cartService.add({ product_id: productId, quantity, product_variant_id: variantId })
    await fetch()
  }

  async function update(itemId, quantity) {
    await cartService.update(itemId, { quantity })
    await fetch()
  }

  async function remove(itemId) {
    await cartService.remove(itemId)
    await fetch()
  }

  async function clear() {
    await cartService.clear()
    cart.value = null
  }

  return { cart, items, count, total, fetch, add, update, remove, clear }
})
