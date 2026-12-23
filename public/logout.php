<?php
// public/logout.php
require_once __DIR__ . '/../config/db.php';
session_destroy();
header('Location: /migration-service/public/index.php');
exit;