<?php
/*  add_comment.php ─ добавление комментария с CSRF‑ и XSS‑защитой  */
declare(strict_types=1);

require_once __DIR__ . '/../config.php';   // в config.php уже есть session_start()

/* ---------- авторизация ---------- */
if (empty($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

/* ---------- только POST ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /blog/');
    exit;
}

/* ---------- проверка CSRF ---------- */
if (
    empty($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    http_response_code(400);
    exit('Bad CSRF token');
}

/* ---------- входные данные ---------- */
$blog_id   = (int)($_POST['blog_id'] ?? 0);
$content   = trim($_POST['content'] ?? '');
$parent_id = isset($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;

if ($blog_id <= 0 || $content === '') {
    header('Location: /blog/');
    exit;
}

/* ограничиваем длину комментария (anti‑flood) */
$content = mb_substr($content, 0, 2000);

/* ---------- убеждаемся, что пост существует ---------- */
$stmt = $conn->prepare(
    'SELECT slug FROM blog_posts WHERE id = ? LIMIT 1'
);
$stmt->bind_param('i', $blog_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->num_rows) {
    http_response_code(404);
    exit('Post not found');
}
$slug = $res->fetch_assoc()['slug'];
$stmt->close();

/* ---------- если передан parent_id – проверяем принадлежность ---------- */
if ($parent_id) {
    $p = $conn->prepare(
        'SELECT id FROM blog_comments WHERE id = ? AND blog_id = ? LIMIT 1'
    );
    $p->bind_param('ii', $parent_id, $blog_id);
    $p->execute();
    if (!$p->get_result()->num_rows) {
        $parent_id = null;   // «сломанную» ссылку не сохраняем
    }
    $p->close();
}

/* ---------- вставка ---------- */
$ins = $conn->prepare(
    'INSERT INTO blog_comments (blog_id, user_id, parent_id, content)
     VALUES (?, ?, ?, ?)'
);
$uid = (int)$_SESSION['user_id'];
$ins->bind_param('iiis', $blog_id, $uid, $parent_id, $content);
$ins->execute();
$ins->close();

/* ---------- back to post ---------- */
header('Location: /blog/view.php?slug=' . urlencode($slug) . '#comments');
exit;
