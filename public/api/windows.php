<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json; charset=utf-8');

$result = $conn->query('SELECT id, window_number, employee_name FROM windows ORDER BY window_number');
$windows = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($windows, JSON_UNESCAPED_UNICODE);