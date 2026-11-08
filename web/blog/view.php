<?php
/**********************************************************************
 * /blog/view.php  –  просмотр одной новости
 *  • Highlight.js (браузерный бандл) + авто‑обёртка <pre>/<code>
 *  • лайки, комментарии, защита скачиваний, XSS‑clean, CSRF
 *********************************************************************/
require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
header('X-Frame-Options: SAMEORIGIN');

/* ───────── slug ───────── */
$slug = trim($_GET['slug'] ?? '');
if ($slug === '') { header('Location: index.php'); exit; }

/* ───────── CSRF ───────── */
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

/* ───────── delete‑comment ───────── */
if ($_SERVER['REQUEST_METHOD']==='POST'
    && ($_POST['action'] ?? '')==='delete_comment'
    && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')
    && isset($_SESSION['user_id'])) {

    $cid = (int)($_POST['comment_id'] ?? 0);
    $del = $conn->prepare('DELETE FROM blog_comments WHERE id=? AND user_id=?');
    $del->bind_param('ii', $cid, $_SESSION['user_id']);
    $del->execute(); $del->close();
    header('Location: view.php?slug='.urlencode($slug)); exit;
}

/* ───────── пост ───────── */
$stmt = $conn->prepare(
    'SELECT bp.*, COALESCE(NULLIF(u.display_name,SPACE(0)),u.username) author_name
     FROM blog_posts bp
     JOIN users u ON u.id = bp.user_id
    WHERE bp.slug = ? LIMIT 1');
$stmt->bind_param('s', $slug);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->num_rows) { portfolio_page_message(404,'Публикация не найдена','Проверьте адрес или выберите другую статью в блоге.','/blog/index.php'); }
$post = $res->fetch_assoc(); $stmt->close();

/* ───────── sanitise HTML ───────── */
$post['full_text'] = portfolio_safe_html($post['full_text']);

/* ───────── лайки ───────── */
$likes = ['likes'=>0,'dislikes'=>0];
$lk = $conn->prepare('SELECT SUM(value=1) l, SUM(value=-1) d FROM blog_likes WHERE blog_id=?');
$lk->bind_param('i', $post['id']); $lk->execute();
$lk->bind_result($likes['likes'], $likes['dislikes']); $lk->fetch(); $lk->close();

/* ───────── мой голос ───────── */
$my = 0;
if (isset($_SESSION['user_id'])) {
    $gv = $conn->prepare('SELECT value FROM blog_likes WHERE blog_id=? AND user_id=? LIMIT 1');
    $gv->bind_param('ii', $post['id'], $_SESSION['user_id']);
    $gv->execute(); $gv->bind_result($my); $gv->fetch(); $gv->close();
}

/* ───────── META ───────── */
$page_title       = $post['title'];
$page_description = $post['short_desc'];
$page_keywords    = $post['tags'];
include __DIR__ . '/../templates/header.php';
?>
    <link rel="stylesheet" href="/assets/css/blog_view.css">

    
    
    

    <style>
        /* ----------  стили кода  ---------- */
        .article-body pre{
            background:#0d1117;           /* фон темы github‑dark */
            border-radius:6px;
            padding:1rem;
            overflow:auto;
            font-size:.95rem;
            line-height:1.45;
            /* НЕ задаём color — иначе цвета подсветки пропадут */
        }
        .article-body pre code{display:block}

        /* ----------  таблица вложений  ---------- */
        .attach-table{width:100%;border-collapse:collapse}
        .attach-table th,.attach-table td{padding:.45rem .6rem;border:1px solid #30363d}
        .attach-table td.count{text-align:center;width:120px}
    </style>

    <main class="blog-view">
        <article>
            <h1><?= htmlspecialchars($post['title']) ?></h1>
            <div class="meta"><?= htmlspecialchars(date('d.m.Y H:i',strtotime($post['publish_date']))) ?>,
                автор: <?= htmlspecialchars($post['author_name']) ?></div>

            <?php if ($post['tags']): ?>
                <div class="tags">
                    <?php foreach (explode(',', $post['tags']) as $t): ?>
                        <span class="tag"><?= htmlspecialchars(trim($t)) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($post['thumbnail']): ?>
                <figure class="thumb">
                    <img src="/<?= htmlspecialchars($post['thumbnail']) ?>"
                         alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
                </figure>
            <?php endif; ?>

            <div class="article-body"><?= $post['full_text'] ?></div>
        </article>

        <!-- лайки -->
        <section class="likes-block" data-blog="<?= $post['id'] ?>" data-user-vote="<?= $my ?>">
            <button class="like-btn<?= $my==1?' active':'' ?>" data-val="1">👍 <span><?= $likes['likes'] ?></span></button>
            <button class="dislike-btn<?= $my==-1?' active':'' ?>" data-val="-1">👎 <span><?= $likes['dislikes'] ?></span></button>
        </section>

        <hr>

        <!-- вложения -->
        <section class="attachments">
            <h3>Вложения</h3>
            <?php
            $att = $conn->prepare(
                'SELECT id, original_name, file_size, download_count
         FROM blog_attachments WHERE blog_id=?');
            $att->bind_param('i', $post['id']); $att->execute();
            $att->bind_result($aid,$aname,$asize,$acnt);
            $files = [];
            while ($att->fetch())
                $files[] = ['id'=>$aid,'name'=>$aname,'size'=>$asize,'cnt'=>$acnt];
            $att->close();

            if (!$files){
                echo '<p>Нет вложений.</p>';
            } else { ?>
                <table class="attach-table">
                    <thead><tr><th>Файл</th><th>Размер</th><th>Скачиваний</th></tr></thead><tbody>
                    <?php foreach ($files as $f): ?>
                        <tr>
                            <td><a class="download-link" href="/blog/download.php?id=<?= $f['id'] ?>"><?= htmlspecialchars($f['name']) ?></a></td>
                            <td><?= number_format($f['size']/1024,1,'.',' ') ?> KB</td>
                            <td class="count"><?= $f['cnt'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody></table>
            <?php } ?>
        </section>

        <hr>
        <?php /* … блок комментариев … */ ?>
    </main>



<?php include __DIR__ . '/../templates/footer.php'; ?>