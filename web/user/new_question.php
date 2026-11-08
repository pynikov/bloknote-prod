<?php
require_once __DIR__ . '/../config.php';

// Инициализация CSRF-токена, если он ещё не создан
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
// Приводим user_id к int, на всякий случай
$user_id = (int)$_SESSION['user_id'];

$title            = '';
$category         = '';
$description_text = '';
$status           = 'unsolved';
$error            = '';

// Если форма отправлена
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Проверка CSRF-токена
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Если токен не совпадает, выводим ошибку (или делаем редирект)
        $error = 'Неверный CSRF-токен. Обновите страницу и повторите попытку.';
    } else {
        // Чтение полей из POST
        $title            = trim($_POST['title'] ?? '');
        $category         = trim($_POST['category'] ?? '');
        $description_text = $_POST['description'] ?? '';
        $status           = $_POST['status'] ?? 'unsolved';

        // Минимальная проверка заполненности
        if ($title === '' || $description_text === '') {
            $error = 'Пожалуйста, заполните заголовок и описание вопроса.';
        } else {
            // Сохраняем вопрос в БД
            $stmt = $conn->prepare(
                'INSERT INTO questions
                     (user_id, title, description, category, status, created_at, is_favorite)
                 VALUES (?, ?, ?, ?, ?, NOW(), 0)'
            );
            $stmt->bind_param('issss', $user_id, $title, $description_text, $category, $status);

            if ($stmt->execute()) {
                $question_id = $conn->insert_id;
                $stmt->close();

                // --- Обработка вложений ---
                // Разрешаем только jpg, jpeg, png, txt, до 5МБ = 5242880
                if (!empty($_FILES['attachments']['name'][0])) {
                    for ($i = 0; $i < count($_FILES['attachments']['name']); $i++) {
                        $fname = $_FILES['attachments']['name'][$i];
                        $fsize = $_FILES['attachments']['size'][$i];
                        $ftmp  = $_FILES['attachments']['tmp_name'][$i];
                        $ferr  = $_FILES['attachments']['error'][$i];

                        if ($ferr === 0 && $fsize > 0) {
                            // Разрешённые расширения
                            $allowed_ext = ['jpg','jpeg','png','txt'];
                            $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));

                            // Проверяем размер и расширение
                            if ($fsize <= 5242880 && in_array($ext, $allowed_ext)) {
                                // Генерируем уникальное имя файла
                                $stored_name = uniqid($user_id . '_', true) . '.' . $ext;
                                // Перемещаем файл
                                if (move_uploaded_file($ftmp, UPLOAD_DIR . '/' . $stored_name)) {
                                    // Запись в таблицу files
                                    $stmt2 = $conn->prepare(
                                        'INSERT INTO files
                                             (question_id, user_id, original_name, stored_name, size, uploaded_at)
                                         VALUES (?, ?, ?, ?, ?, NOW())'
                                    );
                                    $stmt2->bind_param('iissi', $question_id, $user_id, $fname, $stored_name, $fsize);
                                    $stmt2->execute();
                                    $stmt2->close();
                                }
                            }
                            // Если файл не подходит по размеру или типу — пропускаем без добавления
                        }
                    }
                }

                // Переходим на страницу просмотра
                header('Location: view_question.php?id=' . $question_id);
                exit;
            } else {
                $stmt->close();
                $error = 'Ошибка при добавлении вопроса.';
            }
        }
    }
}
?>
<?php include __DIR__ . '/../templates/header.php'; ?>

<link rel="stylesheet" href="/assets/css/new_question.css">
<main class="new-question-page">
    <h1>Новая заметка</h1>
    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="question-form">
        <!-- CSRF-токен -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Заголовок:*
            <input type="text"
                   name="title"
                   value="<?php echo htmlspecialchars($title); ?>"
                   required>
        </label>
        <br>

        <label>Категория:
            <input type="text"
                   name="category"
                   value="<?php echo htmlspecialchars($category); ?>">
        </label>
        <br>

        <label>Статус:
            <select name="status">
                <option value="unsolved" <?php if ($status === 'unsolved') echo 'selected'; ?>>Не решено</option>
                <option value="solved"   <?php if ($status === 'solved')   echo 'selected'; ?>>Решено</option>
                <option value="canceled" <?php if ($status === 'canceled') echo 'selected'; ?>>Отменено</option>
            </select>
        </label>
        <br>

        <label>Описание:*
            <textarea name="description" id="description"><?php
                echo htmlspecialchars($description_text);
                ?></textarea>
        </label>
        <br>

        <label>Вложения:
            <input type="file" name="attachments[]" multiple>
            <br>
            <small>(Разрешены: .jpg, .jpeg, .png, .txt; размер до 5 МБ)</small>
        </label>
        <br>

        <button type="submit">Сохранить заметку</button>
    </form>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>








