<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

[$script, $fullName, $email, $password] = array_pad($argv, 4, null);

if (!$fullName || !$email || !$password) {
    echo "Usage: php config/create_admin.php \"Full Name\" admin@example.com \"StrongPassword\"\n";
    exit(1);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.\n";
    exit(1);
}

if (strlen($password) < 10) {
    echo "Password must be at least 10 characters.\n";
    exit(1);
}

$statement = db()->prepare(
    'INSERT INTO users (full_name, email, password, role) VALUES (:full_name, :email, :password, :role)'
);

$statement->execute([
    'full_name' => trim($fullName),
    'email' => trim($email),
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'admin',
]);

echo "Admin user created for {$email}.\n";
