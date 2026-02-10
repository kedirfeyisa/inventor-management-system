<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

echo "Updating demo user accounts...\n\n";

// Delete old demo accounts
$deleted = DB::table('users')->whereIn('email', [
    'admin@example.com',
    'manager@example.com',
    'storekeeper@example.com'
])->delete();

echo "Deleted {$deleted} old demo accounts\n";

// Create new demo accounts with Gmail
$users = [
    [
        'name' => 'Admin User',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Manager User',
        'email' => 'manager@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'manager',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Storekeeper User',
        'email' => 'storekeeper@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'storekeeper',
        'created_at' => now(),
        'updated_at' => now(),
    ],
];

foreach ($users as $user) {
    DB::table('users')->insert($user);
    echo "Created: {$user['name']} ({$user['email']})\n";
}

echo "\n✅ Demo accounts updated successfully!\n\n";
echo "New Login Credentials:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Admin:       admin@gmail.com / password\n";
echo "Manager:     manager@gmail.com / password\n";
echo "Storekeeper: storekeeper@gmail.com / password\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
