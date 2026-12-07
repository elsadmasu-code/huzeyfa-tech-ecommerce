<template>
  <div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Product</h1>
    <div v-if="loading" class="text-center py-16 text-gray-400">Loading...</div>
    <form v-else @submit.prevent="submit" class="card p-6 space-y-4">
      <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Name</label>
          <input v-model="form.name" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">Price (ETB)</label>
          <input v-model="form.price" type="number" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">Stock</label>
          <input v-model="form.stock" type="number" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" /></div>
        <div><label class="block text-sm font-medium mb-1">Status</label>
          <select v-model="form.status" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="draft">Draft</option><option value="published">Published</option><option value="archived">Archived</option>
          </select></div>
        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Description</label>
          <textarea v-model="form.description" rows="4" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea></div>
      </div>
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>
      <div class="flex gap-3">
        <button type="submit" :disabled="saving" class="btn-primary disabled:opacity-50">{{ saving ? 'Saving...' : 'Update Product' }}</button>
        <RouterLink to="/admin/products" class="btn-secondary">Cancel</RouterLink>
      </div>
    </form>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/services/api'
import { useNotificationStore } from '@/stores/notificationStore'
const route   = useRoute(); const router = useRouter(); const notify = useNotificationStore()
const form    = ref({}); const loading = ref(false); const saving = ref(false); const error = ref('')
onMounted(async () => { loading.value = true; const { data } = await api.get(`/admin/products/${route.params.id}`); form.value = data.data; loading.value = false })
async function submit() {
  saving.value = true; error.value = ''
  try { await api.put(`/admin/products/${route.params.id}`, form.value); notify.success('Updated!'); router.push('/admin/products') }
  catch(e) { error.value = e.response?.data?.message || 'Error' }
  finally { saving.value = false }
}
</script>
