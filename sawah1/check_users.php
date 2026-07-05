<?php

require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$admin = User::where("email", "admin@sawah.com")->first();
if ($admin) {
    echo "Admin User Found:\n";
    echo "Name: " . $admin->name . "\n";
    echo "Email: " . $admin->email . "\n";
    echo "Role: " . $admin->role . "\n";
} else {
    echo "Admin User Not Found!\n";
}

$user = User::where("email", "user@sawah.com")->first();
if ($user) {
    echo "Regular User Found:\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Role: " . $user->role . "\n";
} else {
    echo "Regular User Not Found!\n";
}

$allUsers = User::all();
if ($allUsers->isEmpty()) {
    echo "No users in the database!\n";
} else {
    echo "Total Users: " . $allUsers->count() . "\n";
}

?>

