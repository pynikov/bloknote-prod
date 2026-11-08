<?php
declare(strict_types=1);
ini_set('display_errors','0');
$private=getenv('BLOKNOTE_PRIVATE_CONFIG')?:'/var/www/bloknote_usr/private/bloknote-demo.php';
if(!is_file($private)){http_response_code(503);exit('Демонстрация временно недоступна.');}
try{$settings=require $private;}catch(Throwable $error){error_log('Bloknote configuration unavailable');http_response_code(503);exit('Демонстрация временно недоступна.');}
if(!is_array($settings)){http_response_code(503);exit('Демонстрация временно недоступна.');}
if(!empty($settings['session_path'])&&is_dir($settings['session_path']))session_save_path($settings['session_path']);
require_once __DIR__.'/core/portfolio.php';
mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
try{$conn=new mysqli($settings['db_host'],$settings['db_user'],$settings['db_pass'],$settings['db_name']);$conn->set_charset('utf8mb4');}
catch(Throwable $error){error_log('Bloknote database unavailable');http_response_code(503);exit('Демонстрация временно недоступна.');}
define('UPLOAD_DIR',$settings['upload_dir']);
define('BLOG_UPLOAD_DIR',$settings['blog_upload_dir']);
if(isset($_SESSION['user_id'])){
 $check=$conn->prepare('SELECT username,is_admin,active FROM users WHERE id=?');$check->bind_param('i',$_SESSION['user_id']);$check->execute();$identity=$check->get_result()->fetch_assoc();
 if(!$identity||(int)$identity['active']!==1||!in_array((int)$_SESSION['user_id'],[1,2],true)){
  unset($_SESSION['user_id'],$_SESSION['username'],$_SESSION['is_admin']);
 }else{$_SESSION['username']=$identity['username'];$_SESSION['is_admin']=(int)$identity['is_admin'];}
}
