<?php
/**********************************************************************
 *  admin/blog_list.php  (SECURE + Pagination)
 *********************************************************************/

require_once __DIR__ . '/../config.php';

/*--------------------------------------------------------------
 | 1. Авторизация (только админ)
 *-------------------------------------------------------------*/
if (!isset($_SESSION['user_id']) || (int)($_SESSION['is_admin'] ?? 0) !== 1) {
    header('Location: ../login.php');
    exit;
}

/*--------------------------------------------------------------
 | 2. CSRF‑токен
 *-------------------------------------------------------------*/
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/*--------------------------------------------------------------
 | 3. Удаление поста (GET ?action=delete&id=x&token=csrf)
 *-------------------------------------------------------------*/
if (
    isset($_GET['action'], $_GET['id'], $_GET['token']) &&
    $_GET['action'] === 'delete' &&
    hash_equals($_SESSION['csrf_token'], $_GET['token'])
) {
    $post_id = (int)$_GET['id'];
    if ($post_id > 0) {
        /* 3.1  Сначала удаляем вложения + миниатюру */
        $stmtFiles = $conn->prepare("
            SELECT stored_name FROM blog_attachments WHERE blog_id = ?
            UNION ALL
            SELECT SUBSTRING_INDEX(thumbnail,'/',-1) FROM blog_posts WHERE id = ? AND thumbnail <> ''
        ");
        $stmtFiles->bind_param('ii', $post_id, $post_id);
        $stmtFiles->execute();
        $filesRes = $stmtFiles->get_result();

        $uploadDir = dirname(__DIR__) . '/blog_uploads/';
        while ($f = $filesRes->fetch_row()) {
            $filePath = $uploadDir . $f[0];
            if (is_file($filePath)) unlink($filePath);
        }
        $stmtFiles->close();

        /* 3.2  Удаляем связанные записи */
        $conn->query("DELETE FROM blog_attachments WHERE blog_id = {$post_id}");
        $conn->query("DELETE FROM blog_comments    WHERE blog_id = {$post_id}");

        /* 3.3  Удаляем сам пост */
        $delPost = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
        $delPost->bind_param('i', $post_id);
        $delPost->execute();
        $delPost->close();
    }

    header('Location: blog_list.php');
    exit;
}

/*--------------------------------------------------------------
 | 4. Пагинация
 *-------------------------------------------------------------*/
$perPage   = 50;
$page      = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset    = ($page - 1) * $perPage;

/* общее число постов */
$totalRes  = $conn->query("SELECT COUNT(*) AS cnt FROM blog_posts");
$totalRows = (int)$totalRes->fetch_assoc()['cnt'];
$totalRes->close();
$pages     = max(1, (int)ceil($totalRows / $perPage));

/*--------------------------------------------------------------
 | 5. Получаем текущую страницу постов
 *-------------------------------------------------------------*/
$posts = [];
$stmt = $conn->prepare("
    SELECT bp.*, u.username AS author_name
      FROM blog_posts bp
      JOIN users u ON u.id = bp.user_id
     ORDER BY bp.publish_date DESC
     LIMIT ? OFFSET ?
");
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $posts[] = $row;
$stmt->close();

/*--------------------------------------------------------------
 | 6. Шаблон
 *-------------------------------------------------------------*/
include __DIR__ . '/../templates/header.php';
?>
<link rel="stylesheet" href="/assets/css/admin_blog_list.css">

<main class="admin-blog-list">
    <h1>Публикации блога</h1>

    <p>
        <a href="blog_edit.php">Добавить новый пост</a>
    </p>

    <table>
        <thead>
        <tr>
            <th>№</th>
            <th>Заголовок</th>
            <th>Дата</th>
            <th>Автор</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$posts): ?>
            <tr><td colspan="5">Нет постов.</td></tr>
        <?php else: ?>
            <?php foreach ($posts as $p): ?>
                <tr>
                    <td data-label="№"><?= (int)$p['id'] ?></td>
                    <td data-label="Заголовок"><?= htmlspecialchars($p['title']) ?></td>
                    <td data-label="Дата"><?= htmlspecialchars($p['publish_date']) ?></td>
                    <td data-label="Автор"><?= htmlspecialchars($p['author_name']) ?></td>
                    <td data-label="Действия">
                        <a href="blog_edit.php?id=<?= (int)$p['id'] ?>">Редактировать</a> |
                        <a href="blog_list.php?action=delete&id=<?= (int)$p['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>">
                            Удалить
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- pagination -->
    <?php if ($pages > 1): ?>
        <nav class="pager">
            <?php if ($page > 1): ?>
                <a class="pager-btn" href="?page=<?= $page-1 ?>">&larr; Назад</a>
            <?php endif; ?>

            <?php
            /* показываем до 5 ссылок вокруг текущей */
            $window = 2;
            $start  = max(1, $page - $window);
            $end    = min($pages, $page + $window);
            for ($i = $start; $i <= $end; $i++):
                ?>
                <a class="pager-num <?= $i === $page ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $pages): ?>
                <a class="pager-btn" href="?page=<?= $page+1 ?>">Вперёд&nbsp;&rarr;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../templates/footer.php'; ?>
