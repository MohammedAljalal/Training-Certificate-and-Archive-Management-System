<?php
// config/database.php — Database Configuration with Multi-Source & Railway Support

// Helper to check $_ENV, $_SERVER, and getenv()
$env = function (string $key, ?string $default = null): ?string {
    $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($val === false || $val === null || $val === '') {
        return $default;
    }
    return (string)$val;
};

// Check for full database connection URL (e.g. Railway MYSQL_URL or DATABASE_URL)
$dbUrl = $env('DATABASE_URL') ?? $env('MYSQL_URL') ?? $env('CLEARDB_DATABASE_URL');

$host     = null;
$port     = null;
$database = null;
$username = null;
$password = null;

if ($dbUrl) {
    $parsed = parse_url($dbUrl);
    if ($parsed) {
        $host     = $parsed['host'] ?? null;
        $port     = isset($parsed['port']) ? (string)$parsed['port'] : null;
        $username = $parsed['user'] ?? null;
        $password = $parsed['pass'] ?? null;
        if (!empty($parsed['path'])) {
            $database = ltrim($parsed['path'], '/');
        }
    }
}

// Fallback to discrete environment variables
$host     = $host     ?? $env('DB_HOST')     ?? $env('MYSQLHOST')     ?? $env('MYSQL_HOST')     ?? '127.0.0.1';
$port     = $port     ?? $env('DB_PORT')     ?? $env('MYSQLPORT')     ?? $env('MYSQL_PORT')     ?? '3306';
$database = $database ?? $env('DB_DATABASE') ?? $env('MYSQLDATABASE') ?? $env('MYSQL_DATABASE') ?? 'certiarchive_db';
$username = $username ?? $env('DB_USERNAME') ?? $env('MYSQLUSER')     ?? $env('MYSQL_USER')     ?? 'root';
$password = $password ?? $env('DB_PASSWORD') ?? $env('MYSQLPASSWORD') ?? $env('MYSQL_PASSWORD') ?? '';

return [
    'host'     => $host,
    'port'     => (string)$port,
    'database' => $database,
    'username' => $username,
    'password' => $password,
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 5,
    ],
];
