<?php
// public/api/check.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'status' => 'ok',
    'time' => date('Y-m-d H:i:s'),
    'logged_in' => isset($_SESSION['user_id']),
    'role' => $_SESSION['role'] ?? null
], JSON_UNESCAPED_UNICODE);