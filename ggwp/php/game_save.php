<?php


session_start();
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$body   = json_decode(file_get_contents('php://input'), true);
$result = $body['result'] ?? '';

if (!in_array($result, ['win', 'lose'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid result']);
    exit;
}

require_once __DIR__ . '/db.php';
$pdo    = getDB();
$userId = (int) $_SESSION['user_id'];

// Получаем текущую запись или создаём новую
$stmt = $pdo->prepare('SELECT streak, best_streak FROM game_sessions WHERE user_id = ?');
$stmt->execute([$userId]);
$row  = $stmt->fetch();

if (!$row) {
    // Первая игра — создаём запись
    $pdo->prepare('INSERT INTO game_sessions (user_id, streak, best_streak) VALUES (?, 0, 0)')
        ->execute([$userId]);
    $streak      = 0;
    $bestStreak  = 0;
} else {
    $streak     = (int) $row['streak'];
    $bestStreak = (int) $row['best_streak'];
}

if ($result === 'win') {
    $streak++;
    if ($streak > $bestStreak) {
        $bestStreak = $streak;
    }
} else {
    // Поражение — сбрасываем серию
    $streak = 0;
}

// Сохраняем
$pdo->prepare('
    UPDATE game_sessions
    SET streak = ?, best_streak = ?, updated_at = NOW()
    WHERE user_id = ?
')->execute([$streak, $bestStreak, $userId]);

echo json_encode([
    'streak'      => $streak,
    'best_streak' => $bestStreak,
]);
