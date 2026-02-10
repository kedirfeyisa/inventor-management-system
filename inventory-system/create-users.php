<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

try {
    User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);
    echo "✓ Admin user created\n";
} catch (Exception $e) {
    echo "Admin user already exists\n";
}

try {
    User::create([
        'name' => 'Manager User',
        'email' => 'manager@example.com',
        'password' => bcrypt('password'),
        'role' => 'manager',
    ]);
    echo "✓ Manager user created\n";
} catch (Exception $e) {
    echo "Manager user already exists\n";
}

try {
    User::create([
        'name' => 'Storekeeper User',
        'email' => 'storekeeper@example.com',
        'password' => bcrypt('password'),
        'role' => 'storekeeper',
    ]);
    echo "✓ Storekeeper user created\n";
} catch (Exception $e) {
    echo "Storekeeper user already exists\n";
}

echo "\n✅ Done! You can now login with:\n";
echo "Admin: admin@example.com / password\n";
echo "Manager: manager@example.com / password\n";
echo "Storekeeper: storekeeper@example.com / password\n";
