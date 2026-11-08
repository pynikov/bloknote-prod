<?php
require_once __DIR__.'/../config.php';
$page_title='Блог разработчика';$q=trim($_GET['q']??'');
$page_description='Разборы кода и практические заметки о программировании. Поиск публикаций по названию и тегам.';
if(mb_strlen($q)>120){portfolio_page_message(400,'Поисковая строка слишком длинная','Введите не более 120 символов или откройте полный список публикаций.','/blog/index.php');}
$match='%'.$q.'%';$per_page=12;$page=max(1,(int)($_GET['page']??1));
$counter=$conn->prepare('SELECT COUNT(*) total FROM blog_posts WHERE publish_date<=NOW() AND (title LIKE ? OR tags LIKE ?)');$counter->bind_param('ss',$match,$match);$counter->execute();$total_rows=(int)$counter->get_result()->fetch_assoc()['total'];$counter->close();$total_pages=max(1,(int)ceil($total_rows/$per_page));
if($page>$total_pages){http_response_code(404);include __DIR__.'/../templates/404.php';exit;}
$offset=($page-1)*$per_page;
$stmt=$conn->prepare("SELECT bp.*,COALESCE(NULLIF(u.display_name,SPACE(0)),u.username) author_name FROM blog_posts bp JOIN users u ON u.id=bp.user_id WHERE bp.publish_date<=NOW() AND (bp.title LIKE ? OR bp.tags LIKE ?) ORDER BY bp.publish_date DESC,bp.id DESC LIMIT ? OFFSET ?");$stmt->bind_param('ssii',$match,$match,$per_page,$offset);$stmt->execute();$posts=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
include __DIR__.'/../templates/header.php';
?>
<link rel="stylesheet" href="/assets/css/blog_index.css?v=20261107-5">

<main class="blog-index-fullwidth">
    <h1>Блог разработчика</h1><form method="get" class="blog-search"><label>Поиск по названию и тегам<input type="search" name="q" value="<?=portfolio_escape($q)?>" maxlength="120" placeholder="Например, массивы или CSS"></label><button type="submit">Найти</button></form>

    <?php if (!$posts): ?>
        <p>Нет публикаций.</p>
    <?php else: ?>
        <?php foreach ($posts as $p): ?>
            <article class="blog-item">
                <?php if ($p['thumbnail']): ?>
                    <img src="/<?= htmlspecialchars($p['thumbnail']) ?>"
                         class="post-thumbnail"
                         alt="<?= htmlspecialchars($p['title']) ?>"
                         loading="lazy">
                <?php endif; ?>

                <div class="post-body">
                    <h2>
                        <a href="view.php?slug=<?= urlencode($p['slug']) ?>">
                            <?= htmlspecialchars($p['title']) ?>
                        </a>
                    </h2>
                    <div class="meta">
                        Опубликовано: <?= htmlspecialchars(date('d.m.Y H:i',strtotime($p['publish_date']))) ?>,
                        Автор: <?= htmlspecialchars($p['author_name']) ?>
                    </div>
                    <p><?= nl2br(htmlspecialchars($p['short_desc'])) ?></p>
                </div>
            </article>
        <?php endforeach; ?>

        <!-- Пагинация --------------------------------------------------->
        <?php if ($total_pages > 1): ?>
            <nav class="pagination" aria-label="Навигация по страницам">
                <?php if ($page > 1): ?>
                    <a class="pager-btn" href="?q=<?=rawurlencode($q)?>&amp;page=<?= $page-1 ?>">&larr; Назад</a>
                <?php endif; ?>

                <?php
                $window = 2;                                    // ±2 страницы
                $start  = max(1, $page - $window);
                $end    = min($total_pages, $page + $window);
                for ($i = $start; $i <= $end; $i++):
                    ?>
                    <?php if ($i === $page): ?>
                    <strong class="current-page"><?= $i ?></strong>
                <?php else: ?>
                    <a href="?q=<?=rawurlencode($q)?>&amp;page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a class="pager-btn" href="?q=<?=rawurlencode($q)?>&amp;page=<?= $page+1 ?>">Вперёд&nbsp;&rarr;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>
