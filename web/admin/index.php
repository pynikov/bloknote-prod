<?php
/******************************************************************
 *  /admin/index.php   —   главная страница админ‑панели
 *  (отдельная таблица site_favicon для хранения favicon‑URL)
 ******************************************************************/
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php';   // запускает session_start() и создаёт $conn

/* ─────────────────────────────  ДОСТУП  ───────────────────────────── */
if (empty($_SESSION['user_id']) || (int)($_SESSION['is_admin'] ?? 0) !== 1) {
    header('Location: /login.php');
    exit;
}

/* ──────────────────────────  ВСПОМОГАТЕЛЬНОЕ  ─────────────────────── */
function one(string $sql): int
{
    global $conn;
    $q = $conn->query($sql);
    $n = $q ? (int)$q->fetch_assoc()['cnt'] : 0;
    $q && $q->close();
    return $n;
}

/* ─────────────────────────────  CSRF  ─────────────────────────────── */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];

/* ──────────────────────────  ОБРАБОТКА POST  ─────────────────────── */
$msg = $metrics_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* проверка CSRF */
    if (empty($_POST['csrf_token']) || !hash_equals($csrf, $_POST['csrf_token'])) {
        http_response_code(400);
        exit('Bad CSRF token');
    }

    /* 1) МЕТА‑ТЕГИ ГЛАВНОЙ */
    if (isset($_POST['meta_title'])) {

        $meta_title       = trim($_POST['meta_title']       ?? '');
        $meta_description = trim($_POST['meta_description'] ?? '');
        $meta_keywords    = trim($_POST['meta_keywords']    ?? '');

        $st = $conn->prepare(
            'INSERT INTO site_meta (page, meta_title, meta_description, meta_keywords)
             VALUES ("home", ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                 meta_title       = VALUES(meta_title),
                 meta_description = VALUES(meta_description),
                 meta_keywords    = VALUES(meta_keywords)'
        );
        $st->bind_param('sss', $meta_title, $meta_description, $meta_keywords);
        $st->execute();
        $st->close();

        header('Location: /admin/index.php?saved=1');
        exit;
    }

    /* 2) УВЕДОМЛЕНИЕ */
    if (isset($_POST['title'], $_POST['message'])) {
        $title = trim($_POST['title']);
        $body  = trim($_POST['message']);
        if ($title && $body) {
            $st = $conn->prepare('INSERT INTO notifications (title, message) VALUES (?, ?)');
            $st->bind_param('ss', $title, $body);
            $msg = $st->execute() ? 'Уведомление добавлено!' : 'Ошибка БД: '.$st->error;
            $st->close();
        } else {
            $msg = 'Заполните все поля уведомления.';
        }
    }

    /* 3) FAVICON */
    if (isset($_POST['favicon_url'])) {
        $fav = trim($_POST['favicon_url']);

        /*  создаём/обновляем единственную запись id = 1  */
        $st = $conn->prepare(
            'INSERT INTO site_favicon (id, url)
             VALUES (1, ?)
             ON DUPLICATE KEY UPDATE url = VALUES(url)'
        );
        $st->bind_param('s', $fav);
        $st->execute();
        $st->close();

        header('Location: /admin/index.php?fav_saved=1');
        exit;
    }

    /* 4) КОД МЕТРИК */
    if (isset($_POST['metrics_code'])) {
        $code = trim($_POST['metrics_code']);
        $st   = $conn->prepare(
            'INSERT INTO site_counters (id, code)
             VALUES (1, ?)
             ON DUPLICATE KEY UPDATE code = VALUES(code)'
        );
        $st->bind_param('s', $code);
        $metrics_msg = $st->execute() ? 'Код метрик сохранён!' : 'DB‑error: '.$st->error;
        $st->close();
    }
}

/* ───────────────────────────  СТАТИСТИКА  ─────────────────────────── */
$stats = [
    'user_count'       => one('SELECT COUNT(*) cnt FROM users'),
    'q_count'          => one('SELECT COUNT(*) cnt FROM questions'),
    'ans_count'        => one('SELECT COUNT(*) cnt FROM answers'),
    'solved_count'     => one('SELECT COUNT(*) cnt FROM questions WHERE status="solved"'),
    'unsolved_count'   => one('SELECT COUNT(*) cnt FROM questions WHERE status="unsolved"'),
    'canceled_count'   => one('SELECT COUNT(*) cnt FROM questions WHERE status="canceled"'),
    'news_count'       => one('SELECT COUNT(*) cnt FROM blog_posts'),
    'blog_comment_cnt' => one('SELECT COUNT(*) cnt FROM blog_comments'),
    'likes_total'      => one('SELECT COUNT(*) cnt FROM blog_likes WHERE value =  1'),
    'dislikes_total'   => one('SELECT COUNT(*) cnt FROM blog_likes WHERE value = -1')
];

/* ──────────────────────────  ТЕКУЩИЕ ДАННЫЕ  ──────────────────────── */
$home_meta = ['meta_title'=>'','meta_description'=>'','meta_keywords'=>''];
$res = $conn->query(
    'SELECT meta_title, meta_description, meta_keywords
       FROM site_meta
      WHERE page = "home"
      LIMIT 1');
if ($res && $res->num_rows) $home_meta = $res->fetch_assoc();

$favicon_url = $conn->query('SELECT url FROM site_favicon WHERE id = 1 LIMIT 1')
                ->fetch_assoc()['url'] ?? '';

$metrics_code = $conn->query('SELECT code FROM site_counters LIMIT 1')
                ->fetch_assoc()['code'] ?? '';

/* ─────────────────────────────  ВЫВОД  ────────────────────────────── */
$page_title = 'Администратор‑панель';
include __DIR__ . '/../templates/header.php';
?>
<link rel="stylesheet" href="/assets/css/admin_dashboard.css">

<main class="admin-dashboard">
    <h1>Админ‑панель</h1>

    <!-- меню -->
    <nav class="admin-nav">
        <ul>
            <li><a href="/admin/users.php">Пользователи</a></li>
            <li><a href="/admin/blog_list.php">Блог</a></li>
        </ul>
    </nav>

    <!-- статистика -->
    <section class="stats-block">
        <?php
        $cards = [
            ['Пользователи',     $stats['user_count'],       ''],
            ['Заметки',          $stats['q_count'],          ''],
            ['Ответы',           $stats['ans_count'],        ''],
            ['Решённых',         $stats['solved_count'],     'solved'],
            ['Не&nbsp;решённых', $stats['unsolved_count'],   'unsolved'],
            ['Отменённых',       $stats['canceled_count'],   'canceled'],
            ['Новости',          $stats['news_count'],       'news'],
            ['Комментариев',     $stats['blog_comment_cnt'], 'comments'],
            ['Лайков',           $stats['likes_total'],      'likes'],
            ['Дизлайков',        $stats['dislikes_total'],   'dislikes'],
        ];
        foreach ($cards as [$label, $val, $cls]) {
            echo "<div class='stat-card {$cls}'>
                     <span class='stat-value'>{$val}</span>
                     <span class='stat-label'>{$label}</span>
                  </div>";
        }
        ?>
    </section>

    <!-- Мета‑теги -->
    <section class="meta-form">
        <?php if (isset($_GET['saved'])) echo '<div class="alert success">Сохранено!</div>'; ?>
        <h3>Мета‑теги главной страницы</h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <label>Заголовок страницы
                <input type="text" name="meta_title"
                       value="<?= htmlspecialchars($home_meta['meta_title']) ?>">
            </label>
            <label>Краткое описание
                <textarea name="meta_description" rows="3"><?= htmlspecialchars($home_meta['meta_description']) ?></textarea>
            </label>
            <label>Ключевые слова
                <textarea name="meta_keywords" rows="2"><?= htmlspecialchars($home_meta['meta_keywords']) ?></textarea>
            </label>
            <button type="submit">Сохранить</button>
        </form>
    </section>

    <!-- Favicon -->
    <section class="favicon-form">
        <?php if (isset($_GET['fav_saved'])) echo '<div class="alert success">Сохранено!</div>'; ?>
        <h3>Favicon</h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <label>Адрес значка сайта
                <input type="text" name="favicon_url"
                       value="<?= htmlspecialchars($favicon_url) ?>">
            </label>
            <button type="submit">Сохранить</button>
        </form>
    </section>

    <!-- Уведомления -->
    <section class="notice-block">
        <h3>Добавить уведомление</h3>
        <?php if ($msg) echo '<p class="alert">'.htmlspecialchars($msg).'</p>'; ?>
        <form method="post" class="notice-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <label>Заголовок
                <input type="text" name="title" required>
            </label>
            <label>Текст
                <textarea name="message" rows="4" required></textarea>
            </label>
            <button type="submit">Добавить</button>
        </form>
    </section>

    <!-- Счётчики / метрики -->
    <section class="metrics-form">
        <h3>Код аналитики / счётчиков</h3>
        <?php if ($metrics_msg) echo '<p class="alert">'.htmlspecialchars($metrics_msg).'</p>'; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <textarea name="metrics_code" rows="6"
                      placeholder="Вставьте HTML / JS счётчика"><?= htmlspecialchars($metrics_code) ?></textarea>
            <button type="submit">Сохранить</button>
        </form>
    </section>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>

