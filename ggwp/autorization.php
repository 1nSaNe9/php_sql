<?php
session_start();
if (!empty($_SESSION['user_id'])) { header('Location: Index.php'); exit; }
$error = htmlspecialchars($_GET['error'] ?? '', ENT_QUOTES, 'UTF-8');
$loggedIn = false; $username = '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — Вход</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
</head>
<body>
<div class="wrapper2">
    <form action="php/login.php" method="POST" class="login" id="loginForm" novalidate>
        <h1 class="login-title">Вход</h1>

        <?php if ($error): ?>
            <div class="form-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="input-box">
            <input type="text" name="username" id="username"
                   placeholder="Имя пользователя"
                   autocomplete="username" required maxlength="50">
            <span class="field-error" id="err-username"></span>
        </div>
        <div class="input-box">
            <input type="password" name="password" id="password"
                   placeholder="Пароль"
                   autocomplete="current-password" required>
            <span class="field-error" id="err-password"></span>
        </div>

        <button class="login-btn" type="submit">Войти</button>

        <p class="Register">
            Нет аккаунта? <a href="Registration.php">Зарегистрироваться</a>
        </p>
    </form>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    let ok = true;

    const u = document.getElementById('username').value.trim();
    const p = document.getElementById('password').value;

    document.getElementById('err-username').textContent = '';
    document.getElementById('err-password').textContent = '';

    if (u.length < 3) {
        document.getElementById('err-username').textContent = 'Минимум 3 символа.';
        ok = false;
    }
    if (p.length < 6) {
        document.getElementById('err-password').textContent = 'Минимум 6 символов.';
        ok = false;
    }
    if (!ok) e.preventDefault();
});
</script>
</body>
</html>
