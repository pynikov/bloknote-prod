<?php
/**********************************************************************
 *  admin/blog_edit.php  (SECURE REVISION)
 *  – пост‑редактор с CSRF, XSS‑cleanup, MIME‑проверкой загрузок,
 *    удалением вложений «по месту» и минимизацией горизонтальных
 *    пропусков внутри формы
 *********************************************************************/

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php';

/*--------------------------------------------------------------
 | 1. Авторизация (только админ)
 *-------------------------------------------------------------*/
if (!isset($_SESSION['user_id']) || (int)($_SESSION['is_admin'] ?? 0) !== 1) {
    header('Location: ../login.php');
    exit;
}
$admin_id = (int)$_SESSION['user_id'];

/*--------------------------------------------------------------
 | 2. CSRF‑токен
 *-------------------------------------------------------------*/
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/*--------------------------------------------------------------
 | 3. Подготовка переменных
 *-------------------------------------------------------------*/
$post_id      = isset($_GET['id']) ? max(0, (int)$_GET['id']) : 0;
$editing      = $post_id > 0;

$title        = '';
$short_desc   = '';
$full_text    = '';
$tags         = '';
$publish_date = date('Y-m-d H:i:s');
$thumbnail    = '';
$slug         = '';
$error        = '';

$UPLOAD_DIR   = dirname(__DIR__) . '/blog_uploads/';
if (!is_dir($UPLOAD_DIR)) {
    mkdir($UPLOAD_DIR, 0755, true);
}

/*--------------------------------------------------------------
 | 4. Если режим редактирования — достаём из БД
 *-------------------------------------------------------------*/
if ($editing) {
    $stmt = $conn->prepare('SELECT * FROM blog_posts WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $post_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) {
        $row          = $res->fetch_assoc();
        $title        = $row['title'];
        $short_desc   = $row['short_desc'];
        $full_text    = $row['full_text'];
        $tags         = $row['tags'];
        $thumbnail    = $row['thumbnail'];
        $publish_date = $row['publish_date'];
        $slug         = $row['slug'];
    } else {
        header('Location: blog_list.php');
        exit;
    }
    $stmt->close();
}

/*--------------------------------------------------------------
 | 5.  Удаление вложения (query‑param delatt=ID; только GET)
 *-------------------------------------------------------------*/
if ($editing && isset($_GET['delatt'])) {
    $att_id = (int)$_GET['delatt'];
    if ($att_id > 0) {
        $s = $conn->prepare('SELECT stored_name FROM blog_attachments WHERE id=? AND blog_id=?');
        $s->bind_param('ii', $att_id, $post_id);
        $s->execute();
        $r = $s->get_result();
        if ($r && $r->num_rows) {
            $stored = $r->fetch_assoc()['stored_name'];
            $filepath = $UPLOAD_DIR . $stored;
            if (is_file($filepath)) {
                unlink($filepath);
            }
            $del = $conn->prepare('DELETE FROM blog_attachments WHERE id=?');
            $del->bind_param('i', $att_id);
            $del->execute();
            $del->close();
        }
        $s->close();
    }
    header('Location: blog_edit.php?id=' . $post_id);
    exit;
}

/*--------------------------------------------------------------
 | 6.  POST‑обработка
 *-------------------------------------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* 6.1  Проверяем CSRF */
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Неверный CSRF‑токен.';
    } else {
        /* 6.2  Чтение и простая валидация полей */
        $title        = trim($_POST['title']        ?? '');
        $short_desc   = trim($_POST['short_desc']   ?? '');
        $full_text    = $_POST['full_text']         ?? '';
        $tags         = trim($_POST['tags']         ?? '');
        $publish_date = trim($_POST['publish_date'] ?? '');
        $slug         = trim($_POST['slug']         ?? '');

        if ($title === '') {
            $error = 'Заголовок обязателен.';
        }

        /* 6.3  Генерация slug */
        if (!$error && $slug === '') {
            $slug = mb_strtolower(preg_replace('/[^a-zA-Z0-9]+/u', '-', $title), 'UTF-8');
            $slug = trim($slug, '-');
        }

        /* 6.4  Простейшая XSS‑очистка для full_text – вырезаем <script> */
        $full_text = preg_replace('#<\s*script[^>]*>.*?<\s*/\s*script>#is', '', $full_text);

        /* ---------- Загрузка миниатюры ---------- */
        if (!$error && isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] === UPLOAD_ERR_OK) {
            $thumbInfo = $_FILES['thumbnail_file'];
            $allowedExt = ['jpg','jpeg','png','webp'];
            $maxSize    = 2 * 1024 * 1024; // 2 МБ

            $ext = strtolower(pathinfo($thumbInfo['name'], PATHINFO_EXTENSION));
            $mime = mime_content_type($thumbInfo['tmp_name']);

            $validMime = in_array($mime, ['image/jpeg','image/png','image/webp'], true);

            if ($thumbInfo['size'] > $maxSize) {
                $error = 'Размер миниатюры не должен превышать 2 МБ.';
            } elseif (!in_array($ext, $allowedExt, true) || !$validMime) {
                $error = 'Недопустимый тип миниатюры.';
            } else {
                $newName = uniqid('thumb_', true) . '.' . $ext;
                if (move_uploaded_file($thumbInfo['tmp_name'], $UPLOAD_DIR . $newName)) {
                    /* При замене миниатюры старую удаляем */
                    if ($thumbnail && is_file(dirname(__DIR__) . '/' . $thumbnail)) {
                        unlink(dirname(__DIR__) . '/' . $thumbnail);
                    }
                    $thumbnail = 'blog_uploads/' . $newName;
                } else {
                    $error = 'Не удалось сохранить миниатюру.';
                }
            }
        }

        /* ---------- БД: INSERT / UPDATE ---------- */
        if (!$error) {
            if ($editing) {
                $upd = $conn->prepare("
                    UPDATE blog_posts
                       SET title=?,
                           short_desc=?,
                           full_text=?,
                           tags=?,
                           thumbnail=?,
                           publish_date=?,
                           slug=?,
                           updated_at=NOW()
                     WHERE id=?
                ");
                $upd->bind_param('sssssssi',
                    $title, $short_desc, $full_text, $tags,
                    $thumbnail, $publish_date, $slug, $post_id
                );
                if (!$upd->execute()) {
                    $error = 'Ошибка при обновлении поста.';
                }
                $upd->close();
            } else {
                $ins = $conn->prepare("
                    INSERT INTO blog_posts
                        (user_id, title, short_desc, full_text, tags,
                         thumbnail, publish_date, slug, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                ");
                $ins->bind_param('isssssss',
                    $admin_id, $title, $short_desc, $full_text, $tags,
                    $thumbnail, $publish_date, $slug
                );
                if ($ins->execute()) {
                    $post_id = $conn->insert_id;
                    $editing = true;
                } else {
                    $error = 'Ошибка при добавлении поста.';
                }
                $ins->close();
            }
        }

        /* ---------- Загрузка вложений (zip/rar) ---------- */
        if (!$error && isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
            $allowedExt = ['zip','rar'];
            $maxSize    = 10 * 1024 * 1024; // 10 МБ

            foreach ($_FILES['attachments']['name'] as $i => $origName) {
                if ($_FILES['attachments']['error'][$i] !== UPLOAD_ERR_OK) continue;

                $tmp  = $_FILES['attachments']['tmp_name'][$i];
                $size = $_FILES['attachments']['size'][$i];
                $ext  = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                if ($size > $maxSize || !in_array($ext, $allowedExt, true)) {
                    $error = 'Недопустимое вложение: ' . htmlspecialchars($origName);
                    break;
                }

                /* не доверяем MIME для архивов, достаточно расширения */
                $storeName = uniqid('attach_', true) . '.' . $ext;
                if (move_uploaded_file($tmp, $UPLOAD_DIR . $storeName)) {
                    $stmtA = $conn->prepare("
                        INSERT INTO blog_attachments
                            (blog_id, user_id, original_name, stored_name, file_size)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmtA->bind_param('iissi',
                        $post_id, $admin_id,
                        $origName, $storeName, $size
                    );
                    $stmtA->execute();
                    $stmtA->close();
                }
            }
        }

        /* ---------- redirect on success ---------- */
        if (!$error) {
            header('Location: blog_list.php');
            exit;
        }
    }
}

/*--------------------------------------------------------------
 | 7.  Список вложений (для вывода)
 *-------------------------------------------------------------*/
$attachments = [];
if ($editing) {
    $qAtt = $conn->prepare("SELECT id, original_name FROM blog_attachments WHERE blog_id = ?");
    $qAtt->bind_param('i', $post_id);
    $qAtt->execute();
    $attRes = $qAtt->get_result();
    while ($att = $attRes->fetch_assoc()) {
        $attachments[] = $att;
    }
    $qAtt->close();
}

/*--------------------------------------------------------------
 | 8.  Шаблон
 *-------------------------------------------------------------*/
include __DIR__ . '/../templates/header.php';
?>
<link rel="stylesheet" href="/assets/css/admin_blog_edit.css">

<main class="admin-blog-edit">
    <h1><?= $editing ? 'Редактировать публикацию' : 'Новая публикация' ?></h1>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Заголовок:*<br>
            <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" maxlength="255" required>
        </label>

        <label>Адрес публикации:<br>
            <input type="text" name="slug" value="<?= htmlspecialchars($slug) ?>" maxlength="255">
            <small>Если оставить пустым, будет сформирован автоматически</small>
        </label>

        <label>Краткое описание для поиска:<br>
            <textarea name="short_desc" rows="3" maxlength="500"><?= htmlspecialchars($short_desc) ?></textarea>
        </label>

        <label>Полный текст:*<br>
            <textarea name="full_text" id="full_text" rows="12"><?= htmlspecialchars($full_text) ?></textarea>
        </label>

        <label>Теги (meta keywords, через запятую):<br>
            <input type="text" name="tags" value="<?= htmlspecialchars($tags) ?>" maxlength="255">
        </label>

        <label>Миниатюра:<br>
            <?php if ($thumbnail): ?>
                <img src="/<?= htmlspecialchars($thumbnail) ?>" alt="Обложка публикации" style="max-width:160px;display:block;margin-bottom:.5rem;">
            <?php endif; ?>
            <input type="file" name="thumbnail_file" accept=".jpg,.jpeg,.png,.webp">
        </label>

        <label>Дата публикации:<br>
            <input type="datetime-local" name="publish_date"
                   value="<?= htmlspecialchars(str_replace(' ', 'T', substr($publish_date, 0, 16))) ?>">
        </label>

        <label>Вложения (zip/rar):<br>
            <input type="file" name="attachments[]" multiple accept=".zip,.rar">
        </label>

        <?php if ($attachments): ?>
            <ul>
                <?php foreach ($attachments as $att): ?>
                    <li>
                        <?= htmlspecialchars($att['original_name']) ?>
                        <a class="att-del" href="?id=<?= $post_id ?>&delatt=<?= $att['id'] ?>"
                           title="Удалить вложение">
                            ✕
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <button type="submit">Сохранить</button>
    </form>
</main>



<?php include __DIR__ . '/../templates/footer.php'; ?>
