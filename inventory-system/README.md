# Inventory Management System

A complete inventory management system built with Laravel, MySQL, Bootstrap, HTML, CSS, and JavaScript.

## Features

- **Dashboard**: Overview of total products, categories, low stock alerts, and recent stock movements
- **Product Management**: Add, edit, delete, and view products with SKU, pricing, and stock levels
- **Category Management**: Organize products into categories
- **Supplier Management**: Manage supplier information
- **Stock Movements**: Track stock in/out movements with automatic quantity updates
- **Low Stock Alerts**: Visual indicators for products below minimum stock levels
- **Responsive Design**: Bootstrap 5 with modern gradient UI

## Requirements

- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- XAMPP or similar local server environment

## Installation Steps

### 1. Database Setup

Open phpMyAdmin or MySQL command line and create a database:

```sql
CREATE DATABASE inventory_system;
```

### 2. Install Dependencies

Navigate to the project directory and install PHP dependencies:

```bash
cd inventory-system
composer install
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Configure Database

The `.env` file is already configured. Update these values if needed:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_system
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations

Create the database tables:

```bash
php artisan migrate
```

### 6. Start the Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Usage Guide

### Dashboard
- View total products, categories, and low stock alerts
- See recent stock movements

### Products
- Click "Products" in the sidebar
- Add new products with SKU, name, category, price, quantity, and minimum stock level
- Edit or delete existing products
- Products with quantity at or below minimum stock show "Low Stock" badge

### Categories
- Manage product categories
- View product count per category

### Suppliers
- Add supplier contact information
- Manage supplier details

### Stock Movements
- Record stock in (receiving inventory)
- Record stock out (sales/usage)
- Automatic quantity updates
- View movement history with pagination

## Project Structure

```
inventory-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── SupplierController.php
│   │   └── StockMovementController.php
│   └── Models/
│       ├── Product.php
│       ├── Category.php
│       ├── Supplier.php
│       └── StockMovement.php
├── database/migrations/
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── dashboard.blade.php
│   ├── products/
│   ├── categories/
│   ├── suppliers/
│   └── stock-movements/
└── routes/web.php
```

## Technologies Used

- **Backend**: Laravel 11.x (PHP)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Template Engine**: Blade

## Database Schema

### Products Table
- id, name, sku, description, category_id, price, quantity, min_stock, timestamps

### Categories Table
- id, name, description, timestamps

### Suppliers Table
- id, name, email, phone, address, timestamps

### Stock Movements Table
- id, product_id, type (in/out), quantity, notes, timestamps

## Features Highlights

- **Responsive sidebar navigation** with gradient design
- **Real-time stock tracking** with automatic updates
- **Low stock alerts** with visual badges
- **Form validation** on both client and server side
- **Success messages** with dismissible alerts
- **Clean and modern UI** with Bootstrap 5
- **CRUD operations** for all entities

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Verify database credentials in `.env`
- Check if database exists

### Migration Errors
- Run `php artisan migrate:fresh` to reset database
- Ensure proper database permissions

### Composer Issues
- Run `composer update` if dependencies fail
- Clear composer cache: `composer clear-cache`

## License

This project is open-source and available for educational purposes.
