import { WHATSAPP_NUMBER } from '@/utils/constants'
import type { Product } from '@/types'

export function openWhatsApp(message = ''): void {
  const encoded = encodeURIComponent(message)
  window.open(`https://wa.me/${WHATSAPP_NUMBER.replace('+', '')}?text=${encoded}`, '_blank')
}

export function productInquiry(product: Pick<Product, 'name' | 'sku' | 'price'>): void {
  openWhatsApp(`Hi! I'm interested in: ${product.name} (${product.sku}) - ETB ${product.price}`)
}
