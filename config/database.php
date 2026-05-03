<?php

declare(strict_types=1);

$databaseUrl = getenv('DATABASE_URL') ?: '';

if ($databaseUrl !== '') {
    $parts = parse_url($databaseUrl);

    return [
        'host' => $parts['host'] ?? '127.0.0.1',
        'port' => isset($parts['port']) ? (string) $parts['port'] : '3306',
        'dbname' => isset($parts['path']) ? ltrim($parts['path'], '/') : 'cms',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
        'username' => $parts['user'] ?? '',
        'password' => $parts['pass'] ?? '',
    ];
}

return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'dbname' => getenv('DB_NAME') ?: 'cms',
    'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
];
