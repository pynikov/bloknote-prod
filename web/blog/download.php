<?php
/**********************************************************************
 * /blog/download.php  –  безопасная отдача вложений + счётчик загрузок
 *********************************************************************/
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();                           // при необходимости можно проверять права

/* ---------- ID файла ------------------------------------------------ */
$file_id = (int)($_GET['id'] ?? 0);
if ($file_id <= 0) {
    http_response_code(400);
    portfolio_page_message(400,'Некорректная ссылка','Откройте публикацию и выберите файл из списка вложений.','/blog/index.php');
}

/* ---------- ищем запись в БД --------------------------------------- */
$stmt = $conn->prepare(
    'SELECT original_name, stored_name
       FROM blog_attachments
      WHERE id = ?
      LIMIT 1'
);
$stmt->bind_param('i', $file_id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || !$res->num_rows) {
    http_response_code(404);
    portfolio_page_message(404,'Файл не найден','Вложение недоступно. Выберите другой материал в блоге.','/blog/index.php');
}

$row        = $res->fetch_assoc();
$origName   = $row['original_name'];
$storedName = $row['stored_name'];
$stmt->close();

/* ---------- строим безопасный путь --------------------------------- */
$uploadsDir = realpath(BLOG_UPLOAD_DIR);
$path       = realpath($uploadsDir . '/' . $storedName);

if (!$uploadsDir || !$path || !str_starts_with($path, $uploadsDir . DIRECTORY_SEPARATOR) || !is_file($path)) {
    http_response_code(404);
    portfolio_page_message(404,'Файл недоступен','Откройте публикацию и выберите доступное вложение.','/blog/index.php');
}

/* ---------- определяем MIME‑тип ------------------------------------ */
$ext  = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
$mime = match ($ext) {
    'zip'       => 'application/zip',
    'rar'       => 'application/vnd.rar',
    'jpg','jpeg'=> 'image/jpeg',
    'png'       => 'image/png',
    'gif'       => 'image/gif',
    default     => 'application/octet-stream',
};

/* ---------- отдаём файл -------------------------------------------- */
header('X-Content-Type-Options: nosniff');
header('Content-Description: File Transfer');
header('Content-Type: ' . $mime);
header(
    'Content-Disposition: attachment; filename="' .
    rawurlencode($origName) . '"'
);
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, no-store, max-age=0');
header('X-Robots-Tag: noindex, nofollow');

$chunk = 8192;
$fp = fopen($path, 'rb');
while (!feof($fp)) {
    echo fread($fp, $chunk);
    flush();
}
fclose($fp);
exit;

