<?php
/**
 * Шапка сайта
 * ─ подключается первой на всех страницах.
 *   (до include‑ов уже должны быть config.php и session_start()).
 *
 * Новое:
 *   • подключение /core/functions.php;
 *   • запуск ob_start('wrap_external_links') —
 *     фильтр завернёт внешние ссылки в <noindex> + rel="nofollow".
 *   • остальной шаблон не изменён функционально.
 */

/* === ОБЯЗАТЕЛЬНО: подключаем общий набор функций === */
require_once $_SERVER['DOCUMENT_ROOT'] . '/core/functions.php';

/* === Запускаем буферизацию вывода с фильтром === */
ob_start('wrap_external_links');

$presentationHome=in_array(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/',['/','/index.php'],true)&&(http_response_code()?:200)===200;
$presentationName='Блокнот.ORG';
$presentationTitle='Блокнот.ORG — заметки и база знаний · демоверсия';
$presentationDescription='Демонстрация Блокнот.ORG: личные заметки, обсуждения, блог и кабинеты. Ранний прототип 2024–2025 годов для портфолио, доступный в режиме просмотра.';
$presentationKeywords='Блокнот.ORG, база знаний, личные заметки, блог, демоверсия, портфолио';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="/assets/css/portfolio.css">
    <title><?= htmlspecialchars($presentationHome?$presentationTitle:($page_title??'Блокнот'),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($presentationHome?$presentationDescription:($page_description??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>">
    <meta name="keywords"    content="<?= htmlspecialchars($presentationHome?$presentationKeywords:($page_keywords??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>">

    <link rel="canonical" href="<?=portfolio_escape(portfolio_canonical_url($portfolioScript,$_GET))?>">
    <!-- Глобальные стили -->
    <link rel="stylesheet" href="/assets/css/header.css?v=20261107-4">
    <link rel="stylesheet" href="/assets/css/common.css">
<link rel="stylesheet" href="/assets/css/footer.css?v=20261107-4">

    <link rel="stylesheet" href="/assets/vendor/fontawesome/css/all.min.css">

    <?php
    /* ---------- динамический favicon & счётчики ---------- */
    if (!empty($conn)) {
        $fav = $conn->query("SELECT meta_title FROM site_meta WHERE page='favicon' LIMIT 1");
        if ($fav && $fav->num_rows) {
            $favicon = $fav->fetch_assoc()['meta_title'];
            if ($favicon) echo '<link rel="icon" href="'.htmlspecialchars($favicon).'">'.PHP_EOL;
        }
        $fav && $fav->close();

        $c = $conn->query("SELECT code FROM site_counters LIMIT 1");
        // Demo does not execute database-provided tracking HTML.
        $c && $c->close();
    }
    ?>
<?php if(!in_array($portfolioScript,['','index.php'],true)): ?><link rel="stylesheet" href="/assets/css/workspace-ui.css?v=20261108-1"><?php endif; ?><link rel="stylesheet" href="/assets/css/demo-rail.css"><script src="/assets/js/demo-rail.js" defer></script><?php if($presentationHome): ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="<?=portfolio_escape($presentationName)?>">
<meta property="og:title" content="<?=portfolio_escape($presentationTitle)?>">
<meta property="og:description" content="<?=portfolio_escape($presentationDescription)?>">
<meta property="og:url" content="<?=portfolio_escape(portfolio_canonical_url('index.php'))?>">
<link rel="stylesheet" href="/assets/css/demo-presentation.css?v=20261108-1">
<script src="/assets/js/demo-presentation.js?v=20261201-notice" defer></script>
<?php endif; ?>
</head>
<body<?= !in_array($portfolioScript,['','index.php'],true)?' class="bn-workspace"':'' ?>>
<?php if($presentationHome): ?>
<dialog id="demo-presentation" aria-modal="false" aria-labelledby="presentation-title" aria-describedby="presentation-description">
 <button type="button" class="presentation-close" data-presentation-close aria-label="Закрыть окно"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
 <p class="presentation-eyebrow">Ранний прототип · 2024–2025</p>
 <h2 id="presentation-title">Блокнот.ORG</h2>
 <p class="presentation-description" id="presentation-description">Сайт сохранён для презентации интерфейсов и возможностей проекта в портфолио.</p>
 <div class="presentation-mode"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><div><strong>Только просмотр</strong><p>Сохранение, удаление и отправка данных отключены.</p></div></div>
 <div class="presentation-actions"><button type="button" class="presentation-action" data-presentation-close>Смотреть сайт</button><a class="presentation-action presentation-secondary" href="/login.php">Кабинеты</a></div>
</dialog>
<?php endif; ?>
<aside class="demo-rail demo-access-bar" aria-label="Демонстрационные кабинеты"><div class="demo-rail__summary"><div class="demo-rail__summary-inner"><div class="demo-rail__status"><b>Демоверсия</b><span>Посмотрите систему изнутри</span></div><button type="button" class="demo-rail__toggle" aria-expanded="false" aria-controls="demo-cabinets-panel"><span>Открыть кабинеты</span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 8 5 5 5-5"/></svg></button></div></div><div class="demo-rail__panel" id="demo-cabinets-panel" hidden><div class="demo-rail__inner"><div class="demo-rail__label"><span class="demo-rail__mark"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><div><strong>Выберите кабинет</strong><small>Без регистрации</small></div></div><div class="demo-rail__actions"><form method="post" action="/login.php" data-demo-login><input type="hidden" name="csrf_token" value="<?= portfolio_escape($_SESSION['csrf_token']) ?>"><input type="hidden" name="role" value="user"><button class="demo-rail__button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg><span>Пользователь</span></button></form><form method="post" action="/login.php" data-demo-login><input type="hidden" name="csrf_token" value="<?= portfolio_escape($_SESSION['csrf_token']) ?>"><input type="hidden" name="role" value="admin"><button class="demo-rail__button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 20 6v6c0 5-5 8-8 9-3-1-8-4-8-9V6Z"/><path d="m8.5 12 2.4 2.4 4.8-5"/></svg><span>Администратор</span></button></form><a class="demo-rail__button" href="/login.php"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="3"/><path d="M8 8h8M8 12h6M8 16h4"/></svg><span>Вход в систему</span></a></div></div></div></aside>

<header class="main-header">
    <div class="container">
        <a href="/index.php" class="logo-text">
            Блокнот<span class="logo-accent">.ORG</span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-burger" aria-label="Меню" role="button" tabindex="0" aria-controls="main-nav" aria-expanded="false">
            <span></span><span></span><span></span>
        </label>

        <nav class="main-nav" id="main-nav">
            <ul>
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <li><a href="/about.php">О нас</a></li>
                    <li><a href="/blog/index.php">Блог&nbsp;разработчика</a></li>
                    <li><a href="/user/dashboard.php">Мои&nbsp;Заметки</a></li>
                    <li><a href="/user/dashboard.php?fav=1">Избранное</a></li>
                    <li><a href="/user/new_question.php">Новая заметка</a></li>
                    <li><a href="/user/notifications.php">Уведомления</a></li>
                    <li><a href="/user/support.php">Поддержка</a></li>
                    <?php if (!empty($_SESSION['is_admin']) && (int)$_SESSION['is_admin'] === 1): ?>
                        <li><a href="/admin/index.php">Админка</a></li>
                    <?php endif; ?>
                    <li><a href="/logout.php">Выйти</a></li>
                <?php else: ?>
                    <li><a href="/index.php">Главная</a></li>
                    <li><a href="/about.php">О нас</a></li>
                    <li><a href="/blog/index.php">Блог&nbsp;разработчика</a></li>
                    <li><a href="/login.php">Войти</a></li>
                    <li><a href="/register.php">О демоверсии</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<div class="page-wrapper">
    <div class="content-wrapper">
        <!-- … контент страниц … -->
