# Технологии и зависимости

<table width="100%"><thead><tr><th width="250" align="left">Техно<wbr>логия</th><th width="250" align="left">Версия</th><th width="500" align="left">При<wbr>менение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">PHP</td><td align="right" valign="top" width="25%">8.3.6</td><td align="left" valign="top" width="50%">Стра<wbr>ницы,<wbr> сессии,<wbr> mysqli,<wbr> DOM и про<wbr>верка доступа.</td></tr>
<tr><td align="left" valign="top" width="25%">MySQL</td><td align="right" valign="top" width="25%">8.0.46</td><td align="left" valign="top" width="50%">15 таблиц; InnoDB и utf8m<wbr>b4_<wbr>0900_<wbr>ai_<wbr>ci.</td></tr>
<tr><td align="left" valign="top" width="25%">Nginx</td><td align="right" valign="top" width="25%">1.30.6</td><td align="left" valign="top" width="50%">Fast<wbr>CGI,<wbr> публи<wbr>чный корень и серве<wbr>рные ошибки.</td></tr>
<tr><td align="left" valign="top" width="25%">HTML5 / CSS3</td><td align="left" valign="top" width="25%">Лока<wbr>льные ресурсы</td><td align="left" valign="top" width="50%">Разме<wbr>тка,<wbr> ада<wbr>птивные стили и формы.</td></tr>
<tr><td align="left" valign="top" width="25%">Java<wbr>Script</td><td align="left" valign="top" width="25%">Лока<wbr>льные скрипты</td><td align="left" valign="top" width="50%">Нави<wbr>гация и диа<wbr>грамма на главной.</td></tr>
<tr><td align="left" valign="top" width="25%">Chart.<wbr>js</td><td align="right" valign="top" width="25%">4.5.1</td><td align="left" valign="top" width="50%">Годовые пока<wbr>затели по месяцам.</td></tr>
<tr><td align="left" valign="top" width="25%">Font Awesome Free</td><td align="right" valign="top" width="25%">6.7.2</td><td align="left" valign="top" width="50%">Иконки и лока<wbr>льные шрифты.</td></tr>
<tr><td align="left" valign="top" width="25%">Linux</td><td align="left" valign="top" width="25%">Серве<wbr>рная среда</td><td align="left" valign="top" width="50%">Nginx и PHP-<wbr>FPM.</td></tr>
<tr><td align="left" valign="top" width="25%">Git / GitHub</td><td align="left" valign="top" width="25%">Исхо<wbr>дники</td><td align="left" valign="top" width="50%">История выпуска и про<wbr>верки состава.</td></tr>
<tr><td align="left" valign="top" width="25%">Python</td><td align="left" valign="top" width="25%">3.10+<wbr>; инстру<wbr>менты</td><td align="left" valign="top" width="50%">Ката<wbr>логи,<wbr> контро<wbr>льные суммы и HTTP-про<wbr>верка.</td></tr>
</tbody></table>

## PHP

Требуются PHP 8.3 и расширения mysqli/mysqlnd, DOM/libxml, mbstring, fileinfo, session и JSON. Composer-пакетов нет. Браузерные библиотеки поставляются локально, установка npm не требуется.

## Инструменты сопровождения

Python 3.10+ и Git используются для генерации каталогов и проверки документации. Сценарии работают со стандартной библиотекой Python; отдельного requirements.txt нет. Node.js нужен только для проверки синтаксиса JavaScript в CI.

## Лицензии

[Полный реестр сторонних компонентов](../THIRD_PARTY_NOTICES.md) содержит источники, версии и тексты лицензий.
