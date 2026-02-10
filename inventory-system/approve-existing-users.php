<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Approving all existing users...\n";

$updated = DB::table('users')->update(['is_approved' => true]);

echo "✅ {$updated} users approved successfully!\n";
