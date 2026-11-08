<?php

require_once __DIR__ . '/../config.php'; // <-- Убедитесь, что здесь правильно указан путь к вашему config

// -- Если нужно, определите константу для каталога с загруженными файлами:

if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

/********************************************************************
 * 1) Обработка удаления (question + его вложения) в этом же файле  *
 ********************************************************************/
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    // Получаем id вопроса из GET
    $qid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($qid > 0) {
        // Проверим, что вопрос действительно принадлежит текущему пользователю
        $stmtQ = $conn->prepare("SELECT id FROM questions WHERE id = ? AND user_id = ?");
        $stmtQ->bind_param("ii", $qid, $user_id);
        $stmtQ->execute();
        $resQ = $stmtQ->get_result();
        $stmtQ->close();

        if ($resQ && $resQ->num_rows > 0) {
            // 1) Удаляем физические файлы с диска, если они есть
            $stmtF = $conn->prepare("SELECT stored_name FROM files WHERE question_id = ?");
            $stmtF->bind_param("i", $qid);
            $stmtF->execute();
            $resF = $stmtF->get_result();
            $stmtF->close();

            if ($resF && $resF->num_rows > 0) {
                while ($f = $resF->fetch_assoc()) {
                    $storedName = $f['stored_name'];
                    if (!empty($storedName)) {
                        $filePath = UPLOAD_DIR . '/' . $storedName;
                        if (is_file($filePath)) {
                            unlink($filePath); // удаляем файл
                        }
                    }
                }
            }

            // 2) Удаляем записи о файлах из таблицы files
            $stmtDelF = $conn->prepare("DELETE FROM files WHERE question_id = ?");
            $stmtDelF->bind_param("i", $qid);
            $stmtDelF->execute();
            $stmtDelF->close();

            // 3) Удаляем сам вопрос из таблицы questions
            $stmtDelQ = $conn->prepare("DELETE FROM questions WHERE id = ? AND user_id = ?");
            $stmtDelQ->bind_param("ii", $qid, $user_id);
            $stmtDelQ->execute();
            $stmtDelQ->close();
        }
    }
    // После всего — редирект на список (чтобы не оставаться на ?action=delete)
    header('Location: dashboard.php');
    exit;
}

/*************************************************
 * 2) Логика фильтров, пагинации и выборки данных
 *************************************************/
$filter_text     = trim($_GET['q']       ?? '');
$filter_category = trim($_GET['cat']     ?? '');
$filter_status   = trim($_GET['status']  ?? '');
$filter_from     =       $_GET['from']   ?? '';
$filter_to       =       $_GET['to']     ?? '';

$fav_param      = $_GET['fav'] ?? '0'; // '0' или '1'
$favorites_mode = ($fav_param === '1');

// A short fixed page keeps the demonstration usable on mobile screens.
$per_page = 10;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;

// Условия для WHERE
$conditions = [];
$types = '';
$params = [];

// Всегда выбираем Заметки текущего пользователя
$conditions[] = 'user_id = ?';
$types       .= 'i';
$params[]     = $user_id;

if ($favorites_mode) {
    $conditions[] = 'is_favorite = 1';
}

if ($filter_text !== '') {
    $conditions[] = '(title LIKE ? OR description LIKE ?)';
    $types       .= 'ss';
    $like         = "%{$filter_text}%";
    $params[]     = $like;
    $params[]     = $like;
}

if ($filter_category !== '') {
    $conditions[] = 'category LIKE ?';
    $types       .= 's';
    $params[]     = "%{$filter_category}%";
}

if ($filter_status !== '') {
    $conditions[] = 'status = ?';
    $types       .= 's';
    $params[]     = $filter_status;
}

if ($filter_from !== '') {
    $conditions[] = 'DATE(created_at) >= ?';
    $types       .= 's';
    $params[]     = $filter_from;
}

if ($filter_to !== '') {
    $conditions[] = 'DATE(created_at) <= ?';
    $types       .= 's';
    $params[]     = $filter_to;
}

$where_sql = implode(' AND ', $conditions);

// 1) Считаем общее кол-во
$sqlCount = "SELECT COUNT(*) AS cnt FROM questions";
if ($where_sql !== '') {
    $sqlCount .= " WHERE $where_sql";
}
$stmtCount = $conn->prepare($sqlCount);
if ($types !== '') {
    $stmtCount->bind_param($types, ...$params);
}
$stmtCount->execute();
$resCount   = $stmtCount->get_result();
$total_rows = $resCount ? (int)$resCount->fetch_assoc()['cnt'] : 0;
$stmtCount->close();

$total_pages = max(1, ceil($total_rows / $per_page));

// 2) Основная выборка
$sqlMain = "
    SELECT
        id,
        title,
        category,
        status,
        DATE_FORMAT(created_at, '%d.%m.%Y %H:%i') AS created_fmt,
        is_favorite
    FROM questions
";
if ($where_sql !== '') {
    $sqlMain .= " WHERE $where_sql";
}
$sqlMain .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";

$finalTypes  = $types . 'ii';
$finalParams = array_merge($params, [$per_page, $offset]);

$stmtMain = $conn->prepare($sqlMain);
$stmtMain->bind_param($finalTypes, ...$finalParams);
$stmtMain->execute();
$result = $stmtMain->get_result();
$stmtMain->close();

/* Список категорий (для селекта) */
$catSql = "
    SELECT DISTINCT category
    FROM questions
    WHERE user_id = ?
      AND category <> ''
    ORDER BY category
";
$stmtCat = $conn->prepare($catSql);
$stmtCat->bind_param('i', $user_id);
$stmtCat->execute();
$catRes = $stmtCat->get_result();
$stmtCat->close();

$categories = [];
if ($catRes) {
    while ($row = $catRes->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

/* Список статусов */
$available_statuses = [
    ''         => 'Все статусы',
    'unsolved' => 'Не решено',
    'solved'   => 'Решено',
    'canceled' => 'Отменено'
];

/*****************************************
 * 3) Шаблон (HTML) — вывод страницы
 *****************************************/
include __DIR__ . '/../templates/header.php';
?>
    <link rel="stylesheet" href="/assets/css/dashboard.css">

    <main class="dashboard">
        <h1>Мои заметки</h1>

        <!-- Форма фильтрации -->
        <form method="get" class="filter-form">
            <input type="hidden" name="fav" value="<?= $favorites_mode?'1':'0' ?>">
            <input
                    class="search-input"
                    type="text"
                    name="q"
                    placeholder="Поиск по заметкам" aria-label="Поиск по заметкам"
                    value="<?= htmlspecialchars($filter_text) ?>"
            >

            <select name="cat" aria-label="Категория заметки">
                <option value="">Все категории</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>"
                        <?= $filter_category === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" aria-label="Статус заметки">
                <?php foreach ($available_statuses as $st_val => $st_label): ?>
                    <option value="<?= $st_val ?>"
                        <?= $filter_status === $st_val ? 'selected' : '' ?>>
                        <?= $st_label ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="date-range">
                <span>с</span>
                <input type="date" name="from" aria-label="Дата начала периода" value="<?= htmlspecialchars($filter_from) ?>">
                <span>по</span>
                <input type="date" name="to" aria-label="Дата окончания периода" value="<?= htmlspecialchars($filter_to) ?>">
            </div>

            <button type="submit">Фильтр</button>

            <button type="submit" name="fav" value="<?= $favorites_mode ? '0' : '1' ?>">
                <?= $favorites_mode ? 'Все' : 'Избранное' ?>
            </button>
        </form>

        <!-- Таблица вопросов -->
        <table class="questions-table">
            <thead>
            <tr>
                <th>№</th>
                <th>Избранное</th>
                <th>Дата</th>
                <th>Категория</th>
                <th>Заметка</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php
                $row_num = $offset + 1;
                while ($q = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="center"><?= $row_num++ ?></td>
                        <td class="center">
                            <?php if ($q['is_favorite']): ?>
                                <a href="favorite.php?id=<?= $q['id'] ?>&return=dashboard" title="Убрать из избранного">
                                    <i class="fa-solid fa-star fav-icon fav"></i>
                                </a>
                            <?php else: ?>
                                <a href="favorite.php?id=<?= $q['id'] ?>&return=dashboard" title="Добавить в избранное">
                                    <i class="fa-regular fa-star fav-icon notfav"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td><?= $q['created_fmt'] ?></td>
                        <td><?= htmlspecialchars($q['category']) ?></td>
                        <td>
                            <a href="view_question.php?id=<?= $q['id'] ?>">
                                <?= htmlspecialchars($q['title']) ?>
                            </a>
                        </td>
                        <td>
                            <?php
                            switch ($q['status']) {
                                case 'solved':
                                    echo '<span class="status solved">Решено</span>';
                                    break;
                                case 'canceled':
                                    echo '<span class="status canceled">Отменено</span>';
                                    break;
                                default:
                                    echo '<span class="status unsolved">Не решено</span>';
                            }
                            ?>
                        </td>
                        <td class="center">
                            <!-- Удаление в том же файле ?action=delete&id=... -->
                            <a class="delete-btn"
                               href="dashboard.php?action=delete&id=<?= $q['id'] ?>">
                                Удалить
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">Заметок пока нет.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <!-- Пагинация -->
        <?php if ($total_pages > 1): ?>
            <nav class="pagination">
                <?php foreach (portfolio_pagination_pages($page,(int)$total_pages) as $p): ?>
                    <?php if($p===null): ?><span class="pagination-gap" aria-hidden="true">…</span><?php continue; endif; ?>
                    <?php
                    $params = $_GET;
                    $params['page'] = $p;
                    $link = 'dashboard.php?' . http_build_query($params);
                    $cls  = ($p == $page) ? 'current' : '';
                    ?>
                    <a href="<?= portfolio_escape($link) ?>" class="<?= $cls ?>">
                        <?= $p ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </main>

<?php include __DIR__ . '/../templates/footer.php'; ?>
