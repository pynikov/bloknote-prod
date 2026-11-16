# База данных Блокнот.ORG

Выпуск 1.0.0 включает **15 таблиц, 90 столбцов и 1161 запись**. Дамп [database/demo.sql](../database/demo.sql) содержит структуру и данные; [schema.sql](../database/schema.sql) — только структуру. Машиночитаемый каталог: [database/catalog.json](../database/catalog.json).

MySQL 8.0, InnoDB, utf8mb4, сопоставление utf8mb4_0900_ai_ci. Все существующие строки включены в демонстрационную поставку.

<table width="100%"><thead><tr><th align="left" width="240">Таблица</th><th align="left" width="100">Столбцов</th><th align="left" width="100">Записей</th><th align="left" width="560">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="#ads"><code>ads</code></a></td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="left" valign="top">Объявления на страницах сайта</td></tr>
<tr><td align="left" valign="top"><a href="#answers"><code>answers</code></a></td><td align="right" valign="top">6</td><td align="right" valign="top">431</td><td align="left" valign="top">Ответы к личным заметкам</td></tr>
<tr><td align="left" valign="top"><a href="#blog_attachments"><code>blog_attachments</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">0</td><td align="left" valign="top">Метаданные файлов публикаций</td></tr>
<tr><td align="left" valign="top"><a href="#blog_comments"><code>blog_comments</code></a></td><td align="right" valign="top">6</td><td align="right" valign="top">77</td><td align="left" valign="top">Комментарии и цепочки ответов к статьям</td></tr>
<tr><td align="left" valign="top"><a href="#blog_likes"><code>blog_likes</code></a></td><td align="right" valign="top">5</td><td align="right" valign="top">87</td><td align="left" valign="top">Оценки публикаций пользователями</td></tr>
<tr><td align="left" valign="top"><a href="#blog_posts"><code>blog_posts</code></a></td><td align="right" valign="top">11</td><td align="right" valign="top">38</td><td align="left" valign="top">Статьи, адреса публикаций и обложки</td></tr>
<tr><td align="left" valign="top"><a href="#files"><code>files</code></a></td><td align="right" valign="top">7</td><td align="right" valign="top">60</td><td align="left" valign="top">Метаданные вложений личных заметок</td></tr>
<tr><td align="left" valign="top"><a href="#notifications"><code>notifications</code></a></td><td align="right" valign="top">5</td><td align="right" valign="top">13</td><td align="left" valign="top">Общие уведомления кабинета</td></tr>
<tr><td align="left" valign="top"><a href="#questions"><code>questions</code></a></td><td align="right" valign="top">9</td><td align="right" valign="top">300</td><td align="left" valign="top">Личные заметки, категории, статусы и избранное</td></tr>
<tr><td align="left" valign="top"><a href="#site_counters"><code>site_counters</code></a></td><td align="right" valign="top">2</td><td align="right" valign="top">1</td><td align="left" valign="top">Поля настроек счётчиков</td></tr>
<tr><td align="left" valign="top"><a href="#site_favicon"><code>site_favicon</code></a></td><td align="right" valign="top">3</td><td align="right" valign="top">1</td><td align="left" valign="top">Ссылка на значок сайта</td></tr>
<tr><td align="left" valign="top"><a href="#site_meta"><code>site_meta</code></a></td><td align="right" valign="top">5</td><td align="right" valign="top">3</td><td align="left" valign="top">Заголовки и метаданные страниц</td></tr>
<tr><td align="left" valign="top"><a href="#support_messages"><code>support_messages</code></a></td><td align="right" valign="top">5</td><td align="right" valign="top">96</td><td align="left" valign="top">Сообщения в обращениях поддержки</td></tr>
<tr><td align="left" valign="top"><a href="#support_tickets"><code>support_tickets</code></a></td><td align="right" valign="top">6</td><td align="right" valign="top">24</td><td align="left" valign="top">Обращения и их состояние</td></tr>
<tr><td align="left" valign="top"><a href="#users"><code>users</code></a></td><td align="right" valign="top">10</td><td align="right" valign="top">30</td><td align="left" valign="top">Учётные записи и роли</td></tr>
</tbody></table>

## Таблицы и столбцы

<a id="ads"></a>

<details>
<summary><strong>ads · 2 столбца</strong></summary>

Объявления на страницах сайта.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>content</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="answers"></a>

<details>
<summary><strong>answers · 6 столбцов</strong></summary>

Ответы к личным заметкам.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>question_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">INDEX</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>content</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>a_created</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="blog_attachments"></a>

<details>
<summary><strong>blog_attachments · 8 столбцов</strong></summary>

Метаданные файлов публикаций.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>blog_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>original_name</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>stored_name</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>file_size</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td align="left" valign="top"><code>download_count</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="right" valign="top"><code>0</code></td></tr>
</tbody></table>

</details>

<a id="blog_comments"></a>

<details>
<summary><strong>blog_comments · 6 столбцов</strong></summary>

Комментарии и цепочки ответов к статьям.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>blog_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>parent_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>content</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="blog_likes"></a>

<details>
<summary><strong>blog_likes · 5 столбцов</strong></summary>

Оценки публикаций пользователями.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>blog_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">INDEX</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">INDEX</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>value</code></td><td align="left" valign="top"><code>tinyint</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="blog_posts"></a>

<details>
<summary><strong>blog_posts · 11 столбцов</strong></summary>

Статьи, адреса публикаций и обложки.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>slug</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">UNIQUE</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>short_desc</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>full_text</code></td><td align="left" valign="top"><code>longtext</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>tags</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>thumbnail</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>publish_date</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED on update CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<a id="files"></a>

<details>
<summary><strong>files · 7 столбцов</strong></summary>

Метаданные вложений личных заметок.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>question_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">INDEX</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>original_name</code></td><td align="left" valign="top"><code>varchar(200)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>stored_name</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>size</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>uploaded_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="notifications"></a>

<details>
<summary><strong>notifications · 5 столбцов</strong></summary>

Общие уведомления кабинета.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>message</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td align="left" valign="top"><code>is_active</code></td><td align="left" valign="top"><code>tinyint(1)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="right" valign="top"><code>1</code></td></tr>
</tbody></table>

</details>

<a id="questions"></a>

<details>
<summary><strong>questions · 9 столбцов</strong></summary>

Личные заметки, категории, статусы и избранное.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">INDEX</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>description</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>category</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top"><code>varchar(10)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>unsolved</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>is_favorite</code></td><td align="left" valign="top"><code>tinyint(1)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="right" valign="top"><code>0</code></td></tr>
<tr><td align="left" valign="top"><code>q_created</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="site_counters"></a>

<details>
<summary><strong>site_counters · 2 столбца</strong></summary>

Поля настроек счётчиков.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>code</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="site_favicon"></a>

<details>
<summary><strong>site_favicon · 3 столбца</strong></summary>

Ссылка на значок сайта.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>tinyint unsigned</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="right" valign="top"><code>1</code></td></tr>
<tr><td align="left" valign="top"><code>url</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED on update CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<a id="site_meta"></a>

<details>
<summary><strong>site_meta · 5 столбцов</strong></summary>

Заголовки и метаданные страниц.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>page</code></td><td align="left" valign="top"><code>varchar(50)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">UNIQUE</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>meta_title</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>meta_description</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>meta_keywords</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
</tbody></table>

</details>

<a id="support_messages"></a>

<details>
<summary><strong>support_messages · 5 столбцов</strong></summary>

Сообщения в обращениях поддержки.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>ticket_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>message</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
</tbody></table>

</details>

<a id="support_tickets"></a>

<details>
<summary><strong>support_tickets · 6 столбцов</strong></summary>

Обращения и их состояние.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>subject</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top"><code>enum(&#x27;open&#x27;,&#x27;closed&#x27;)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>open</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
</tbody></table>

</details>

<a id="users"></a>

<details>
<summary><strong>users · 10 столбцов</strong></summary>

Учётные записи и роли.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="260">Тип</th><th align="left" width="90">NULL</th><th align="left" width="150">Ключ</th><th align="left" width="250">Значение по умолчанию и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">PRIMARY KEY</td><td align="left" valign="top"><code>не задано; auto_increment</code></td></tr>
<tr><td align="left" valign="top"><code>username</code></td><td align="left" valign="top"><code>varchar(50)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">UNIQUE</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>email</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>password</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>не задано</code></td></tr>
<tr><td align="left" valign="top"><code>is_admin</code></td><td align="left" valign="top"><code>tinyint(1)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="right" valign="top"><code>0</code></td></tr>
<tr><td align="left" valign="top"><code>active</code></td><td align="left" valign="top"><code>tinyint(1)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="right" valign="top"><code>1</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td align="left" valign="top"><code>last_login</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">да</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>date_reg</code></td><td align="left" valign="top"><code>datetime</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code>CURRENT_TIMESTAMP; DEFAULT_GENERATED</code></td></tr>
<tr><td align="left" valign="top"><code>display_name</code></td><td align="left" valign="top"><code>varchar(120)</code></td><td align="left" valign="top">нет</td><td align="left" valign="top">—</td><td align="left" valign="top"><code></code></td></tr>
</tbody></table>

</details>

## Внешние ключи

Сплошные линии ER-схемы соответствуют пяти ограничениям FOREIGN KEY. Логические связи приложения, например автор публикации или обращение и его сообщения, не являются внешними ключами схемы и показаны отдельно.

<table width="100%"><thead><tr><th width="250" align="left">Доче<wbr>рняя таблица и поле</th><th width="250" align="left">Роди<wbr>тель<wbr>ская таблица и поле</th><th width="500" align="left">Правило</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>answe<wbr>rs.<wbr>quest<wbr>ion_<wbr>id</code></td><td align="left" valign="top" width="25%"><code>quest<wbr>ions.<wbr>id</code></td><td align="left" valign="top" width="50%"><code>ON DELETE CASCADE</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>blog_<wbr>likes.<wbr>blog_<wbr>id</code></td><td align="left" valign="top" width="25%"><code>blog_<wbr>posts.<wbr>id</code></td><td align="left" valign="top" width="50%"><code>ON DELETE CASCADE,<wbr></code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>blog_<wbr>likes.<wbr>user_<wbr>id</code></td><td align="left" valign="top" width="25%"><code>users.<wbr>id</code></td><td align="left" valign="top" width="50%"><code>ON DELETE CASCADE</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>files.<wbr>quest<wbr>ion_<wbr>id</code></td><td align="left" valign="top" width="25%"><code>quest<wbr>ions.<wbr>id</code></td><td align="left" valign="top" width="50%"><code>ON DELETE CASCADE</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>quest<wbr>ions.<wbr>user_<wbr>id</code></td><td align="left" valign="top" width="25%"><code>users.<wbr>id</code></td><td align="left" valign="top" width="50%"><code>ON DELETE CASCADE</code></td></tr>
</tbody></table>

Для восстановления используйте [руководство установки](INSTALL.md).
