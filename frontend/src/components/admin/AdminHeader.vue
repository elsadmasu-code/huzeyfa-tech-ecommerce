<template>
  <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
    <h1 class="text-lg font-semibold text-gray-800">{{ route.meta.title || 'Admin' }}</h1>
    <div class="flex items-center gap-3">
      <span class="text-sm text-gray-600">{{ auth.user?.name }}</span>
      <button @click="auth.logout()" class="text-sm text-red-500 hover:text-red-700">Logout</button>
    </div>
  </header>
</template>

<script setup>
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
const route = useRoute()
const auth  = useAuthStore()
</script>
