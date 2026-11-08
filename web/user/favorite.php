<?php
require_once __DIR__ . '/../config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];  // Приводим user_id к int для безопасности

$qid = isset($_GET['id']) ? (int)$_GET['id'] : 0;  // Проверяем и приводим к целому числу
$return = $_GET['return'] ?? ''; // 'favorites' или ''

// Если ID вопроса некорректен, переходим на дашборд
if ($qid <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Проверяем, что вопрос принадлежит этому пользователю
$stmt = $conn->prepare('SELECT is_favorite FROM questions WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $qid, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    // Вопрос не найден или не принадлежит пользователю
    header('Location: dashboard.php');
    exit;
}

// Получаем текущее состояние избранного
$row = $res->fetch_assoc();
$currentFav = (int)$row['is_favorite'];

// Переключаем (1 -> 0, 0 -> 1)
$newFav = ($currentFav === 1) ? 0 : 1;

// Обновляем в БД
$update = $conn->prepare('UPDATE questions SET is_favorite = ? WHERE id = ? AND user_id = ?');
$update->bind_param('iii', $newFav, $qid, $user_id);
$update->execute();

// Возвращаемся на соответствующую страницу
if ($return === 'favorites') {
    // Если в URL был &return=favorites, идём на избранное
    header('Location: dashboard.php?fav=1');
} else {
    // Иначе обычный дашборд
    header('Location: dashboard.php');
}

exit;
?>