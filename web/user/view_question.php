<?php
// view_question.php  (fixed)
// ---------------------------------------------------------------
// 1) убрано лишнее pre-processing регулярками
// 2) описания / ответы обёрнуты в .ck-content
// 3) добалены стили CKEditor + локальный override
// ---------------------------------------------------------------

require_once __DIR__ . '/../config.php';
header('X-Content-Type-Options: nosniff');

/* ------------ CSRF‑токен ------------------------------------- */
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ------------ Авторизация ------------------------------------ */
if (!isset($_SESSION['user_id'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        http_response_code(403);
        echo json_encode(['success'=>false,'error'=>'AUTH']);
        exit;
    }
    header('Location: ../login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

/* =================================================================
   1.  ОБРАБОТКА AJAX‑ЗАПРОСА НА УДАЛЕНИЕ                          |
   ================================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {

    header('Content-Type: application/json; charset=utf-8');

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        echo json_encode(['success'=>false,'error'=>'BAD_JSON']); exit;
    }
    if (!isset($input['csrf_token']) || $input['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['success'=>false,'error'=>'CSRF']); exit;
    }

    $aid = filter_var($input['answer_id'] ?? null, FILTER_VALIDATE_INT);
    $qid = filter_var($_GET['id']        ?? null, FILTER_VALIDATE_INT);
    if (!$aid || !$qid){
        echo json_encode(['success'=>false,'error'=>'ID']); exit;
    }

    /* проверяем, что ответ принадлежит юзеру И относится к этому question_id */
    $stmt = $conn->prepare(
        'SELECT id FROM answers WHERE id = ? AND user_id = ? AND question_id = ?'
    );
    $stmt->bind_param('iii', $aid, $user_id, $qid);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        echo json_encode(['success'=>false,'error'=>'NO_RIGHTS']); exit;
    }
    $stmt->close();

    /* удаляем */
    $stmtDel = $conn->prepare('DELETE FROM answers WHERE id = ?');
    $stmtDel->bind_param('i', $aid);
    $stmtDel->execute();
    $stmtDel->close();

    echo json_encode(['success'=>true]);
    exit;
}

/* =================================================================
   2.  ОТРИСОВКА СТРАНИЦЫ                                          |
   ================================================================= */

/* ------------ ID вопроса -------------------------------------- */
$qid = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$qid) { header('Location: dashboard.php'); exit; }

/* ------------ Вопрос ------------------------------------------ */
$stmt = $conn->prepare('SELECT * FROM questions WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $qid, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { portfolio_page_message(404,'Заметка не найдена','Она могла быть удалена или принадлежать другому кабинету.','/user/dashboard.php'); }
$question = $res->fetch_assoc();
$stmt->close();

/* ------------ Пагинация ответов ------------------------------- */
$perPage = 10;
$page = filter_input(
    INPUT_GET,
    'page',
    FILTER_VALIDATE_INT,
    ['options'=>['default'=>1,'min_range'=>1]]
);

$stmtCnt = $conn->prepare(
    'SELECT COUNT(*) cnt FROM answers WHERE question_id = ?'
);
$stmtCnt->bind_param('i',$qid);
$stmtCnt->execute();
$totalAnswers = (int)$stmtCnt->get_result()->fetch_assoc()['cnt'];
$stmtCnt->close();

$totalPages = max(1,(int)ceil($totalAnswers/$perPage));
$page       = min($page,$totalPages);
$offset     = ($page-1)*$perPage;

/* ------------ Получаем ответы -------------------------------- */
$answers=[];
$stmtAns=$conn->prepare(
    'SELECT * FROM answers WHERE question_id=? ORDER BY created_at DESC LIMIT ? OFFSET ?'
);
$stmtAns->bind_param('iii',$qid,$perPage,$offset);
$stmtAns->execute();
$ansRes=$stmtAns->get_result();
while($a=$ansRes->fetch_assoc()){ $answers[]=$a; }
$stmtAns->close();

/* ------------ Файлы‑вложения ---------------------------------- */
$files=[];
$stmtFiles=$conn->prepare('SELECT * FROM files WHERE question_id=?');
$stmtFiles->bind_param('i',$qid);
$stmtFiles->execute();
$fileRes=$stmtFiles->get_result();
while($f=$fileRes->fetch_assoc()){ $files[]=$f; }
$stmtFiles->close();

/* ------------ Ошибка формы ------------------------------------ */
$answer_error = isset($_GET['error']) ? 'Ответ не может быть пустым.' : '';
?>
<?php include __DIR__ . '/../templates/header.php'; ?>

    <!-- ------------------------------------------------ CSS / libs -->
    <link rel="stylesheet"
          href="/assets/css/view_question.css?ver=7"> <!-- *** PATCH: новая версия -->
    <!-- *** PATCH -->
    

    
    

    <main class="view-question-page">

        <!-- ------------------------------------------------ ВОПРОС -->
        <div class="card">
            <h1 class="card-header"><?= htmlspecialchars($question['title']) ?></h1>
            <div class="card-body">

                <!-- ----- метаданные вопроса ----- -->
                <div class="question-meta">
                    <span class="date"><?= date('d.m.Y H:i',strtotime($question['created_at'])) ?></span>
                    <span class="category"><?= htmlspecialchars($question['category']) ?></span>
                    <span class="status-label">
                    <?php
                    echo match($question['status']){
                        'solved'   => '<span class="status solved"><i class="fas fa-circle-check"></i>&nbsp;Решено</span>',
                        'canceled' => '<span class="status canceled"><i class="fas fa-ban"></i>&nbsp;Отменено</span>',
                        default    => '<span class="status unsolved"><i class="fas fa-circle-xmark"></i>&nbsp;Не&nbsp;решено</span>',
                    };
                    ?>
                </span>
                </div>

                <!-- ----- описание вопроса ----- -->
                <!-- *** PATCH: .ck-content + без лишних reg‑exp -->
                <div class="question-description ck-content">
                    <?= portfolio_safe_html($question['description']) ?>
                </div>

                <!-- ----- вложения (если есть) ----- -->
                <?php if($files): ?>
                    <div class="attachments-section"><strong>Вложения:</strong><ul>
                            <?php foreach($files as $f): ?>
                                <li><a href="download.php?id=<?= $f['id'] ?>">
                                        <i class="fas fa-paperclip"></i> <?= htmlspecialchars($f['original_name']) ?>
                                    </a></li>
                            <?php endforeach; ?>
                        </ul></div>
                <?php endif; ?>

                <div class="question-actions">
                    <a href="edit_question.php?id=<?= $question['id'] ?>" class="btn">Редактировать</a>
                </div>
            </div>
        </div>

        <!-- ------------------------------------------------ ОТВЕТЫ -->
        <div class="card">
            <div class="card-header">Ответы</div>
            <div class="card-body answers-section">

                <?php if($answers): $commentNum=$totalAnswers-$offset; ?>
                    <?php foreach($answers as $ans): ?>
                        <div class="answer-item" id="answer-<?= $ans['id'] ?>">

                            <?php if($ans['user_id']===$user_id): ?>
                                <button class="delete-answer"
                                        data-id="<?= $ans['id'] ?>"
                                        title="Удалить ответ">
                                    <i class="fas fa-times"></i>
                                </button>
                            <?php endif; ?>

                            <?php
                            // *** PATCH: выводим без рег‑эксп удаления <p><br>
                            $content   = portfolio_safe_html($ans['content']);
                            $isHtml    = strip_tags($content) !== $content;
                            $wrapClass = $isHtml ? 'ck-content' : 'plain-text';
                            ?>
                            <div class="answer-content <?= $wrapClass ?>">
                                <?= $content ?>
                            </div>

                            <div class="answer-meta">
                                <em>Комментарий № <?= $commentNum ?> к заметке.</em>
                                <span class="date"><?= date('d.m.Y H:i',strtotime($ans['created_at'])) ?></span>
                            </div>
                        </div>
                        <?php $commentNum--; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Ответов пока нет.</p>
                <?php endif; ?>

                <?php if($totalPages>1): ?>
                    <nav class="pagination">
                        <?php if($page>1): ?>
                            <a href="?id=<?= $qid ?>&page=<?= $page-1 ?>">&laquo;&nbsp;Пред.</a>
                        <?php endif; ?>
                        <?php for($p=1;$p<=$totalPages;$p++): ?>
                            <?= $p==$page ? "<strong>{$p}</strong>" : "<a href=\"?id={$qid}&page={$p}\">{$p}</a>" ?>
                        <?php endfor; ?>
                        <?php if($page<$totalPages): ?>
                            <a href="?id=<?= $qid ?>&page=<?= $page+1 ?>">След.&nbsp;&raquo;</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>

            </div>
        </div>

        <!-- ------------------------------------------------ ФОРМА ОТВЕТА -->
        <div class="card">
            <div class="card-header">Добавить ответ</div>
            <div class="card-body">
                <?php if($answer_error): ?><div class="alert error"><?= $answer_error ?></div><?php endif; ?>
                <form method="post" action="add_answer.php" class="answer-form">
                    <input type="hidden" name="question_id" value="<?= $question['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <textarea name="content" id="answer" rows="5"></textarea><br>
                    <button type="submit" class="btn">Отправить</button>
                </form>
            </div>
        </div>

    </main>

    <!-- ------------------------------------------------ scripts -->
    

<?php include __DIR__ . '/../templates/footer.php'; ?>
