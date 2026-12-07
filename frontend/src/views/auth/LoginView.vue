<template>
  <div>
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Sign In</h2>
    <form @submit.prevent="submit" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input v-model="form.email" type="email" required class="w-full border rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input v-model="form.password" type="password" required class="w-full border rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
      </div>
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>
      <button type="submit" :disabled="loading" class="btn-primary w-full py-3 disabled:opacity-50">
        {{ loading ? 'Signing in...' : 'Sign In' }}
      </button>
    </form>
    <p class="text-center text-sm text-gray-600 mt-4">
      No account? <RouterLink to="/register" class="text-blue-600 hover:underline">Register</RouterLink>
    </p>
  </div>
</template>
<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
const auth    = useAuthStore()
const router  = useRouter()
const route   = useRoute()
const form    = ref({ email: '', password: '' })
const loading = ref(false)
const error   = ref('')
async function submit() {
  loading.value = true; error.value = ''
  try {
    await auth.login(form.value)
    router.push(route.query.redirect || (auth.isAdmin ? '/admin' : '/'))
  } catch (e) { error.value = e.response?.data?.message || 'Invalid credentials' }
  finally { loading.value = false }
}
</script>
