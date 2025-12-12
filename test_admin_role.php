<?php
// Quick test script to check admin users
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = \App\Models\User::select('id', 'name', 'email', 'role')->get();
echo "Users in Database:\n";
echo str_repeat("=", 80) . "\n";
foreach ($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}\n";
}
echo str_repeat("=", 80) . "\n";
?>
