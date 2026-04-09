<?php
?>
<header class="header header-main">
    <div class="container">
        <div class="header__inner">
            <a href="Index.php" class="logo">
                <img src="img/logo.svg" alt="GGWP" class="logo__img">
            </a>
            <nav class="menu" id="menu">
                <ul class="menu__list">
                    <li class="menu__list-item">
                        <a href="Coushes.php" class="menu__list-link">Тренеры</a>
                    </li>
                    <li class="menu__list-item">
                        <a href="Games.php" class="menu__list-link">Игры</a>
                    </li>
                    <li class="menu__list-item">
                        <a href="AboutUs.php" class="menu__list-link">О нас</a>
                    </li>
                    <?php if ($loggedIn): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="menu__list-item">
                            <a href="admin.php" class="menu__list-link menu__admin-link">⚙ Админ</a>
                        </li>
                        <?php endif; ?>
                        <li class="menu__list-item menu__user">
                            <span class="menu__username">👤 <?= $username ?></span>
                        </li>
                        <li class="menu__button-item">
                            <a href="php/logout.php" class="menu__list-link">Выйти</a>
                        </li>
                    <?php else: ?>
                        <li class="menu__button-item">
                            <a href="autorization.php" class="menu__list-link">Авторизация</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="burger" id="burger">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
</header>
