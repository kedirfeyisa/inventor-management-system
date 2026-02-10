<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo users with different roles
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Manager User',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);

        \App\Models\User::create([
            'name' => 'Storekeeper User',
            'email' => 'storekeeper@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'storekeeper',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Furniture', 'description' => 'Office and home furniture'],
            ['name' => 'Stationery', 'description' => 'Office supplies and stationery items'],
            ['name' => 'Clothing', 'description' => 'Apparel and accessories'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Suppliers
        $suppliers = [
            [
                'name' => 'Tech Supplies Co.',
                'email' => 'contact@techsupplies.com',
                'phone' => '+1-555-0101',
                'address' => '123 Tech Street, Silicon Valley, CA'
            ],
            [
                'name' => 'Office Depot Inc.',
                'email' => 'sales@officedepot.com',
                'phone' => '+1-555-0202',
                'address' => '456 Business Ave, New York, NY'
            ],
            [
                'name' => 'Global Traders',
                'email' => 'info@globaltraders.com',
                'phone' => '+1-555-0303',
                'address' => '789 Commerce Blvd, Chicago, IL'
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create Products
        $products = [
            [
                'name' => 'Laptop Dell XPS 15',
                'sku' => 'ELEC-001',
                'description' => 'High-performance laptop for professionals',
                'category_id' => 1,
                'price' => 1299.99,
                'quantity' => 25,
                'min_stock' => 10
            ],
            [
                'name' => 'Wireless Mouse',
                'sku' => 'ELEC-002',
                'description' => 'Ergonomic wireless mouse',
                'category_id' => 1,
                'price' => 29.99,
                'quantity' => 150,
                'min_stock' => 50
            ],
            [
                'name' => 'Office Desk',
                'sku' => 'FURN-001',
                'description' => 'Adjustable height office desk',
                'category_id' => 2,
                'price' => 399.99,
                'quantity' => 15,
                'min_stock' => 5
            ],
            [
                'name' => 'Ergonomic Chair',
                'sku' => 'FURN-002',
                'description' => 'Comfortable office chair with lumbar support',
                'category_id' => 2,
                'price' => 249.99,
                'quantity' => 8,
                'min_stock' => 10
            ],
            [
                'name' => 'Notebook A4',
                'sku' => 'STAT-001',
                'description' => 'Ruled notebook 200 pages',
                'category_id' => 3,
                'price' => 4.99,
                'quantity' => 500,
                'min_stock' => 100
            ],
            [
                'name' => 'Ballpoint Pens (Pack of 10)',
                'sku' => 'STAT-002',
                'description' => 'Blue ink ballpoint pens',
                'category_id' => 3,
                'price' => 7.99,
                'quantity' => 200,
                'min_stock' => 50
            ],
            [
                'name' => 'Business Shirt',
                'sku' => 'CLTH-001',
                'description' => 'Professional cotton shirt',
                'category_id' => 4,
                'price' => 49.99,
                'quantity' => 75,
                'min_stock' => 20
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
