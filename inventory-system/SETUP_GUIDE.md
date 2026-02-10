# Quick Setup Guide for Inventory Management System

## Step-by-Step Installation

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services

### Step 2: Create Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on "New" in the left sidebar
3. Database name: `inventory_system`
4. Collation: `utf8mb4_general_ci`
5. Click "Create"

### Step 3: Install Dependencies
Open Command Prompt in the `inventory-system` folder and run:

```bash
composer install
```

### Step 4: Generate Application Key
```bash
php artisan key:generate
```

### Step 5: Run Database Migrations
```bash
php artisan migrate
```

### Step 6: (Optional) Seed Sample Data
To add sample products, categories, and suppliers:

```bash
php artisan db:seed
```

### Step 7: Start the Server
```bash
php artisan serve
```

### Step 8: Access the Application
Open your browser and visit: `http://localhost:8000`

## Default Configuration

The system is pre-configured with these settings:

- **Database**: MySQL
- **Host**: 127.0.0.1
- **Port**: 3306
- **Database Name**: inventory_system
- **Username**: root
- **Password**: (empty)

If your XAMPP MySQL has a different configuration, edit the `.env` file.

## Quick Commands Reference

```bash
# Install dependencies
composer install

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Reset database and reseed
php artisan migrate:fresh --seed

# Start development server
php artisan serve

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Troubleshooting

### Error: "could not find driver"
- Enable MySQL extension in php.ini
- Uncomment: `extension=pdo_mysql`

### Error: "Access denied for user"
- Check MySQL username/password in `.env`
- Default XAMPP MySQL password is empty

### Error: "Base table or view not found"
- Run migrations: `php artisan migrate`

### Port 8000 already in use
- Use different port: `php artisan serve --port=8080`

## First Time Usage

After installation:

1. **Add Categories**: Go to Categories → Add Category
2. **Add Products**: Go to Products → Add Product
3. **Add Suppliers**: Go to Suppliers → Add Supplier
4. **Record Stock**: Go to Stock Movements → Record Movement

Or use the seeder to populate sample data automatically!

## System Requirements

- PHP >= 8.1
- MySQL >= 5.7
- Composer
- XAMPP (or similar)

Enjoy using your Inventory Management System!
