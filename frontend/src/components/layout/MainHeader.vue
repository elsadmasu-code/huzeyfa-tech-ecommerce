<template>
  <header class="bg-white shadow-sm sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <!-- Logo -->
        <RouterLink to="/" class="flex items-center gap-2 font-bold text-xl text-blue-600">
          ⚡ Huzeyfa Tech
        </RouterLink>
        <!-- Search -->
        <form @submit.prevent="search" class="hidden md:flex flex-1 max-w-md mx-6">
          <input
            v-model="q"
            type="text"
            placeholder="Search products..."
            class="w-full border border-gray-300 rounded-l-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <button class="bg-blue-600 text-white px-4 rounded-r-lg hover:bg-blue-700">🔍</button>
        </form>
        <!-- Nav -->
        <nav class="flex items-center gap-4">
          <RouterLink to="/shop" class="text-sm text-gray-600 hover:text-blue-600 hidden md:block">Shop</RouterLink>
          <RouterLink to="/cart" class="relative text-gray-600 hover:text-blue-600">
            🛒
            <span v-if="cart.count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ cart.count }}</span>
          </RouterLink>
          <RouterLink v-if="!auth.isLoggedIn" to="/login" class="btn-primary text-sm py-1.5 px-3">Login</RouterLink>
          <div v-else class="relative group">
            <button class="text-sm text-gray-700 font-medium hover:text-blue-600">{{ auth.user?.name }} ▾</button>
            <div class="absolute right-0 mt-1 w-44 bg-white rounded-xl shadow-lg border border-gray-100 py-1 hidden group-hover:block">
              <RouterLink to="/orders" class="block px-4 py-2 text-sm hover:bg-gray-50">My Orders</RouterLink>
              <RouterLink to="/wishlist" class="block px-4 py-2 text-sm hover:bg-gray-50">Wishlist</RouterLink>
              <RouterLink v-if="auth.isAdmin" to="/admin" class="block px-4 py-2 text-sm hover:bg-gray-50 text-blue-600">Admin Panel</RouterLink>
              <button @click="auth.logout()" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50 text-red-500">Logout</button>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useCartStore } from '@/stores/cartStore'

const auth   = useAuthStore()
const cart   = useCartStore()
const router = useRouter()
const q      = ref('')

function search() {
  if (q.value.trim()) router.push({ name: 'search', query: { q: q.value } })
}
</script>
