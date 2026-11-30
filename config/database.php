<?php
// config/database.php — Database Configuration with Railway & Docker Auto-Detection

$host     = $_ENV['DB_HOST']     ?? $_ENV['MYSQLHOST']     ?? $_ENV['MYSQL_HOST']     ?? null;
$port     = $_ENV['DB_PORT']     ?? $_ENV['MYSQLPORT']     ?? $_ENV['MYSQL_PORT']     ?? null;
$database = $_ENV['DB_DATABASE'] ?? $_ENV['MYSQLDATABASE'] ?? $_ENV['MYSQL_DATABASE'] ?? null;
$username = $_ENV['DB_USERNAME'] ?? $_ENV['MYSQLUSER']     ?? $_ENV['MYSQL_USER']     ?? null;
$password = $_ENV['DB_PASSWORD'] ?? $_ENV['MYSQLPASSWORD'] ?? $_ENV['MYSQL_PASSWORD'] ?? null;

// Support DATABASE_URL or MYSQL_URL if provided by Railway
$dbUrl = $_ENV['DATABASE_URL'] ?? $_ENV['MYSQL_URL'] ?? null;
if ($dbUrl) {
    $parsed = parse_url($dbUrl);
    if ($parsed) {
        $host     = $parsed['host'] ?? $host;
        $port     = isset($parsed['port']) ? (string)$parsed['port'] : $port;
        $username = $parsed['user'] ?? $username;
        $password = $parsed['pass'] ?? $password;
        if (isset($parsed['path'])) {
            $database = ltrim($parsed['path'], '/');
        }
    }
}

return [
    'host'     => $host     ?? '127.0.0.1',
    'port'     => (string)($port ?? '3306'),
    'database' => $database ?? 'certiarchive_db',
    'username' => $username ?? 'root',
    'password' => $password ?? '',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
