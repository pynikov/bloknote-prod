# База данных Блокнот.ORG

Выпуск 1.0.0 включает **15 таблиц, 90 столбцов и 1161 запись**. Дамп [database/demo.sql](../database/demo.sql) содержит структуру и данные; [schema.sql](../database/schema.sql) — только структуру. Машиночитаемый каталог: [database/catalog.json](../database/catalog.json).

MySQL 8.0, InnoDB, utf8mb4, сопоставление utf8mb4_0900_ai_ci. Все существующие строки включены в демонстрационную поставку.

<table width="100%"><thead><tr><th width="240">Таблица</th><th width="100">Столбцов</th><th width="100">Записей</th><th width="560">Назначение</th></tr></thead><tbody>
<tr><td><a href="#ads"><code>ads</code></a></td><td>2</td><td>0</td><td>Объявления на страницах сайта</td></tr>
<tr><td><a href="#answers"><code>answers</code></a></td><td>6</td><td>431</td><td>Ответы к личным заметкам</td></tr>
<tr><td><a href="#blog_attachments"><code>blog_attachments</code></a></td><td>8</td><td>0</td><td>Метаданные файлов публикаций</td></tr>
<tr><td><a href="#blog_comments"><code>blog_comments</code></a></td><td>6</td><td>77</td><td>Комментарии и цепочки ответов к статьям</td></tr>
<tr><td><a href="#blog_likes"><code>blog_likes</code></a></td><td>5</td><td>87</td><td>Оценки публикаций пользователями</td></tr>
<tr><td><a href="#blog_posts"><code>blog_posts</code></a></td><td>11</td><td>38</td><td>Статьи, адреса публикаций и обложки</td></tr>
<tr><td><a href="#files"><code>files</code></a></td><td>7</td><td>60</td><td>Метаданные вложений личных заметок</td></tr>
<tr><td><a href="#notifications"><code>notifications</code></a></td><td>5</td><td>13</td><td>Общие уведомления кабинета</td></tr>
<tr><td><a href="#questions"><code>questions</code></a></td><td>9</td><td>300</td><td>Личные заметки, категории, статусы и избранное</td></tr>
<tr><td><a href="#site_counters"><code>site_counters</code></a></td><td>2</td><td>1</td><td>Поля настроек счётчиков</td></tr>
<tr><td><a href="#site_favicon"><code>site_favicon</code></a></td><td>3</td><td>1</td><td>Ссылка на значок сайта</td></tr>
<tr><td><a href="#site_meta"><code>site_meta</code></a></td><td>5</td><td>3</td><td>Заголовки и метаданные страниц</td></tr>
<tr><td><a href="#support_messages"><code>support_messages</code></a></td><td>5</td><td>96</td><td>Сообщения в обращениях поддержки</td></tr>
<tr><td><a href="#support_tickets"><code>support_tickets</code></a></td><td>6</td><td>24</td><td>Обращения и их состояние</td></tr>
<tr><td><a href="#users"><code>users</code></a></td><td>10</td><td>30</td><td>Учётные записи и роли</td></tr>
</tbody></table>

## Таблицы и столбцы

<a id="ads"></a>

<details>
<summary><strong>ads · 2 столбцов</strong></summary>

Объявления на страницах сайта.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>content</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="answers"></a>

<details>
<summary><strong>answers · 6 столбцов</strong></summary>

Ответы к личным заметкам.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>question_id</code></td><td><code>int</code></td><td>нет</td><td>INDEX</td><td><code>не задано</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>content</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>a_created</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="blog_attachments"></a>

<details>
<summary><strong>blog_attachments · 8 столбцов</strong></summary>

Метаданные файлов публикаций.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>blog_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>original_name</code></td><td><code>varchar(255)</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>stored_name</code></td><td><code>varchar(255)</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>file_size</code></td><td><code>int</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>да</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td><code>download_count</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>0</code></td></tr>
</tbody></table>

</details>

<a id="blog_comments"></a>

<details>
<summary><strong>blog_comments · 6 столбцов</strong></summary>

Комментарии и цепочки ответов к статьям.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>blog_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>parent_id</code></td><td><code>int</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>content</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>да</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="blog_likes"></a>

<details>
<summary><strong>blog_likes · 5 столбцов</strong></summary>

Оценки публикаций пользователями.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>blog_id</code></td><td><code>int</code></td><td>нет</td><td>INDEX</td><td><code>не задано</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>INDEX</td><td><code>не задано</code></td></tr>
<tr><td><code>value</code></td><td><code>tinyint</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp</code></td><td>да</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="blog_posts"></a>

<details>
<summary><strong>blog_posts · 11 столбцов</strong></summary>

Статьи, адреса публикаций и обложки.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>slug</code></td><td><code>varchar(255)</code></td><td>нет</td><td>UNIQUE</td><td><code>не задано</code></td></tr>
<tr><td><code>short_desc</code></td><td><code>text</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>full_text</code></td><td><code>longtext</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>tags</code></td><td><code>varchar(255)</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>thumbnail</code></td><td><code>varchar(255)</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>publish_date</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>да</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime</code></td><td>да</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED on update CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<a id="files"></a>

<details>
<summary><strong>files · 7 столбцов</strong></summary>

Метаданные вложений личных заметок.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>question_id</code></td><td><code>int</code></td><td>нет</td><td>INDEX</td><td><code>не задано</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>original_name</code></td><td><code>varchar(200)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>stored_name</code></td><td><code>varchar(100)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>size</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>uploaded_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="notifications"></a>

<details>
<summary><strong>notifications · 5 столбцов</strong></summary>

Общие уведомления кабинета.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>message</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1)</code></td><td>нет</td><td>—</td><td><code>1</code></td></tr>
</tbody></table>

</details>

<a id="questions"></a>

<details>
<summary><strong>questions · 9 столбцов</strong></summary>

Личные заметки, категории, статусы и избранное.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>INDEX</td><td><code>не задано</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>description</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>category</code></td><td><code>varchar(100)</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>status</code></td><td><code>varchar(10)</code></td><td>нет</td><td>—</td><td><code>unsolved</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>is_favorite</code></td><td><code>tinyint(1)</code></td><td>нет</td><td>—</td><td><code>0</code></td></tr>
<tr><td><code>q_created</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="site_counters"></a>

<details>
<summary><strong>site_counters · 2 столбцов</strong></summary>

Поля настроек счётчиков.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>code</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="site_favicon"></a>

<details>
<summary><strong>site_favicon · 3 столбцов</strong></summary>

Ссылка на значок сайта.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>tinyint unsigned</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>1</code></td></tr>
<tr><td><code>url</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED on update CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<a id="site_meta"></a>

<details>
<summary><strong>site_meta · 5 столбцов</strong></summary>

Заголовки и метаданные страниц.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>page</code></td><td><code>varchar(50)</code></td><td>нет</td><td>UNIQUE</td><td><code>не задано</code></td></tr>
<tr><td><code>meta_title</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>meta_description</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>meta_keywords</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="support_messages"></a>

<details>
<summary><strong>support_messages · 5 столбцов</strong></summary>

Сообщения в обращениях поддержки.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>ticket_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>message</code></td><td><code>text</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="support_tickets"></a>

<details>
<summary><strong>support_tickets · 6 столбцов</strong></summary>

Обращения и их состояние.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>subject</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;open&#x27;,&#x27;closed&#x27;)</code></td><td>нет</td><td>—</td><td><code>open</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
</tbody></table>

</details>

<a id="users"></a>

<details>
<summary><strong>users · 10 столбцов</strong></summary>

Учётные записи и роли.

<table width="100%"><thead><tr><th width="250">Столбец</th><th width="260">Тип</th><th width="90">NULL</th><th width="150">Ключ</th><th width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>нет</td><td>PRIMARY KEY</td><td><code>не задано; auto_increment</code></td></tr>
<tr><td><code>username</code></td><td><code>varchar(50)</code></td><td>нет</td><td>UNIQUE</td><td><code>не задано</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100)</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>password</code></td><td><code>varchar(255)</code></td><td>нет</td><td>—</td><td><code>не задано</code></td></tr>
<tr><td><code>is_admin</code></td><td><code>tinyint(1)</code></td><td>нет</td><td>—</td><td><code>0</code></td></tr>
<tr><td><code>active</code></td><td><code>tinyint(1)</code></td><td>нет</td><td>—</td><td><code>1</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td><code>last_login</code></td><td><code>datetime</code></td><td>да</td><td>—</td><td><code>NULL</code></td></tr>
<tr><td><code>date_reg</code></td><td><code>datetime</code></td><td>нет</td><td>—</td><td><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td><code>display_name</code></td><td><code>varchar(120)</code></td><td>нет</td><td>—</td><td><code></code></td></tr>
</tbody></table>

</details>

## Внешние ключи

Сплошные линии ER-схемы соответствуют пяти ограничениям FOREIGN KEY. Логические связи приложения, например автор публикации или обращение и его сообщения, не являются внешними ключами схемы и показаны отдельно.

<table width="100%"><thead><tr><th width="330">Дочерняя таблица и поле</th><th width="330">Родительская таблица и поле</th><th width="340">Правило</th></tr></thead><tbody>
<tr><td><code>answers.question_id</code></td><td><code>questions.id</code></td><td><code>ON DELETE CASCADE</code></td></tr>
<tr><td><code>blog_likes.blog_id</code></td><td><code>blog_posts.id</code></td><td><code>ON DELETE CASCADE,</code></td></tr>
<tr><td><code>blog_likes.user_id</code></td><td><code>users.id</code></td><td><code>ON DELETE CASCADE</code></td></tr>
<tr><td><code>files.question_id</code></td><td><code>questions.id</code></td><td><code>ON DELETE CASCADE</code></td></tr>
<tr><td><code>questions.user_id</code></td><td><code>users.id</code></td><td><code>ON DELETE CASCADE</code></td></tr>
</tbody></table>

Для восстановления используйте [руководство установки](INSTALLATION.md).
