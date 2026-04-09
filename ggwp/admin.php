<?php
session_start();

// Только для администраторов
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: Index.php'); exit;
}

require_once __DIR__ . '/php/db.php';
$pdo = getDB();

$loggedIn = true;
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
$message  = '';
$error    = '';

// ══════════════════════════════════════════════
//  Обработка POST-действий
// ══════════════════════════════════════════════

$action = $_POST['action'] ?? '';

// ── Удалить пользователя ──────────────────────
if ($action === 'delete_user') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id === (int)$_SESSION['user_id']) {
        $error = 'Нельзя удалить самого себя.';
    } else {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        $message = 'Пользователь удалён.';
    }
}

// ── Сменить роль пользователя ─────────────────
if ($action === 'toggle_role') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id === (int)$_SESSION['user_id']) {
        $error = 'Нельзя изменить роль самого себя.';
    } else {
        $row  = $pdo->prepare('SELECT role FROM users WHERE id = ?');
        $row->execute([$id]);
        $cur  = $row->fetchColumn();
        $new  = ($cur === 'admin') ? 'user' : 'admin';
        $pdo->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$new, $id]);
        $message = 'Роль изменена.';
    }
}

// ── Добавить тренера ─────────────────────────
if ($action === 'add_coach') {
    $name  = trim($_POST['coach_name']  ?? '');
    $game  = trim($_POST['coach_game']  ?? '');
    $bio   = trim($_POST['coach_bio']   ?? '');
    $photo = trim($_POST['coach_photo'] ?? 'img/default.jpg');
    if ($name && $game && $bio) {
        $pdo->prepare('INSERT INTO coaches (name,game,bio,photo) VALUES (?,?,?,?)')
            ->execute([$name, $game, $bio, $photo]);
        $message = 'Тренер добавлен.';
    } else {
        $error = 'Заполните все поля тренера.';
    }
}

// ── Удалить тренера ───────────────────────────
if ($action === 'delete_coach') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare('DELETE FROM coaches WHERE id = ?')->execute([$id]);
    $message = 'Тренер удалён.';
}

// ── Добавить игру ─────────────────────────────
if ($action === 'add_game') {
    $title = trim($_POST['game_title'] ?? '');
    $genre = trim($_POST['game_genre'] ?? '');
    $image = trim($_POST['game_image'] ?? '');
    if ($title && $genre && $image) {
        $pdo->prepare('INSERT INTO games (title,genre,image) VALUES (?,?,?)')
            ->execute([$title, $genre, $image]);
        $message = 'Игра добавлена.';
    } else {
        $error = 'Заполните все поля игры.';
    }
}

// ── Удалить игру ──────────────────────────────
if ($action === 'delete_game') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare('DELETE FROM games WHERE id = ?')->execute([$id]);
    $message = 'Игра удалена.';
}

// ══════════════════════════════════════════════
//  Выборка данных
// ══════════════════════════════════════════════
$users   = $pdo->query('SELECT id, username, role, created_at FROM users ORDER BY id ASC')->fetchAll();
$coaches = $pdo->query('SELECT * FROM coaches ORDER BY sort ASC')->fetchAll();
$games   = $pdo->query('SELECT * FROM games ORDER BY sort ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — Админ панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="wrapper">
    <?php require_once __DIR__ . '/php/header.php'; ?>

    <main class="main admin-main">
        <div class="admin-container">
            <h1 class="admin-title">Административная панель</h1>

            <?php if ($message): ?>
                <div class="admin-msg admin-msg--ok"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="admin-msg admin-msg--err"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

         
            <div class="admin-tabs">
                <button class="tab-btn active" data-tab="users">Пользователи</button>
                <button class="tab-btn" data-tab="coaches">Тренеры</button>
                <button class="tab-btn" data-tab="games">Игры</button>
            </div>

           
            <div class="tab-panel active" id="tab-users">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя пользователя</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td>
                                <span class="role-badge role-<?= $u['role'] ?>">
                                    <?= $u['role'] === 'admin' ? 'Админ' : 'Пользователь' ?>
                                </span>
                            </td>
                            <td><?= $u['created_at'] ?></td>
                            <td class="actions">
                                <!-- Сменить роль -->
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="toggle_role">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn-sm btn-secondary"
                                        <?= $u['id'] == $_SESSION['user_id'] ? 'disabled' : '' ?>>
                                        <?= $u['role'] === 'admin' ? '↓ В юзеры' : '↑ В админы' ?>
                                    </button>
                                </form>
                                <!-- Удалить -->
                                <form method="POST" style="display:inline"
                                      onsubmit="return confirm('Удалить пользователя?')">
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn-sm btn-danger"
                                        <?= $u['id'] == $_SESSION['user_id'] ? 'disabled' : '' ?>>
                                        Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

           
            <div class="tab-panel" id="tab-coaches">

               
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="add_coach">
                    <h3 class="form-subtitle">Добавить тренера</h3>
                    <div class="form-row">
                        <input type="text" name="coach_name"  placeholder="Имя" required>
                        <input type="text" name="coach_game"  placeholder="Игра" required>
                        <input type="text" name="coach_photo" placeholder="Путь к фото (img/...)">
                    </div>
                    <textarea name="coach_bio" placeholder="Описание" required></textarea>
                    <button type="submit" class="btn-primary">Добавить</button>
                </form>

             
                <table class="admin-table">
                    <thead>
                        <tr><th>Фото</th><th>Имя</th><th>Игра</th><th>Описание</th><th>Действие</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($coaches as $c): ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($c['photo']) ?>" alt="" style="width:48px;height:48px;border-radius:50%;object-fit:cover"></td>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td><?= htmlspecialchars($c['game']) ?></td>
                            <td><?= htmlspecialchars(mb_strimwidth($c['bio'], 0, 60, '…')) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Удалить тренера?')">
                                    <input type="hidden" name="action" value="delete_coach">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

           
            <div class="tab-panel" id="tab-games">

               
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="add_game">
                    <h3 class="form-subtitle">Добавить игру</h3>
                    <div class="form-row">
                        <input type="text" name="game_title" placeholder="Название" required>
                        <input type="text" name="game_genre" placeholder="Жанр" required>
                        <input type="text" name="game_image" placeholder="Путь к изображению (img/...)" required>
                    </div>
                    <button type="submit" class="btn-primary">Добавить</button>
                </form>

              
                <table class="admin-table">
                    <thead>
                        <tr><th>Изображение</th><th>Название</th><th>Жанр</th><th>Действие</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($games as $g): ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($g['image']) ?>" alt="" style="width:72px;height:40px;object-fit:cover;border-radius:4px"></td>
                            <td><?= htmlspecialchars($g['title']) ?></td>
                            <td><?= htmlspecialchars($g['genre']) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Удалить игру?')">
                                    <input type="hidden" name="action" value="delete_game">
                                    <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                    <button type="submit" class="btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <?php require_once __DIR__ . '/php/footer.php'; ?>
</div>

<script>
    // Burger
    const burger = document.getElementById('burger');
    const menu   = document.getElementById('menu');
    burger.addEventListener('click', () => { burger.classList.toggle('active'); menu.classList.toggle('active'); });
    menu.querySelectorAll('.menu__list-link').forEach(l => l.addEventListener('click', () => { burger.classList.remove('active'); menu.classList.remove('active'); }));

    // Вкладки
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        });
    });
</script>
</body>
</html>
