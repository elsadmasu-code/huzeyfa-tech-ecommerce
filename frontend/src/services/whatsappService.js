import { WHATSAPP_NUMBER } from '@/utils/constants'

export function openWhatsApp(message = '') {
  const encoded = encodeURIComponent(message)
  window.open(`https://wa.me/${WHATSAPP_NUMBER.replace('+', '')}?text=${encoded}`, '_blank')
}

export function productInquiry(product) {
  openWhatsApp(`Hi! I'm interested in: ${product.name} (${product.sku}) - ETB ${product.price}`)
}
