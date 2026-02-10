# Both Servers Running! ✅

## Backend (Laravel) - Running ✅
**URL**: http://127.0.0.1:8000

### Admin Panel
- Login: http://127.0.0.1:8000/login
- Dashboard: http://127.0.0.1:8000/admin
- Products: http://127.0.0.1:8000/admin/products
- Categories: http://127.0.0.1:8000/admin/categories
- Suppliers: http://127.0.0.1:8000/admin/suppliers
- Stock Movements: http://127.0.0.1:8000/admin/stock-movements
- Users: http://127.0.0.1:8000/admin/users

## Frontend (Next.js) - Running ✅
**URL**: http://localhost:3001

### Pages
- Home: http://localhost:3001
- Shop: http://localhost:3001/shop
- Product Detail: http://localhost:3001/product/[id]

**Note**: The frontend is running on port 3001 instead of 3000 because port 3000 was already in use.

## Demo Login Credentials

### Admin
- Email: admin@gmail.com
- Password: password

### Manager
- Email: manager@gmail.com
- Password: password

### Storekeeper
- Email: storekeeper@gmail.com
- Password: password

## System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                                                         │
│  Next.js Frontend (Port 3001)                          │
│  - Modern React UI                                      │
│  - Product browsing                                     │
│  - Shopping interface                                   │
│                                                         │
└────────────────┬────────────────────────────────────────┘
                 │
                 │ API Calls
                 │
                 ▼
┌─────────────────────────────────────────────────────────┐
│                                                         │
│  Laravel Backend (Port 8000)                           │
│  - Admin Dashboard                                      │
│  - User Authentication                                  │
│  - Inventory Management                                 │
│  - API Endpoints (/api/v1/*)                           │
│                                                         │
└────────────────┬────────────────────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────┐
│                                                         │
│  MySQL Database                                         │
│  - inventory_system                                     │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

## Features

### Backend Features
✅ Role-based authentication (Admin, Manager, Storekeeper)
✅ Product management (CRUD)
✅ Category management
✅ Supplier management
✅ Stock movement tracking
✅ User management (Admin only)
✅ Role-specific dashboards
✅ Currency in Ethiopian Birr (Br)

### Frontend Features
✅ Modern Next.js 15 with TypeScript
✅ Product browsing
✅ Product search and filtering
✅ Responsive design with Tailwind CSS
✅ API integration with Laravel backend
✅ Currency in Ethiopian Birr (Br)

## Quick Start Guide

### 1. Access Admin Panel
1. Go to http://127.0.0.1:8000/login
2. Login with admin@gmail.com / password
3. Manage inventory from the dashboard

### 2. Access Frontend Shop
1. Go to http://localhost:3001
2. Browse products
3. View product details
4. See real-time inventory data

## API Endpoints

The Laravel backend provides REST API endpoints at:
- Products: http://127.0.0.1:8000/api/v1/products
- Categories: http://127.0.0.1:8000/api/v1/categories

These are consumed by the Next.js frontend.

## Troubleshooting

### If Frontend Shows Error:
1. Check that Laravel backend is running on port 8000
2. Check CORS settings in `inventory-system/config/cors.php`
3. Verify API endpoints are accessible

### If Backend Shows Error:
1. Check database connection in `.env`
2. Make sure MySQL is running
3. Run `php artisan migrate` if needed

## Stop Servers

To stop the servers, you can:
1. Press Ctrl+C in the terminal running each server
2. Or close the terminal windows

Both servers are now running and ready to use! 🎉
