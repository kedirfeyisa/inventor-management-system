<?php

echo "===========================================\n";
echo "INVENTORY MANAGEMENT SYSTEM - VERIFICATION\n";
echo "===========================================\n\n";

// Test 1: Check if server is running
echo "Test 1: Server Status\n";
$ch = curl_init('http://127.0.0.1:8000');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo "✓ Server is running on http://127.0.0.1:8000\n";
} else {
    echo "✗ Server not responding (HTTP $httpCode)\n";
}

// Test 2: Check database connection
echo "\nTest 2: Database Connection\n";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=inventory_system', 'root', '');
    echo "✓ Database connection successful\n";
    
    // Test 3: Check tables
    echo "\nTest 3: Database Tables\n";
    $tables = ['categories', 'products', 'suppliers', 'stock_movements'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "✓ Table '$table' exists with $count records\n";
    }
    
    // Test 4: Check sample data
    echo "\nTest 4: Sample Data\n";
    $stmt = $pdo->query("SELECT name FROM categories LIMIT 3");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "✓ Categories: " . implode(', ', $categories) . "\n";
    
    $stmt = $pdo->query("SELECT name FROM products LIMIT 3");
    $products = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "✓ Products: " . implode(', ', $products) . "\n";
    
} catch (PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}

// Test 5: Check key pages
echo "\nTest 5: Page Accessibility\n";
$pages = [
    '/' => 'Dashboard',
    '/products' => 'Products',
    '/categories' => 'Categories',
    '/suppliers' => 'Suppliers',
    '/stock-movements' => 'Stock Movements'
];

foreach ($pages as $url => $name) {
    $ch = curl_init('http://127.0.0.1:8000' . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        echo "✓ $name page accessible\n";
    } else {
        echo "✗ $name page error (HTTP $httpCode)\n";
    }
}

echo "\n===========================================\n";
echo "VERIFICATION COMPLETE!\n";
echo "===========================================\n";
echo "\nYour Inventory Management System is ready!\n";
echo "Access it at: http://127.0.0.1:8000\n\n";
