# Huzeyfa Tech E-Commerce

> Your Technology, Your Lifestyle — Electronics & Mobile Accessories Store

## Stack

| Layer    | Technology |
|----------|------------|
| Frontend | Vue 3.5 + Pinia + Vue Router 4 + Tailwind CSS 4 + Vite 6 |
| Backend  | Laravel 13 (REST API) + Laravel Sanctum |
| Database | SQLite (local) / PostgreSQL (cloud) |
| Auth     | Laravel Sanctum (SPA session-cookie auth) |

## Requirements

| Tool | Version |
|------|---------|
| PHP  | 8.3 or 8.4 |
| Composer | 2.x |
| Node.js | 20+ |
| npm | 10+ |

## Project Structure

```
huzeyfa-tech-ecommerce/
├── frontend/   # Vue 3 SPA (customer store + admin dashboard)
└── backend/    # Laravel REST API
```

---

## Local Setup

### 1. Backend

```bash
cd backend

# Install PHP dependencies
composer install

# Copy env and generate key
cp .env.example .env
php artisan key:generate

# Create SQLite database and run migrations + seeders
php artisan migrate --seed

# Link storage for file uploads
php artisan storage:link

# Start the API server (http://localhost:8000)
php artisan serve --port=8000
```

### 2. Frontend

Open a second terminal:

```bash
cd frontend
npm install
npm run dev
```

Frontend: http://localhost:5173  
Backend API: http://localhost:8000/api

---

## Cloud / Production Setup

For deployment (e.g. Render, Railway, Forge, shared hosting):

### Backend `.env` changes

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-api-domain.com
FRONTEND_URL=https://your-frontend-domain.com
SANCTUM_STATEFUL_DOMAINS=your-frontend-domain.com

DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### Backend deploy commands

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Frontend — build for production

```bash
cd frontend
npm install
npm run build
# deploy the dist/ folder to your static host (Netlify, Vercel, etc.)
```

Update `vite.config.js` server proxy or set a `.env` with your API URL:

```env
VITE_API_URL=https://your-api-domain.com
```

---

## Default Admin Account

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `backend/.env` before running seeders in production.

| Field    | Env Var | Local Default |
|----------|---------|---------------|
| Email    | `ADMIN_EMAIL` | `admin@huzeyfatech.com` |
| Password | `ADMIN_PASSWORD` | `Admin@12345` |

## Authentication & Environment Variables

Authentication uses **Laravel Sanctum SPA session cookies** (no `localStorage` bearer tokens).

| Variable | Location | Purpose |
|----------|----------|---------|
| `FRONTEND_URL` | `backend/.env` | Allowed CORS origin (with `supports_credentials = true`) |
| `SANCTUM_STATEFUL_DOMAINS` | `backend/.env` | Comma-separated SPA hostnames (e.g. `localhost:5173,localhost:8000`) |
| `SESSION_DOMAIN` | `backend/.env` | Cookie domain (`null` locally, `.yourdomain.com` in production) |
| `VITE_API_URL` | `frontend/.env` | Backend API origin (leave empty in dev to use Vite `/api` and `/sanctum` proxy) |

## Roles & Permissions (Spatie RBAC)

| Role | Access |
|------|--------|
| `admin` | Full access (all 23 permissions) |
| `manager` | Dashboard, products (view/create/edit/inventory), categories (view/create/edit), orders (view/edit/manage status), customers (view/edit/toggle status), payments (view/verify), reports, reviews |
| `support` | Orders (view/manage status), customers (view), reviews (view/moderate) |
| `customer` | Storefront, cart, wishlist, own orders, product reviews |

## Test & Quality Commands

```bash
# Backend
cd backend
php artisan test --compact
vendor/bin/pint

# Frontend
cd frontend
npm run type-check
npm run build
```

---

## Features

- Product catalog with categories, brands, search & filters
- Shopping cart (guest + authenticated)
- Order placement & tracking
- Payment recording & verification
- Inventory management
- Customer management
- Sales & inventory reports
- WhatsApp integration
- Role-based auth (admin / customer) via Spatie Permissions
