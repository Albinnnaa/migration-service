<?php
// public/login.php
require_once __DIR__ . '/../includes/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'заполните email и пароль';
    } else {
        $stmt = $conn->prepare(
            'SELECT u.id, u.email, u.password_hash, u.full_name, r.name AS role
             FROM users u JOIN roles r ON u.role_id = r.id
             WHERE u.email = ?'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            setFlash('success', 'Добро пожаловать, ' . $user['full_name'] . '!');
            redirect('/migration-service/public/index.php');
        } else {
            $errors[] = 'неверный логин или пароль';
        }
    }
}
?>

<div class="breadcrumbs">Главная / Авторизация</div>

<?php if ($errors): ?>
    <div class="errors">
        <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="form" style="margin: 0 auto;">
    <label>Email
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    </label>
    <label>Пароль
        <input type="password" name="password" required>
    </label>
    <button type="submit" class="btn" style="width:100%;">войти</button>
    <p style="margin-top: 12px; font-size: .85rem;">Ещё не зарегистрированы? <a href="/migration-service/public/register.php" style="color:#7fb3d5;">Регистрация</a></p>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>