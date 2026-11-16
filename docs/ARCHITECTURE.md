# Архитектура Блокнот.ORG

[Схема платформы](assets/readme-platform-architecture.svg) · [Серверная схема](assets/readme-server-architecture.svg) · [База данных](DATABASE.md)

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер</td><td align="left" valign="top" width="67%">HTML и CSS,<wbr> нави<wbr>гация,<wbr> формы и график акти<wbr>вности.</td></tr>
<tr><td align="left" valign="top" width="33%">Веб-сервер</td><td align="left" valign="top" width="67%">Nginx,<wbr> публи<wbr>чный корень web/ и запрет слу<wbr>жебных путей.</td></tr>
<tr><td align="left" valign="top" width="33%">При<wbr>ложение</td><td align="left" valign="top" width="67%">PHP 8.3,<wbr> сессии,<wbr> права,<wbr> стра<wbr>ницы и серве<wbr>рные опе<wbr>рации.</td></tr>
<tr><td align="left" valign="top" width="33%">База</td><td align="left" valign="top" width="67%">MySQL 8.0: 15 таблиц,<wbr> 90 сто<wbr>лбцов и 1161 запись в демо<wbr>нстра<wbr>ционной базе.</td></tr>
<tr><td align="left" valign="top" width="33%">Внешние файлы</td><td align="left" valign="top" width="67%">Нео<wbr>бяза<wbr>тельные ката<wbr>логи вло<wbr>жений вне публи<wbr>чного корня.</td></tr>
<tr><td align="left" valign="top" width="33%">Сопро<wbr>вожде<wbr>ние</td><td align="left" valign="top" width="67%">Восста<wbr>новле<wbr>ние дампа,<wbr> про<wbr>верка состава и запуск при<wbr>ложения.</td></tr>
</tbody></table>

## Обработка запросов

<table width="100%"><thead><tr><th width="330" align="left">Поток</th><th width="670" align="left">Обра<wbr>ботка</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер → Nginx</td><td align="left" valign="top" width="67%">Стра<wbr>ницы и лока<wbr>льные ресурсы посту<wbr>пают по HTTP/<wbr>HTTPS.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx → PHP-<wbr>FPM</td><td align="left" valign="top" width="67%">Fast<wbr>CGI пере<wbr>даёт запрос суще<wbr>ству<wbr>ющему PHP-файлу.</td></tr>
<tr><td align="left" valign="top" width="33%">Конфи<wbr>гурация → при<wbr>ложение</td><td align="left" valign="top" width="67%">Пара<wbr>метры базы,<wbr> адреса и ката<wbr>логов чита<wbr>ются из при<wbr>ватного файла.</td></tr>
<tr><td align="left" valign="top" width="33%">Сессия → стра<wbr>ница</td><td align="left" valign="top" width="67%">Про<wbr>веря<wbr>ются роль и доступ к собс<wbr>твенным записям.</td></tr>
<tr><td align="left" valign="top" width="33%">При<wbr>ложение → MySQL</td><td align="left" valign="top" width="67%">Подго<wbr>товле<wbr>нные запросы полу<wbr>чают данные списка и карто<wbr>чек.</td></tr>
<tr><td align="left" valign="top" width="33%">Карто<wbr>чка → файл</td><td align="left" valign="top" width="67%">Про<wbr>верка вла<wbr>дельца и пути пре<wbr>дше<wbr>ствует выдаче байтов.</td></tr>
<tr><td align="left" valign="top" width="33%">Ошибка → ответ</td><td align="left" valign="top" width="67%">Код HTTP сохра<wbr>няется; ошибки Nginx и PHP офо<wbr>рмля<wbr>ются отде<wbr>льно.</td></tr>
<tr><td align="left" valign="top" width="33%">Браузер → спра<wbr>вочник</td><td align="left" valign="top" width="67%">Внешние ссылки ведут к доку<wbr>мента<wbr>ции языков без API-инте<wbr>грации.</td></tr>
</tbody></table>

## Размещение

Публичный корень — только web/. Приватная конфигурация выбирается переменной BLOKNOTE_PRIVATE_CONFIG. Сессии и необязательные пользовательские вложения находятся вне web/. Внешние API для работы приложения не требуются. Штатных заданий cron и systemd-таймеров нет; страницы обрабатываются по HTTP.

## Конфигурация

<table width="100%"><thead><tr><th width="330" align="left">Пара<wbr>метр</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">db_<wbr>host / db_<wbr>user / db_<wbr>pass / db_<wbr>name</td><td align="left" valign="top" width="67%">Подклю<wbr>чение к MySQL.</td></tr>
<tr><td align="left" valign="top" width="33%">base_<wbr>url</td><td align="left" valign="top" width="67%">Адрес уста<wbr>новки для про<wbr>верки Origin.</td></tr>
<tr><td align="left" valign="top" width="33%">cookie_<wbr>secure</td><td align="left" valign="top" width="67%">Признак HTTPS для сесси<wbr>онной cookie.</td></tr>
<tr><td align="left" valign="top" width="33%">sessi<wbr>on_<wbr>path</td><td align="left" valign="top" width="67%">При<wbr>ватный каталог сессий.</td></tr>
<tr><td align="left" valign="top" width="33%">upload_<wbr>dir / blog_<wbr>upload_<wbr>dir</td><td align="left" valign="top" width="67%">Нео<wbr>бяза<wbr>тельные внешние ката<wbr>логи вло<wbr>жений.</td></tr>
</tbody></table>

Секретные значения конфигурации не входят в репозиторий. [Инструкция установки](INSTALL.md) содержит пример и команды запуска.
