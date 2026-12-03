<?php
function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    $name = getenv('DB_NAME') ?: 'dental_db';
    $user = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    if (!$user || $password === false) throw new RuntimeException('Database credentials are missing.');
    $instance = 'cs-4750-project-512300:us-east4:cs4750-dental';
    $dsn = getenv('GAE_ENV') === 'standard'
        ? "mysql:unix_socket=/cloudsql/$instance;dbname=$name;charset=utf8mb4"
        : 'mysql:host='.(getenv('DB_HOST') ?: '127.0.0.1').';port=3306;dbname='.$name.';charset=utf8mb4';
    return $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
}
