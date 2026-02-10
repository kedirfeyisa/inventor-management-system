# How to Run the Inventory Management System

## Quick Start (If Already Set Up)

### Option 1: Both Servers Running
If both servers are already running, just access:
- **Backend Admin**: http://127.0.0.1:8000
- **Frontend Shop**: http://localhost:3001

### Option 2: Start Servers Manually

**Terminal 1 - Laravel Backend:**
```bash
cd inventory-system
php artisan serve
```

**Terminal 2 - Next.js Frontend (Optional):**
```bash
cd frontend
npm run dev
```

---

## Complete Setup from Scratch

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and npm (for frontend)

### Step 1: Database Setup

1. **Start MySQL** (XAMPP, WAMP, or standalone)

2. **Create Database:**
```sql
CREATE DATABASE inventory_system;
```

### Step 2: Backend Setup (Laravel)

1. **Navigate to project:**
```bash
cd inventory-system
```

2. **Install Dependencies:**
```bash
composer install
```

3. **Configure Environment:**
- Copy `.env.example` to `.env` (if needed)
- Update database credentials in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

4. **Generate Application Key:**
```bash
php artisan key:generate
```

5. **Run Migrations:**
```bash
php artisan migrate
```

6. **Seed Database:**
```bash
php artisan db:seed
```

7. **Start Laravel Server:**
```bash
php artisan serve
```

✅ Backend running at: http://127.0.0.1:8000

### Step 3: Frontend Setup (Next.js) - Optional

1. **Navigate to frontend:**
```bash
cd frontend
```

2. **Install Dependencies:**
```bash
npm install
```

3. **Start Development Server:**
```bash
npm run dev
```

✅ Frontend running at: http://localhost:3001 (or 3000)

---

## Access the System

### Backend Admin Panel
**URL**: http://127.0.0.1:8000/login

**Demo Accounts:**
- **Admin**: admin@gmail.com / password
- **Manager**: manager@gmail.com / password
- **Storekeeper**: storekeeper@gmail.com / password

**Features:**
- Dashboard with role-specific statistics
- Product management
- Category management
- Supplier management
- Stock movement tracking
- User management (Admin only)
- User approval system

### Frontend Shop (Next.js)
**URL**: http://localhost:3001

**Features:**
- Browse products
- View product details
- Filter by category
- Modern shopping interface

---

## Common Issues & Solutions

### Issue 1: Port Already in Use

**Laravel (Port 8000):**
```bash
php artisan serve --port=8001
```

**Next.js (Port 3000):**
- It will automatically use port 3001 if 3000 is busy

### Issue 2: Database Connection Error

1. Check MySQL is running
2. Verify credentials in `.env`
3. Ensure database exists:
```bash
php artisan migrate:fresh --seed
```

### Issue 3: CORS Error (Frontend can't fetch data)

1. Check `inventory-system/config/cors.php`
2. Ensure your frontend port is allowed:
```php
'allowed_origins' => [
    'http://localhost:3000',
    'http://localhost:3001',
    'http://127.0.0.1:3000',
    'http://127.0.0.1:3001'
],
```
3. Clear config cache:
```bash
cd inventory-system
php artisan config:clear
```

### Issue 4: "Class not found" Error

```bash
cd inventory-system
composer dump-autoload
```

### Issue 5: Frontend Shows "No products found"

1. Check Laravel backend is running
2. Check API endpoint: http://127.0.0.1:8000/api/v1/products
3. Check CORS configuration (see Issue 3)

---

## Project Structure

```
IMS/
├── inventory-system/          # Laravel Backend
│   ├── app/
│   │   ├── Http/Controllers/  # Controllers
│   │   └── Models/            # Database models
│   ├── database/
│   │   ├── migrations/        # Database structure
│   │   └── seeders/           # Sample data
│   ├── resources/views/       # Blade templates
│   ├── routes/
│   │   ├── web.php           # Web routes
│   │   └── api.php           # API routes
│   └── .env                   # Configuration
│
└── frontend/                  # Next.js Frontend
    ├── app/                   # Pages
    ├── components/            # React components
    ├── lib/                   # API utilities
    └── .env.local            # Frontend config
```

---

## Available Commands

### Laravel Backend

```bash
# Start server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# List routes
php artisan route:list

# Fresh database (reset everything)
php artisan migrate:fresh --seed
```

### Next.js Frontend

```bash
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

## System Features

### Backend Features
✅ Role-based authentication (Admin, Manager, Storekeeper)
✅ User approval system (new registrations require admin approval)
✅ Product management (CRUD)
✅ Category management
✅ Supplier management
✅ Stock movement tracking
✅ User management
✅ Role-specific dashboards
✅ Currency in Ethiopian Birr (Br)

### Frontend Features
✅ Modern Next.js 15 with TypeScript
✅ Product browsing and search
✅ Category filtering
✅ Product detail pages
✅ Responsive design with Tailwind CSS
✅ API integration with Laravel backend
✅ Currency in Ethiopian Birr (Br)

---

## URLs Quick Reference

| Service | URL | Purpose |
|---------|-----|---------|
| Backend Login | http://127.0.0.1:8000/login | Admin panel login |
| Backend Dashboard | http://127.0.0.1:8000/admin | Admin dashboard |
| Backend Register | http://127.0.0.1:8000/register | New user registration |
| Frontend Home | http://localhost:3001 | Shop homepage |
| Frontend Shop | http://localhost:3001/shop | All products |
| API Products | http://127.0.0.1:8000/api/v1/products | Products API |
| API Categories | http://127.0.0.1:8000/api/v1/categories | Categories API |

---

## Need Help?

1. Check if MySQL is running
2. Check if both servers are running
3. Check browser console for errors (F12)
4. Check Laravel logs: `inventory-system/storage/logs/laravel.log`
5. Clear all caches and try again

---

## Production Deployment

For production deployment:

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Build frontend: `npm run build`
7. Use a proper web server (Apache/Nginx)

---

**Everything is set up and ready to use! 🎉**
