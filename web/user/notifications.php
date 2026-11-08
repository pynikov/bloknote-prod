<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php';      // session_start() должен быть внутри config.php

// Инициализация CSRF-токена, если ещё не создан
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ---------- Авторизация ---------- */
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$isAdmin = !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;

/* ---------- Удаление (только для Администратора) ---------- */
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    // Проверяем CSRF-токен
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Если токен не совпадает, можно вывести ошибку или просто не удалять
        // Здесь — мягкий вариант: перенаправляем обратно
        header('Location: notifications.php');
        exit;
    }

    $delID = (int)$_POST['delete_id'];
    if ($delID > 0) {
        $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ?");
        $stmt->bind_param('i', $delID);
        $stmt->execute();
        $stmt->close();
    }

    header('Location: notifications.php');
    exit;
}

/* ---------- Список уведомлений ---------- */
$sql = "SELECT * FROM notifications WHERE is_active = 1 ORDER BY created_at DESC";
$result = $conn->query($sql);

$notifications = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

    <link rel="stylesheet" href="/assets/css/notifications.css">

    <main class="notifications-page">
        <h1>Уведомления</h1>

        <?php if (!$notifications): ?>
            <p>Нет новых уведомлений.</p>
        <?php else: ?>
            <table class="notifications-table">
                <thead>
                <tr>
                    <th>№</th>
                    <th>Заголовок</th>
                    <th>Кто отправил</th>
                    <th>Дата</th>
                    <th>Сообщение</th>
                    <?php if ($isAdmin): ?>
                        <th>Действие</th>
                    <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php $i = 1; foreach ($notifications as $note): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($note['title']) ?></td>
                        <td><?= htmlspecialchars($note['sender'] ?? 'Администратор') ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($note['created_at'])) ?></td>
                        <td class="note-message">
                            <?= nl2br(htmlspecialchars(trim($note['message']))) ?>
                        </td>

                        <?php if ($isAdmin): ?>
                            <td>
                                <form method="post">
                                    <!-- CSRF-токен -->
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int)$note['id'] ?>">
                                    <button type="submit">Удалить</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

<?php include __DIR__ . '/../templates/footer.php'; ?>