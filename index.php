<?php
/**
 * Index.php - Entry Point
 * Redirecționează la home.php
 */

require_once __DIR__ . '/src/config/database.php';

// Redirecționează la pagina home
header('Location: ' . SITE_URL . '/views/home.php');
exit;
