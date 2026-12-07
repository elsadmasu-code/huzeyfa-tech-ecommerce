# Huzeyfa Tech E-Commerce

> Your Technology, Your Lifestyle — Electronics & Mobile Accessories Store

## Stack

| Layer    | Technology        |
|----------|-------------------|
| Frontend | Vue.js 3 + Tailwind CSS |
| Backend  | Laravel 11 (REST API) |
| Database | SQLite (dev) / PostgreSQL (prod) |
| Auth     | Laravel Sanctum |

## Project Structure

```
huzeyfa-tech-ecommerce/
├── frontend/   # Vue.js 3 SPA (customer store + admin dashboard)
└── backend/    # Laravel REST API
```

## Quick Start

### Backend
```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8000
```

### Frontend
```bash
cd frontend
npm install
npm run dev
```

Frontend runs at: http://localhost:5173  
Backend API at:   http://localhost:8000/api/v1

## Default Admin Account

| Field    | Value                    |
|----------|--------------------------|
| Email    | admin@huzeyfatech.com    |
| Password | Admin@12345              |

## Features

- 🛍️ Product catalog with categories, brands, search & filters
- 🛒 Shopping cart (guest + logged-in)
- 📦 Order placement & tracking
- 💳 Payment recording & verification
- 📋 Inventory management
- 👥 Customer management
- 📊 Sales & inventory reports
- 💬 WhatsApp integration
- 🔐 Role-based auth (admin / customer)
