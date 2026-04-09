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
    <title>GGWP — Регистрация</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
</head>
<body>
<div class="wrapper2">
    <form action="php/register.php" method="POST" class="login register" id="regForm" novalidate>
        <h1 class="login-title">Регистрация</h1>

        <?php if ($error): ?>
            <div class="form-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="input-box">
            <input type="text" name="username" id="username"
                   placeholder="Имя пользователя"
                   autocomplete="username" required minlength="3" maxlength="50">
            <span class="field-error" id="err-username"></span>
        </div>
        <div class="input-box">
            <input type="password" name="password" id="password"
                   placeholder="Пароль (мин. 6 символов, буквы+цифры)"
                   autocomplete="new-password" required minlength="6">
            <span class="field-error" id="err-password"></span>
        </div>
        <div class="input-box">
            <input type="password" name="repeat_password" id="repeat_password"
                   placeholder="Повторите пароль"
                   autocomplete="new-password" required minlength="6">
            <span class="field-error" id="err-repeat"></span>
        </div>

        <button class="login-btn" type="submit">Зарегистрироваться</button>

        <p class="Register">
            Уже есть аккаунт? <a href="autorization.php">Войти</a>
        </p>
    </form>
</div>

<script>
document.getElementById('regForm').addEventListener('submit', function(e) {
    let ok = true;

    const u  = document.getElementById('username').value.trim();
    const p  = document.getElementById('password').value;
    const r  = document.getElementById('repeat_password').value;

    ['err-username','err-password','err-repeat'].forEach(id => {
        document.getElementById(id).textContent = '';
    });

    if (u.length < 3 || u.length > 50) {
        document.getElementById('err-username').textContent = 'От 3 до 50 символов.';
        ok = false;
    } else if (!/^[a-zA-Z0-9_]+$/.test(u)) {
        document.getElementById('err-username').textContent = 'Только латинские буквы, цифры и _.';
        ok = false;
    }
    if (p.length < 6) {
        document.getElementById('err-password').textContent = 'Минимум 6 символов.';
        ok = false;
    } else if (!/[A-Za-z]/.test(p) || !/[0-9]/.test(p)) {
        document.getElementById('err-password').textContent = 'Пароль должен содержать буквы и цифры.';
        ok = false;
    }
    if (p !== r) {
        document.getElementById('err-repeat').textContent = 'Пароли не совпадают.';
        ok = false;
    }

    if (!ok) e.preventDefault();
});
</script>
</body>
</html>
