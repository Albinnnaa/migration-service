<?php
// config/db.php
$host = 'localhost';
$user = 'root';
$password = ''; 
$database = 'migration_service';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die('Ошибка подключения к БД: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}