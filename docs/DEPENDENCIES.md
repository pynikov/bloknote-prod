# Технологии и зависимости

<table width="100%"><thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">PHP</td><td align="left" valign="top" width="67%">8.3.6 · Стра&shy;ницы, сессии, mysqli, DOM и про&shy;верка доступа.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">8.0.46 · 15 таблиц; InnoDB и utf8mb4_0900_ai_ci.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx</td><td align="left" valign="top" width="67%">1.30.6 · FastCGI, публи&shy;чный корень и серве&shy;рные ошибки.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML5 / CSS3</td><td align="left" valign="top" width="67%">Лока&shy;льные ресурсы · Разме&shy;тка, ада&shy;птивные стили и формы.</td></tr>
<tr><td align="left" valign="top" width="33%">JavaScript</td><td align="left" valign="top" width="67%">Лока&shy;льные скрипты · Нави&shy;гация и диа&shy;грамма на главной.</td></tr>
<tr><td align="left" valign="top" width="33%">Chart.js</td><td align="left" valign="top" width="67%">4.5.1 · Годовые пока&shy;затели по месяцам.</td></tr>
<tr><td align="left" valign="top" width="33%">Font Awesome Free</td><td align="left" valign="top" width="67%">6.7.2 · Иконки и лока&shy;льные шрифты.</td></tr>
<tr><td align="left" valign="top" width="33%">Linux</td><td align="left" valign="top" width="67%">Серве&shy;рная среда · Nginx и PHP-FPM.</td></tr>
<tr><td align="left" valign="top" width="33%">Git / GitHub</td><td align="left" valign="top" width="67%">Исхо&shy;дники · История выпуска и про&shy;верки состава.</td></tr>
<tr><td align="left" valign="top" width="33%">Python</td><td align="left" valign="top" width="67%">3.10+; инстру&shy;менты · Ката&shy;логи, контро&shy;льные суммы и HTTP-про&shy;верка.</td></tr>
</tbody></table>

## PHP

Требуются PHP 8.3 и расширения mysqli/mysqlnd, DOM/libxml, mbstring, fileinfo, session и JSON. Composer-пакетов нет. Браузерные библиотеки поставляются локально, установка npm не требуется.

## Инструменты сопровождения

Python 3.10+ и Git используются для генерации каталогов и проверки документации. Сценарии работают со стандартной библиотекой Python; отдельного requirements.txt нет. Node.js нужен только для проверки синтаксиса JavaScript в CI.

## Лицензии

[Полный реестр сторонних компонентов](../THIRD_PARTY_NOTICES.md) содержит источники, версии и тексты лицензий.
