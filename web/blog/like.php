<?php
/*  like.php ─ AJAX‑голосование (👍 / 👎) с CSRF‑защитой  */
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json; charset=utf-8');

/* ---------- авторизация ---------- */
if (empty($_SESSION['user_id'])) {
    echo json_encode(['error' => 'unauthenticated']);
    exit;
}

/* ---------- только POST ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'method_not_allowed']);
    exit;
}

/* ---------- CSRF ---------- */
if (
    empty($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    echo json_encode(['error' => 'csrf']);
    exit;
}

/* ---------- валидируем данные ---------- */
$blog_id = (int)($_POST['blog_id'] ?? 0);
$val     = (int)($_POST['value']   ?? 0);      // 1 или ‑1

if ($blog_id <= 0 || !in_array($val, [1, -1], true)) {
    echo json_encode(['error' => 'bad_request']);
    exit;
}

/* ---------- убеждаемся, что пост существует ---------- */
$chk = $conn->prepare('SELECT 1 FROM blog_posts WHERE id = ?');
$chk->bind_param('i', $blog_id);
$chk->execute();
if (!$chk->get_result()->num_rows) {
    echo json_encode(['error' => 'not_found']);
    exit;
}
$chk->close();

/* ---------- записываем голос ---------- */
$vote = $conn->prepare(
    'INSERT INTO blog_likes (blog_id, user_id, value)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE value = VALUES(value)'
);
$vote->bind_param('iii', $blog_id, $_SESSION['user_id'], $val);
$vote->execute();
$vote->close();

/* ---------- отдаём свежую статистику ---------- */
$stat = $conn->prepare(
    'SELECT
         SUM(value =  1) AS likes,
         SUM(value = -1) AS dislikes
       FROM blog_likes
      WHERE blog_id = ?'
);
$stat->bind_param('i', $blog_id);
$stat->execute();
$data = $stat->get_result()->fetch_assoc();
$stat->close();

echo json_encode([
    'likes'    => (int)$data['likes'],
    'dislikes' => (int)$data['dislikes'],
]);
