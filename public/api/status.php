<?php
// public/api/status.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'employee') {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещён'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Только POST'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$appointmentId = (int)($data['id'] ?? 0);
$statusId = (int)($data['status_id'] ?? 0);

if ($appointmentId <= 0 || $statusId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Неверные данные'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $conn->prepare('UPDATE appointments SET status_id = ? WHERE id = ?');
$stmt->bind_param('ii', $statusId, $appointmentId);
$stmt->execute();
$stmt->close();

echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);