<?php
/**
 * Database Configuration
 * Conectare la baza de date MySQL folosind PDO
 */

// Set UTF-8 encoding for proper diacritics display
if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
}
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
    mb_http_output('UTF-8');
}

// Citire variabile de mediu din .env
$envFile = __DIR__ . '/../../.env';
$env = [];

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && $line[0] !== '#') {
            list($key, $value) = explode('=', $line, 2);
            $env[trim($key)] = trim($value);
        }
    }
}

// Parametri conexiune bază de date
$dbHost = $env['DB_HOST'] ?? 'localhost';
$dbUser = $env['DB_USER'] ?? 'root';
$dbPassword = $env['DB_PASSWORD'] ?? '';
$dbName = $env['DB_NAME'] ?? 'snowinfo';
$dbPort = $env['DB_PORT'] ?? 3306;

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    // Set character encoding explicitly
    $pdo->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
    $pdo->exec("SET CHARACTER SET utf8mb4");
} catch (PDOException $e) {
    die("Eroare conexiune bază de date: " . $e->getMessage());
}

// Sesiuni
ini_set('session.name', $env['SESSION_NAME'] ?? 'SNOWINFO_SESSION');
ini_set('session.gc_maxlifetime', $env['SESSION_TIMEOUT'] ?? 3600);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Constante globale
define('SITE_NAME', $env['SITE_NAME'] ?? 'SnowInfo');
define('SITE_URL', $env['SITE_URL'] ?? 'http://localhost');
define('ADMIN_EMAIL', $env['ADMIN_EMAIL'] ?? 'admin@snowinfo.local');
