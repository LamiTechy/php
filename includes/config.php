<?php
// Database configuration
$databaseUrl = getenv('DATABASE_URL') ?: getenv('DB_URL');
$dbDriver = getenv('DB_DRIVER') ?: '';
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '';
$dbName = getenv('DB_NAME') ?: 'delivery_tracking';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$queryParams = [];

if ($databaseUrl) {
    $url = parse_url($databaseUrl);

    if ($url !== false) {
        $dbDriver = $url['scheme'] ?? $dbDriver;
        $dbUser = $url['user'] ?? $dbUser;
        $dbPass = $url['pass'] ?? $dbPass;
        $dbHost = $url['host'] ?? $dbHost;
        $dbPort = $url['port'] ?? $dbPort;
        $dbName = isset($url['path']) ? ltrim($url['path'], '/') : $dbName;
        if (!empty($url['query'])) {
            parse_str($url['query'], $queryParams);
        }
    }
}

if (empty($dbDriver)) {
    $dbDriver = 'pgsql';
}

$dsn = '';
if ($dbDriver === 'pgsql' || $dbDriver === 'postgres' || $dbDriver === 'postgresql') {
    $dbDriver = 'pgsql';
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $dbHost, $dbPort ?: '5432', $dbName);
    if (!empty($queryParams)) {
        foreach ($queryParams as $key => $value) {
            $dsn .= ";{$key}={$value}";
        }
    }
} else {
    $dbDriver = 'mysql';
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbPort ?: '3306', $dbName);
}

try {
    $conn = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';
?>
