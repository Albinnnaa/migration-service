<?php
// public/admin.php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn() || !hasRole('employee')) {
    setFlash('error', 'Доступ запрещён. Только для сотрудников.');
    redirect('/migration-service/public/index.php');
}

$perPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

$where = [];
$params = [];
$types = '';

if ($statusFilter !== '') {
    $where[] = 'a.status_id = ?';
    $params[] = (int)$statusFilter;
    $types .= 'i';
}
if ($search !== '') {
    $where[] = 'u.full_name LIKE ?';
    $params[] = '%' . $search . '%';
    $types .= 's';
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countSql = "SELECT COUNT(*) AS cnt FROM appointments a JOIN users u ON a.user_id = u.id $whereSql";
$stmt = $conn->prepare($countSql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['cnt'];
$stmt->close();

$totalPages = max(1, ceil($total / $perPage));

$sql = "SELECT a.*, u.full_name, u.phone, s.name AS service_name,
               w.window_number, st.name AS status_name
        FROM appointments a
        JOIN users u ON a.user_id = u.id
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

<div class="breadcrumbs">Главная / Панель сотрудника</div>

<p style="margin-bottom: 12px; color:#cbd5e1;">Всего заявок: <strong><?= (int)$total ?></strong></p>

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
        <label>Поиск по ФИО
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search...">
        </label>
        <button type="submit" class="btn" style="display:inline-flex;align-items:center;gap:6px;">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/>
        <path d="M21 21l-4.3-4.3"/>
    </svg>
    Применить
</button>
        <a class="btn btn-gray" href="/migration-service/public/admin.php">Сбросить</a>
    </div>
</form>

<?php if (empty($appointments)): ?>
    <p>Заявок не найдено.</p>
<?php else: ?>
    <div class="cards-grid">
        <?php foreach ($appointments as $a): ?>
            <?php
            $statusName = mb_strtolower($a['status_name']);
            $badgeClass = 'status-default';
            if ($statusName === 'новая') $badgeClass = 'status-new';
            elseif ($statusName === 'подтверждена') $badgeClass = 'status-confirmed';
            elseif ($statusName === 'выполнена') $badgeClass = 'status-done';
            elseif ($statusName === 'отменена') $badgeClass = 'status-cancelled';
            ?>
            <div class="card">
                <h3>Заявка #<?= (int)$a['id'] ?></h3>
                <p><strong>ФИО:</strong> <?= e($a['full_name']) ?></p>
                <p><strong>Телефон:</strong> <?= e($a['phone']) ?></p>
                <p><strong>Услуга:</strong> <?= e($a['service_name']) ?></p>
                <p><strong>Дата:</strong> <?= e($a['appointment_date']) ?></p>
                <p><strong>Время:</strong> <?= e($a['appointment_time']) ?></p>
                <p><strong>Окно:</strong> <?= e($a['window_number']) ?></p>
                <p><strong>Статус:</strong>
                    <span class="status-badge <?= $badgeClass ?>"><?= e($a['status_name']) ?></span>
                </p>
                <label style="display:block; margin-top:8px; font-size:.8rem;">Изменить статус
                    <select onchange="changeStatus(<?= (int)$a['id'] ?>, this.value)">
                        <?php
                        $statuses2 = $conn->query('SELECT * FROM statuses ORDER BY id');
                        while ($st = $statuses2->fetch_assoc()):
                        ?>
                            <option value="<?= $st['id'] ?>" <?= $st['id'] == $a['status_id'] ? 'selected' : '' ?>>
                                <?= e($st['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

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

<script>
async function changeStatus(id, statusId) {
    const res = await fetch('/migration-service/public/api/status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id, status_id: statusId })
    });
    const result = await res.json();
    if (res.ok && result.success) {
        alert('Статус обновлён');
        location.reload();
    } else {
        alert(result.error || 'Ошибка');
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>