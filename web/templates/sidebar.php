<?php
// sidebar.php

if (!isset($conn)) {
    require_once __DIR__ . '/../config.php';
}

$docs = [
    ['url' => 'https://httpd.apache.org/', 'title' => 'Apache', 'desc' => 'Документация веб-сервера Apache.'],
    ['url' => 'https://www.gnu.org/software/bash/', 'title' => 'Bash', 'desc' => 'Командная оболочка Unix/Linux.'],
    ['url' => 'https://coffeescript.org/', 'title' => 'CoffeeScript', 'desc' => 'Язык, компилирующийся в JavaScript.'],
    ['url' => 'https://isocpp.org/', 'title' => 'C++', 'desc' => 'Язык общего назначения с ООП.'],
    ['url' => 'https://learn.microsoft.com/dotnet/csharp/', 'title' => 'C#', 'desc' => 'Язык от Microsoft для .NET.'],
    ['url' => 'https://developer.mozilla.org/docs/Web/CSS', 'title' => 'CSS', 'desc' => 'Язык стилей для веб-страниц.'],
    ['url' => 'https://en.wikipedia.org/wiki/Diff', 'title' => 'Diff', 'desc' => 'Формат различий между файлами.'],
    ['url' => 'https://developer.mozilla.org/docs/Web/HTML', 'title' => 'HTML', 'desc' => 'Язык разметки для веба.'],
    ['url' => 'https://developer.mozilla.org/docs/Web/HTTP', 'title' => 'HTTP', 'desc' => 'Протокол передачи данных.'],
    ['url' => 'https://en.wikipedia.org/wiki/INI_file', 'title' => 'INI', 'desc' => 'Формат конфигурационных файлов.'],
    ['url' => 'https://www.java.com/en/', 'title' => 'Java', 'desc' => 'Объектно-ориентированный язык.'],
    ['url' => 'https://developer.mozilla.org/docs/Web/JavaScript', 'title' => 'JavaScript', 'desc' => 'Скриптовый язык веба.'],
    ['url' => 'https://www.json.org/', 'title' => 'JSON', 'desc' => 'Формат обмена данными.'],
    ['url' => 'https://www.gnu.org/software/make/manual/html_node/Makefile-Basics.html', 'title' => 'Makefile', 'desc' => 'Автоматизация сборки проектов.'],
    ['url' => 'https://www.markdownguide.org/', 'title' => 'Markdown', 'desc' => 'Простой язык разметки.'],
    ['url' => 'https://nginx.org/en/docs/', 'title' => 'Nginx', 'desc' => 'Конфигурация сервера Nginx.'],
    ['url' => 'https://developer.apple.com/library/archive/documentation/Cocoa/Conceptual/ProgrammingWithObjectiveC/Introduction/Introduction.html', 'title' => 'Objective-C', 'desc' => 'Язык от Apple для macOS/iOS.'],
    ['url' => 'https://www.perl.org/docs.html', 'title' => 'Perl', 'desc' => 'Язык для обработки текста и скриптов.'],
    ['url' => 'https://www.php.net/manual/en/', 'title' => 'PHP', 'desc' => 'Серверный язык для веб-разработки.'],
    ['url' => 'https://www.python.org/doc/', 'title' => 'Python', 'desc' => 'Универсальный и популярный язык.'],
    ['url' => 'https://www.ruby-lang.org/en/documentation/', 'title' => 'Ruby', 'desc' => 'Язык с удобным синтаксисом.'],
    ['url' => 'https://www.mysql.com/', 'title' => 'SQL', 'desc' => 'Язык запросов к базам данных.'],
    ['url' => 'https://learn.microsoft.com/en-us/previous-versions//t0aew7h6(v=vs.85)', 'title' => 'VBScript', 'desc' => 'Устаревший скриптовый язык Windows.'],
    ['url' => 'https://developer.mozilla.org/en-US/docs/Glossary/XHTML', 'title' => 'XHTML', 'desc' => 'HTML с правилами синтаксиса XML.'],
    ['url' => 'https://www.w3.org/XML/', 'title' => 'XML', 'desc' => 'Язык разметки для данных.'],
];
?>
<link rel="stylesheet" href="/assets/css/sidebar.css">

<aside class="sidebar">
    <div class="sidebar-section">
        <h3>Справочники по языкам</h3>
        <ul class="docs-list">
            <?php foreach ($docs as $doc): ?>
                <li>
                    <!--noindex-->
                    <a href="<?= htmlspecialchars($doc['url'], ENT_QUOTES, 'UTF-8') ?>"
                       target="_blank"
                       rel="nofollow noopener">
                        <?= htmlspecialchars($doc['title'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <!--/noindex-->
                    <span class="doc-desc">
                        <?= htmlspecialchars($doc['desc'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</aside>
