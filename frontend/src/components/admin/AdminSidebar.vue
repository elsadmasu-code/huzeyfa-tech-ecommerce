<template>
  <aside class="w-64 bg-gray-900 text-gray-200 min-h-screen flex flex-col">
    <div class="p-6 border-b border-gray-700">
      <span class="text-white font-bold text-lg">⚡ Huzeyfa Tech</span>
      <p class="text-xs text-gray-400 mt-0.5">Admin Dashboard</p>
    </div>
    <nav class="flex-1 p-4 space-y-1">
      <RouterLink v-for="item in nav" :key="item.to" :to="item.to"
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

<script setup>
const nav = [
  { to: '/admin',           icon: '📊', label: 'Dashboard'  },
  { to: '/admin/products',  icon: '📦', label: 'Products'   },
  { to: '/admin/categories',icon: '🗂️', label: 'Categories' },
  { to: '/admin/orders',    icon: '🛒', label: 'Orders'     },
  { to: '/admin/customers', icon: '👥', label: 'Customers'  },
  { to: '/admin/inventory', icon: '📋', label: 'Inventory'  },
  { to: '/admin/payments',  icon: '💳', label: 'Payments'   },
  { to: '/admin/reports',   icon: '📈', label: 'Reports'    },
]
</script>
