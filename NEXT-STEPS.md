# 🚀 Next Steps: Complete Security Refactor

## ⚡ **Quick Start - What to Do Right Now**

### 1. Test the Backend RBAC System (5 minutes)

```bash
cd backend

# Verify roles and permissions are seeded
php artisan tinker --execute 'echo "Admin Role Permissions: " . App\Models\User::first()->getAllPermissions()->count();'

# Run tests
php artisan test --compact

# Start backend server
php artisan serve
```

**Expected**: Backend is fully functional with RBAC, session auth, and 23 passing tests.

---

### 2. Fix PostgreSQL Authentication (30 minutes)

**Problem**: PDO cannot connect to PostgreSQL 18

**Option A: Set PostgreSQL Password**
```powershell
# Open psql without password requirement
psql -U postgres

# Inside psql:
ALTER USER postgres WITH PASSWORD 'your_password_here';
\q

# Update backend/.env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=huzeyfa_tech_ecommerce
DB_USERNAME=postgres
DB_PASSWORD=your_password_here
```

**Option B: Use Trust Authentication (Development Only)**
Edit `C:\Program Files\PostgreSQL\18\data\pg_hba.conf`:
```
# Change:
host    all             all             127.0.0.1/32            scram-sha-256

# To:
host    all             all             127.0.0.1/32            trust
```

Then restart PostgreSQL service and migrate:
```bash
php artisan migrate:fresh --seed
```

**Option C: Continue with SQLite** (Already working, no action needed)

---

### 3. Migrate Frontend to Session Authentication (4-6 hours)

#### Step 1: Create TypeScript Configuration

**Create `frontend/tsconfig.json`:**
```json
{
  "compilerOptions": {
    "target": "ES2020",
    "module": "ESNext",
    "lib": ["ES2020", "DOM", "DOM.Iterable"],
    "jsx": "preserve",
    "strict": true,
    "moduleResolution": "bundler",
    "resolveJsonModule": true,
    "esModuleInterop": true,
    "skipLibCheck": true,
    "allowSyntheticDefaultImports": true,
    "forceConsistentCasingInFileNames": true,
    "types": ["vite/client"],
    "baseUrl": ".",
    "paths": {
      "@/*": ["./src/*"]
    }
  },
  "include": ["src/**/*.ts", "src/**/*.d.ts", "src/**/*.tsx", "src/**/*.vue"],
  "exclude": ["node_modules", "dist"]
}
```

**Update `frontend/vite.config.js` → `vite.config.ts`:**
```typescript
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
  plugins: [vue(), tailwindcss()],
  resolve: {
    alias: { '@': fileURLToPath(new URL('./src', import.meta.url)) }
  },
  server: {
    port: 5173,
    proxy: {
      '/api': { 
        target: 'http://localhost:8000', 
        changeOrigin: true,
        credentials: 'include' // ✅ Important for cookies
      }
    }
  }
});
```

**Update `frontend/package.json` scripts:**
```json
{
  "scripts": {
    "dev": "vite",
    "build": "vue-tsc && vite build",
    "preview": "vite preview",
    "type-check": "vue-tsc --noEmit"
  }
}
```

---

#### Step 2: Create Type Definitions

**Create `frontend/src/types/index.ts`:**
```typescript
export interface User {
  id: number;
  name: string;
  email: string;
  phone?: string;
  role: string;
  is_active: boolean;
  roles: Role[];
  permissions: Permission[];
  created_at: string;
  updated_at: string;
}

export interface Role {
  id: number;
  name: string;
  guard_name: string;
}

export interface Permission {
  id: number;
  name: string;
  guard_name: string;
}

export interface ApiResponse<T> {
  message?: string;
  data: T;
}

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  name: string;
  email: string;
  phone?: string;
  password: string;
  password_confirmation: string;
}
```

---

#### Step 3: Migrate API Client

**Rename `frontend/src/services/api.js` → `api.ts`:**
```typescript
import axios, { AxiosInstance } from 'axios';

const api: AxiosInstance = axios.create({
  baseURL: '/api/v1',
  headers: { 
    'Accept': 'application/json', 
    'Content-Type': 'application/json' 
  },
  withCredentials: true, // ✅ Enable session cookies
});

// ✅ Remove Authorization header interceptor (no more bearer tokens)

api.interceptors.response.use(
  res => res,
  err => {
    // Only redirect on 401 (unauthenticated), not 403 (forbidden)
    if (err.response?.status === 401) {
      window.location.href = '/login';
    }
    return Promise.reject(err);
  }
);

export default api;
```

---

#### Step 4: Migrate Auth Service

**Rename `frontend/src/services/authService.js` → `authService.ts`:**
```typescript
import api from './api';
import type { LoginCredentials, RegisterData, User, ApiResponse } from '@/types';
import { AxiosResponse } from 'axios';

export const authService = {
  // Fetch CSRF cookie before authentication requests
  csrf: (): Promise<AxiosResponse> => 
    api.get('/sanctum/csrf-cookie', { baseURL: 'http://localhost:8000' }),

  register: (data: RegisterData): Promise<AxiosResponse<ApiResponse<User>>> => 
    api.post('/register', data),

  login: (credentials: LoginCredentials): Promise<AxiosResponse<ApiResponse<User>>> => 
    api.post('/login', credentials),

  logout: (): Promise<AxiosResponse> => 
    api.post('/logout'),

  me: (): Promise<AxiosResponse<ApiResponse<User>>> => 
    api.get('/me'),
};
```

---

#### Step 5: Migrate Auth Store

**Rename `frontend/src/stores/authStore.js` → `authStore.ts`:**
```typescript
import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { authService } from '@/services/authService';
import type { User, LoginCredentials, RegisterData } from '@/types';

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null);

  const isLoggedIn = computed(() => !!user.value);
  const isAdmin = computed(() => 
    user.value?.roles?.some(r => r.name === 'admin') ?? false
  );
  
  const hasPermission = (permission: string): boolean => {
    return user.value?.permissions?.some(p => p.name === permission) ?? false;
  };

  const hasAnyPermission = (permissions: string[]): boolean => {
    return permissions.some(p => hasPermission(p));
  };

  async function login(credentials: LoginCredentials): Promise<void> {
    // Fetch CSRF cookie first
    await authService.csrf();
    const { data } = await authService.login(credentials);
    user.value = data.data;
  }

  async function register(payload: RegisterData): Promise<void> {
    await authService.csrf();
    const { data } = await authService.register(payload);
    user.value = data.data;
  }

  async function logout(): Promise<void> {
    try {
      await authService.logout();
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      user.value = null;
    }
  }

  async function fetchMe(): Promise<void> {
    try {
      const { data } = await authService.me();
      user.value = data.data;
    } catch {
      user.value = null;
    }
  }

  return { 
    user, 
    isLoggedIn, 
    isAdmin, 
    hasPermission, 
    hasAnyPermission,
    login, 
    register, 
    logout, 
    fetchMe 
  };
});
```

---

#### Step 6: Update Router Guards

**Rename `frontend/src/router/index.js` → `index.ts`:**
```typescript
import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';

const routes: RouteRecordRaw[] = [
  // ... your existing routes with meta.permissions added
  {
    path: '/admin',
    component: () => import('@/layouts/AdminLayout.vue'),
    meta: { auth: true, permissions: ['view.dashboard'] },
    children: [
      {
        path: '',
        name: 'admin-dashboard',
        component: () => import('@/views/admin/DashboardView.vue'),
        meta: { permissions: ['view.dashboard'] }
      },
      {
        path: 'products',
        name: 'admin-products',
        component: () => import('@/views/admin/products/ProductListView.vue'),
        meta: { permissions: ['view.products'] }
      },
      {
        path: 'products/create',
        name: 'admin-product-create',
        component: () => import('@/views/admin/products/ProductCreateView.vue'),
        meta: { permissions: ['create.products'] }
      },
      // ... more routes
    ]
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore();

  // Fetch user if not loaded
  if (!auth.user && to.meta.auth) {
    await auth.fetchMe();
  }

  // Check authentication
  if (to.meta.auth && !auth.isLoggedIn) {
    return next({ name: 'login', query: { redirect: to.fullPath } });
  }

  // Check permissions (don't confuse 403 with 401)
  if (to.meta.permissions && Array.isArray(to.meta.permissions)) {
    const hasAccess = auth.hasAnyPermission(to.meta.permissions as string[]);
    if (!hasAccess) {
      return next({ name: '403' });
    }
  }

  next();
});

export default router;
```

---

#### Step 7: Update Main Entry

**Rename `frontend/src/main.js` → `main.ts`:**
```typescript
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './App.vue';
import router from './router';
import './assets/styles/main.css';

const app = createApp(App);
app.use(createPinia());
app.use(router);
app.mount('#app');
```

**Update `frontend/index.html`:**
```html
<script type="module" src="/src/main.ts"></script>
```

---

#### Step 8: Test Frontend

```bash
cd frontend
npm run type-check  # Check TypeScript errors
npm run dev         # Start dev server
```

**Manual Testing**:
1. Navigate to `http://localhost:5173/register`
2. Register a new user
3. Verify session cookie is set (check DevTools → Application → Cookies)
4. Try accessing admin dashboard (should redirect to 403)
5. Login as admin: `admin@huzeyfatech.com` / `Admin@12345`
6. Access admin dashboard (should work)
7. Logout and verify session is cleared

---

### 4. Apply Permission Middleware to Admin Routes (1 hour)

**Update `backend/routes/api.php`:**

Replace:
```php
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
```

With permission-specific middleware:
```php
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:view.dashboard');

    Route::apiResource('products', ProductManagementController::class)
        ->middleware('permission:view.products');
    
    Route::post('products', [ProductManagementController::class, 'store'])
        ->middleware('permission:create.products');
    
    Route::put('products/{product}', [ProductManagementController::class, 'update'])
        ->middleware('permission:edit.products');
    
    Route::delete('products/{product}', [ProductManagementController::class, 'destroy'])
        ->middleware('permission:delete.products');

    // ... apply to all admin routes
});
```

---

## 📋 **Testing Checklist**

### Backend
- [ ] Run `php artisan test --compact` → 23+ tests passing
- [ ] Verify admin user has `admin` role assigned
- [ ] Check permissions are seeded: `php artisan tinker --execute 'echo App\Models\User::first()->getAllPermissions()->count();'`
- [ ] Test login throttling (5 failed attempts should block 6th)

### Frontend (After Migration)
- [ ] No TypeScript errors: `npm run type-check`
- [ ] Build succeeds: `npm run build`
- [ ] Session cookie is set after login (check DevTools)
- [ ] No `localStorage` token (verify it's removed)
- [ ] 401 redirects to login
- [ ] 403 shows forbidden page (doesn't log out user)
- [ ] Admin dashboard only accessible with `view.dashboard` permission

---

## 🎯 **Success Criteria**

✅ **Backend**:
- RBAC system fully functional
- Session authentication working
- Tests passing
- PostgreSQL migrated (or SQLite working)

✅ **Frontend**:
- TypeScript fully migrated
- Session cookies used (no localStorage)
- CSRF token fetched before auth
- Permission-driven routing guards
- `vue-tsc` passes without errors

---

## 🆘 **Common Issues & Solutions**

### Issue: "CSRF token mismatch"
**Solution**: Ensure `withCredentials: true` in Axios config and CORS allows credentials.

### Issue: "Session not persisting"
**Solution**: Check `SANCTUM_STATEFUL_DOMAINS` in backend `.env` includes `localhost:5173`.

### Issue: "403 on admin routes even as admin"
**Solution**: Verify user has correct role/permissions:
```bash
php artisan tinker --execute 'echo json_encode(App\Models\User::first()->getAllPermissions()->pluck("name"));'
```

### Issue: TypeScript errors in existing components
**Solution**: Add `.vue` to `tsconfig.json` includes and create `src/shims-vue.d.ts`:
```typescript
declare module '*.vue' {
  import type { DefineComponent } from 'vue';
  const component: DefineComponent<{}, {}, any>;
  export default component;
}
```

---

## 📚 **Resources**

- [Laravel Sanctum SPA Auth Docs](https://laravel.com/docs/13.x/sanctum#spa-authentication)
- [Spatie Permission Docs](https://spatie.be/docs/laravel-permission/v8/introduction)
- [Vue 3 TypeScript Docs](https://vuejs.org/guide/typescript/overview.html)
- [Pinia TypeScript Docs](https://pinia.vuejs.org/core-concepts/#typing-the-store)

---

**You're 60% complete! Focus on frontend migration next.** 🚀
