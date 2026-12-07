<template>
  <div class="max-w-2xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Contact Us</h1>
    <div class="card p-6 mb-6">
      <p class="text-gray-600">📞 +251 900 000 000</p>
      <p class="text-gray-600">📧 info@huzeyfatech.com</p>
      <p class="text-gray-600">📍 Addis Ababa, Ethiopia</p>
    </div>
    <form @submit.prevent="send" class="card p-6 space-y-4">
      <div><label class="block text-sm font-medium mb-1">Name *</label>
        <input v-model="form.name" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
      <div><label class="block text-sm font-medium mb-1">Phone</label>
        <input v-model="form.phone" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
      <div><label class="block text-sm font-medium mb-1">Message *</label>
        <textarea v-model="form.message" required rows="4" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea></div>
      <button type="submit" :disabled="sending" class="btn-primary w-full py-3 disabled:opacity-50">{{ sending ? 'Sending...' : 'Send Message' }}</button>
      <p v-if="sent" class="text-green-600 text-sm text-center">✓ Message sent!</p>
    </form>
  </div>
</template>
<script setup>
import { ref } from 'vue'
import api from '@/services/api'
const form    = ref({ name: '', phone: '', message: '' })
const sending = ref(false)
const sent    = ref(false)
async function send() {
  sending.value = true
  try { await api.post('/contact', form.value); sent.value = true; form.value = { name: '', phone: '', message: '' } }
  finally { sending.value = false }
}
</script>
