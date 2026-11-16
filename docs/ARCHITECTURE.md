# Архитектура Блокнот.ORG

[Схема платформы](assets/readme-platform-architecture.svg) · [Серверная схема](assets/readme-server-architecture.svg) · [База данных](DATABASE.md)

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер</td><td align="left" valign="top" width="67%">HTML и CSS, нави&shy;гация, формы и график акти&shy;вности.</td></tr>
<tr><td align="left" valign="top" width="33%">Веб-сервер</td><td align="left" valign="top" width="67%">Nginx, публи&shy;чный корень web/ и запрет слу&shy;жебных путей.</td></tr>
<tr><td align="left" valign="top" width="33%">При&shy;ложение</td><td align="left" valign="top" width="67%">PHP 8.3, сессии, права, стра&shy;ницы и серве&shy;рные опе&shy;рации.</td></tr>
<tr><td align="left" valign="top" width="33%">База</td><td align="left" valign="top" width="67%">MySQL 8.0: 15 таблиц, 90 сто&shy;лбцов и 1161 запись в демо&shy;нстра&shy;ционной базе.</td></tr>
<tr><td align="left" valign="top" width="33%">Внешние файлы</td><td align="left" valign="top" width="67%">Нео&shy;бяза&shy;тельные ката&shy;логи вло&shy;жений вне публи&shy;чного корня.</td></tr>
<tr><td align="left" valign="top" width="33%">Сопро&shy;вожде&shy;ние</td><td align="left" valign="top" width="67%">Восста&shy;новле&shy;ние дампа, про&shy;верка состава и запуск при&shy;ложения.</td></tr>
</tbody></table>

## Обработка запросов

<table width="100%"><thead><tr><th width="330" align="left">Поток</th><th width="670" align="left">Обра&shy;ботка</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер → Nginx</td><td align="left" valign="top" width="67%">Стра&shy;ницы и лока&shy;льные ресурсы посту&shy;пают по HTTP/HTTPS.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx → PHP-FPM</td><td align="left" valign="top" width="67%">FastCGI пере&shy;даёт запрос суще&shy;ству&shy;ющему PHP-файлу.</td></tr>
<tr><td align="left" valign="top" width="33%">Конфи&shy;гурация → при&shy;ложение</td><td align="left" valign="top" width="67%">Пара&shy;метры базы, адреса и ката&shy;логов чита&shy;ются из при&shy;ватного файла.</td></tr>
<tr><td align="left" valign="top" width="33%">Сессия → стра&shy;ница</td><td align="left" valign="top" width="67%">Про&shy;веря&shy;ются роль и доступ к собс&shy;твенным записям.</td></tr>
<tr><td align="left" valign="top" width="33%">При&shy;ложение → MySQL</td><td align="left" valign="top" width="67%">Подго&shy;товле&shy;нные запросы полу&shy;чают данные списка и карто&shy;чек.</td></tr>
<tr><td align="left" valign="top" width="33%">Карто&shy;чка → файл</td><td align="left" valign="top" width="67%">Про&shy;верка вла&shy;дельца и пути пре&shy;дше&shy;ствует выдаче байтов.</td></tr>
<tr><td align="left" valign="top" width="33%">Ошибка → ответ</td><td align="left" valign="top" width="67%">Код HTTP сохра&shy;няется; ошибки Nginx и PHP офо&shy;рмля&shy;ются отде&shy;льно.</td></tr>
<tr><td align="left" valign="top" width="33%">Браузер → спра&shy;вочник</td><td align="left" valign="top" width="67%">Внешние ссылки ведут к доку&shy;мента&shy;ции языков без API-инте&shy;грации.</td></tr>
</tbody></table>

## Размещение

Публичный корень — только web/. Приватная конфигурация выбирается переменной BLOKNOTE_PRIVATE_CONFIG. Сессии и необязательные пользовательские вложения находятся вне web/. Внешние API для работы приложения не требуются. Штатных заданий cron и systemd-таймеров нет; страницы обрабатываются по HTTP.

## Конфигурация

<table width="100%"><thead><tr><th width="330" align="left">Пара&shy;метр</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">db_host / db_user / db_pass / db_name</td><td align="left" valign="top" width="67%">Подклю&shy;чение к MySQL.</td></tr>
<tr><td align="left" valign="top" width="33%">base_url</td><td align="left" valign="top" width="67%">Адрес уста&shy;новки для про&shy;верки Origin.</td></tr>
<tr><td align="left" valign="top" width="33%">cookie_secure</td><td align="left" valign="top" width="67%">Признак HTTPS для сесси&shy;онной cookie.</td></tr>
<tr><td align="left" valign="top" width="33%">session_path</td><td align="left" valign="top" width="67%">При&shy;ватный каталог сессий.</td></tr>
<tr><td align="left" valign="top" width="33%">upload_dir / blog_upload_dir</td><td align="left" valign="top" width="67%">Нео&shy;бяза&shy;тельные внешние ката&shy;логи вло&shy;жений.</td></tr>
</tbody></table>

Секретные значения конфигурации не входят в репозиторий. [Инструкция установки](INSTALL.md) содержит пример и команды запуска.
