<?php
session_start();
$loggedIn = !empty($_SESSION['user_id']);
$username = $loggedIn ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : '';


$streak     = 0;
$bestStreak = 0;

if ($loggedIn) {
    require_once __DIR__ . '/php/db.php';
    $stmt = getDB()->prepare('SELECT streak, best_streak FROM game_sessions WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    if ($row) {
        $streak     = (int) $row['streak'];
        $bestStreak = (int) $row['best_streak'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — О нас</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
    <link rel="stylesheet" href="css/about.css">
</head>
<body>
<div class="wrapper">
    <?php require_once __DIR__ . '/php/header.php'; ?>

    <main class="main">
        <section class="about-section">

            <div class="game-wrapper">
                <div class="game-title">Проверь реакцию</div>

             
                <?php if ($loggedIn): ?>
                <div class="game-stats">
                    <div class="stat-block">
                        <span class="stat-label">Серия</span>
                        <span class="stat-value" id="statStreak"><?= $streak ?></span>
                    </div>
                    <div class="stat-block">
                        <span class="stat-label">Рекорд</span>
                        <span class="stat-value highlight" id="statBest"><?= $bestStreak ?></span>
                    </div>
                </div>
                <?php endif; ?>

               
                <div class="round-pips" id="roundPips" style="visibility:hidden">
                    <div class="round-pip" id="rp0"></div>
                    <div class="round-pip" id="rp1"></div>
                    <div class="round-pip" id="rp2"></div>
                </div>

            
                <div class="game-status" id="gameStatus" style="visibility:hidden">Запоминай плитку…</div>

              
                <div class="game-grid locked" id="gameGrid"></div>

                
                <button class="game-start" id="gameStart">Начать игру</button>

                
                <button class="game-restart" id="gameRestart">Играть снова</button>
            </div>

            <!-- О НАС -->
            <div class="about-text">
                <strong>GGWP</strong> — платформа для тех, кто хочет расти в соревновательных играх.
                Мы объединяем опытных тренеров и амбициозных игроков, чтобы каждый мог достичь
                своего максимума — будь то первый ранг в CS2, Immortal в Dota&nbsp;2 или Predator в Apex.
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


<script>
(() => {
    const TOTAL        = 12;    // 4×3 плитки
    const WINS_TO_SCORE = 3;   // угадать 3 раза = +1 к серии
    const FLASH_MS     = 100;  // время вспышки плитки
    const DELAY_MS     = 1500; // пауза перед вспышкой
    const IS_LOGGED_IN = <?= $loggedIn ? 'true' : 'false' ?>;

    const grid       = document.getElementById('gameGrid');
    const statusEl   = document.getElementById('gameStatus');
    const startBtn   = document.getElementById('gameStart');
    const restartBtn = document.getElementById('gameRestart');
    const roundPips  = document.getElementById('roundPips');

    const statStreak = IS_LOGGED_IN ? document.getElementById('statStreak') : null;
    const statBest   = IS_LOGGED_IN ? document.getElementById('statBest')   : null;

    let roundWins  = 0;   
    let targetIdx  = -1;
    let accepting  = false;

    // Создаём плитки
    const tiles = [];
    for (let i = 0; i < TOTAL; i++) {
        const t = document.createElement('div');
        t.className = 'tile';
        t.addEventListener('click', () => onTileClick(i));
        grid.appendChild(t);
        tiles.push(t);
    }

   
    function updatePips() {
        for (let i = 0; i < WINS_TO_SCORE; i++) {
            document.getElementById('rp' + i)
                    .classList.toggle('filled', i < roundWins);
        }
    }

    function clearTiles() {
        tiles.forEach(t => t.classList.remove('flash', 'correct', 'wrong'));
    }


    function startRound() {
        clearTiles();
        accepting = false;
        grid.classList.add('locked');
        restartBtn.classList.remove('visible');

        targetIdx = Math.floor(Math.random() * TOTAL);

        statusEl.className   = 'game-status';
        statusEl.textContent = 'Запоминай плитку…';

        setTimeout(() => {
            tiles[targetIdx].classList.add('flash');
            setTimeout(() => {
                tiles[targetIdx].classList.remove('flash');
                accepting = true;
                grid.classList.remove('locked');
                statusEl.textContent = 'Где она была?';
            }, FLASH_MS);
        }, DELAY_MS);
    }


    async function saveResult(result) {
        if (!IS_LOGGED_IN) return { streak: 0, best_streak: 0 };
        try {
            const res  = await fetch('php/game_save.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ result }),
            });
            return await res.json();
        } catch (e) {
            return null;
        }
    }

    async function onTileClick(idx) {
        if (!accepting) return;
        accepting = false;
        grid.classList.add('locked');

        if (idx === targetIdx) {
            // Верно
            tiles[idx].classList.add('correct');
            roundWins++;
            updatePips();

            if (roundWins >= WINS_TO_SCORE) {
                // Победа в серии — сохраняем win
                const data = await saveResult('win');
                if (data && statStreak) {
                    statStreak.textContent = data.streak;
                    statBest.textContent   = data.best_streak;
                }

                statusEl.className   = 'game-status win';
                statusEl.textContent = '🏆 +1 к серии! Играем дальше?';
                restartBtn.classList.add('visible');
            } else {
                statusEl.textContent = '✓ Верно! Ещё ' + (WINS_TO_SCORE - roundWins) + '…';
                setTimeout(startRound, 800);
            }
        } else {
            // Промах — сбрасываем серию
            tiles[idx].classList.add('wrong');
            tiles[targetIdx].classList.add('correct');

            const data = await saveResult('lose');
            if (data && statStreak) {
                statStreak.textContent = data.streak; // вернётся 0
                statBest.textContent   = data.best_streak;
            }

            statusEl.className   = 'game-status lose';
            statusEl.textContent = '✗ Промах! Серия сброшена.';
            restartBtn.classList.add('visible');
        }
    }

    
    function beginSeries() {
        roundWins = 0;
        updatePips();
        startRound();
    }

    startBtn.addEventListener('click', () => {
        startBtn.style.display       = 'none';
        roundPips.style.visibility   = 'visible';
        statusEl.style.visibility    = 'visible';
        beginSeries();
    });

    restartBtn.addEventListener('click', () => {
        restartBtn.classList.remove('visible');
        beginSeries();
    });

})();
</script>
</body>
</html>
