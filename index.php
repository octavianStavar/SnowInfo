<?php
/**
 * Index.php - Entry Point
 * Punct de intrare principal al aplicației
 * Redirecționează către pagina home
 */

// Încărcare dependențe și configurare
require_once __DIR__ . '/src/bootstrap.php';

// Redirecționează la pagina home
redirect(SITE_URL . '/views/home.php');
