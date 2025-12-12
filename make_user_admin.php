<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Update user ID 1 to be admin
$user = \App\Models\User::find(1);
if ($user) {
    $user->update(['role' => 'admin']);
    echo "✓ User '{$user->email}' has been updated to admin role\n";
} else {
    echo "✗ User not found\n";
}
?>
