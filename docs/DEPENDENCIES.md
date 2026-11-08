# Технологии и зависимости

<table width="100%"><thead><tr><th align="left" width="220">Технология</th><th align="left" width="220">Версия</th><th align="left" width="560">Применение</th></tr></thead><tbody>
<tr><td>PHP</td><td>8.3.6</td><td>Страницы, сессии, mysqli, DOM и проверка доступа.</td></tr>
<tr><td>MySQL</td><td>8.0.46</td><td>15 таблиц; InnoDB и utf8mb4_0900_ai_ci.</td></tr>
<tr><td>Nginx</td><td>1.30.6</td><td>FastCGI, публичный корень и серверные ошибки.</td></tr>
<tr><td>HTML5 / CSS3</td><td>Локальные ресурсы</td><td>Разметка, адаптивные стили и формы.</td></tr>
<tr><td>JavaScript</td><td>Локальные скрипты</td><td>Навигация и диаграмма на главной.</td></tr>
<tr><td>Chart.js</td><td>4.5.1</td><td>Годовые показатели по месяцам.</td></tr>
<tr><td>Font Awesome Free</td><td>6.7.2</td><td>Иконки и локальные шрифты.</td></tr>
<tr><td>Linux</td><td>Серверная среда</td><td>Nginx и PHP-FPM.</td></tr>
<tr><td>Git / GitHub</td><td>Исходники</td><td>История выпуска и проверки состава.</td></tr>
<tr><td>Python</td><td>3.10+; инструменты</td><td>Каталоги, контрольные суммы и HTTP-проверка.</td></tr>
</tbody></table>

## PHP

Требуются PHP 8.3 и расширения mysqli/mysqlnd, DOM/libxml, mbstring, fileinfo, session и JSON. Composer-пакетов нет. Браузерные библиотеки поставляются локально, установка npm не требуется.

## Инструменты сопровождения

Python 3.10+ и Git используются для генерации каталогов и проверки документации. Сценарии работают со стандартной библиотекой Python; отдельного requirements.txt нет. Node.js нужен только для проверки синтаксиса JavaScript в CI.

## Лицензии

[Полный реестр сторонних компонентов](../THIRD_PARTY_NOTICES.md) содержит источники, версии и тексты лицензий.
