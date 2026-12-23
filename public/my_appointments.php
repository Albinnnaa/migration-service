<?php
// public/my_appointments.php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('error', 'Сначала войдите в систему.');
    redirect('/migration-service/public/login.php');
}

$userId = $_SESSION['user_id'];

$perPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

$statusFilter = $_GET['status'] ?? '';

$where = ['a.user_id = ?'];
$params = [$userId];
$types = 'i';

if ($statusFilter !== '') {
    $where[] = 'a.status_id = ?';
    $params[] = (int)$statusFilter;
    $types .= 'i';
}

$whereSql = 'WHERE ' . implode(' AND ', $where);

$countSql = "SELECT COUNT(*) AS cnt FROM appointments a $whereSql";
$stmt = $conn->prepare($countSql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['cnt'];
$stmt->close();

$totalPages = max(1, ceil($total / $perPage));

$sql = "SELECT a.*, s.name AS service_name, w.window_number, st.name AS status_name
        FROM appointments a
        JOIN services s ON a.service_id = s.id
        JOIN windows w ON a.window_id = w.id
        JOIN statuses st ON a.status_id = st.id
        $whereSql
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$paramsWithLimit = array_merge($params, [$perPage, $offset]);
$typesWithLimit = $types . 'ii';
$stmt->bind_param($typesWithLimit, ...$paramsWithLimit);
$stmt->execute();
$appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$statuses = $conn->query('SELECT * FROM statuses ORDER BY id');
?>

<div class="breadcrumbs">Главная / Просмотр заявок</div>

<p style="margin-bottom: 12px;">
    <a class="btn btn-blue" href="/migration-service/public/booking.php">создать</a>
</p>

<!-- Фильтр -->
<form method="get" class="filters">
    <div class="form">
        <label>Статус
            <select name="status">
                <option value="">все статусы</option>
                <?php while ($s = $statuses->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>" <?= (string)$statusFilter === (string)$s['id'] ? 'selected' : '' ?>>
                        <?= e($s['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </label>
        <button type="submit" class="btn">Применить</button>
        <a class="btn btn-gray" href="/migration-service/public/my_appointments.php">Сбросить</a>
    </div>
</form>

<?php if (empty($appointments)): ?>
    <p>Записей не найдено.</p>
<?php else: ?>
    <div class="cards-grid">
        <?php foreach ($appointments as $a): ?>
            <div class="card">
                <h3>Заявка #<?= (int)$a['id'] ?></h3>
                <p><strong>Услуга:</strong> <?= e($a['service_name']) ?></p>
                <p><strong>Статус:</strong> <span class="status"><?= e($a['status_name']) ?></span></p>
                <p><strong>Дата:</strong> <?= e($a['appointment_date']) ?></p>
                <p><strong>Время:</strong> <?= e($a['appointment_time']) ?></p>
                <p><strong>Окно:</strong> <?= e($a['window_number']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Пагинация -->
<?php if ($totalPages > 1): ?>
<nav class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php
        $query = $_GET;
        $query['page'] = $i;
        $url = '?' . http_build_query($query);
        ?>
        <a href="<?= e($url) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>