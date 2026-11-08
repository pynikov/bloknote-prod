<?php
require_once __DIR__.'/config.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!portfolio_origin_allowed()){portfolio_static_message(403,'Запрос не разрешён','Источник запроса не разрешён.');}
 $csrf=$_POST['csrf_token']??null;$role=$_POST['role']??null;
 if(!is_string($csrf)||!hash_equals($_SESSION['csrf_token'],$csrf)||!is_string($role)||!in_array($role,['user','admin'],true)){
  http_response_code(400);$error='Не удалось открыть демонстрацию. Обновите страницу и выберите роль.';
 }else{
  $demoId=$role==='admin'?2:1;
  $statement=$conn->prepare('SELECT id,username,is_admin FROM users WHERE id=? AND active=1');$statement->bind_param('i',$demoId);$statement->execute();$demo=$statement->get_result()->fetch_assoc();
  if(!$demo){http_response_code(503);$error='Демонстрация временно недоступна.';}
  else{session_regenerate_id(true);$_SESSION['user_id']=(int)$demo['id'];$_SESSION['username']=$demo['username'];$_SESSION['is_admin']=(int)$demo['is_admin'];$_SESSION['csrf_token']=bin2hex(random_bytes(32));header('Location: '.($role==='admin'?'/admin/index.php':'/user/dashboard.php'),true,303);exit;}
 }
}
$page_title='Демонстрация — Блокнот';$page_description='Учебные кабинеты Блокнота: заметки, ответы и административный просмотр.';
include __DIR__.'/templates/header.php';
?>
<main class="portfolio-shell"><h1>Выберите демонстрационный кабинет</h1><p>Все данные вымышленные. Можно изучать страницы, фильтры и формы; сохранять, удалять и загружать файлы нельзя.</p>
<?php if($error):?><p role="alert"><?=portfolio_escape($error)?></p><?php endif;?>
<div class="portfolio-grid"><section class="portfolio-role"><h2>Пользователь</h2><p>Личные заметки, категории и статусы, ответы, избранное, вложения и обращения в поддержку.</p><form method="post" data-demo-login><input type="hidden" name="csrf_token" value="<?=portfolio_escape($_SESSION['csrf_token'])?>"><input type="hidden" name="role" value="user"><button class="portfolio-button">Открыть кабинет</button></form></section><section class="portfolio-role"><h2>Администратор</h2><p>Обзор пользователей, публикаций блога, настроек и обращений. Административные изменения также отключены.</p><form method="post" data-demo-login><input type="hidden" name="csrf_token" value="<?=portfolio_escape($_SESSION['csrf_token'])?>"><input type="hidden" name="role" value="admin"><button class="portfolio-button">Открыть кабинет</button></form></section></div><p><a href="/">Вернуться к описанию проекта</a></p></main>
<?php include __DIR__.'/templates/footer.php';?>
