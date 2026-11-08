<?php
// add_answer.php
require_once __DIR__ . '/../config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// Инициализация user_id
$user_id = (int)$_SESSION['user_id'];

// Получение параметров
$qid = isset($_POST['question_id']) ? (int)$_POST['question_id'] : 0;
$content = $_POST['content'] ?? '';

// Проверка CSRF-токена (если в форме есть <input type="hidden" name="csrf_token" ...>)
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    exit('Неверный CSRF-токен.');
}

// Если question_id некорректен, редирект
if ($qid <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Проверяем, что вопрос принадлежит этому пользователю
$stmt = $conn->prepare('SELECT id FROM questions WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $qid, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    // вопрос не найден или не принадлежит
    header('Location: ../user/dashboard.php');
    exit;
}

// Если контент пустой, перенаправляем на вопрос с ошибкой
if (trim($content) === '') {
    header('Location: view_question.php?id=' . $qid . '&error=empty');
    exit;
}

// Вставляем ответ
$stmt2 = $conn->prepare('
    INSERT INTO answers (question_id, user_id, content, created_at) 
    VALUES (?, ?, ?, NOW())
');
$stmt2->bind_param('iis', $qid, $user_id, $content);
$stmt2->execute();
$stmt2->close();

// Перенаправляем обратно на страницу вопроса
header('Location: view_question.php?id=' . $qid);
exit;