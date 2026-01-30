<?php
/**
 * Action: Logout
 * Deconectează utilizatorul și distruge sesiunea
 */

// Încărcare dependențe și configurare
require_once __DIR__ . '/../../src/bootstrap.php';

// Logout utilizator
$user = new User($pdo);
$user->logout();

// Redirecționare către pagina principală
redirect(SITE_URL . '/index.php');
