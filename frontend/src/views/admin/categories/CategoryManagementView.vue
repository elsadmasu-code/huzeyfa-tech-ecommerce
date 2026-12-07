<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Categories</h1>
    <div class="grid md:grid-cols-2 gap-6">
      <div class="card p-5">
        <h2 class="font-semibold mb-4">{{ editing ? 'Edit Category' : 'Add Category' }}</h2>
        <form @submit.prevent="save" class="space-y-3">
          <input v-model="form.name" required placeholder="Category name" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
          <textarea v-model="form.description" placeholder="Description (optional)" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
          <div class="flex gap-2">
            <button type="submit" class="btn-primary text-sm">{{ editing ? 'Update' : 'Add' }}</button>
            <button v-if="editing" type="button" @click="reset" class="btn-secondary text-sm">Cancel</button>
          </div>
        </form>
      </div>
      <div class="card overflow-hidden">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 border-b"><tr><th class="text-left px-4 py-3">Name</th><th class="text-left px-4 py-3">Products</th><th class="px-4 py-3"></th></tr></thead>
          <tbody>
            <tr v-for="c in categories" :key="c.id" class="border-b hover:bg-gray-50">
              <td class="px-4 py-3 font-medium">{{ c.name }}</td>
              <td class="px-4 py-3 text-gray-500">{{ c.products_count }}</td>
              <td class="px-4 py-3 text-right">
                <button @click="edit(c)" class="text-blue-500 hover:underline mr-2 text-sm">Edit</button>
                <button @click="del(c)" class="text-red-400 hover:text-red-600 text-sm">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
const categories = ref([]); const editing = ref(null); const form = ref({ name: '', description: '' })
onMounted(load)
async function load() { const { data } = await api.get('/admin/categories'); categories.value = data.data }
function edit(c) { editing.value = c.id; form.value = { name: c.name, description: c.description || '' } }
function reset() { editing.value = null; form.value = { name: '', description: '' } }
async function save() {
  if (editing.value) { await api.put(`/admin/categories/${editing.value}`, form.value) }
  else { await api.post('/admin/categories', form.value) }
  reset(); await load()
}
async function del(c) {
  if (!confirm(`Delete "${c.name}"?`)) return
  await api.delete(`/admin/categories/${c.id}`); await load()
}
</script>
