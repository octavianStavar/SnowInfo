<?php
/**
 * Bootstrap File
 * Încărcare automată dependențe și configurare globală
 * Acest fișier trebuie inclus în toate paginile pentru a avea acces la:
 * - Conexiunea la baza de date ($pdo)
 * - Toate modelele (User, Slope, Image)
 * - Configurarea encoding UTF-8
 */

// Setare encoding UTF-8 pentru diacritice românești
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

// Citire configurare din .env pentru sesiune (înainte de session_start)
$envFile = __DIR__ . '/../.env';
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

// Configurare sesiune (ÎNAINTE de session_start)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.name', $env['SESSION_NAME'] ?? 'SNOWINFO_SESSION');
    ini_set('session.gc_maxlifetime', $env['SESSION_TIMEOUT'] ?? '3600');
    session_start();
}

// Încărcare configurare bază de date și conexiune
require_once __DIR__ . '/config/database.php';

// Autoload pentru modele - încarcă automat clasele când sunt folosite
spl_autoload_register(function ($class) {
    $modelFile = __DIR__ . '/models/' . $class . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
    }
});

// Helper function: redirect
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Helper function: sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Helper function: check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function: get current user
function getCurrentUser() {
    // Folosește metoda statică din User model
    return User::getCurrentUser();
}
