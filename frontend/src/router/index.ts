import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

declare module 'vue-router' {
  interface RouteMeta {
    auth?: boolean
    admin?: boolean
    permissions?: string[]
  }
}

export const routes: RouteRecordRaw[] = [
  // ── Customer ──────────────────────────────────────────────
  {
    path: '/',
    component: () => import('@/layouts/MainLayout.vue'),
    children: [
      { path: '', name: 'home', component: () => import('@/views/customer/HomeView.vue') },
      { path: 'shop', name: 'shop', component: () => import('@/views/customer/ShopView.vue') },
      { path: 'products/:slug', name: 'product', component: () => import('@/views/customer/ProductDetailsView.vue') },
      { path: 'category/:slug', name: 'category', component: () => import('@/views/customer/CategoryView.vue') },
      { path: 'search', name: 'search', component: () => import('@/views/customer/SearchView.vue') },
      { path: 'cart', name: 'cart', component: () => import('@/views/customer/CartView.vue') },
      { path: 'about', name: 'about', component: () => import('@/views/customer/AboutView.vue') },
      { path: 'contact', name: 'contact', component: () => import('@/views/customer/ContactView.vue') },
      { path: 'faq', name: 'faq', component: () => import('@/views/customer/FAQView.vue') },
      // Auth required
      { path: 'checkout', name: 'checkout', component: () => import('@/views/customer/CheckoutView.vue'), meta: { auth: true } },
      { path: 'wishlist', name: 'wishlist', component: () => import('@/views/customer/WishlistView.vue'), meta: { auth: true } },
      { path: 'account', name: 'account', component: () => import('@/views/account/ProfileView.vue'), meta: { auth: true } },
      { path: 'orders', name: 'my-orders', component: () => import('@/views/account/MyOrdersView.vue'), meta: { auth: true } },
      { path: 'orders/:id', name: 'order-detail', component: () => import('@/views/account/OrderDetailsView.vue'), meta: { auth: true } },
    ],
  },
  // ── Auth ──────────────────────────────────────────────────
  {
    path: '/',
    component: () => import('@/layouts/AuthLayout.vue'),
    children: [
      { path: 'login', name: 'login', component: () => import('@/views/auth/LoginView.vue') },
      { path: 'register', name: 'register', component: () => import('@/views/auth/RegisterView.vue') },
    ],
  },
  // ── Admin ─────────────────────────────────────────────────
  {
    path: '/admin',
    component: () => import('@/layouts/AdminLayout.vue'),
    meta: { auth: true, permissions: ['view.dashboard', 'view.products', 'view.categories', 'view.orders', 'view.customers', 'manage.inventory', 'view.payments', 'view.reports'] },
    children: [
      { path: '', name: 'admin-dashboard', component: () => import('@/views/admin/DashboardView.vue'), meta: { permissions: ['view.dashboard'] } },
      { path: 'products', name: 'admin-products', component: () => import('@/views/admin/products/ProductListView.vue'), meta: { permissions: ['view.products'] } },
      { path: 'products/create', name: 'admin-product-create', component: () => import('@/views/admin/products/ProductCreateView.vue'), meta: { permissions: ['create.products'] } },
      { path: 'products/:id/edit', name: 'admin-product-edit', component: () => import('@/views/admin/products/ProductEditView.vue'), meta: { permissions: ['edit.products'] } },
      { path: 'categories', name: 'admin-categories', component: () => import('@/views/admin/categories/CategoryManagementView.vue'), meta: { permissions: ['view.categories'] } },
      { path: 'orders', name: 'admin-orders', component: () => import('@/views/admin/orders/OrderListView.vue'), meta: { permissions: ['view.orders'] } },
      { path: 'orders/:id', name: 'admin-order', component: () => import('@/views/admin/orders/OrderDetailsView.vue'), meta: { permissions: ['view.orders'] } },
      { path: 'customers', name: 'admin-customers', component: () => import('@/views/admin/customers/CustomerListView.vue'), meta: { permissions: ['view.customers'] } },
      { path: 'inventory', name: 'admin-inventory', component: () => import('@/views/admin/inventory/InventoryView.vue'), meta: { permissions: ['manage.inventory'] } },
      { path: 'payments', name: 'admin-payments', component: () => import('@/views/admin/payments/PaymentManagementView.vue'), meta: { permissions: ['view.payments'] } },
      { path: 'reports', name: 'admin-reports', component: () => import('@/views/admin/reports/ReportsView.vue'), meta: { permissions: ['view.reports'] } },
    ],
  },
  // ── Errors ────────────────────────────────────────────────
  { path: '/403', name: '403', component: () => import('@/views/errors/UnauthorizedView.vue') },
  { path: '/:pathMatch(.*)*', name: '404', component: () => import('@/views/errors/NotFoundView.vue') },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (!auth.initialized) {
    await auth.fetchMe()
  }

  if (to.meta.auth && !auth.isLoggedIn) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.permissions && to.meta.permissions.length > 0) {
    if (!auth.hasAnyPermission(to.meta.permissions)) {
      return { name: '403' }
    }
  }
})

export default router
