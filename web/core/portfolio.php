<?php
declare(strict_types=1);
require_once __DIR__.'/wdsr-attribution.php';

const BLOKNOTE_DEMO = true;
function portfolio_escape(mixed $text): string { return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function portfolio_canonical_url(string $script,array $query=[]): string {
    global $settings;
    $base=$settings['base_url']??'https://bloknote.wdsr.ru';
    if(!is_string($base)||!filter_var($base,FILTER_VALIDATE_URL)||!in_array(strtolower((string)parse_url($base,PHP_URL_SCHEME)),['http','https'],true)||parse_url($base,PHP_URL_USER)!==null||parse_url($base,PHP_URL_PASS)!==null||parse_url($base,PHP_URL_QUERY)!==null||parse_url($base,PHP_URL_FRAGMENT)!==null)$base='https://bloknote.wdsr.ru';
    $script=ltrim($script,'/');
    $path=in_array($script,['','index.php'],true)?'/':'/'.implode('/',array_map('rawurlencode',explode('/',$script)));
    if($script==='blog/view.php'&&isset($query['slug'])&&is_string($query['slug'])&&trim($query['slug'])!=='')$path.='?slug='.rawurlencode(trim($query['slug']));
    return rtrim($base,'/').$path;
}
function portfolio_pagination_pages(int $current,int $total): array {
    $total=max(1,$total);$current=max(1,min($current,$total));
    if($total<=7)return range(1,$total);
    $pages=array_unique(array_merge([1,$total],range(max(1,$current-2),min($total,$current+2))));
    sort($pages);$out=[];$previous=0;
    foreach($pages as $page){if($previous&&$page>$previous+1)$out[]=null;$out[]=$page;$previous=$page;}
    return $out;
}
function portfolio_page_message(int $status,string $title,string $message,string $returnUrl='/'): never {
    global $portfolioScript,$conn;
    http_response_code($status);header('X-Robots-Tag: noindex, nofollow');header('Cache-Control: no-store');
    if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));
    $page_title=$title.' — Блокнот';$page_description=$message;include __DIR__.'/../templates/header.php';
    echo '<main class="portfolio-shell bn-session-page"><section class="bn-session-card"><h1>'.portfolio_escape($title).'</h1><p>'.portfolio_escape($message).'</p><a class="portfolio-button" href="'.portfolio_escape($returnUrl).'">Вернуться к списку</a></section></main>';
    include __DIR__.'/../templates/footer.php';exit;
}
function portfolio_static_message(int $status,string $title,string $message): never {
    while(ob_get_level()>0)ob_end_clean();
    if(!headers_sent()){
        http_response_code($status);header('Content-Type: text/html; charset=UTF-8');header('Cache-Control: no-store');header('X-Robots-Tag: noindex, nofollow');header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: default-src 'none'; style-src 'self'; font-src 'self'; img-src 'self' data:; base-uri 'none'; frame-ancestors 'none'");
    }
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.portfolio_escape($title).' — Блокнот</title><link rel="stylesheet" href="/assets/css/common.css"><link rel="stylesheet" href="/assets/css/header.css"><link rel="stylesheet" href="/assets/css/portfolio.css"><link rel="stylesheet" href="/assets/css/workspace-ui.css?v=20261108-1"></head><body class="bn-workspace"><header class="main-header"><div class="container"><a class="logo-text" href="/">Блокнот<span class="logo-accent">.ORG</span></a></div></header><main class="portfolio-shell bn-session-page"><section class="bn-session-card"><h1>'.portfolio_escape($title).'</h1><p>'.portfolio_escape($message).'</p><div class="bn-session-actions"><a class="portfolio-button" href="/">На главную</a><a class="portfolio-button secondary" href="/login.php">Выбрать кабинет</a></div></section></main>'.wdsr_attribution_html().'</body></html>';
    exit;
}
function portfolio_readonly(): never {
    http_response_code(403);
    header('Cache-Control: no-store');header('X-Robots-Tag: noindex, nofollow');
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=UTF-8');echo json_encode(['success'=>false,'error'=>'demo_read_only','message'=>'Демонстрация доступна только для просмотра.'],JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/html; charset=UTF-8');
        global $portfolioScript,$conn;
        if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));
        $page_title='Режим просмотра — Блокнот';
        include __DIR__.'/../templates/header.php';
        echo '<main class="portfolio-shell bn-session-page"><section class="bn-session-card"><h1>Действие недоступно в демоверсии</h1><p>Сейчас можно просматривать заметки и кабинеты. Сохранение, удаление, загрузка файлов и отправка сообщений пока отключены.</p><div class="bn-session-actions"><a class="portfolio-button" href="/user/dashboard.php">Вернуться к заметкам</a><a class="portfolio-button secondary" href="/">На главную</a></div></section></main>';
        include __DIR__.'/../templates/footer.php';
    }exit;
}
function portfolio_origin_allowed(): bool {
    global $settings;
    $origin=$_SERVER['HTTP_ORIGIN']??'';if($origin==='')return true;
    $expected=parse_url($settings['base_url']??'https://bloknote.wdsr.ru');$actual=parse_url($origin);
    return is_array($actual)&&is_array($expected)&&strtolower($actual['scheme']??'')===strtolower($expected['scheme']??'')&&strtolower($actual['host']??'')===strtolower($expected['host']??'')&&($actual['port']??null)===($expected['port']??null);
}
function portfolio_safe_html(?string $html): string {
    if (!$html) return '';
    $dom=new DOMDocument();$old=libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8"?><html><body>'.$html.'</body></html>',LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);
    $allowed=['p','br','ul','ol','li','blockquote','pre','code','strong','em','b','i','u','s','a','table','thead','tbody','tr','th','td','h2','h3','h4','hr'];
    $danger=['script','style','iframe','object','embed','svg','math','form','input','button','textarea','select','link','meta','base','img'];
    $walk=function(DOMNode $node) use (&$walk,$allowed,$danger):void {
        foreach(iterator_to_array($node->childNodes) as $child){
            if($child instanceof DOMComment){$node->removeChild($child);continue;}
            if(!($child instanceof DOMElement))continue;
            $tag=strtolower($child->tagName);
            if(in_array($tag,$danger,true)){$node->removeChild($child);continue;}
            $walk($child);
            if(!in_array($tag,$allowed,true)){
                while($child->firstChild)$node->insertBefore($child->firstChild,$child);
                $node->removeChild($child);continue;
            }
            $href=$tag==='a'?$child->getAttribute('href'):'';
            foreach(iterator_to_array($child->attributes) as $attr)$child->removeAttribute($attr->name);
            if($tag==='a'){
                $href=preg_replace('/[\x00-\x20\x7f]/u','',$href)??'';
                if(preg_match('~^(?:https?://|/(?!/)|\#)~i',$href))$child->setAttribute('href',$href);
                $child->setAttribute('rel','nofollow noopener noreferrer');
            }
        }
    };
    $body=$dom->getElementsByTagName('body')->item(0);$walk($body);$out='';
    foreach($body->childNodes as $node)$out.=$dom->saveHTML($node);
    libxml_clear_errors();libxml_use_internal_errors($old);return $out;
}

ini_set('display_errors','0');ini_set('log_errors','1');error_reporting(E_ALL);
set_exception_handler(function(Throwable $error):void{error_log('Bloknote request failed: '.get_class($error));portfolio_static_message(500,'Не удалось открыть страницу','Попробуйте ещё раз или откройте нужный раздел с главной страницы.');});
foreach($_GET as $key=>$value){if(!is_string($value)){portfolio_static_message(400,'Некорректный параметр','Откройте страницу из меню или измените параметры поиска.');}}
if(isset($_GET['page'])&&(!ctype_digit($_GET['page'])||(int)$_GET['page']>10000)){portfolio_static_message(400,'Некорректный номер страницы','Выберите страницу с помощью навигации под списком.');}
ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');
session_name('bloknote_portfolio');
if(session_status()===PHP_SESSION_NONE){
 $secureCookie=isset($settings['cookie_secure'])?(bool)$settings['cookie_secure']:true;
 session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secureCookie,'httponly'=>true,'samesite'=>'Lax']);session_start();
}
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'none'; frame-src 'none'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');header('Referrer-Policy: strict-origin-when-cross-origin');header('X-Frame-Options: DENY');
$portfolioPath=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$portfolioScript=ltrim(str_replace('\\','/',$_SERVER['SCRIPT_NAME']??$portfolioPath),'/');
$portfolioMethod=$_SERVER['REQUEST_METHOD']??'GET';
$blocked=['admin/user_action.php','user/delete_file.php','user/favorite.php','user/add_answer.php','blog/like.php','blog/add_comment.php'];
if(in_array($portfolioScript,$blocked,true)||array_intersect(['action','delatt','delete_comment'],array_keys($_GET)))portfolio_readonly();
if(!in_array($portfolioMethod,['GET','HEAD'],true)&&!in_array($portfolioScript,['login.php','logout.php'],true))portfolio_readonly();
if(!in_array($portfolioMethod,['GET','HEAD','POST'],true))portfolio_readonly();
$public=in_array($portfolioScript,['','index.php','about.php','privacy.php','agreement.php'],true);
if(!$public){header('X-Robots-Tag: noindex, nofollow');header('Cache-Control: no-store, private');}
if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));
