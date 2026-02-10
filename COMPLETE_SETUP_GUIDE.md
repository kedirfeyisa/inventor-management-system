# 🚀 Complete Setup Guide - Laravel Backend + Next.js Frontend

## ✅ What Has Been Created

### 1. Laravel Backend (API) - Port 8000
- **Location**: `inventory-system/`
- **Purpose**: Admin panel + REST API
- **Status**: ✅ INSTALLED & RUNNING

### 2. Next.js Frontend - Port 3000
- **Location**: `frontend/`
- **Purpose**: Customer-facing online store
- **Status**: ⏳ NEEDS INSTALLATION

---

## 📊 Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                     YOUR SYSTEM                             │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌──────────────────────┐      ┌──────────────────────┐   │
│  │   NEXT.JS FRONTEND   │      │   LARAVEL BACKEND    │   │
│  │   (Customer Store)   │◄────►│   (Admin + API)      │   │
│  │                      │      │                      │   │
│  │  http://localhost:3000│      │ http://localhost:8000│   │
│  │                      │      │                      │   │
│  │  - Browse Products   │      │  - Manage Products   │   │
│  │  - View Details      │      │  - Categories        │   │
│  │  - Shop Interface    │      │  - Suppliers         │   │
│  │                      │      │  - Stock Movements   │   │
│  └──────────────────────┘      │  - REST API          │   │
│                                 └──────────────────────┘   │
│                                           │                 │
│                                           ▼                 │
│                                  ┌─────────────────┐        │
│                                  │  MySQL Database │        │
│                                  │ inventory_system│        │
│                                  └─────────────────┘        │
└─────────────────────────────────────────────────────────────┘
```

---

## 🎯 Step-by-Step Installation

### BACKEND (Already Running ✅)

The Laravel backend is already installed and running on **http://localhost:8000**

**Admin Panel**: http://localhost:8000/admin
**API Endpoints**: http://localhost:8000/api/v1/

---

### FRONTEND (Next.js) - Installation Required

#### Step 1: Install Node.js Dependencies

```bash
cd frontend
npm install
```

This will install:
- Next.js 15
- React 19
- TypeScript
- Tailwind CSS
- Axios (for API calls)

#### Step 2: Start the Development Server

```bash
npm run dev
```

The frontend will be available at: **http://localhost:3000**

---

## 🌐 Access URLs

### Frontend (Customer Store)
- **Home Page**: http://localhost:3000
- **Shop**: http://localhost:3000/shop
- **Product Details**: http://localhost:3000/product/{id}

### Backend (Admin Panel)
- **Dashboard**: http://localhost:8000/admin
- **Products**: http://localhost:8000/admin/products
- **Categories**: http://localhost:8000/admin/categories
- **Suppliers**: http://localhost:8000/admin/suppliers
- **Stock Movements**: http://localhost:8000/admin/stock-movements

### API Endpoints
- **Products**: http://localhost:8000/api/v1/products
- **Categories**: http://localhost:8000/api/v1/categories
- **Product Detail**: http://localhost:8000/api/v1/products/{id}

---

## 📋 Quick Commands

### Backend (Laravel)
```bash
cd inventory-system

# Start server (if not running)
php artisan serve

# View routes
php artisan route:list

# Clear cache
php artisan cache:clear
```

### Frontend (Next.js)
```bash
cd frontend

# Install dependencies
npm install

# Start development server
npm run dev

# Build for production
npm run build

# Start production server
npm start
```

---

## 🔧 Configuration

### Backend API Configuration
File: `inventory-system/config/cors.php`
```php
'allowed_origins' => ['http://localhost:3000', 'http://127.0.0.1:3000'],
```

### Frontend API Configuration
File: `frontend/.env.local`
```
NEXT_PUBLIC_API_URL=http://localhost:8000/api/v1
```

---

## ✨ Features

### Frontend (Next.js)
- ✅ Modern React 19 with TypeScript
- ✅ Tailwind CSS for styling
- ✅ Responsive design
- ✅ Product browsing
- ✅ Category filtering
- ✅ Product detail pages
- ✅ API integration with Laravel backend
- ✅ Loading states
- ✅ Error handling

### Backend (Laravel)
- ✅ Admin dashboard
- ✅ Product management (CRUD)
- ✅ Category management
- ✅ Supplier management
- ✅ Stock movement tracking
- ✅ REST API endpoints
- ✅ CORS enabled for frontend
- ✅ JSON responses

---

## 🧪 Testing the Integration

### 1. Test API Endpoints

```bash
# Get all products
curl http://localhost:8000/api/v1/products

# Get single product
curl http://localhost:8000/api/v1/products/1

# Get categories
curl http://localhost:8000/api/v1/categories
```

### 2. Test Frontend

1. Open http://localhost:3000
2. You should see products from the database
3. Click on a product to view details
4. Navigate to different pages

---

## 🐛 Troubleshooting

### Frontend Can't Connect to API

**Problem**: CORS errors or connection refused

**Solution**:
1. Make sure Laravel backend is running on port 8000
2. Check `frontend/.env.local` has correct API URL
3. Verify CORS configuration in `inventory-system/config/cors.php`

### Port Already in Use

**Backend (8000)**:
```bash
php artisan serve --port=8080
```
Then update frontend `.env.local` to use port 8080

**Frontend (3000)**:
```bash
npm run dev -- -p 3001
```

### npm install Fails

**Solution**:
```bash
# Clear npm cache
npm cache clean --force

# Try again
npm install
```

---

## 📁 Project Structure

```
IMS/
├── inventory-system/          # Laravel Backend
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── Api/          # API Controllers
│   │   │   │   ├── ProductApiController.php
│   │   │   │   ├── CategoryApiController.php
│   │   │   │   └── CartApiController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   └── ...
│   │   └── Models/
│   ├── routes/
│   │   ├── web.php           # Admin routes
│   │   └── api.php           # API routes
│   ├── config/
│   │   └── cors.php          # CORS configuration
│   └── ...
│
└── frontend/                  # Next.js Frontend
    ├── app/
    │   ├── page.tsx          # Home page
    │   ├── shop/
    │   │   └── page.tsx      # Shop page
    │   └── product/[id]/
    │       └── page.tsx      # Product detail
    ├── components/
    │   ├── Navbar.tsx
    │   └── ProductCard.tsx
    ├── lib/
    │   └── api.ts            # API functions
    ├── package.json
    ├── .env.local            # API configuration
    └── ...
```

---

## 🎓 Development Workflow

### Adding New Products (Backend)
1. Go to http://localhost:8000/admin/products
2. Click "Add Product"
3. Fill in details
4. Save

### Viewing on Frontend
1. Product automatically appears on http://localhost:3000
2. No manual refresh needed (API fetches latest data)

### Making Changes

**Backend Changes**:
- Edit controllers in `inventory-system/app/Http/Controllers/`
- Changes reflect immediately (no restart needed)

**Frontend Changes**:
- Edit files in `frontend/app/` or `frontend/components/`
- Hot reload automatically updates browser

---

## 🚀 Next Steps

1. **Install Frontend**:
   ```bash
   cd frontend
   npm install
   npm run dev
   ```

2. **Open Both Applications**:
   - Frontend: http://localhost:3000
   - Backend: http://localhost:8000/admin

3. **Test the Integration**:
   - Add products in admin panel
   - View them on frontend store

4. **Customize**:
   - Modify frontend design in Tailwind CSS
   - Add new API endpoints in Laravel
   - Create new pages in Next.js

---

## 📞 Support

### Backend Issues
- Check Laravel logs: `inventory-system/storage/logs/laravel.log`
- Run: `php artisan route:list` to see all routes

### Frontend Issues
- Check browser console for errors
- Verify API URL in `.env.local`
- Check network tab for API calls

---

## ✅ Checklist

- [ ] Laravel backend running on port 8000
- [ ] MySQL database created and migrated
- [ ] Sample data seeded
- [ ] Frontend dependencies installed (`npm install`)
- [ ] Frontend running on port 3000
- [ ] Can access admin panel
- [ ] Can access frontend store
- [ ] Products visible on frontend
- [ ] API endpoints working

---

## 🎉 You're All Set!

You now have a complete **full-stack inventory management system** with:
- **Laravel Backend** for admin management and API
- **Next.js Frontend** for customer-facing store
- **MySQL Database** for data storage
- **REST API** connecting both applications

**Happy Coding!** 🚀
