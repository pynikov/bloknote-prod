<?php
declare(strict_types=1);
/** Маршрутизатор локального запуска; публичный корень ограничен каталогом web/. */
$web=realpath(__DIR__.'/../web');
$path=rawurldecode((string)(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/'));
function local_error(int $code): never {
    http_response_code($code);
    header('Content-Type: text/html; charset=UTF-8');header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');
    header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'");
    if (($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')readfile(__DIR__.'/nginx/errors/'.$code.'.html');
    exit;
}
if (!$web || str_contains($path,"\0") || str_contains($path,'\\') || preg_match('~(?:^|/)\.~',$path)) local_error(404);
if (preg_match('~^/(?:config|core|includes|templates|logs|backups|uploads|blog_uploads|private|tests|tools|vendor|__portfolio_errors)(?:/|$)~i',$path))local_error(404);
if (preg_match('~\.(?:sql|log|bak|ini|old|orig|md|sh|py|tar|gz|zip|7z|sqlite|db|env|json|ya?ml)$~i',$path))local_error(404);
if (preg_match('~^/(?:config|db|auth|functions|helpers|header|footer|install|router|compare_environments|fix_hosting_config|fix_permissions|db_test|info|test|import_questions|update_admin_password)\.php$~i',$path))local_error(404);
$length=$_SERVER['CONTENT_LENGTH']??'0';if(ctype_digit($length)&&(int)$length>32768)local_error(413);
if($path==='/logout'){
    $_SERVER['SCRIPT_NAME']='/logout.php';$_SERVER['SCRIPT_FILENAME']=$web.'/logout.php';
    require $web.'/logout.php';return true;
}
$file=realpath($web.$path);
if(!$file || ($file!==$web && !str_starts_with($file,$web.DIRECTORY_SEPARATOR)))local_error(404);
if(is_dir($file)){
    if(!is_file($file.'/index.php'))local_error(404);
    return false;
}
if(!is_file($file))local_error(404);
if(pathinfo($file,PATHINFO_EXTENSION)!=='php' && !in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true))local_error(405);
return false;
