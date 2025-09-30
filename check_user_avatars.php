<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== User Avatar Database Check ===\n\n";

$users = User::all();

foreach ($users as $user) {
    echo "User: {$user->name} (ID: {$user->id})\n";
    echo "  Avatar field: " . ($user->avatar ?? 'NULL') . "\n";
    echo "  Admin avatar URL: {$user->admin_avatar_url}\n";
    echo "  Has custom avatar: " . ($user->hasCustomAvatar() ? 'Yes' : 'No') . "\n";
    echo "---\n";
}

echo "\n=== End Check ===\n";
