<template>
  <div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Add Product</h1>
    <form @submit.prevent="submit" class="card p-6 space-y-4">
      <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Name *</label>
          <input v-model="form.name" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">SKU *</label>
          <input v-model="form.sku" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">Price (ETB) *</label>
          <input v-model="form.price" type="number" required min="0" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">Stock *</label>
          <input v-model="form.stock" type="number" required min="0" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">Category</label>
          <select v-model="form.category_id" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="">None</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select></div>
        <div><label class="block text-sm font-medium mb-1">Condition</label>
          <select v-model="form.condition" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="new">New</option><option value="used">Used</option>
          </select></div>
        <div><label class="block text-sm font-medium mb-1">Status</label>
          <select v-model="form.status" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="draft">Draft</option><option value="published">Published</option>
          </select></div>
        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Description</label>
          <textarea v-model="form.description" rows="4" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea></div>
        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Images</label>
          <input type="file" multiple accept="image/*" @change="onFiles" class="text-sm" /></div>
      </div>
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>
      <div class="flex gap-3">
        <button type="submit" :disabled="saving" class="btn-primary disabled:opacity-50">{{ saving ? 'Saving...' : 'Save Product' }}</button>
        <RouterLink to="/admin/products" class="btn-secondary">Cancel</RouterLink>
      </div>
    </form>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'
import { useNotificationStore } from '@/stores/notificationStore'

const router     = useRouter()
const notify     = useNotificationStore()
const saving     = ref(false)
const error      = ref('')
const categories = ref([])
const files      = ref([])
const form       = ref({ name:'', sku:'', price:'', stock:0, category_id:'', condition:'new', status:'draft', description:'' })

onMounted(async () => { const { data } = await api.get('/categories'); categories.value = data.data })

function onFiles(e) { files.value = Array.from(e.target.files) }

async function submit() {
  saving.value = true; error.value = ''
  try {
    const fd = new FormData()
    Object.entries(form.value).forEach(([k,v]) => v !== '' && fd.append(k, v))
    files.value.forEach((f,i) => fd.append(`images[${i}]`, f))
    await api.post('/admin/products', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    notify.success('Product created!')
    router.push('/admin/products')
  } catch(e) { error.value = e.response?.data?.message || 'Error saving product' }
  finally { saving.value = false }
}
</script>
