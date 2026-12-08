<?php
declare(strict_types=1);

// MySQL settings for XAMPP. Set password to your MySQL user password if needed.
// Optional environment variables allow testing without changing these settings.
return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_NAME') ?: 'php_lab_day5',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '',
];
