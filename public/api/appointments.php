<?php
// public/api/appointments.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Не авторизован'], JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (($_SESSION['role'] ?? '') !== 'employee') {
        http_response_code(403);
        echo json_encode(['error' => 'Доступ запрещён'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $sql = 'SELECT a.id, a.appointment_date, a.appointment_time,
                   u.full_name, s.name AS service_name, w.window_number, st.name AS status_name
            FROM appointments a
            JOIN users u ON a.user_id = u.id
            JOIN services s ON a.service_id = s.id
            JOIN windows w ON a.window_id = w.id
            JOIN statuses st ON a.status_id = st.id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC';
    $result = $conn->query($sql);
    echo json_encode($result->fetch_all(MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === 'POST') {
    // Сотрудник не может создавать заявки
    if (($_SESSION['role'] ?? '') === 'employee') {
        http_response_code(403);
        echo json_encode(['error' => 'Сотрудник не может создавать заявки'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    $serviceId = (int)($data['service_id'] ?? 0);
    $windowId = (int)($data['window_id'] ?? 0);
    $date = $data['appointment_date'] ?? '';
    $time = $data['appointment_time'] ?? '';

    if ($serviceId <= 0 || $windowId <= 0 || empty($date) || empty($time)) {
        http_response_code(400);
        echo json_encode(['error' => 'Не все поля заполнены'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $statusId = 1;
    $stmt = $conn->prepare(
        'INSERT INTO appointments (user_id, service_id, window_id, appointment_date, appointment_time, status_id)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('iiissi', $userId, $serviceId, $windowId, $date, $time, $statusId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Ошибка сохранения'], JSON_UNESCAPED_UNICODE);
    }
    $stmt->close();
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);