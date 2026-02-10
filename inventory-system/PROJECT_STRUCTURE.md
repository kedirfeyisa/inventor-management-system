# Project Structure

```
inventory-system/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php      # Dashboard statistics & overview
│   │       ├── ProductController.php        # Product CRUD operations
│   │       ├── CategoryController.php       # Category management
│   │       ├── SupplierController.php       # Supplier management
│   │       └── StockMovementController.php  # Stock tracking
│   │
│   └── Models/
│       ├── Product.php                      # Product model with relationships
│       ├── Category.php                     # Category model
│       ├── Supplier.php                     # Supplier model
│       └── StockMovement.php                # Stock movement model
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_categories_table.php
│   │   ├── 2024_01_01_000002_create_products_table.php
│   │   ├── 2024_01_01_000003_create_suppliers_table.php
│   │   └── 2024_01_01_000004_create_stock_movements_table.php
│   │
│   └── seeders/
│       └── DatabaseSeeder.php               # Sample data seeder
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                # Main layout with sidebar
│       │
│       ├── dashboard.blade.php              # Dashboard view
│       │
│       ├── products/
│       │   ├── index.blade.php              # Product list
│       │   ├── create.blade.php             # Add product form
│       │   └── edit.blade.php               # Edit product form
│       │
│       ├── categories/
│       │   ├── index.blade.php              # Category list
│       │   ├── create.blade.php             # Add category form
│       │   └── edit.blade.php               # Edit category form
│       │
│       ├── suppliers/
│       │   ├── index.blade.php              # Supplier list
│       │   ├── create.blade.php             # Add supplier form
│       │   └── edit.blade.php               # Edit supplier form
│       │
│       └── stock-movements/
│           ├── index.blade.php              # Movement history
│           └── create.blade.php             # Record movement form
│
├── routes/
│   └── web.php                              # Application routes
│
├── public/
│   └── js/
│       └── app.js                           # Custom JavaScript
│
├── .env                                     # Environment configuration
├── database.sql                             # Database creation script
├── install.bat                              # Windows installation script
│
└── Documentation/
    ├── README.md                            # Main documentation
    ├── SETUP_GUIDE.md                       # Installation guide
    ├── FEATURES.md                          # Feature list
    ├── QUICKSTART.txt                       # Quick reference
    └── PROJECT_STRUCTURE.md                 # This file
```

## Key Components

### Controllers
- **DashboardController**: Displays statistics and recent activities
- **ProductController**: Handles all product operations (CRUD)
- **CategoryController**: Manages product categories
- **SupplierController**: Manages supplier information
- **StockMovementController**: Records and displays stock movements

### Models
- **Product**: Represents inventory items with pricing and stock levels
- **Category**: Groups products into categories
- **Supplier**: Stores supplier contact information
- **StockMovement**: Tracks all stock in/out transactions

### Views
- **layouts/app.blade.php**: Master template with navigation sidebar
- **dashboard.blade.php**: Main dashboard with statistics cards
- **products/**: Product management views
- **categories/**: Category management views
- **suppliers/**: Supplier management views
- **stock-movements/**: Stock tracking views

### Database Migrations
- Creates all necessary tables with proper relationships
- Includes foreign key constraints
- Timestamps on all tables

### Routes
- RESTful resource routes for all entities
- Dashboard route
- Stock movement routes (index, create, store only)

## Technology Stack

- **Backend**: Laravel 11.x (PHP 8.1+)
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5.3, HTML5, CSS3, JavaScript
- **Icons**: Bootstrap Icons
- **Template Engine**: Blade

## Database Schema

### categories
- id (PK)
- name
- description
- timestamps

### products
- id (PK)
- name
- sku (unique)
- description
- category_id (FK → categories)
- price
- quantity
- min_stock
- timestamps

### suppliers
- id (PK)
- name
- email (unique)
- phone
- address
- timestamps

### stock_movements
- id (PK)
- product_id (FK → products)
- type (enum: 'in', 'out')
- quantity
- notes
- timestamps

## File Purposes

### Configuration Files
- **.env**: Database credentials, app settings
- **composer.json**: PHP dependencies
- **package.json**: Node dependencies (if needed)

### Installation Files
- **install.bat**: Automated Windows installation
- **database.sql**: Manual database creation
- **SETUP_GUIDE.md**: Step-by-step instructions

### Documentation Files
- **README.md**: Complete project documentation
- **FEATURES.md**: Detailed feature list
- **QUICKSTART.txt**: Quick reference guide
- **PROJECT_STRUCTURE.md**: This file

## Workflow

1. User accesses application
2. Routes direct to appropriate controller
3. Controller processes request
4. Model interacts with database
5. Controller passes data to view
6. Blade template renders HTML
7. Bootstrap styles the interface
8. JavaScript enhances interactivity

## Development Guidelines

- Follow Laravel conventions
- Use Eloquent ORM for database operations
- Implement proper validation
- Maintain consistent code style
- Comment complex logic
- Keep views clean and simple
- Use Bootstrap classes for styling
