<?php
// public/register.php
require_once __DIR__ . '/../includes/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'неверный адрес электронной почты';
    }
    if (mb_strlen($fullName) < 3) {
        $errors[] = 'используйте только кириллицу и пробелы';
    }
    $digitsOnly = preg_replace('/\D/', '', $phone);
    if (strlen($digitsOnly) < 10 || strlen($digitsOnly) > 15) {
        $errors[] = 'телефон в формате 8(XXX)XXX-XX-XX';
    }
    if (strlen($password) < 6) {
        $errors[] = 'минимум 6 символов';
    }
    if ($password !== $password2) {
        $errors[] = 'пароли не совпадают';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'пользователь с таким email уже существует';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $roleId = 1;
        $stmt = $conn->prepare(
            'INSERT INTO users (email, password_hash, full_name, phone, role_id) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssi', $email, $hash, $fullName, $phone, $roleId);
        if ($stmt->execute()) {
            setFlash('success', 'Регистрация успешна! Войдите в систему.');
            redirect('/migration-service/public/login.php');
        } else {
            $errors[] = 'ошибка сохранения';
        }
        $stmt->close();
    }
}
?>

<div class="breadcrumbs">Главная / Регистрация</div>

<?php if ($errors): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="form" style="margin: 0 auto;">
    <label>Email
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    </label>
    <label>ФИО
        <input type="text" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>" required>
    </label>
    <label>Телефон
        <input type="tel" name="phone" id="phone" placeholder="8(XXX)XXX-XX-XX"
               value="<?= e($_POST['phone'] ?? '') ?>" required>
    </label>
    <label>Пароль
        <input type="password" name="password" required>
    </label>
    <label>Повторите пароль
        <input type="password" name="password2" required>
    </label>
    <button type="submit" class="btn" style="width:100%;">зарегистрироваться</button>
    <p style="margin-top: 12px; font-size: .85rem;">Уже есть аккаунт? <a href="/migration-service/public/login.php" style="color:#7fb3d5;">Войти</a></p>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>