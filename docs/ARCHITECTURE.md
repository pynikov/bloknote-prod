# Архитектура Блокнот.ORG

[Схема платформы](assets/readme-platform-architecture.svg) · [Серверная схема](assets/readme-server-architecture.svg) · [База данных](DATABASE.md)

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">Браузер</td><td align="left" valign="top">HTML и CSS, навигация, формы и график активности.</td></tr>
<tr><td align="left" valign="top">Веб-сервер</td><td align="left" valign="top">Nginx, публичный корень web/ и запрет служебных путей.</td></tr>
<tr><td align="left" valign="top">Приложение</td><td align="left" valign="top">PHP 8.3, сессии, права, страницы и серверные операции.</td></tr>
<tr><td align="left" valign="top">База</td><td align="left" valign="top">MySQL 8.0: 15 таблиц, 90 столбцов и 1161 запись в демонстрационной базе.</td></tr>
<tr><td align="left" valign="top">Внешние файлы</td><td align="left" valign="top">Необязательные каталоги вложений вне публичного корня.</td></tr>
<tr><td align="left" valign="top">Сопровождение</td><td align="left" valign="top">Восстановление дампа, проверка состава и запуск приложения.</td></tr>
</tbody></table>

## Обработка запросов

<table width="100%"><thead><tr><th width="330" align="left">Поток</th><th width="670" align="left">Обработка</th></tr></thead><tbody>
<tr><td align="left" valign="top">Браузер → Nginx</td><td align="left" valign="top">Страницы и локальные ресурсы поступают по HTTP/HTTPS.</td></tr>
<tr><td align="left" valign="top">Nginx → PHP-FPM</td><td align="left" valign="top">FastCGI передаёт запрос существующему PHP-файлу.</td></tr>
<tr><td align="left" valign="top">Конфигурация → приложение</td><td align="left" valign="top">Параметры базы, адреса и каталогов читаются из приватного файла.</td></tr>
<tr><td align="left" valign="top">Сессия → страница</td><td align="left" valign="top">Проверяются роль и доступ к собственным записям.</td></tr>
<tr><td align="left" valign="top">Приложение → MySQL</td><td align="left" valign="top">Подготовленные запросы получают данные списка и карточек.</td></tr>
<tr><td align="left" valign="top">Карточка → файл</td><td align="left" valign="top">Проверка владельца и пути предшествует выдаче байтов.</td></tr>
<tr><td align="left" valign="top">Ошибка → ответ</td><td align="left" valign="top">Код HTTP сохраняется; ошибки Nginx и PHP оформляются отдельно.</td></tr>
<tr><td align="left" valign="top">Браузер → справочник</td><td align="left" valign="top">Внешние ссылки ведут к документации языков без API-интеграции.</td></tr>
</tbody></table>

## Размещение

Публичный корень — только web/. Приватная конфигурация выбирается переменной BLOKNOTE_PRIVATE_CONFIG. Сессии и необязательные пользовательские вложения находятся вне web/. Внешние API для работы приложения не требуются. Штатных заданий cron и systemd-таймеров нет; страницы обрабатываются по HTTP.

## Конфигурация

<table width="100%"><thead><tr><th width="330" align="left">Параметр</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">db_host / db_user / db_pass / db_name</td><td align="left" valign="top">Подключение к MySQL.</td></tr>
<tr><td align="left" valign="top">base_url</td><td align="left" valign="top">Адрес установки для проверки Origin.</td></tr>
<tr><td align="left" valign="top">cookie_secure</td><td align="left" valign="top">Признак HTTPS для сессионной cookie.</td></tr>
<tr><td align="left" valign="top">session_path</td><td align="left" valign="top">Приватный каталог сессий.</td></tr>
<tr><td align="left" valign="top">upload_dir / blog_upload_dir</td><td align="left" valign="top">Необязательные внешние каталоги вложений.</td></tr>
</tbody></table>

Секретные значения конфигурации не входят в репозиторий. [Инструкция установки](INSTALL.md) содержит пример и команды запуска.
