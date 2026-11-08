<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

// Получаем и приводим к int
$file_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($file_id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Находим файл в базе
$stmt = $conn->prepare('
    SELECT id, question_id, stored_name, original_name 
    FROM files 
    WHERE id = ? AND user_id = ?
');
$stmt->bind_param('ii', $file_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    // файл не найден или не принадлежит пользователю
    header('Location: ../user/dashboard.php');
    exit;
}
$file = $res->fetch_assoc();
$stmt->close();

$question_id = $file['question_id'];
$file_path   = UPLOAD_DIR . '/' . $file['stored_name'];

// Удаляем физически файл, если существует
if (file_exists($file_path)) {
    unlink($file_path);
}

// Удаляем запись из базы (подготовленный запрос)
$delStmt = $conn->prepare('DELETE FROM files WHERE id = ?');
$delStmt->bind_param('i', $file_id);
$delStmt->execute();
$delStmt->close();

// Возвращаемся на страницу редактирования
header('Location: edit_question.php?id=' . $question_id);
exit;