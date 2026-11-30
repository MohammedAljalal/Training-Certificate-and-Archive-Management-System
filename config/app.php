<?php
// config/app.php

return [
    'name'     => $_ENV['APP_NAME'] ?? 'CertiArchive',
    'env'      => $_ENV['APP_ENV'] ?? 'production',
    'debug'    => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'url'      => $_ENV['APP_URL'] ?? 'http://localhost',
    'timezone' => 'Asia/Riyadh',

    'storage_path' => dirname(__DIR__) . '/storage',
    'cert_storage' => dirname(__DIR__) . '/storage/certificates',
    'log_path'     => dirname(__DIR__) . '/storage/logs',

    'institution' => 'University of Tabuk',
    'system_name' => 'CertiArchive – Training Certificate Management & Archive System',
    'cert_prefix' => 'CERT',
];
