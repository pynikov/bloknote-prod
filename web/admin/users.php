<?php
require_once __DIR__ . '/../config.php';

// Проверка авторизации и прав админа
if (!isset($_SESSION['user_id']) || (int)($_SESSION['is_admin'] ?? 0) !== 1) {
    header('Location: ../login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

$error_msg   = '';
$success_msg = '';

// Обработка добавления нового пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // (Опционально) проверить CSRF-токен:
    // if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    //     $error_msg = 'Неверный CSRF-токен.';
    // } else {

    $new_username = trim($_POST['new_username'] ?? '');
    $new_email    = trim($_POST['new_email'] ?? '');
    $new_pass     = $_POST['new_password'] ?? '';

    // (Опционально) Валидация email
    // if ($new_email !== '' && !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
    //     $error_msg = 'Неверный формат email.';
    // }

    if (!$error_msg) {
        if ($new_username === '' || $new_pass === '') {
            $error_msg = 'Имя пользователя и пароль обязательны для нового пользователя.';
        } else {
            // Проверка уникальности username
            $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
            $stmt->bind_param('s', $new_username);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                $error_msg = 'Пользователь с таким именем уже существует.';
            } else {
                $hash = password_hash($new_pass, PASSWORD_BCRYPT);
                $stmt2 = $conn->prepare('
                    INSERT INTO users (username, email, password, is_admin, active)
                    VALUES (?, ?, ?, 0, 1)
                ');
                $stmt2->bind_param('sss', $new_username, $new_email, $hash);

                if ($stmt2->execute()) {
                    $success_msg = 'Новый пользователь добавлен.';
                } else {
                    $error_msg = 'Ошибка при добавлении пользователя.';
                }
                $stmt2->close();
            }
            $stmt->close();
        }
    }
    // } // конец проверки CSRF
}

// Обработка возможных сообщений
if (isset($_GET['error']) && $_GET['error'] === 'admin') {
    $error_msg = 'Нельзя выполнить действие над учетной записью Администратора.';
}

// Получение списка пользователей
$users = [];
$ures = $conn->query('SELECT * FROM users ORDER BY id ASC');
if ($ures) {
    while ($u = $ures->fetch_assoc()) {
        $users[] = $u;
    }
}
$ures->close();
?>

<?php include __DIR__ . '/../templates/header.php'; ?>
    <link rel="stylesheet" href="/assets/css/admin_users.css">

    <main class="admin-users-page">
        <h1>Пользователи</h1>

        <?php if ($error_msg): ?>
            <div class="alert error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <?php if ($success_msg): ?>
            <div class="alert success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>

        <table class="users-table">
            <thead>
            <tr>
                <th>№</th>
                <th>Логин</th>
                <th>Электронная почта</th>
                <th>Статус</th>
                <th>Последний вход</th>
                <th>Действия</th>
            </tr>
            </thead><tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td>
                        <?= htmlspecialchars($u['username']) ?>
                        <?php if ((int)$u['is_admin'] === 1): ?>
                            <strong>(Администратор)</strong>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= ($u['active'] ? 'Активен' : 'Заморожен') ?></td>
                    <td>
                        <?php
                        echo $u['last_login']
                            ? date('d.m.Y H:i', strtotime($u['last_login']))
                            : '-';
                        ?>
                    </td>
                    <td>
                        <?php if ((int)$u['is_admin'] === 1): ?>
                            <!-- Администратора нельзя удалять/замораживать -->
                            -
                        <?php else: ?>
                            <?php if ($u['active']): ?>
                                <a href="user_action.php?id=<?= (int)$u['id'] ?>&action=freeze"
                                   class="btn-link">
                                    Заморозить
                                </a>
                            <?php else: ?>
                                <a href="user_action.php?id=<?= (int)$u['id'] ?>&action=unfreeze"
                                   class="btn-link">
                                    Разморозить
                                </a>
                            <?php endif; ?>
                            <a href="user_action.php?id=<?= (int)$u['id'] ?>&action=delete"
                               class="btn-link">
                                Удалить
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Добавить нового пользователя</h3>
        <form method="post" class="new-user-form">
            <!-- Если хотите защититься от CSRF:
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        -->
            <label>Логин:*
                <input type="text" name="new_username" required>
            </label>
            <br>

            <label>Электронная почта:
                <input type="email" name="new_email">
            </label>
            <br>

            <label>Пароль:*
                <input type="password" name="new_password" required>
            </label>
            <br>

            <button type="submit">Создать пользователя</button>
        </form>
    </main>

<?php include __DIR__ . '/../templates/footer.php'; ?>
