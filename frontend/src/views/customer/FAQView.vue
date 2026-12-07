<template>
  <div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Frequently Asked Questions</h1>
    <div class="space-y-4">
      <div v-for="faq in faqs" :key="faq.q" class="card p-5">
        <h3 class="font-semibold text-gray-800 mb-2">{{ faq.q }}</h3>
        <p class="text-gray-600 text-sm">{{ faq.a }}</p>
      </div>
    </div>
  </div>
</template>
<script setup>
const faqs = [
  { q: 'How do I place an order?', a: 'Browse products, add to cart, and proceed to checkout. Fill in your delivery details and confirm.' },
  { q: 'What payment methods are accepted?', a: 'Cash on Delivery, Telebirr, CBE Birr, and Bank Transfer.' },
  { q: 'How long does delivery take?', a: 'Delivery in Addis Ababa takes 1-2 business days.' },
  { q: 'Can I return a product?', a: 'Yes, within 7 days of delivery for defective items. Contact us via WhatsApp.' },
  { q: 'Do you sell used products?', a: 'Yes, we sell both new and used electronics. Used items are clearly labeled with their condition.' },
]
</script>
