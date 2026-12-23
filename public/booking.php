<?php
// public/booking.php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('error', 'Сначала войдите в систему.');
    redirect('/migration-service/public/login.php');
}

if (hasRole('employee')) {
    setFlash('error', 'Сотрудник не может создавать заявки.');
    redirect('/migration-service/public/admin.php');
}
?>

<div class="breadcrumbs">Главная / Просмотр заявок / Подача заявок</div>

<p style="margin-bottom: 12px;">
    <a class="btn btn-gray" href="/migration-service/public/my_appointments.php">заявка уже создана? посмотреть</a>
</p>

<h1 style="text-align:center;">Подача заявки</h1>

<div id="bookingMessage"></div>

<form id="bookingForm" class="form" style="margin: 0 auto; max-width: 500px;">
    <label>Наименование услуги
        <select name="service_id" id="service_id" required>
            <option value="">Загрузка услуг...</option>
        </select>
    </label>

    <label>Окно / Специалист
        <select name="window_id" id="window_id" required>
            <option value="">Загрузка окон...</option>
        </select>
    </label>

    <label>Желаемая дата приёма
        <input type="date" name="appointment_date" id="appointment_date" required>
    </label>

    <label>Время
        <input type="time" name="appointment_time" id="appointment_time" required>
    </label>

    <button type="submit" class="btn btn-blue" style="width:100%;">Записаться</button>
</form>

<script>
async function loadSelect(url, selectId, placeholder) {
    const select = document.getElementById(selectId);
    try {
        const res = await fetch(url);
        const data = await res.json();
        select.innerHTML = `<option value="">${placeholder}</option>`;
        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name
                ? item.name
                : `${item.window_number} — ${item.employee_name}`;
            select.appendChild(option);
        });
    } catch (e) {
        select.innerHTML = '<option value="">Ошибка загрузки</option>';
    }
}

loadSelect('/migration-service/public/api/services.php', 'service_id', '— Выберите услугу —');
loadSelect('/migration-service/public/api/windows.php', 'window_id', '— Выберите окно —');

document.getElementById('bookingForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const messageBox = document.getElementById('bookingMessage');
    messageBox.innerHTML = '';

    const payload = {
        service_id: document.getElementById('service_id').value,
        window_id: document.getElementById('window_id').value,
        appointment_date: document.getElementById('appointment_date').value,
        appointment_time: document.getElementById('appointment_time').value
    };

    try {
        const res = await fetch('/migration-service/public/api/appointments.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await res.json();

        if (res.ok && result.success) {
            messageBox.innerHTML = '<div class="flash flash-success">Заявка создана!</div>';
            setTimeout(() => {
                window.location.href = '/migration-service/public/my_appointments.php';
            }, 1000);
        } else {
            messageBox.innerHTML = `<div class="flash flash-error">${result.error || 'Ошибка'}</div>`;
        }
    } catch (err) {
        messageBox.innerHTML = '<div class="flash flash-error">Ошибка соединения с API</div>';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>