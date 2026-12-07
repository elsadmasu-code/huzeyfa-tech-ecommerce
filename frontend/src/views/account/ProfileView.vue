<template>
  <div class="max-w-xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">My Profile</h1>
    <div class="card p-6 space-y-3">
      <div><span class="text-sm text-gray-500">Name</span><p class="font-medium">{{ auth.user?.name }}</p></div>
      <div><span class="text-sm text-gray-500">Email</span><p class="font-medium">{{ auth.user?.email }}</p></div>
      <div><span class="text-sm text-gray-500">Phone</span><p class="font-medium">{{ auth.user?.phone || '—' }}</p></div>
    </div>
  </div>
</template>
<script setup>
import { useAuthStore } from '@/stores/authStore'
const auth = useAuthStore()
</script>
