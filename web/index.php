<?php
require_once __DIR__.'/config.php';
// Получаем мета-теги для страницы "home"
$page = 'home';
$sqlMeta = "SELECT meta_title, meta_description, meta_keywords FROM site_meta WHERE page = ?";
$stmtMeta = $conn->prepare($sqlMeta);
$stmtMeta->bind_param('s', $page);
$stmtMeta->execute();
$resMeta = $stmtMeta->get_result();
// Проверка запроса на успех
if (!$resMeta) {
    error_log("Ошибка запроса meta: " . $conn->error);
}
if ($resMeta && $resMeta->num_rows > 0) {
    $meta = $resMeta->fetch_assoc();
    $page_title       = $meta['meta_title'];
    $page_description = $meta['meta_description'];
    $page_keywords    = $meta['meta_keywords'];
} else {
    // Если нет записи в БД, подставим некие значения по умолчанию
    $page_title       = "Блокнот — Главная";
    $page_description = "Личные заметки, фрагменты кода и найденные решения в одной базе знаний.";
    $page_keywords    = "Блокнот";
}
// Инициализируем переменные статистики
$user_count     = 0;
$today_count    = 0;
$q_count        = 0;
$ans_count      = 0;
$solved_count   = 0;
$unsolved_count = 0;
$canceled_count = 0;
// Получаем общее количество пользователей
$sqlUserCount = "SELECT COUNT(*) AS cnt FROM users";
$stmtUserCount = $conn->prepare($sqlUserCount);
$stmtUserCount->execute();
$resUserCount = $stmtUserCount->get_result();
if ($resUserCount && $row = $resUserCount->fetch_assoc()) {
    $user_count = (int)$row['cnt'];
}
// Получаем общее количество вопросов
$sqlQCount = "SELECT COUNT(*) AS cnt FROM questions";
$stmtQCount = $conn->prepare($sqlQCount);
$stmtQCount->execute();
$resQCount = $stmtQCount->get_result();
if ($resQCount && $row = $resQCount->fetch_assoc()) {
    $q_count = (int)$row['cnt'];
}
// Получаем общее количество ответов
$sqlACount = "SELECT COUNT(*) AS cnt FROM answers";
$stmtACount = $conn->prepare($sqlACount);
$stmtACount->execute();
$resACount = $stmtACount->get_result();
if ($resACount && $row = $resACount->fetch_assoc()) {
    $ans_count = (int)$row['cnt'];
}
// Получаем количество новых пользователей за сегодня
$sqlToday = "SELECT COUNT(*) AS cnt FROM users WHERE DATE(created_at) = CURDATE()";
$stmtToday = $conn->prepare($sqlToday);
$stmtToday->execute();
$resToday = $stmtToday->get_result();
if ($resToday && $row = $resToday->fetch_assoc()) {
    $today_count = (int)$row['cnt'];
}
// Получаем статистику по статусам вопросов
$sqlStatus = "SELECT status, COUNT(*) as cnt FROM questions GROUP BY status";
$stmtStatus = $conn->prepare($sqlStatus);
$stmtStatus->execute();
$resStatus = $stmtStatus->get_result();
while ($rowS = $resStatus->fetch_assoc()) {
    switch ($rowS['status']) {
        case 'solved':
            $solved_count = (int)$rowS['cnt'];
            break;
        case 'unsolved':
            $unsolved_count = (int)$rowS['cnt'];
            break;
        case 'canceled':
            $canceled_count = (int)$rowS['cnt'];
            break;
    }
}
// Статистика для графиков: по месяцам (текущий год)
$currentYear   = date('Y');
$user_monthly  = [];
$q_monthly     = [];
$ans_monthly   = [];
// Получаем данные по месяцам
for ($m = 1; $m <= 12; $m++) {
    // Пользователи
    $sqlU = "SELECT COUNT(*) as cnt FROM users WHERE YEAR(created_at) = ? AND MONTH(created_at) = ?";
    $stmtU = $conn->prepare($sqlU);
    $stmtU->bind_param('ii', $currentYear, $m);
    $stmtU->execute();
    $resU = $stmtU->get_result();
    if ($resU && $rowU = $resU->fetch_assoc()) {
        $user_monthly[] = (int)$rowU['cnt'];
    } else {
        $user_monthly[] = 0;
    }
    // Заметки
    $sqlQ = "SELECT COUNT(*) as cnt FROM questions WHERE YEAR(created_at) = ? AND MONTH(created_at) = ?";
    $stmtQ = $conn->prepare($sqlQ);
    $stmtQ->bind_param('ii', $currentYear, $m);
    $stmtQ->execute();
    $resQ = $stmtQ->get_result();
    if ($resQ && $rowQ = $resQ->fetch_assoc()) {
        $q_monthly[] = (int)$rowQ['cnt'];
    } else {
        $q_monthly[] = 0;
    }
    // Ответы
    $sqlA = "SELECT COUNT(*) as cnt FROM answers WHERE YEAR(created_at) = ? AND MONTH(created_at) = ?";
    $stmtA = $conn->prepare($sqlA);
    $stmtA->bind_param('ii', $currentYear, $m);
    $stmtA->execute();
    $resA = $stmtA->get_result();
    if ($resA && $rowA = $resA->fetch_assoc()) {
        $ans_monthly[] = (int)$rowA['cnt'];
    } else {
        $ans_monthly[] = 0;
    }
}
// Массив подписей месяцев (русские названия)
$months = [
    'Январь','Февраль','Март','Апрель','Май','Июнь',
    'Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'
];
$page_title = 'Блокнот — личная база знаний';
include __DIR__.'/templates/header.php';
?>
<link rel="stylesheet" href="/assets/css/home.css">
<link rel="stylesheet" href="/assets/css/home-original-responsive.css?v=20261107-2">
<div class="original-home-layout">
<div class="semi-transparent-block">
    
    
    <main class="public-home">
        
        <div class="home-content">
            <h1 class="main-heading">Добро пожаловать в Блокнот — Вашу бесплатную базу знаний!</h1>
            <p class="intro-text">
                <strong>Блокнот</strong> — это современная платформа для студентов, программистов и всех,
                кто ищет надёжный способ хранить, структурировать и быстро находить свои Заметки и решения.
            </p>
            <p>
                Наш сервис абсолютно бесплатен, не имеет ограничений по числу вопросов, ответов и вложений,
                а все записи доступны только вам. Мы создаём пространство, где вы сможете легко систематизировать
                собственные заметки, коды и наработки.
            </p>
        </div>
      
<section class="info-blocks">
    
    <div class="info-card mission">
        <h2>Наша миссия</h2>
        <p>
            <strong>Блокнот</strong> создавался как личный «полигон идей»&nbsp;— место, где&nbsp;можно сохранять
            рабочие наработки, быстрые заметки и&nbsp;фрагменты кода, не&nbsp;боясь их&nbsp;потерять в
            бесконечных чатах или разрозненных репозиториях. <br>
            Наша цель&nbsp;— сократить&nbsp;время между появлением мысли и&nbsp;её&nbsp;реальным применением:
            вы&nbsp;меньше ищете, больше творите.
        </p>
        <p>
            Платформа остаётся лёгкой, приватной и&nbsp;быстрой, чтобы поддержать ваш профессиональный рост
            независимо от&nbsp;масштаба задач.
        </p>
    </div>
    
    <div class="info-card about-us">
        <h2>О&nbsp;проекте</h2>
        <p>
            Я&nbsp;— <em>единственный разработчик</em> и&nbsp;самый требовательный пользователь
            Блокнота. Проект родился из&nbsp;ежедневной потребности: сохранять и&nbsp;структурировать
            кусочки кода, фиксировать ошибки и&nbsp;решения, к&nbsp;которым обязательно захочется
            вернуться позже.
        </p>
        <p>
            Каждый релиз&nbsp;— это ответ на&nbsp;реальные боли разработчиков:
            улучшенный поиск, мгновенный Markdown‑превью, вложения «скинул и&nbsp;забыл»,
            лайки/дизлайки для быстрой сортировки полезного и&nbsp;многое другое.
            Всё пишется «вживую», поэтому платформа развивается вместе с вашими запросами.
        </p>
    </div>
    
   <div class="info-card for-whom">
    <h2>Кому пригодится «Блокнот»?</h2>
    <ul>
        <li><strong>Студентам IT-направлений</strong> — для хранения конспектов, лабораторных работ, формул и справочных материалов.</li>
        <li><strong>Молодым разработчикам</strong> — для систематизации сниппетов, шаблонов, типовых решений и обходов ошибок.</li>
        <li><strong>Опытным программистам</strong> — чтобы фиксировать редкие баги, команды CLI, SQL-запросы и нестандартные паттерны.</li>
        <li><strong>Data и ML‑инженерам</strong> — для ведения журнала экспериментов, гипотез, метрик и параметров моделей.</li>
        <li><strong>Исследователям</strong> — для аккумулирования заметок, выводов и результатов тестов в едином пространстве.</li>
        <li><strong>Преподавателям и техническим авторам</strong> — для хранения методических материалов, примеров кода и шаблонов заданий.</li>
        <li><strong>Всем, кто работает с кодом</strong> и хочет иметь персональную, легкоуправляемую базу знаний — под рукой, в один клик.</li>
    </ul>
</div>
    
    <div class="info-card advantages">
    <h2>Почему «Блокнот»?</h2>
    <ul>
        <li><strong>Мгновенный полнотекстовый поиск</strong> — находите нужную заметку по тегу, заголовку или любой части текста за секунды.</li>
        <li><strong>Приватность по умолчанию</strong> — все материалы доступны только вам, без «публичных репозиториев» и лишних рисков.</li>
        <li><strong>Гибкое содержание</strong> — объединяйте текст, код, изображения и файлы в одной заметке.</li>
        <li><strong>Подсветка синтаксиса 20+ языков</strong> — читаемый код без плагинов, прямо в браузере.</li>
        <li><strong>Система статусов и тегов</strong> — для фильтрации черновиков, готовых решений и проблемных кейсов.</li>
        <li><strong>Избранное</strong> — отмечайте наиболее ценные заметки для быстрого доступа.</li>
        <li><strong>Поддержка вложений</strong> — прикрепляйте файлы, архивы, скриншоты, документы.</li>
        <li><strong>Древовидные комментарии</strong> — удобно фиксировать ход мыслей, версию или внутренний changelog.</li>
        <li><strong>Минималистичный интерфейс</strong> — мгновенная загрузка, ничего лишнего, только удобство.</li>
    </ul>
</div>
</section>
        
        <section class="kb-stats-extended">
            <h2>Общая статистика</h2>
            <div class="stat-cards">
                <div class="stat-card">
                    <div class="stat-label">Всего пользователей платформы</div>
                    <div class="stat-value"><?= $user_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Новых пользователей сегодня</div>
                    <div class="stat-value"><?= $today_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Общее количество заметок</div>
                    <div class="stat-value"><?= $q_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Общее количество решений</div>
                    <div class="stat-value"><?= $ans_count ?></div>
                </div>
                <div class="stat-card solved">
                    <div class="stat-label">Количество закрытых заметок</div>
                    <div class="stat-value"><?= $solved_count ?></div>
                </div>
                <div class="stat-card unsolved">
                    <div class="stat-label">Количество открытых заметок</div>
                    <div class="stat-value"><?= $unsolved_count ?></div>
                </div>
                <div class="stat-card canceled">
                    <div class="stat-label">Количество отмененных заметок</div>
                    <div class="stat-value"><?= $canceled_count ?></div>
                </div>
            </div>
        </section>
        
        <section class="monthly-stats">
            <h2>Статистика за год по месяцам</h2>
            
            <div class="stats-grid">
                
                <div class="chart-container">
                    <canvas id="monthStatsChart" data-labels="<?=portfolio_escape(json_encode($months,JSON_UNESCAPED_UNICODE))?>" data-users="<?=portfolio_escape(json_encode($user_monthly))?>" data-notes="<?=portfolio_escape(json_encode($q_monthly))?>" data-answers="<?=portfolio_escape(json_encode($ans_monthly))?>"></canvas>
                </div>
            </div>
        </section>
        
        <section class="call-to-action">
            <h2>Присоединяйтесь к Блокноту!</h2>
            <p>Зарегистрируйтесь прямо сейчас, чтобы получить неограниченный доступ к собственному хранилищу информации.</p>
            <p><a href="/register.php" class="btn-register">Зарегистрироваться</a></p>
        </section>
    </main>
    
</div> 
<?php include __DIR__.'/templates/sidebar.php'; ?>



</div>
<script src="/assets/vendor/chart.umd.min.js" defer></script>
<script src="/assets/js/home-chart.js" defer></script>
<?php include __DIR__.'/templates/footer.php';?>
