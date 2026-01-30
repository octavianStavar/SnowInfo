<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');

include __DIR__ . '/../../src/config/database.php';
include __DIR__ . '/../../src/models/User.php';

$user = new User($pdo);
$result = $user->logout();

header('Location: ' . SITE_URL . '/index.php');
exit;
