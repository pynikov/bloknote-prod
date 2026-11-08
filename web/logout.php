<?php
require_once __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!portfolio_origin_allowed()){portfolio_static_message(403,'Запрос не разрешён','Источник запроса не разрешён.');}
 $token=$_POST['csrf_token']??null;
 if(!is_string($token)||!hash_equals($_SESSION['csrf_token'],$token)){portfolio_static_message(403,'Обновите страницу выхода','Не удалось проверить запрос выхода.');}
 $_SESSION=[];
 $params=session_get_cookie_params();setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>$params['path'],'secure'=>$params['secure'],'httponly'=>true,'samesite'=>'Lax']);session_destroy();
 header('Location: /',true,303);exit;
}
$page_title='Выход из демонстрации — Блокнот';include __DIR__.'/templates/header.php';
?><main class="portfolio-shell bn-session-page"><section class="bn-session-card"><h1>Выйти из кабинета?</h1><p>После выхода вы сможете выбрать другой демонстрационный кабинет.</p><div class="bn-session-actions"><form method="post" data-demo-logout><input type="hidden" name="csrf_token" value="<?=portfolio_escape($_SESSION['csrf_token'])?>"><button class="portfolio-button">Выйти</button></form><a class="portfolio-button secondary" href="<?=!empty($_SESSION['is_admin'])?'/admin/index.php':'/user/dashboard.php'?>">Продолжить просмотр</a></div></section></main><?php include __DIR__.'/templates/footer.php';?>
