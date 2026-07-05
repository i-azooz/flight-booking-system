<?php
use App\Models\User;

$admin = User::where('email', 'admin@sawah.com')->first();
if ($admin) {
    echo 'Admin User Found:' . PHP_EOL;
    echo 'Name: ' . $admin->name . PHP_EOL;
    echo 'Email: ' . $admin->email . PHP_EOL;
    echo 'Role: ' . $admin->role . PHP_EOL;
} else {
    echo 'Admin User Not Found!' . PHP_EOL;
}

$user = User::where('email', 'user@sawah.com')->first();
if ($user) {
    echo 'Regular User Found:' . PHP_EOL;
    echo 'Name: ' . $user->name . PHP_EOL;
    echo 'Email: ' . $user->email . PHP_EOL;
    echo 'Role: ' . $user->role . PHP_EOL;
} else {
    echo 'Regular User Not Found!' . PHP_EOL;
}

$allUsers = User::all();
if ($allUsers->isEmpty()) {
    echo 'No users in the database!' . PHP_EOL;
} else {
    echo 'Total Users: ' . $allUsers->count() . PHP_EOL;
}

?>

