<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json; charset=utf-8');

$result = $conn->query('SELECT id, name, description, requirements, duration_min FROM services ORDER BY name');
$services = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($services, JSON_UNESCAPED_UNICODE);