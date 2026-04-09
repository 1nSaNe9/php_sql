<?php




session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: ../Index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../autorization.php'); exit;
}

require_once __DIR__ . '/db.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// ── Серверная валидация ──────────────────────────────────
if ($username === '' || $password === '') {
    header('Location: ../autorization.php?error=' . urlencode('Введите имя пользователя и пароль.')); exit;
}
if (mb_strlen($username) > 50) {
    header('Location: ../autorization.php?error=' . urlencode('Недопустимое имя пользователя.')); exit;
}

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT id, password, role FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id']  = (int) $user['id'];
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $user['role'];

    header('Location: ../Index.php'); exit;
} else {
    header('Location: ../autorization.php?error=' . urlencode('Неверное имя пользователя или пароль.')); exit;
}
