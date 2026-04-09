<?php
session_start();
$loggedIn = !empty($_SESSION['user_id']);
$username = $loggedIn ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : '';

// Закрываем доступ для незарегистрированных пользователей
if (!$loggedIn) {
    header('Location: autorization.php?error=' . urlencode('Раздел "Игры" доступен только зарегистрированным пользователям.'));
    exit;
}

require_once __DIR__ . '/php/db.php';
$games = getDB()->query('SELECT * FROM games ORDER BY sort ASC')->fetchAll();

// Передаём игры в JS как JSON
$gamesJson = json_encode(array_map(fn($g) => [
    'src'   => $g['image'],
    'title' => $g['title'],
    'desc'  => $g['genre'],
], $games));



?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — Игры</title>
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
        <section class="slider-section">
            <div class="slider" id="slider">
                <div class="slider__canvas-wrapper" id="sliderCanvas"></div>
                <div class="slider__info" id="sliderInfo">
                    <h3 id="sliderTitle"></h3>
                    <p id="sliderDesc"></p>
                </div>
                <button class="slider__btn slider__btn--prev" id="btnPrev">&#8592;</button>
                <button class="slider__btn slider__btn--next" id="btnNext">&#8594;</button>
                <div class="slider__dots" id="sliderDots"></div>
            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/php/footer.php'; ?>
</div>

<script>
    const slides = <?= $gamesJson ?>;
</script>
<script src="slider.js"></script>
</body>
</html>
