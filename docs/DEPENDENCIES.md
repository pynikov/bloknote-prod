# Технологии и зависимости

<table width="100%"><thead><tr><th width="250" align="left">Технология</th><th width="250" align="left">Версия</th><th width="500" align="left">Применение</th></tr></thead><tbody>
<tr><td align="left" valign="top">PHP</td><td align="right" valign="top">8.3.6</td><td align="left" valign="top">Страницы, сессии, mysqli, DOM и проверка доступа.</td></tr>
<tr><td align="left" valign="top">MySQL</td><td align="right" valign="top">8.0.46</td><td align="left" valign="top">15 таблиц; InnoDB и utf8mb4_0900_ai_ci.</td></tr>
<tr><td align="left" valign="top">Nginx</td><td align="right" valign="top">1.30.6</td><td align="left" valign="top">FastCGI, публичный корень и серверные ошибки.</td></tr>
<tr><td align="left" valign="top">HTML5 / CSS3</td><td align="left" valign="top">Локальные ресурсы</td><td align="left" valign="top">Разметка, адаптивные стили и формы.</td></tr>
<tr><td align="left" valign="top">JavaScript</td><td align="left" valign="top">Локальные скрипты</td><td align="left" valign="top">Навигация и диаграмма на главной.</td></tr>
<tr><td align="left" valign="top">Chart.js</td><td align="right" valign="top">4.5.1</td><td align="left" valign="top">Годовые показатели по месяцам.</td></tr>
<tr><td align="left" valign="top">Font Awesome Free</td><td align="right" valign="top">6.7.2</td><td align="left" valign="top">Иконки и локальные шрифты.</td></tr>
<tr><td align="left" valign="top">Linux</td><td align="left" valign="top">Серверная среда</td><td align="left" valign="top">Nginx и PHP-FPM.</td></tr>
<tr><td align="left" valign="top">Git / GitHub</td><td align="left" valign="top">Исходники</td><td align="left" valign="top">История выпуска и проверки состава.</td></tr>
<tr><td align="left" valign="top">Python</td><td align="left" valign="top">3.10+; инструменты</td><td align="left" valign="top">Каталоги, контрольные суммы и HTTP-проверка.</td></tr>
</tbody></table>

## PHP

Требуются PHP 8.3 и расширения mysqli/mysqlnd, DOM/libxml, mbstring, fileinfo, session и JSON. Composer-пакетов нет. Браузерные библиотеки поставляются локально, установка npm не требуется.

## Инструменты сопровождения

Python 3.10+ и Git используются для генерации каталогов и проверки документации. Сценарии работают со стандартной библиотекой Python; отдельного requirements.txt нет. Node.js нужен только для проверки синтаксиса JavaScript в CI.

## Лицензии

[Полный реестр сторонних компонентов](../THIRD_PARTY_NOTICES.md) содержит источники, версии и тексты лицензий.
