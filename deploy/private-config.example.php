<?php
declare(strict_types=1);
// Скопируйте в .private/config.php и задайте параметры своей базы.
$projectRoot=dirname(__DIR__);
return [
    'db_host' => '127.0.0.1',
    'db_user' => 'bloknote_reader',
    'db_pass' => 'CHANGE_ME',
    'db_name' => 'bloknote_demo',
    'base_url' => 'http://127.0.0.1:8080',
    'cookie_secure' => false,
    'session_path' => $projectRoot.'/.private/sessions',
    'upload_dir' => $projectRoot.'/.private/uploads',
    'blog_upload_dir' => $projectRoot.'/.private/blog-uploads',
];
