import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const routes = [
  // ── Customer ──────────────────────────────────────────────
  {
    path: '/', component: () => import('@/layouts/MainLayout.vue'),
    children: [
      { path: '',          name: 'home',           component: () => import('@/views/customer/HomeView.vue') },
      { path: 'shop',      name: 'shop',           component: () => import('@/views/customer/ShopView.vue') },
      { path: 'products/:slug', name: 'product',   component: () => import('@/views/customer/ProductDetailsView.vue') },
      { path: 'category/:slug', name: 'category',  component: () => import('@/views/customer/CategoryView.vue') },
      { path: 'search',    name: 'search',          component: () => import('@/views/customer/SearchView.vue') },
      { path: 'cart',      name: 'cart',            component: () => import('@/views/customer/CartView.vue') },
      { path: 'about',     name: 'about',           component: () => import('@/views/customer/AboutView.vue') },
      { path: 'contact',   name: 'contact',         component: () => import('@/views/customer/ContactView.vue') },
      { path: 'faq',       name: 'faq',             component: () => import('@/views/customer/FAQView.vue') },
      // Auth required
      { path: 'checkout',  name: 'checkout',        component: () => import('@/views/customer/CheckoutView.vue'), meta: { auth: true } },
      { path: 'wishlist',  name: 'wishlist',        component: () => import('@/views/customer/WishlistView.vue'), meta: { auth: true } },
      { path: 'account',   component: () => import('@/views/account/ProfileView.vue'),    meta: { auth: true } },
      { path: 'orders',    name: 'my-orders',       component: () => import('@/views/account/MyOrdersView.vue'), meta: { auth: true } },
      { path: 'orders/:id',name: 'order-detail',    component: () => import('@/views/account/OrderDetailsView.vue'), meta: { auth: true } },
    ]
  },
  // ── Auth ──────────────────────────────────────────────────
  {
    path: '/', component: () => import('@/layouts/AuthLayout.vue'),
    children: [
      { path: 'login',    name: 'login',    component: () => import('@/views/auth/LoginView.vue') },
      { path: 'register', name: 'register', component: () => import('@/views/auth/RegisterView.vue') },
    ]
  },
  // ── Admin ─────────────────────────────────────────────────
  {
    path: '/admin', component: () => import('@/layouts/AdminLayout.vue'),
    meta: { auth: true, admin: true },
    children: [
      { path: '',          name: 'admin-dashboard', component: () => import('@/views/admin/DashboardView.vue') },
      { path: 'products',  name: 'admin-products',  component: () => import('@/views/admin/products/ProductListView.vue') },
      { path: 'products/create', name: 'admin-product-create', component: () => import('@/views/admin/products/ProductCreateView.vue') },
      { path: 'products/:id/edit', name: 'admin-product-edit', component: () => import('@/views/admin/products/ProductEditView.vue') },
      { path: 'categories',name: 'admin-categories',component: () => import('@/views/admin/categories/CategoryManagementView.vue') },
      { path: 'orders',    name: 'admin-orders',    component: () => import('@/views/admin/orders/OrderListView.vue') },
      { path: 'orders/:id',name: 'admin-order',     component: () => import('@/views/admin/orders/OrderDetailsView.vue') },
      { path: 'customers', name: 'admin-customers', component: () => import('@/views/admin/customers/CustomerListView.vue') },
      { path: 'inventory', name: 'admin-inventory', component: () => import('@/views/admin/inventory/InventoryView.vue') },
      { path: 'payments',  name: 'admin-payments',  component: () => import('@/views/admin/payments/PaymentManagementView.vue') },
      { path: 'reports',   name: 'admin-reports',   component: () => import('@/views/admin/reports/ReportsView.vue') },
    ]
  },
  // ── Errors ────────────────────────────────────────────────
  { path: '/403', name: '403', component: () => import('@/views/errors/UnauthorizedView.vue') },
  { path: '/:pathMatch(.*)*', name: '404', component: () => import('@/views/errors/NotFoundView.vue') },
]

const router = createRouter({ history: createWebHistory(), routes })

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.auth && !auth.isLoggedIn) return { name: 'login', query: { redirect: to.fullPath } }
  if (to.meta.admin && !auth.isAdmin)   return { name: '403' }
})

export default router
