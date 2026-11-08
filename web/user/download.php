<?php
require_once __DIR__ . '/../config.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

// Получаем и приводим к int
$file_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($file_id <= 0) {
    header('Location: ../user/dashboard.php');
    exit;
}

// Получаем информацию о файле из базы
$stmt = $conn->prepare('
    SELECT original_name, stored_name 
    FROM files 
    WHERE id = ? AND user_id = ?
');
$stmt->bind_param('ii', $file_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    // файл не найден или не принадлежит пользователю
    http_response_code(404); portfolio_page_message(404,'Вложение недоступно','Файл не найден или недоступен для вашего кабинета.','/user/dashboard.php');
}
$file = $res->fetch_assoc();
$stmt->close();

$orig   = $file['original_name'];
$stored = $file['stored_name'];
$downloadRoot = realpath(UPLOAD_DIR);
$file_path = realpath(UPLOAD_DIR . '/' . $stored);
if (!$downloadRoot || !$file_path || !str_starts_with($file_path, $downloadRoot . DIRECTORY_SEPARATOR)) { http_response_code(404); portfolio_page_message(404,'Вложение недоступно','Файл не найден или недоступен для вашего кабинета.','/user/dashboard.php'); }

// Проверяем, что файл физически существует
if (!file_exists($file_path)) {
    http_response_code(404); portfolio_page_message(404,'Вложение недоступно','Файл не найден или недоступен для вашего кабинета.','/user/dashboard.php');
}

// Доп. заголовки (не обязательно, но часто применяют)
header('X-Content-Type-Options: nosniff');

// Отдаём файл с исходным именем
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
// basename() защищает от недобросовестного имени файла (например, "../../../secret").
header('Content-Disposition: attachment; filename="' . rawurlencode(basename($orig)) . '"');
header('Content-Length: ' . filesize($file_path));

// Если файл очень большой — можно заменить на более безопасную передачу:
readfile($file_path);

exit;