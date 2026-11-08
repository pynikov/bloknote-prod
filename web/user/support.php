<?php
/* support.php
 * Единая страница &laquo;Поддержка&raquo; с:
 * – созданием тикетов,
 * – перепиской,
 * – пагинацией по 20 тикетов,
 * – нумерацией &laquo;№&raquo; на странице,
 * – сортировкой от новых к старым,
 * – удалением тикетов (только Администратор).
 * В таблице users должны быть поля: id, username, email, is_admin
 * В config.php уже вызывается session_start().
 */

ini_set('display_errors', 0);      // В продакшене лучше отключить
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php'; // session уже запущена в config.php

/* ---------- Инициализация CSRF-токена (если ещё нет) ---------- */
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ---------- Авторизация ---------- */
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$isAdmin = !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
$user_id = (int)$_SESSION['user_id'];

/* ---------- Обработка POST ---------- */
$errors = [];

// Проверка CSRF для любых POST-действий, где есть action
if (isset($_POST['action'])) {
    $csrfValid = (
        isset($_POST['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    );
    if (!$csrfValid) {
        $errors[] = 'Недопустимый CSRF-токен. Обновите страницу и попробуйте снова.';
    }
}

/* 1. Создание нового тикета */
if (isset($_POST['action']) && $_POST['action'] === 'create_ticket' && empty($errors)) {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($subject === '' || $message === '') {
        $errors[] = 'Заполните тему и сообщение для тикета.';
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO support_tickets (user_id, subject, status) VALUES (?, ?, 'open')"
        );
        $stmt->bind_param('is', $user_id, $subject);
        if ($stmt->execute()) {
            $ticket_id = $stmt->insert_id;
            $stmtMsg = $conn->prepare(
                "INSERT INTO support_messages (ticket_id, user_id, message) VALUES (?, ?, ?)"
            );
            $stmtMsg->bind_param('iis', $ticket_id, $user_id, $message);
            $stmtMsg->execute();
        } else {
            $errors[] = 'Ошибка создания тикета.';
        }
        $stmt->close();
    }
}

/* 2. Добавление сообщения */
if (isset($_POST['action']) && $_POST['action'] === 'add_message' && empty($errors)) {
    $ticket_id = (int)($_POST['ticket_id'] ?? 0);
    $message = trim($_POST['new_message'] ?? '');
    if ($ticket_id <= 0 || $message === '') {
        $errors[] = 'Не указан тикет или пустое сообщение.';
    } else {
        // A support reply belongs to the current account even if a submitted
        // identifier names another account's ticket. Demo writes stay blocked.
        $checkTicket = $conn->prepare(
            'SELECT id FROM support_tickets WHERE id = ? AND user_id = ?'
        );
        $checkTicket->bind_param('ii', $ticket_id, $user_id);
        $checkTicket->execute();
        $ownsTicket = $checkTicket->get_result()->fetch_assoc() !== null;
        $checkTicket->close();
        if (!$ownsTicket) {
            $errors[] = 'Обращение не найдено или недоступно.';
        } else {
            $stmtMsg = $conn->prepare(
                "INSERT INTO support_messages (ticket_id, user_id, message) VALUES (?, ?, ?)"
            );
            $stmtMsg->bind_param('iis', $ticket_id, $user_id, $message);
            if (!$stmtMsg->execute()) {
                $errors[] = 'Ошибка добавления сообщения.';
            }
            $stmtMsg->close();
        }
    }
}

/* 3. Удаление тикета (только Администратор) */
if ($isAdmin && isset($_POST['action']) && $_POST['action'] === 'delete_ticket' && empty($errors)) {
    $ticket_id = (int)$_POST['ticket_id'];
    if ($ticket_id > 0) {
        // Удаляем сообщения
        $stmtDel = $conn->prepare("DELETE FROM support_messages WHERE ticket_id = ?");
        $stmtDel->bind_param('i', $ticket_id);
        $stmtDel->execute();
        $stmtDel->close();

        // Удаляем сам тикет
        $stmtDel2 = $conn->prepare("DELETE FROM support_tickets WHERE id = ?");
        $stmtDel2->bind_param('i', $ticket_id);
        $stmtDel2->execute();
        $stmtDel2->close();
    }
}

/* ---------- Пагинация ---------- */
$ticketsPerPage = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $ticketsPerPage;

/* Сколько всего тикетов? */
if ($isAdmin) {
    // Админ видит все тикеты
    $stmtCount = $conn->prepare("SELECT COUNT(*) AS cnt FROM support_tickets");
} else {
    // Пользователь видит только свои
    $stmtCount = $conn->prepare("SELECT COUNT(*) AS cnt FROM support_tickets WHERE user_id = ?");
    $stmtCount->bind_param('i', $user_id);
}

$stmtCount->execute();
$resCount = $stmtCount->get_result();
$totalTickets = (int)($resCount->fetch_assoc()['cnt']);
$stmtCount->close();

$totalPages = max(1, ceil($totalTickets / $ticketsPerPage));

/* ---------- Выборка тикетов (JOIN users), с учётом роли ---------- */
if ($isAdmin) {
    // Админ видит все тикеты
    $stmtTickets = $conn->prepare("
        SELECT st.*, u.username AS user_name, u.email AS user_email, u.is_admin AS user_is_admin
        FROM support_tickets st
        JOIN users u ON u.id = st.user_id
        ORDER BY st.created_at DESC
        LIMIT ?, ?
    ");
    $stmtTickets->bind_param('ii', $offset, $ticketsPerPage);
} else {
    // Пользователь видит только свои
    $stmtTickets = $conn->prepare("
        SELECT st.*, u.username AS user_name, u.email AS user_email, u.is_admin AS user_is_admin
        FROM support_tickets st
        JOIN users u ON u.id = st.user_id
        WHERE st.user_id = ?
        ORDER BY st.created_at DESC
        LIMIT ?, ?
    ");
    $stmtTickets->bind_param('iii', $user_id, $offset, $ticketsPerPage);
}
$stmtTickets->execute();
$resultTickets = $stmtTickets->get_result();
$tickets = $resultTickets->fetch_all(MYSQLI_ASSOC);
$stmtTickets->close();

/* ---------- Выборка сообщений для этих тикетов ---------- */
$messagesByTicket = [];
if ($tickets) {
    $ticketIds = array_column($tickets, 'id');
    // Безопасно приводим каждый id к int
    $inStr = implode(',', array_map('intval', $ticketIds));

    // Если $inStr пуст, значит нет тикетов. Иначе делаем запрос
    if ($inStr !== '') {
        $sqlMsg = "
            SELECT sm.*, u.username AS user_name, u.email AS user_email, u.is_admin AS user_is_admin
            FROM support_messages sm
            JOIN users u ON u.id = sm.user_id
            WHERE sm.ticket_id IN ($inStr)
            ORDER BY sm.created_at ASC
        ";
        $resMsg = $conn->query($sqlMsg);
        if ($resMsg) {
            while ($m = $resMsg->fetch_assoc()) {
                $messagesByTicket[$m['ticket_id']][] = $m;
            }
        }
    }
}
?>

<?php include __DIR__ . '/../templates/header.php'; ?>
    <link rel="stylesheet" href="/assets/css/support.css">


    <main class="support-page">
        <h1>Поддержка</h1>
        <!-- Добавлен блок-описание ниже заголовка -->
        <p>
            Обращения по работе Блокнота и ответы службы поддержки.
        </p>

        <?php if ($errors): ?>
            <div class="alert error">
                <?php foreach ($errors as $err) echo '<p>'.htmlspecialchars($err).'</p>'; ?>
            </div>
        <?php endif; ?>

        <!-- Создание нового тикета -->
        <section class="new-ticket-section">
            <h2>Новое обращение</h2>
            <form method="post" class="support-form">
                <input type="hidden" name="action" value="create_ticket">
                <!-- CSRF-токен -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <label>Тема:<br><input type="text" name="subject" required></label><br><br>
                <label>Сообщение:<br><textarea name="message" rows="5" cols="50" required></textarea></label><br><br>
                <button type="submit">Отправить</button>
            </form>
        </section>

        <!-- История обращений -->
        <section class="tickets-list-section">
            <h2>История обращений</h2>

            <?php if ($totalTickets === 0): ?>
                <p>Обращений пока нет.</p>
            <?php else: ?>
                <table class="tickets-table">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Тема</th>
                        <th>Автор</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $numOnPage = 0;
                    foreach ($tickets as $t):
                        $numOnPage++;
                        $ticketNumber = $offset + $numOnPage;   // нумерация в таблице
                        $tid = $t['id'];
                        $msgs = $messagesByTicket[$tid] ?? [];

                        // Формируем кликабельную ссылку на email
                        $authorName = $t['user_is_admin'] ? 'Администратор' : htmlspecialchars($t['user_name']);
                        $authorEmailLink = '<a href="mailto:' . htmlspecialchars($t['user_email']) . '">'
                            . htmlspecialchars($t['user_email']) . '</a>';
                        ?>

                        <tr>
                            <td><?= $ticketNumber ?></td>
                            <td><?= htmlspecialchars($t['subject']) ?></td>
                            <td><?= $authorName . ' (' . $authorEmailLink . ')' ?></td>
                            <td><span class="ticket-status <?= $t['status']==='closed'?'closed':'open' ?>"><?= $t['status']==='closed'?'Закрыто':'Открыто' ?></span></td>
                            <td><?= date('Y-m-d H:i', strtotime($t['created_at'])) ?></td>
                            <td>
                                <?php if ($isAdmin): ?>
                                    <form method="post" style="display:inline-block">
                                        <input type="hidden" name="action" value="delete_ticket">
                                        <!-- CSRF-токен -->
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="ticket_id" value="<?= $tid ?>">
                                        <button type="submit" class="bn-danger">Удалить</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Блок переписки -->
                        <tr>
                            <td colspan="6">
                                <details>
                                    <summary>Открыть переписку по тикету №<?= $ticketNumber ?></summary>
                                    <div class="ticket-messages-block">
                                        <?php if (!$msgs): ?>
                                            <p>Нет сообщений.</p>
                                        <?php else: ?>
                                            <?php foreach ($msgs as $m): ?>
                                                <?php
                                                $msgAuthorName = $m['user_is_admin']
                                                    ? 'Администратор'
                                                    : htmlspecialchars($m['user_name']);
                                                $msgAuthorEmailLink = '<a href="mailto:' . htmlspecialchars($m['user_email']) . '">'
                                                    . htmlspecialchars($m['user_email']) . '</a>';
                                                $author = $msgAuthorName . ' (' . $msgAuthorEmailLink . ')';
                                                ?>
                                                <div class="single-message">
                                                    <div class="author-label"><strong><?= $author ?>:</strong></div>
                                                    <div class="message-text">
                                                        <?= nl2br(htmlspecialchars($m['message'])) ?>
                                                    </div>
                                                    <div class="message-date">
                                                        <?= date('d.m.Y H:i', strtotime($m['created_at'])) ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                        <!-- Форма ответа -->
                                        <form method="post" class="add-reply-form">
                                            <input type="hidden" name="action" value="add_message">
                                            <!-- CSRF-токен -->
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                            <input type="hidden" name="ticket_id" value="<?= $tid ?>">
                                            <label>Новое сообщение:<br>
                                                <textarea name="new_message" rows="3" cols="50" required></textarea>
                                            </label><br><br>
                                            <button type="submit">Отправить</button>
                                        </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Пагинация -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">Страницы:
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?= ($p == $page)
                                ? "<strong>$p</strong>"
                                : '<a href="?page='.$p.'">'.$p.'</a>' ?>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
<?php include __DIR__ . '/../templates/footer.php'; ?>
