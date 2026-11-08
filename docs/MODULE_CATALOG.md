# Страницы, модули и операции

Полный каталог выпуска 1.0.0. Все 34 PHP-файла учтены по назначению; одна страница может содержать несколько рабочих инструментов.

## Публичная часть

<table width="100%"><thead><tr><th align="left" width="250">Модуль</th><th align="left" width="300">Реализация</th><th align="left" width="450">Назначение</th></tr></thead><tbody>
<tr><td>Главная</td><td><a href="../web/index.php"><code>web/index.php</code></a></td><td>Описание сервиса, общие показатели и график активности по месяцам.</td></tr>
<tr><td>О проекте</td><td><a href="../web/about.php"><code>web/about.php</code></a></td><td>Назначение Блокнота и основные возможности.</td></tr>
<tr><td>Каталог публикаций</td><td><a href="../web/blog/index.php"><code>web/blog/index.php</code></a></td><td>Статьи, поиск по материалам и переход в полный текст.</td></tr>
<tr><td>Публикация</td><td><a href="../web/blog/view.php"><code>web/blog/view.php</code></a></td><td>Текст статьи, теги, комментарии и сведения о вложениях.</td></tr>
<tr><td>Файл публикации</td><td><a href="../web/blog/download.php"><code>web/blog/download.php</code></a></td><td>Выдача существующего вложения по ID с проверкой пути.</td></tr>
<tr><td>Выбор кабинета</td><td><a href="../web/login.php"><code>web/login.php</code></a></td><td>Выбор роли и создание сессии.</td></tr>
<tr><td>О демоверсии</td><td><a href="../web/register.php"><code>web/register.php</code></a></td><td>Переход к доступным демонстрационным кабинетам.</td></tr>
<tr><td>Политика данных</td><td><a href="../web/privacy.php"><code>web/privacy.php</code></a></td><td>Описание данных демонстрации.</td></tr>
<tr><td>Условия использования</td><td><a href="../web/agreement.php"><code>web/agreement.php</code></a></td><td>Правила доступа и использования.</td></tr>
<tr><td>Подтверждение выхода</td><td><a href="../web/logout.php"><code>web/logout.php</code></a></td><td>Подтверждение и завершение сессии.</td></tr>
</tbody></table>

## Кабинет пользователя

<table width="100%"><thead><tr><th align="left" width="250">Модуль</th><th align="left" width="300">Реализация</th><th align="left" width="450">Назначение</th></tr></thead><tbody>
<tr><td>Мои заметки</td><td><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td>Таблица личных записей с датами, категориями и статусами.</td></tr>
<tr><td>Поиск и фильтры</td><td><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td>Поиск по тексту, категория, статус, диапазон дат и серверная пагинация.</td></tr>
<tr><td>Избранное</td><td><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td>Режим избранных записей с сохранением текущего поиска.</td></tr>
<tr><td>Карточка заметки</td><td><a href="../web/user/view_question.php"><code>web/user/view_question.php</code></a></td><td>Описание, ответы, состояние записи и вложения.</td></tr>
<tr><td>Скачивание вложения</td><td><a href="../web/user/download.php"><code>web/user/download.php</code></a></td><td>Чтение файла после проверки владельца записи и разрешённого каталога.</td></tr>
<tr><td>Новая заметка</td><td><a href="../web/user/new_question.php"><code>web/user/new_question.php</code></a></td><td>Форма заголовка, текста, категории, статуса и вложений.</td></tr>
<tr><td>Редактирование заметки</td><td><a href="../web/user/edit_question.php"><code>web/user/edit_question.php</code></a></td><td>Заполненная форма выбранной личной записи.</td></tr>
<tr><td>Уведомления</td><td><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td>Лента объявлений и событий сайта.</td></tr>
<tr><td>Обращения</td><td><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td>История обращений и переписка пользователя.</td></tr>
<tr><td>Форма обращения</td><td><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td>Тема и исходное сообщение.</td></tr>
<tr><td>Ответ в обращении</td><td><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td>Форма сообщения внутри выбранного обращения.</td></tr>
<tr><td>Навигация по кабинетам</td><td><a href="../web/templates/header.php"><code>web/templates/header.php</code></a></td><td>Верхнее меню и панель выбора роли.</td></tr>
<tr><td>Справочники</td><td><a href="../web/templates/sidebar.php"><code>web/templates/sidebar.php</code></a></td><td>25 ссылок на документацию языков и технологий.</td></tr>
</tbody></table>

## Административный раздел

<table width="100%"><thead><tr><th align="left" width="250">Модуль</th><th align="left" width="300">Реализация</th><th align="left" width="450">Назначение</th></tr></thead><tbody>
<tr><td>Общие показатели</td><td><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td>Десять показателей по пользователям, заметкам, ответам и статусам.</td></tr>
<tr><td>Метаданные главной</td><td><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td>Поля заголовка, описания и ключевых слов.</td></tr>
<tr><td>Значок сайта</td><td><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td>Поле адреса favicon.</td></tr>
<tr><td>Общее уведомление</td><td><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td>Форма заголовка и текста объявления.</td></tr>
<tr><td>Поля счётчиков</td><td><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td>Поле кода аналитики; исполнение кода из базы отключено.</td></tr>
<tr><td>Пользователи</td><td><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td>Реестр учётных записей и признаки их активности.</td></tr>
<tr><td>Добавление пользователя</td><td><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td>Форма имени, почты и пароля.</td></tr>
<tr><td>Состояние учётной записи</td><td><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td>Адреса блокировки, разблокировки и удаления пользователя.</td></tr>
<tr><td>Публикации</td><td><a href="../web/admin/blog_list.php"><code>web/admin/blog_list.php</code></a></td><td>Реестр статей с датами и переходами к редактору.</td></tr>
<tr><td>Новая публикация</td><td><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td>Заголовок, адрес, анонс, текст, теги и дата публикации.</td></tr>
<tr><td>Редактор публикации</td><td><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td>Заполненная форма, обложка и файлы существующего материала.</td></tr>
<tr><td>Поддержка</td><td><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td>Обзор обращений, ответов и формы удаления обращения.</td></tr>
<tr><td>Управление уведомлениями</td><td><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td>Лента уведомлений с административными действиями.</td></tr>
</tbody></table>

## Серверные операции

Методы и параметры показывают фактические адреса приложения, включая отдельные действия внутри страниц. Колонка ответа соответствует поставляемому режиму доступа. Отдельного REST API или мобильного API в составе нет.

<table width="100%"><thead><tr><th align="left" width="230">Операция</th><th align="left" width="300">Метод и адрес</th><th align="left" width="350">Параметры</th><th align="left" width="120">Ответ</th></tr></thead><tbody>
<tr><td>Вход в кабинет</td><td>POST<br><a href="../web/login.php"><code>web/login.php</code></a></td><td><code>csrf_token, role</code></td><td>303; 400/403 при отказе</td></tr>
<tr><td>Выход из кабинета</td><td>POST<br><a href="../web/logout.php"><code>web/logout.php</code></a></td><td><code>csrf_token</code></td><td>303; 403 при отказе</td></tr>
<tr><td>Создание заметки</td><td>POST<br><a href="../web/user/new_question.php"><code>web/user/new_question.php</code></a></td><td><code>title, description, category, status, attachments[]</code></td><td>403</td></tr>
<tr><td>Изменение заметки</td><td>POST<br><a href="../web/user/edit_question.php"><code>web/user/edit_question.php</code></a></td><td><code>id, title, description, category, status, attachments[]</code></td><td>403</td></tr>
<tr><td>Ответ к заметке</td><td>POST<br><a href="../web/user/add_answer.php"><code>web/user/add_answer.php</code></a></td><td><code>question_id, content, csrf_token</code></td><td>403</td></tr>
<tr><td>Удаление ответа</td><td>POST JSON<br><a href="../web/user/view_question.php"><code>web/user/view_question.php</code></a></td><td><code>id, answer_id, csrf_token; XMLHttpRequest</code></td><td>403</td></tr>
<tr><td>Переключение избранного</td><td>GET<br><a href="../web/user/favorite.php"><code>web/user/favorite.php</code></a></td><td><code>id, return</code></td><td>403</td></tr>
<tr><td>Удаление файла</td><td>GET<br><a href="../web/user/delete_file.php"><code>web/user/delete_file.php</code></a></td><td><code>id</code></td><td>403</td></tr>
<tr><td>Удаление уведомления</td><td>POST<br><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td><code>delete_id, csrf_token</code></td><td>403</td></tr>
<tr><td>Создание обращения</td><td>POST<br><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td><code>action=create_ticket, subject, message</code></td><td>403</td></tr>
<tr><td>Ответ в обращении</td><td>POST<br><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td><code>action=add_message, ticket_id, new_message</code></td><td>403</td></tr>
<tr><td>Удаление обращения</td><td>POST<br><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td><code>action=delete_ticket, ticket_id</code></td><td>403</td></tr>
<tr><td>Добавление пользователя</td><td>POST<br><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td><code>new_username, new_email, new_password</code></td><td>403</td></tr>
<tr><td>Блокировка пользователя</td><td>GET<br><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td><code>action=freeze, id</code></td><td>403</td></tr>
<tr><td>Разблокировка пользователя</td><td>GET<br><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td><code>action=unfreeze, id</code></td><td>403</td></tr>
<tr><td>Удаление пользователя</td><td>GET<br><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td><code>action=delete, id</code></td><td>403</td></tr>
<tr><td>Метаданные главной</td><td>POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td><code>meta_title, meta_description, meta_keywords</code></td><td>403</td></tr>
<tr><td>Значок сайта</td><td>POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td><code>favicon_url</code></td><td>403</td></tr>
<tr><td>Общее уведомление</td><td>POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td><code>title, message</code></td><td>403</td></tr>
<tr><td>Поля счётчиков</td><td>POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td><code>metrics_code</code></td><td>403</td></tr>
<tr><td>Сохранение публикации</td><td>POST<br><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td><code>title, slug, short_desc, full_text, tags, publish_date, attachments[]</code></td><td>403</td></tr>
<tr><td>Удаление публикации</td><td>GET<br><a href="../web/admin/blog_list.php"><code>web/admin/blog_list.php</code></a></td><td><code>action=delete, id, token</code></td><td>403</td></tr>
<tr><td>Комментарий к публикации</td><td>POST<br><a href="../web/blog/add_comment.php"><code>web/blog/add_comment.php</code></a></td><td><code>blog_id, content, parent_id, csrf_token</code></td><td>403</td></tr>
<tr><td>Оценка публикации</td><td>POST<br><a href="../web/blog/like.php"><code>web/blog/like.php</code></a></td><td><code>blog_id, value, csrf_token</code></td><td>403</td></tr>
<tr><td>Удаление комментария</td><td>POST<br><a href="../web/blog/view.php"><code>web/blog/view.php</code></a></td><td><code>slug; action=delete_comment, comment_id, csrf_token</code></td><td>403</td></tr>
</tbody></table>

## Все PHP-компоненты

<table width="100%"><thead><tr><th align="left" width="350">Файл</th><th align="left" width="450">Назначение</th><th align="left" width="200">Контекст</th></tr></thead><tbody>
<tr><td><a href="../web/about.php"><code>web/about.php</code></a></td><td>Назначение Блокнота и основные возможности.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td>Заполненная форма, обложка и файлы существующего материала.</td><td>администратор</td></tr>
<tr><td><a href="../web/admin/blog_list.php"><code>web/admin/blog_list.php</code></a></td><td>Реестр статей с датами и переходами к редактору.</td><td>администратор</td></tr>
<tr><td><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td>Поле кода аналитики; исполнение кода из базы отключено.</td><td>администратор</td></tr>
<tr><td><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td>Адреса блокировки, разблокировки и удаления пользователя.</td><td>администратор</td></tr>
<tr><td><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td>Форма имени, почты и пароля.</td><td>администратор</td></tr>
<tr><td><a href="../web/agreement.php"><code>web/agreement.php</code></a></td><td>Правила доступа и использования.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/blog/add_comment.php"><code>web/blog/add_comment.php</code></a></td><td>Обработчик действия; фактический HTTP-код 403.</td><td>пользователь или администратор</td></tr>
<tr><td><a href="../web/blog/download.php"><code>web/blog/download.php</code></a></td><td>Выдача существующего вложения по ID с проверкой пути.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/blog/index.php"><code>web/blog/index.php</code></a></td><td>Статьи, поиск по материалам и переход в полный текст.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/blog/like.php"><code>web/blog/like.php</code></a></td><td>Обработчик действия; фактический HTTP-код 403.</td><td>пользователь или администратор</td></tr>
<tr><td><a href="../web/blog/view.php"><code>web/blog/view.php</code></a></td><td>Текст статьи, теги, комментарии и сведения о вложениях.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/config.php"><code>web/config.php</code></a></td><td>Загрузка приватной конфигурации, соединение mysqli и проверка действующей сессии.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/core/functions.php"><code>web/core/functions.php</code></a></td><td>Обработка внешних ссылок и общей HTML-выдачи.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/core/portfolio.php"><code>web/core/portfolio.php</code></a></td><td>Проверки доступа, Origin/CSRF, режим демонстрации, фильтр HTML и оформление ошибок.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/core/wdsr-attribution.php"><code>web/core/wdsr-attribution.php</code></a></td><td>Уведомление правообладателя WDSR.RU.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/index.php"><code>web/index.php</code></a></td><td>Описание сервиса, общие показатели и график активности по месяцам.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/login.php"><code>web/login.php</code></a></td><td>Выбор роли и создание сессии.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/logout.php"><code>web/logout.php</code></a></td><td>Подтверждение и завершение сессии.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/privacy.php"><code>web/privacy.php</code></a></td><td>Описание данных демонстрации.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/register.php"><code>web/register.php</code></a></td><td>Переход к доступным демонстрационным кабинетам.</td><td>публичный доступ</td></tr>
<tr><td><a href="../web/templates/footer.php"><code>web/templates/footer.php</code></a></td><td>Подвал сайта и уведомление правообладателя.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/templates/header.php"><code>web/templates/header.php</code></a></td><td>Метаданные, стили, меню и выбор кабинета.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/templates/sidebar.php"><code>web/templates/sidebar.php</code></a></td><td>Справочники языков и технологий.</td><td>внутренний компонент</td></tr>
<tr><td><a href="../web/user/add_answer.php"><code>web/user/add_answer.php</code></a></td><td>Обработчик действия; фактический HTTP-код 403.</td><td>пользователь или администратор</td></tr>
<tr><td><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td>Режим избранных записей с сохранением текущего поиска.</td><td>пользователь</td></tr>
<tr><td><a href="../web/user/delete_file.php"><code>web/user/delete_file.php</code></a></td><td>Обработчик действия; фактический HTTP-код 403.</td><td>пользователь или администратор</td></tr>
<tr><td><a href="../web/user/download.php"><code>web/user/download.php</code></a></td><td>Чтение файла после проверки владельца записи и разрешённого каталога.</td><td>пользователь</td></tr>
<tr><td><a href="../web/user/edit_question.php"><code>web/user/edit_question.php</code></a></td><td>Заполненная форма выбранной личной записи.</td><td>пользователь</td></tr>
<tr><td><a href="../web/user/favorite.php"><code>web/user/favorite.php</code></a></td><td>Обработчик действия; фактический HTTP-код 403.</td><td>пользователь или администратор</td></tr>
<tr><td><a href="../web/user/new_question.php"><code>web/user/new_question.php</code></a></td><td>Форма заголовка, текста, категории, статуса и вложений.</td><td>пользователь</td></tr>
<tr><td><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td>Лента объявлений и событий сайта.</td><td>пользователь</td></tr>
<tr><td><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td>Форма сообщения внутри выбранного обращения.</td><td>пользователь</td></tr>
<tr><td><a href="../web/user/view_question.php"><code>web/user/view_question.php</code></a></td><td>Описание, ответы, состояние записи и вложения.</td><td>пользователь</td></tr>
</tbody></table>

## Справочники языков и технологий

Ссылки боковой панели открывают документацию; это внешние переходы браузера, а не интеграции API.

<table width="100%"><thead><tr><th align="left" width="300">Справочник</th><th align="left" width="700">Назначение</th></tr></thead><tbody>
<tr><td><a href="https://httpd.apache.org/">Apache</a></td><td>Документация веб-сервера Apache.</td></tr>
<tr><td><a href="https://www.gnu.org/software/bash/">Bash</a></td><td>Командная оболочка Unix/Linux.</td></tr>
<tr><td><a href="https://coffeescript.org/">CoffeeScript</a></td><td>Язык, компилирующийся в JavaScript.</td></tr>
<tr><td><a href="https://isocpp.org/">C++</a></td><td>Язык общего назначения с ООП.</td></tr>
<tr><td><a href="https://learn.microsoft.com/dotnet/csharp/">C#</a></td><td>Язык от Microsoft для .NET.</td></tr>
<tr><td><a href="https://developer.mozilla.org/docs/Web/CSS">CSS</a></td><td>Язык стилей для веб-страниц.</td></tr>
<tr><td><a href="https://en.wikipedia.org/wiki/Diff">Diff</a></td><td>Формат различий между файлами.</td></tr>
<tr><td><a href="https://developer.mozilla.org/docs/Web/HTML">HTML</a></td><td>Язык разметки для веба.</td></tr>
<tr><td><a href="https://developer.mozilla.org/docs/Web/HTTP">HTTP</a></td><td>Протокол передачи данных.</td></tr>
<tr><td><a href="https://en.wikipedia.org/wiki/INI_file">INI</a></td><td>Формат конфигурационных файлов.</td></tr>
<tr><td><a href="https://www.java.com/en/">Java</a></td><td>Объектно-ориентированный язык.</td></tr>
<tr><td><a href="https://developer.mozilla.org/docs/Web/JavaScript">JavaScript</a></td><td>Скриптовый язык веба.</td></tr>
<tr><td><a href="https://www.json.org/">JSON</a></td><td>Формат обмена данными.</td></tr>
<tr><td><a href="https://www.gnu.org/software/make/manual/html_node/Makefile-Basics.html">Makefile</a></td><td>Автоматизация сборки проектов.</td></tr>
<tr><td><a href="https://www.markdownguide.org/">Markdown</a></td><td>Простой язык разметки.</td></tr>
<tr><td><a href="https://nginx.org/en/docs/">Nginx</a></td><td>Конфигурация сервера Nginx.</td></tr>
<tr><td><a href="https://developer.apple.com/library/archive/documentation/Cocoa/Conceptual/ProgrammingWithObjectiveC/Introduction/Introduction.html">Objective-C</a></td><td>Язык от Apple для macOS/iOS.</td></tr>
<tr><td><a href="https://www.perl.org/docs.html">Perl</a></td><td>Язык для обработки текста и скриптов.</td></tr>
<tr><td><a href="https://www.php.net/manual/en/">PHP</a></td><td>Серверный язык для веб-разработки.</td></tr>
<tr><td><a href="https://www.python.org/doc/">Python</a></td><td>Универсальный и популярный язык.</td></tr>
<tr><td><a href="https://www.ruby-lang.org/en/documentation/">Ruby</a></td><td>Язык с удобным синтаксисом.</td></tr>
<tr><td><a href="https://www.mysql.com/">SQL</a></td><td>Язык запросов к базам данных.</td></tr>
<tr><td><a href="https://learn.microsoft.com/en-us/previous-versions//t0aew7h6(v=vs.85)">VBScript</a></td><td>Устаревший скриптовый язык Windows.</td></tr>
<tr><td><a href="https://developer.mozilla.org/en-US/docs/Glossary/XHTML">XHTML</a></td><td>HTML с правилами синтаксиса XML.</td></tr>
<tr><td><a href="https://www.w3.org/XML/">XML</a></td><td>Язык разметки для данных.</td></tr>
</tbody></table>
