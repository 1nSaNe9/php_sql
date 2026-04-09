<?php
p
session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: ../Index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Registration.php'); exit;
}

require_once __DIR__ . '/db.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$repeat   = $_POST['repeat_password'] ?? '';


$errors = [];

if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
    $errors[] = 'Имя пользователя: от 3 до 50 символов.';
}
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    $errors[] = 'Имя пользователя: только латинские буквы, цифры и _.';
}
if (mb_strlen($password) < 6) {
    $errors[] = 'Пароль должен содержать не менее 6 символов.';
}
if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    $errors[] = 'Пароль должен содержать буквы и цифры.';
}
if ($password !== $repeat) {
    $errors[] = 'Пароли не совпадают.';
}

if ($errors) {
    $msg = implode(' ', $errors);
    header('Location: ../Registration.php?error=' . urlencode($msg)); exit;
}

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);

if ($stmt->fetch()) {
    header('Location: ../Registration.php?error=' . urlencode('Это имя пользователя уже занято.')); exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$ins  = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
$ins->execute([$username, $hash]);

session_regenerate_id(true);
$_SESSION['user_id']  = (int) $pdo->lastInsertId();
$_SESSION['username'] = $username;
$_SESSION['role']     = 'user';

header('Location: ../Index.php'); exit;
