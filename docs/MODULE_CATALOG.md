# Страницы, модули и операции

Полный каталог выпуска 1.0.0. Все 34 PHP-файла учтены по назначению; одна страница может содержать несколько рабочих инструментов.

## Публичная часть

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Реализация</th><th width="500" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">Главная</td><td align="left" valign="top"><a href="../web/index.php"><code>web/index.php</code></a></td><td align="left" valign="top">Описание сервиса, общие показатели и график активности по месяцам.</td></tr>
<tr><td align="left" valign="top">О проекте</td><td align="left" valign="top"><a href="../web/about.php"><code>web/about.php</code></a></td><td align="left" valign="top">Назначение Блокнота и основные возможности.</td></tr>
<tr><td align="left" valign="top">Каталог публикаций</td><td align="left" valign="top"><a href="../web/blog/index.php"><code>web/blog/index.php</code></a></td><td align="left" valign="top">Статьи, поиск по материалам и переход в полный текст.</td></tr>
<tr><td align="left" valign="top">Публикация</td><td align="left" valign="top"><a href="../web/blog/view.php"><code>web/blog/view.php</code></a></td><td align="left" valign="top">Текст статьи, теги, комментарии и сведения о вложениях.</td></tr>
<tr><td align="left" valign="top">Файл публикации</td><td align="left" valign="top"><a href="../web/blog/download.php"><code>web/blog/download.php</code></a></td><td align="left" valign="top">Выдача существующего вложения по ID с проверкой пути.</td></tr>
<tr><td align="left" valign="top">Выбор кабинета</td><td align="left" valign="top"><a href="../web/login.php"><code>web/login.php</code></a></td><td align="left" valign="top">Выбор роли и создание сессии.</td></tr>
<tr><td align="left" valign="top">О демоверсии</td><td align="left" valign="top"><a href="../web/register.php"><code>web/register.php</code></a></td><td align="left" valign="top">Переход к доступным демонстрационным кабинетам.</td></tr>
<tr><td align="left" valign="top">Политика данных</td><td align="left" valign="top"><a href="../web/privacy.php"><code>web/privacy.php</code></a></td><td align="left" valign="top">Описание данных демонстрации.</td></tr>
<tr><td align="left" valign="top">Условия использования</td><td align="left" valign="top"><a href="../web/agreement.php"><code>web/agreement.php</code></a></td><td align="left" valign="top">Правила доступа и использования.</td></tr>
<tr><td align="left" valign="top">Подтверждение выхода</td><td align="left" valign="top"><a href="../web/logout.php"><code>web/logout.php</code></a></td><td align="left" valign="top">Подтверждение и завершение сессии.</td></tr>
</tbody></table>

## Кабинет пользователя

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Реализация</th><th width="500" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">Мои заметки</td><td align="left" valign="top"><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td align="left" valign="top">Таблица личных записей с датами, категориями и статусами.</td></tr>
<tr><td align="left" valign="top">Поиск и фильтры</td><td align="left" valign="top"><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td align="left" valign="top">Поиск по тексту, категория, статус, диапазон дат и серверная пагинация.</td></tr>
<tr><td align="left" valign="top">Избранное</td><td align="left" valign="top"><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td align="left" valign="top">Режим избранных записей с сохранением текущего поиска.</td></tr>
<tr><td align="left" valign="top">Карточка заметки</td><td align="left" valign="top"><a href="../web/user/view_question.php"><code>web/user/view_question.php</code></a></td><td align="left" valign="top">Описание, ответы, состояние записи и вложения.</td></tr>
<tr><td align="left" valign="top">Скачивание вложения</td><td align="left" valign="top"><a href="../web/user/download.php"><code>web/user/download.php</code></a></td><td align="left" valign="top">Чтение файла после проверки владельца записи и разрешённого каталога.</td></tr>
<tr><td align="left" valign="top">Новая заметка</td><td align="left" valign="top"><a href="../web/user/new_question.php"><code>web/user/new_question.php</code></a></td><td align="left" valign="top">Форма заголовка, текста, категории, статуса и вложений.</td></tr>
<tr><td align="left" valign="top">Редактирование заметки</td><td align="left" valign="top"><a href="../web/user/edit_question.php"><code>web/user/edit_question.php</code></a></td><td align="left" valign="top">Заполненная форма выбранной личной записи.</td></tr>
<tr><td align="left" valign="top">Уведомления</td><td align="left" valign="top"><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td align="left" valign="top">Лента объявлений и событий сайта.</td></tr>
<tr><td align="left" valign="top">Обращения</td><td align="left" valign="top"><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top">История обращений и переписка пользователя.</td></tr>
<tr><td align="left" valign="top">Форма обращения</td><td align="left" valign="top"><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top">Тема и исходное сообщение.</td></tr>
<tr><td align="left" valign="top">Ответ в обращении</td><td align="left" valign="top"><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top">Форма сообщения внутри выбранного обращения.</td></tr>
<tr><td align="left" valign="top">Навигация по кабинетам</td><td align="left" valign="top"><a href="../web/templates/header.php"><code>web/templates/header.php</code></a></td><td align="left" valign="top">Верхнее меню и панель выбора роли.</td></tr>
<tr><td align="left" valign="top">Справочники</td><td align="left" valign="top"><a href="../web/templates/sidebar.php"><code>web/templates/sidebar.php</code></a></td><td align="left" valign="top">25 ссылок на документацию языков и технологий.</td></tr>
</tbody></table>

## Административный раздел

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Реализация</th><th width="500" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">Общие показатели</td><td align="left" valign="top"><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top">Десять показателей по пользователям, заметкам, ответам и статусам.</td></tr>
<tr><td align="left" valign="top">Метаданные главной</td><td align="left" valign="top"><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top">Поля заголовка, описания и ключевых слов.</td></tr>
<tr><td align="left" valign="top">Значок сайта</td><td align="left" valign="top"><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top">Поле адреса favicon.</td></tr>
<tr><td align="left" valign="top">Общее уведомление</td><td align="left" valign="top"><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top">Форма заголовка и текста объявления.</td></tr>
<tr><td align="left" valign="top">Поля счётчиков</td><td align="left" valign="top"><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top">Поле кода аналитики; исполнение кода из базы отключено.</td></tr>
<tr><td align="left" valign="top">Пользователи</td><td align="left" valign="top"><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td align="left" valign="top">Реестр учётных записей и признаки их активности.</td></tr>
<tr><td align="left" valign="top">Добавление пользователя</td><td align="left" valign="top"><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td align="left" valign="top">Форма имени, почты и пароля.</td></tr>
<tr><td align="left" valign="top">Состояние учётной записи</td><td align="left" valign="top"><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td align="left" valign="top">Адреса блокировки, разблокировки и удаления пользователя.</td></tr>
<tr><td align="left" valign="top">Публикации</td><td align="left" valign="top"><a href="../web/admin/blog_list.php"><code>web/admin/blog_list.php</code></a></td><td align="left" valign="top">Реестр статей с датами и переходами к редактору.</td></tr>
<tr><td align="left" valign="top">Новая публикация</td><td align="left" valign="top"><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td align="left" valign="top">Заголовок, адрес, анонс, текст, теги и дата публикации.</td></tr>
<tr><td align="left" valign="top">Редактор публикации</td><td align="left" valign="top"><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td align="left" valign="top">Заполненная форма, обложка и файлы существующего материала.</td></tr>
<tr><td align="left" valign="top">Поддержка</td><td align="left" valign="top"><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top">Обзор обращений, ответов и формы удаления обращения.</td></tr>
<tr><td align="left" valign="top">Управление уведомлениями</td><td align="left" valign="top"><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td align="left" valign="top">Лента уведомлений с административными действиями.</td></tr>
</tbody></table>

## Серверные операции

Методы и параметры показывают фактические адреса приложения, включая отдельные действия внутри страниц. Колонка ответа соответствует поставляемому режиму доступа. Отдельного REST API или мобильного API в составе нет.

<table width="100%"><thead><tr><th align="left" width="230">Операция</th><th align="left" width="300">Метод и адрес</th><th align="left" width="350">Параметры</th><th align="left" width="120">Ответ</th></tr></thead><tbody>
<tr><td align="left" valign="top">Вход в кабинет</td><td align="left" valign="top">POST<br><a href="../web/login.php"><code>web/login.php</code></a></td><td align="left" valign="top"><code>csrf_token, role</code></td><td align="left" valign="top">303; 400/403 при отказе</td></tr>
<tr><td align="left" valign="top">Выход из кабинета</td><td align="left" valign="top">POST<br><a href="../web/logout.php"><code>web/logout.php</code></a></td><td align="left" valign="top"><code>csrf_token</code></td><td align="left" valign="top">303; 403 при отказе</td></tr>
<tr><td align="left" valign="top">Создание заметки</td><td align="left" valign="top">POST<br><a href="../web/user/new_question.php"><code>web/user/new_question.php</code></a></td><td align="left" valign="top"><code>title, description, category, status, attachments[]</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Изменение заметки</td><td align="left" valign="top">POST<br><a href="../web/user/edit_question.php"><code>web/user/edit_question.php</code></a></td><td align="left" valign="top"><code>id, title, description, category, status, attachments[]</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Ответ к заметке</td><td align="left" valign="top">POST<br><a href="../web/user/add_answer.php"><code>web/user/add_answer.php</code></a></td><td align="left" valign="top"><code>question_id, content, csrf_token</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление ответа</td><td align="left" valign="top">POST JSON<br><a href="../web/user/view_question.php"><code>web/user/view_question.php</code></a></td><td align="left" valign="top"><code>id, answer_id, csrf_token; XMLHttpRequest</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Переключение избранного</td><td align="left" valign="top">GET<br><a href="../web/user/favorite.php"><code>web/user/favorite.php</code></a></td><td align="left" valign="top"><code>id, return</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление файла</td><td align="left" valign="top">GET<br><a href="../web/user/delete_file.php"><code>web/user/delete_file.php</code></a></td><td align="left" valign="top"><code>id</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление уведомления</td><td align="left" valign="top">POST<br><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td align="left" valign="top"><code>delete_id, csrf_token</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Создание обращения</td><td align="left" valign="top">POST<br><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top"><code>action=create_ticket, subject, message</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Ответ в обращении</td><td align="left" valign="top">POST<br><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top"><code>action=add_message, ticket_id, new_message</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление обращения</td><td align="left" valign="top">POST<br><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top"><code>action=delete_ticket, ticket_id</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Добавление пользователя</td><td align="left" valign="top">POST<br><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td align="left" valign="top"><code>new_username, new_email, new_password</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Блокировка пользователя</td><td align="left" valign="top">GET<br><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td align="left" valign="top"><code>action=freeze, id</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Разблокировка пользователя</td><td align="left" valign="top">GET<br><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td align="left" valign="top"><code>action=unfreeze, id</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление пользователя</td><td align="left" valign="top">GET<br><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td align="left" valign="top"><code>action=delete, id</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Метаданные главной</td><td align="left" valign="top">POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top"><code>meta_title, meta_description, meta_keywords</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Значок сайта</td><td align="left" valign="top">POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top"><code>favicon_url</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Общее уведомление</td><td align="left" valign="top">POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top"><code>title, message</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Поля счётчиков</td><td align="left" valign="top">POST<br><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top"><code>metrics_code</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Сохранение публикации</td><td align="left" valign="top">POST<br><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td align="left" valign="top"><code>title, slug, short_desc, full_text, tags, publish_date, attachments[]</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление публикации</td><td align="left" valign="top">GET<br><a href="../web/admin/blog_list.php"><code>web/admin/blog_list.php</code></a></td><td align="left" valign="top"><code>action=delete, id, token</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Комментарий к публикации</td><td align="left" valign="top">POST<br><a href="../web/blog/add_comment.php"><code>web/blog/add_comment.php</code></a></td><td align="left" valign="top"><code>blog_id, content, parent_id, csrf_token</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Оценка публикации</td><td align="left" valign="top">POST<br><a href="../web/blog/like.php"><code>web/blog/like.php</code></a></td><td align="left" valign="top"><code>blog_id, value, csrf_token</code></td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top">Удаление комментария</td><td align="left" valign="top">POST<br><a href="../web/blog/view.php"><code>web/blog/view.php</code></a></td><td align="left" valign="top"><code>slug; action=delete_comment, comment_id, csrf_token</code></td><td align="right" valign="top">403</td></tr>
</tbody></table>

## Все PHP-компоненты

<table width="100%"><thead><tr><th width="250" align="left">Файл</th><th width="250" align="left">Назначение</th><th width="500" align="left">Контекст</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="../web/about.php"><code>web/about.php</code></a></td><td align="left" valign="top">Назначение Блокнота и основные возможности.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/admin/blog_edit.php"><code>web/admin/blog_edit.php</code></a></td><td align="left" valign="top">Заполненная форма, обложка и файлы существующего материала.</td><td align="left" valign="top">администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/admin/blog_list.php"><code>web/admin/blog_list.php</code></a></td><td align="left" valign="top">Реестр статей с датами и переходами к редактору.</td><td align="left" valign="top">администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/admin/index.php"><code>web/admin/index.php</code></a></td><td align="left" valign="top">Поле кода аналитики; исполнение кода из базы отключено.</td><td align="left" valign="top">администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/admin/user_action.php"><code>web/admin/user_action.php</code></a></td><td align="left" valign="top">Адреса блокировки, разблокировки и удаления пользователя.</td><td align="left" valign="top">администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/admin/users.php"><code>web/admin/users.php</code></a></td><td align="left" valign="top">Форма имени, почты и пароля.</td><td align="left" valign="top">администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/agreement.php"><code>web/agreement.php</code></a></td><td align="left" valign="top">Правила доступа и использования.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/blog/add_comment.php"><code>web/blog/add_comment.php</code></a></td><td align="left" valign="top">Обработчик действия; фактический HTTP-код 403.</td><td align="left" valign="top">пользователь или администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/blog/download.php"><code>web/blog/download.php</code></a></td><td align="left" valign="top">Выдача существующего вложения по ID с проверкой пути.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/blog/index.php"><code>web/blog/index.php</code></a></td><td align="left" valign="top">Статьи, поиск по материалам и переход в полный текст.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/blog/like.php"><code>web/blog/like.php</code></a></td><td align="left" valign="top">Обработчик действия; фактический HTTP-код 403.</td><td align="left" valign="top">пользователь или администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/blog/view.php"><code>web/blog/view.php</code></a></td><td align="left" valign="top">Текст статьи, теги, комментарии и сведения о вложениях.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/config.php"><code>web/config.php</code></a></td><td align="left" valign="top">Загрузка приватной конфигурации, соединение mysqli и проверка действующей сессии.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/core/functions.php"><code>web/core/functions.php</code></a></td><td align="left" valign="top">Обработка внешних ссылок и общей HTML-выдачи.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/core/portfolio.php"><code>web/core/portfolio.php</code></a></td><td align="left" valign="top">Проверки доступа, Origin/CSRF, режим демонстрации, фильтр HTML и оформление ошибок.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/core/wdsr-attribution.php"><code>web/core/wdsr-attribution.php</code></a></td><td align="left" valign="top">Уведомление правообладателя WDSR.RU.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/index.php"><code>web/index.php</code></a></td><td align="left" valign="top">Описание сервиса, общие показатели и график активности по месяцам.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/login.php"><code>web/login.php</code></a></td><td align="left" valign="top">Выбор роли и создание сессии.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/logout.php"><code>web/logout.php</code></a></td><td align="left" valign="top">Подтверждение и завершение сессии.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/privacy.php"><code>web/privacy.php</code></a></td><td align="left" valign="top">Описание данных демонстрации.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/register.php"><code>web/register.php</code></a></td><td align="left" valign="top">Переход к доступным демонстрационным кабинетам.</td><td align="left" valign="top">публичный доступ</td></tr>
<tr><td align="left" valign="top"><a href="../web/templates/footer.php"><code>web/templates/footer.php</code></a></td><td align="left" valign="top">Подвал сайта и уведомление правообладателя.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/templates/header.php"><code>web/templates/header.php</code></a></td><td align="left" valign="top">Метаданные, стили, меню и выбор кабинета.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/templates/sidebar.php"><code>web/templates/sidebar.php</code></a></td><td align="left" valign="top">Справочники языков и технологий.</td><td align="left" valign="top">внутренний компонент</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/add_answer.php"><code>web/user/add_answer.php</code></a></td><td align="left" valign="top">Обработчик действия; фактический HTTP-код 403.</td><td align="left" valign="top">пользователь или администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/dashboard.php"><code>web/user/dashboard.php</code></a></td><td align="left" valign="top">Режим избранных записей с сохранением текущего поиска.</td><td align="left" valign="top">пользователь</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/delete_file.php"><code>web/user/delete_file.php</code></a></td><td align="left" valign="top">Обработчик действия; фактический HTTP-код 403.</td><td align="left" valign="top">пользователь или администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/download.php"><code>web/user/download.php</code></a></td><td align="left" valign="top">Чтение файла после проверки владельца записи и разрешённого каталога.</td><td align="left" valign="top">пользователь</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/edit_question.php"><code>web/user/edit_question.php</code></a></td><td align="left" valign="top">Заполненная форма выбранной личной записи.</td><td align="left" valign="top">пользователь</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/favorite.php"><code>web/user/favorite.php</code></a></td><td align="left" valign="top">Обработчик действия; фактический HTTP-код 403.</td><td align="left" valign="top">пользователь или администратор</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/new_question.php"><code>web/user/new_question.php</code></a></td><td align="left" valign="top">Форма заголовка, текста, категории, статуса и вложений.</td><td align="left" valign="top">пользователь</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/notifications.php"><code>web/user/notifications.php</code></a></td><td align="left" valign="top">Лента объявлений и событий сайта.</td><td align="left" valign="top">пользователь</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/support.php"><code>web/user/support.php</code></a></td><td align="left" valign="top">Форма сообщения внутри выбранного обращения.</td><td align="left" valign="top">пользователь</td></tr>
<tr><td align="left" valign="top"><a href="../web/user/view_question.php"><code>web/user/view_question.php</code></a></td><td align="left" valign="top">Описание, ответы, состояние записи и вложения.</td><td align="left" valign="top">пользователь</td></tr>
</tbody></table>

## Справочники языков и технологий

Ссылки боковой панели открывают документацию; это внешние переходы браузера, а не интеграции API.

<table width="100%"><thead><tr><th width="330" align="left">Справочник</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="https://httpd.apache.org/">Apache</a></td><td align="left" valign="top">Документация веб-сервера Apache.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.gnu.org/software/bash/">Bash</a></td><td align="left" valign="top">Командная оболочка Unix/Linux.</td></tr>
<tr><td align="left" valign="top"><a href="https://coffeescript.org/">CoffeeScript</a></td><td align="left" valign="top">Язык, компилирующийся в JavaScript.</td></tr>
<tr><td align="left" valign="top"><a href="https://isocpp.org/">C++</a></td><td align="left" valign="top">Язык общего назначения с ООП.</td></tr>
<tr><td align="left" valign="top"><a href="https://learn.microsoft.com/dotnet/csharp/">C#</a></td><td align="left" valign="top">Язык от Microsoft для .NET.</td></tr>
<tr><td align="left" valign="top"><a href="https://developer.mozilla.org/docs/Web/CSS">CSS</a></td><td align="left" valign="top">Язык стилей для веб-страниц.</td></tr>
<tr><td align="left" valign="top"><a href="https://en.wikipedia.org/wiki/Diff">Diff</a></td><td align="left" valign="top">Формат различий между файлами.</td></tr>
<tr><td align="left" valign="top"><a href="https://developer.mozilla.org/docs/Web/HTML">HTML</a></td><td align="left" valign="top">Язык разметки для веба.</td></tr>
<tr><td align="left" valign="top"><a href="https://developer.mozilla.org/docs/Web/HTTP">HTTP</a></td><td align="left" valign="top">Протокол передачи данных.</td></tr>
<tr><td align="left" valign="top"><a href="https://en.wikipedia.org/wiki/INI_file">INI</a></td><td align="left" valign="top">Формат конфигурационных файлов.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.java.com/en/">Java</a></td><td align="left" valign="top">Объектно-ориентированный язык.</td></tr>
<tr><td align="left" valign="top"><a href="https://developer.mozilla.org/docs/Web/JavaScript">JavaScript</a></td><td align="left" valign="top">Скриптовый язык веба.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.json.org/">JSON</a></td><td align="left" valign="top">Формат обмена данными.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.gnu.org/software/make/manual/html_node/Makefile-Basics.html">Makefile</a></td><td align="left" valign="top">Автоматизация сборки проектов.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.markdownguide.org/">Markdown</a></td><td align="left" valign="top">Простой язык разметки.</td></tr>
<tr><td align="left" valign="top"><a href="https://nginx.org/en/docs/">Nginx</a></td><td align="left" valign="top">Конфигурация сервера Nginx.</td></tr>
<tr><td align="left" valign="top"><a href="https://developer.apple.com/library/archive/documentation/Cocoa/Conceptual/ProgrammingWithObjectiveC/Introduction/Introduction.html">Objective-C</a></td><td align="left" valign="top">Язык от Apple для macOS/iOS.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.perl.org/docs.html">Perl</a></td><td align="left" valign="top">Язык для обработки текста и скриптов.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.php.net/manual/en/">PHP</a></td><td align="left" valign="top">Серверный язык для веб-разработки.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.python.org/doc/">Python</a></td><td align="left" valign="top">Универсальный и популярный язык.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.ruby-lang.org/en/documentation/">Ruby</a></td><td align="left" valign="top">Язык с удобным синтаксисом.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.mysql.com/">SQL</a></td><td align="left" valign="top">Язык запросов к базам данных.</td></tr>
<tr><td align="left" valign="top"><a href="https://learn.microsoft.com/en-us/previous-versions//t0aew7h6(v=vs.85)">VBScript</a></td><td align="left" valign="top">Устаревший скриптовый язык Windows.</td></tr>
<tr><td align="left" valign="top"><a href="https://developer.mozilla.org/en-US/docs/Glossary/XHTML">XHTML</a></td><td align="left" valign="top">HTML с правилами синтаксиса XML.</td></tr>
<tr><td align="left" valign="top"><a href="https://www.w3.org/XML/">XML</a></td><td align="left" valign="top">Язык разметки для данных.</td></tr>
</tbody></table>
