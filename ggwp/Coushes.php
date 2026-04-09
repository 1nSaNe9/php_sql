<?php
session_start();
$loggedIn = !empty($_SESSION['user_id']);
$username = $loggedIn ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : '';

require_once __DIR__ . '/php/db.php';
$coaches = getDB()->query('SELECT * FROM coaches ORDER BY sort ASC')->fetchAll();

$age = $_GET['age'];

echo $age;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — Тренеры</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
</head>
<body>
<div class="wrapper">
    <?php require_once __DIR__ . '/php/header.php'; ?>

    <main class="main">
        <section class="top">
            <img src="img/background-main.jpg" alt="" class="image">
        </section>
        <section class="coaches">
            <h2>Наши тренеры</h2>
            <div class="coaches__container">
                <?php foreach ($coaches as $c): ?>
                <div class="coach-card">
                    <img src="<?= htmlspecialchars($c['photo']) ?>" alt="<?= htmlspecialchars($c['name']) ?>" class="coach-image">
                    <h3><?= htmlspecialchars($c['name']) ?></h3>
                    <p><?= htmlspecialchars($c['bio']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/php/footer.php'; ?>
</div>
<script>
    const burger = document.getElementById('burger');
    const menu   = document.getElementById('menu');
    burger.addEventListener('click', () => { burger.classList.toggle('active'); menu.classList.toggle('active'); });
    menu.querySelectorAll('.menu__list-link').forEach(l => l.addEventListener('click', () => { burger.classList.remove('active'); menu.classList.remove('active'); }));
</script>
</body>
</html>
