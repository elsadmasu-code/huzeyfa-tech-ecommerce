<template>
  <aside class="w-64 bg-gray-900 text-gray-200 min-h-screen flex flex-col">
    <div class="p-6 border-b border-gray-700">
      <span class="text-white font-bold text-lg">⚡ Huzeyfa Tech</span>
      <p class="text-xs text-gray-400 mt-0.5">Admin Dashboard</p>
    </div>
    <nav class="flex-1 p-4 space-y-1">
      <RouterLink
        v-for="item in visibleNav"
        :key="item.to"
        :to="item.to"
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors hover:bg-gray-700"
        active-class="bg-blue-600 text-white"
      >
        <span>{{ item.icon }}</span> {{ item.label }}
      </RouterLink>
    </nav>
    <div class="p-4 border-t border-gray-700">
      <RouterLink to="/" class="text-xs text-gray-400 hover:text-white">← Back to Store</RouterLink>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useCan } from '@/composables/useCan'

const { can } = useCan()

const nav = [
  { to: '/admin', icon: '📊', label: 'Dashboard', permission: 'view.dashboard' },
  { to: '/admin/products', icon: '📦', label: 'Products', permission: 'view.products' },
  { to: '/admin/categories', icon: '🗂️', label: 'Categories', permission: 'view.categories' },
  { to: '/admin/orders', icon: '🛒', label: 'Orders', permission: 'view.orders' },
  { to: '/admin/customers', icon: '👥', label: 'Customers', permission: 'view.customers' },
  { to: '/admin/inventory', icon: '📋', label: 'Inventory', permission: 'manage.inventory' },
  { to: '/admin/payments', icon: '💳', label: 'Payments', permission: 'view.payments' },
  { to: '/admin/reports', icon: '📈', label: 'Reports', permission: 'view.reports' },
]

const visibleNav = computed(() => nav.filter((item) => can(item.permission)))
</script>
