# Huzeyfa Tech E-Commerce

> Your Technology, Your Lifestyle — Electronics & Mobile Accessories Store

## Stack

| Layer    | Technology |
|----------|------------|
| Frontend | Vue 3.5 + Pinia + Vue Router 4 + Tailwind CSS 4 + Vite 6 |
| Backend  | Laravel 13 (REST API) + Laravel Sanctum |
| Database | SQLite (local) / PostgreSQL (cloud) |
| Auth     | Laravel Sanctum (token-based) |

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

| Field    | Value |
|----------|-------|
| Email    | admin@huzeyfatech.com |
| Password | Admin@12345 |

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
