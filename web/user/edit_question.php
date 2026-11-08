<?php
require_once __DIR__ . '/../config.php';

// Инициализация CSRF-токена (если ещё нет)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

// Получаем ID вопроса
$qid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($qid <= 0) {
    // Если ID вопроса некорректен, переходим в дашборд
    header('Location: dashboard.php');
    exit;
}

// Проверяем, что вопрос принадлежит этому пользователю
$stmt = $conn->prepare('SELECT * FROM questions WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $qid, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    // Вопрос не найден или не принадлежит пользователю
    portfolio_page_message(404,'Заметка не найдена','Она могла быть удалена или принадлежать другому кабинету.','/user/dashboard.php');
}
$question = $res->fetch_assoc();
$stmt->close();

// Инициализируем переменные полей
$title            = $question['title'];
$category         = $question['category'];
$description_text = $question['description'];
$status           = $question['status'];
$error            = '';

// Получаем список существующих файлов-вложений для отображения
// (Если хотим строгую параметризацию, можно использовать prepare + bind_param)
$file_res = $conn->query("SELECT * FROM files WHERE question_id = $qid");
$files = [];
if ($file_res) {
    while ($f = $file_res->fetch_assoc()) {
        $files[] = $f;
    }
}
$file_res->close();

// Обработка отправки формы обновления
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Проверяем CSRF-токен
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Неверный CSRF-токен. Пожалуйста, обновите страницу.';
    } else {
        // Считываем поля
        $title            = trim($_POST['title'] ?? '');
        $category         = trim($_POST['category'] ?? '');
        $description_text = $_POST['description'] ?? '';
        $status           = $_POST['status'] ?? 'unsolved';

        // Валидация
        if ($title === '' || $description_text === '') {
            $error = 'Заголовок и описание не должны быть пустыми.';
        } else {
            // Проверяем допустимые статусы
            $valid_statuses = ['unsolved', 'solved', 'canceled'];
            if (!in_array($status, $valid_statuses)) {
                $status = 'unsolved';
            }

            // Обновляем вопрос
            $stmt2 = $conn->prepare('
                UPDATE questions 
                SET title = ?, description = ?, category = ?, status = ? 
                WHERE id = ? AND user_id = ?
            ');
            $stmt2->bind_param('ssssii', $title, $description_text, $category, $status, $qid, $user_id);

            if ($stmt2->execute()) {
                $stmt2->close();

                // Обработка добавления новых файлов
                if (!empty($_FILES['attachments']['name'][0])) {
                    // Разрешённые расширения и максимальный размер (5 MB)
                    $allowed_ext = ['jpg','jpeg','png','txt'];
                    $max_size    = 5242880;

                    for ($i = 0; $i < count($_FILES['attachments']['name']); $i++) {
                        $fname = $_FILES['attachments']['name'][$i];
                        $fsize = $_FILES['attachments']['size'][$i];
                        $ftmp  = $_FILES['attachments']['tmp_name'][$i];
                        $ferr  = $_FILES['attachments']['error'][$i];

                        if ($ferr === 0 && $fsize > 0) {
                            $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));

                            // Проверяем размер и тип файла
                            if ($fsize <= $max_size && in_array($ext, $allowed_ext)) {
                                // Генерируем уникальное имя
                                $stored_name = uniqid($user_id . '_', true) . '.' . $ext;

                                if (move_uploaded_file($ftmp, UPLOAD_DIR . '/' . $stored_name)) {
                                    // Запись в БД
                                    $stmt3 = $conn->prepare('
                                        INSERT INTO files
                                            (question_id, user_id, original_name, stored_name, size, uploaded_at)
                                        VALUES (?, ?, ?, ?, ?, NOW())
                                    ');
                                    $stmt3->bind_param('iissi', $qid, $user_id, $fname, $stored_name, $fsize);
                                    if (!$stmt3->execute()) {
                                        $error = 'Ошибка при сохранении вложения: ' . htmlspecialchars($fname);
                                    }
                                    $stmt3->close();
                                    // Если произошла ошибка — прерываем цикл
                                    if (!empty($error)) break;
                                }
                            } else {
                                $error = 'Файл недопустимого формата или превышает 5 МБ: ' . htmlspecialchars($fname);
                                break;
                            }
                        } else {
                            // Ошибка при загрузке
                            $error = 'Ошибка при загрузке файла: ' . htmlspecialchars($fname);
                            break;
                        }
                    }
                }

                // Если нет ошибок — редирект на просмотр
                if (empty($error)) {
                    header('Location: view_question.php?id=' . $qid);
                    exit;
                }
            } else {
                $stmt2->close();
                $error = 'Ошибка при сохранении изменений.';
            }
        }
    }
}
?>
<?php include __DIR__ . '/../templates/header.php'; ?>

<main class="edit-question-page">
    <h1>Редактировать заметку</h1>
    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="question-form">
        <!-- CSRF-токен -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Заголовок:*
            <input type="text" name="title"
                   value="<?php echo htmlspecialchars($title); ?>"
                   required>
        </label>
        <br>

        <label>Категория:
            <input type="text" name="category"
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

        <!-- Список уже прикреплённых файлов -->
        <?php if (!empty($files)): ?>
            <div class="attachments-list">
                <strong>Прикрепленные файлы:</strong><br>
                <?php foreach ($files as $f): ?>
                    <div class="file-item">
                        <a href="download.php?id=<?php echo $f['id']; ?>">
                            <i class="fas fa-paperclip"></i>
                            <?php echo htmlspecialchars($f['original_name']); ?>
                        </a>
                        <a href="delete_file.php?id=<?php echo $f['id']; ?>"
                           class="delete-file" title="Удалить файл">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <label>Добавить файлы:
            <input type="file" name="attachments[]" multiple>
            <br>
            <small>(Разрешены: .jpg, .jpeg, .png, .txt; размер до 5 МБ)</small>
        </label>
        <br>

        <button type="submit">Сохранить изменения</button>
    </form>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>








