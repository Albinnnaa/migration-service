<?php
// includes/header.php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Электронная запись — Отделение по работе с гражданами РФ ОВМ МУ МВД России «Люберецкое»</title>
    <link rel="stylesheet" href="/migration-service/public/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="/migration-service/public/index.php" class="logo">
            <span class="logo-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#33290f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"/>
                    <path d="M5 21V9l7-5 7 5v12"/>
                    <path d="M9 21v-6h6v6"/>
                    <path d="M9 10h.01M12 10h.01M15 10h.01"/>
                </svg>
            </span>
            <span>Отделение по работе с гражданами РФ ОВМ МУ МВД России «Люберецкое»</span>
        </a>
        <nav class="main-nav">
            <?php if (isLoggedIn()): ?>
                <a href="/migration-service/public/index.php">главная</a>
                <?php if (hasRole('employee')): ?>
                    <a href="/migration-service/public/admin.php">панель сотрудника</a>
                <?php else: ?>
                    <a href="/migration-service/public/booking.php">записаться</a>
                    <a href="/migration-service/public/my_appointments.php">мои записи</a>
                <?php endif; ?>
                <a href="/migration-service/public/logout.php">выход</a>
            <?php else: ?>
                <a href="/migration-service/public/index.php">главная</a>
                <a href="/migration-service/public/login.php">вход</a>
                <a href="/migration-service/public/register.php">регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php
$flash = getFlash();
if ($flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>