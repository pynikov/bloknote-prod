<?php
require_once __DIR__ . '/../config.php';

// Проверяем, что админ
if (!isset($_SESSION['user_id']) || (int)($_SESSION['is_admin'] ?? 0) !== 1) {
    header('Location: ../login.php');
    exit;
}

// Приводим $uid к int
$uid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = $_GET['action'] ?? '';

if ($uid <= 0 || !in_array($action, ['freeze', 'unfreeze', 'delete'], true)) {
    header('Location: users.php');
    exit;
}

// Не даем воздействовать на Администратора
$stmtCheck = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmtCheck->bind_param('i', $uid);
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();
$userRow  = $resCheck->fetch_assoc();
$stmtCheck->close();

if ($userRow && (int)$userRow['is_admin'] === 1) {
    // Нельзя заморозить/удалить админа
    header('Location: users.php?error=admin');
    exit;
}

// Выполняем действие
if ($action === 'freeze') {
    // UPDATE users SET active=0 WHERE id=?
    $stmt = $conn->prepare("UPDATE users SET active=0 WHERE id=?");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $stmt->close();

} elseif ($action === 'unfreeze') {
    // UPDATE users SET active=1 WHERE id=?
    $stmt = $conn->prepare("UPDATE users SET active=1 WHERE id=?");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $stmt->close();

} elseif ($action === 'delete') {
    // 1. Удаляем файлы (физически и из БД)
    $stmtFiles = $conn->prepare("SELECT stored_name FROM files WHERE user_id=?");
    $stmtFiles->bind_param('i', $uid);
    $stmtFiles->execute();
    $resFiles = $stmtFiles->get_result();
    while ($f = $resFiles->fetch_assoc()) {
        $path = UPLOAD_DIR . '/' . $f['stored_name'];
        if (file_exists($path)) {
            unlink($path);
        }
    }
    $stmtFiles->close();

    $stmtDelFiles = $conn->prepare("DELETE FROM files WHERE user_id=?");
    $stmtDelFiles->bind_param('i', $uid);
    $stmtDelFiles->execute();
    $stmtDelFiles->close();

    // 2. Удаляем answers
    $stmtDelAns = $conn->prepare("DELETE FROM answers WHERE user_id=?");
    $stmtDelAns->bind_param('i', $uid);
    $stmtDelAns->execute();
    $stmtDelAns->close();

    // 3. Удаляем questions
    $stmtDelQ = $conn->prepare("DELETE FROM questions WHERE user_id=?");
    $stmtDelQ->bind_param('i', $uid);
    $stmtDelQ->execute();
    $stmtDelQ->close();

    // 4. Удаляем самого пользователя
    $stmtDelU = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmtDelU->bind_param('i', $uid);
    $stmtDelU->execute();
    $stmtDelU->close();
}

// Возвращаемся на users.php
header('Location: users.php');
exit;