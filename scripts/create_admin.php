<?php
// scripts/create_admin.php
// Safe CLI script to create or update an administrator account

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

if (file_exists(dirname(__DIR__) . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
}

require_once dirname(__DIR__) . '/app/Helpers/functions.php';
require_once dirname(__DIR__) . '/app/Helpers/security.php';

use App\Models\Database;
use App\Models\User;

echo "====================================================\n";
echo " CertiArchive - Administrator Account Setup\n";
echo "====================================================\n\n";

if (php_sapi_name() === 'cli') {
    // Read CLI args or prompt interactively
    $fullName = $argv[1] ?? null;
    $email    = $argv[2] ?? null;
    $password = $argv[3] ?? null;

    if (! $fullName) {
        echo "Enter Admin Full Name [System Administrator]: ";
        $input = trim((string)fgets(STDIN));
        $fullName = $input !== '' ? $input : 'System Administrator';
    }

    if (! $email) {
        echo "Enter Admin Email [admin@certiarchive.test]: ";
        $input = trim((string)fgets(STDIN));
        $email = $input !== '' ? $input : 'admin@certiarchive.test';
    }

    if (! $password) {
        echo "Enter Admin Password [Admin@2026]: ";
        $input = trim((string)fgets(STDIN));
        $password = $input !== '' ? $input : 'Admin@2026';
    }
} else {
    // Web fallback if called from browser in development
    $fullName = $_GET['name'] ?? 'System Administrator';
    $email    = $_GET['email'] ?? 'admin@certiarchive.test';
    $password = $_GET['password'] ?? 'Admin@2026';
}

$userModel = new User();
$existing = $userModel->findByEmail($email);

if ($existing) {
    echo "User with email '$email' exists. Updating password & ensuring admin role...\n";
    $userModel->update($existing['id'], [
        'full_name'     => $fullName,
        'password_hash' => hash_password($password),
        'is_active'     => 1,
    ]);
    $db = Database::getInstance();
    $stmt = $db->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
    $stmt->execute([$existing['id']]);
    echo "SUCCESS: Admin account updated successfully!\n";
} else {
    $id = $userModel->create([
        'full_name'     => $fullName,
        'email'         => $email,
        'password_hash' => hash_password($password),
        'role'          => 'admin',
        'is_active'     => 1,
    ]);
    echo "SUCCESS: Administrator created with ID #$id!\n";
}

echo "\nLogin Details:\n";
echo "Email:    $email\n";
echo "Password: $password\n";
echo "Role:     admin\n";
echo "====================================================\n";
