<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$users = App\Models\User::all(['id','name','email','role','password']);
echo "=== USERS IN DATABASE ===\n";
echo "Total: " . $users->count() . "\n\n";
foreach ($users as $u) {
    echo "ID: {$u->id} | Name: {$u->name} | Email: {$u->email} | Role: {$u->role}\n";
    // Test password
    $ok = Illuminate\Support\Facades\Hash::check('password', $u->password);
    echo "  -> password='password' valid: " . ($ok ? 'YES' : 'NO') . "\n";
}
echo "\n=== END ===\n";
