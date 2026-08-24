<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'quizzes';
$facultyId = $_SESSION['user_id'];
$success = '';
$error = '';

$courses = $pdo->prepare("SELECT id, title FROM courses WHERE faculty_id = ? ORDER BY title");
$courses->execute([$facultyId]);
$courses = $courses->fetchAll();
$courseIds = array_column($courses, 'id');

function facultyOwnsQuiz(PDO $pdo, int $quizId, int $facultyId): bool {
    $stmt = $pdo->prepare("SELECT q.id FROM quizzes q JOIN courses c ON q.course_id = c.id WHERE q.id = ? AND c.faculty_id = ?");
    $stmt->execute([$quizId, $facultyId]);
    return (bool)$stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['add_quiz'])) {
        $course_id = (int)$_POST['course_id'];
        if (in_array($course_id, $courseIds)) {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $difficulty = in_array($_POST['difficulty'], ['easy','medium','hard','company']) ? $_POST['difficulty'] : 'easy';
            $stmt = $pdo->prepare("INSERT INTO quizzes (course_id, title, description, difficulty, created_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$course_id, $title, $description, $difficulty, $facultyId]);
            $success = "Quiz created! Now add questions to it below.";
        } else {
            $error = "You can only create quizzes for your own courses.";
        }
    }

    if (isset($_POST['add_question'])) {
        $quiz_id = (int)$_POST['quiz_id'];
        if (facultyOwnsQuiz($pdo, $quiz_id, $facultyId)) {
            $q = trim($_POST['question_text']);
            $a = trim($_POST['option_a']);
            $b = trim($_POST['option_b']);
            $c = trim($_POST['option_c']);
            $d = trim($_POST['option_d']);
            $correct = in_array($_POST['correct_option'], ['a','b','c','d']) ? $_POST['correct_option'] : 'a';
            $explanation = trim($_POST['explanation']);
            $stmt = $pdo->prepare("INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$quiz_id, $q, $a, $b, $c, $d, $correct, $explanation]);
            $success = "Question added to quiz!";
        } else {
            $error = "Invalid quiz.";
        }
    }

    if (isset($_POST['delete_quiz'])) {
        $quiz_id = (int)$_POST['quiz_id'];
        if (facultyOwnsQuiz($pdo, $quiz_id, $facultyId)) {
            $pdo->prepare("DELETE FROM quizzes WHERE id = ?")->execute([$quiz_id]);
            $success = "Quiz deleted.";
        }
    }

    if (isset($_POST['delete_question'])) {
        $qid = (int)$_POST['question_id'];
        $quiz_id = (int)$_POST['quiz_id'];
        if (facultyOwnsQuiz($pdo, $quiz_id, $facultyId)) {
            $pdo->prepare("DELETE FROM quiz_questions WHERE id = ?")->execute([$qid]);
            $success = "Question deleted.";
        }
    }
}

$quizzes = [];
if ($courseIds) {
    $in = implode(',', array_fill(0, count($courseIds), '?'));
    $stmt = $pdo->prepare("
        SELECT z.*, c.title as course_title, (SELECT COUNT(*) FROM quiz_questions q WHERE q.quiz_id = z.id) as question_count
        FROM quizzes z JOIN courses c ON z.course_id = c.id
        WHERE z.course_id IN ($in) ORDER BY z.created_at DESC
    ");
    $stmt->execute($courseIds);
    $quizzes = $stmt->fetchAll();
}

$viewQuiz = (int)($_GET['quiz_id'] ?? 0);
$questions = [];
if ($viewQuiz && facultyOwnsQuiz($pdo, $viewQuiz, $facultyId)) {
    $stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY order_no, id");
    $stmt->execute([$viewQuiz]);
    $questions = $stmt->fetchAll();
} else {
    $viewQuiz = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Quizzes | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <h1>Quizzes &amp; Questions</h1>
        <p>Create practice and interview-style questions for your courses.</p>
      </div>
      <?php if ($courses): ?>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addQuizModal"><i class="fa-solid fa-plus"></i> New Quiz</button>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <?php if (!$courses): ?>
      <div class="panel"><div class="empty-state"><i class="fa-solid fa-circle-question"></i><p>You don't have any assigned courses yet. Contact your admin.</p></div></div>
    <?php else: ?>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-circle-question"></i> My Quizzes</h3></div>
      <?php if ($quizzes): ?>
      <table>
        <thead><tr><th>Title</th><th>Course</th><th>Difficulty</th><th>Questions</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($quizzes as $q): ?>
          <tr>
            <td><?= e($q['title']) ?></td>
            <td><span class="badge badge-info"><?= e($q['course_title']) ?></span></td>
            <td><span class="badge badge-warning"><?= ucfirst($q['difficulty']) ?></span></td>
            <td><?= (int)$q['question_count'] ?> questions</td>
            <td style="display:flex; gap:6px;">
              <a href="?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-outline">Manage Questions</a>
              <form method="POST" onsubmit="return confirm('Delete this quiz and all its questions?');">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>">
                <button type="submit" name="delete_quiz" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-circle-question"></i><p>No quizzes created yet.</p></div>
      <?php endif; ?>
    </div>

    <?php if ($viewQuiz): ?>
    <div class="grid" style="grid-template-columns: 1fr 1.3fr;">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-plus"></i> Add Question</h3></div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <input type="hidden" name="quiz_id" value="<?= $viewQuiz ?>">
          <div class="form-group"><label>Question</label><textarea name="question_text" rows="2" required></textarea></div>
          <div class="form-group"><label>Option A</label><input type="text" name="option_a" required></div>
          <div class="form-group"><label>Option B</label><input type="text" name="option_b" required></div>
          <div class="form-group"><label>Option C</label><input type="text" name="option_c" required></div>
          <div class="form-group"><label>Option D</label><input type="text" name="option_d" required></div>
          <div class="form-group">
            <label>Correct Option</label>
            <select name="correct_option" required>
              <option value="a">Option A</option><option value="b">Option B</option>
              <option value="c">Option C</option><option value="d">Option D</option>
            </select>
          </div>
          <div class="form-group"><label>Explanation (shown after answering)</label><textarea name="explanation" rows="2"></textarea></div>
          <button type="submit" name="add_question" class="btn btn-primary btn-block">Add Question</button>
        </form>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-list"></i> Questions in this Quiz</h3></div>
        <?php if ($questions): ?>
          <?php foreach ($questions as $i => $q): ?>
            <div style="padding:14px 0; border-bottom:1px solid #f1f1f8;">
              <div style="display:flex; justify-content:space-between;">
                <strong style="font-size:14px;">Q<?= $i+1 ?>. <?= e($q['question_text']) ?></strong>
                <form method="POST" onsubmit="return confirm('Delete this question?');">
                  <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                  <input type="hidden" name="question_id" value="<?= $q['id'] ?>">
                  <input type="hidden" name="quiz_id" value="<?= $viewQuiz ?>">
                  <button type="submit" name="delete_question" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
              <p style="font-size:13px; margin-top:6px; color:var(--text-muted);">
                A) <?= e($q['option_a']) ?> &nbsp; B) <?= e($q['option_b']) ?> &nbsp; C) <?= e($q['option_c']) ?> &nbsp; D) <?= e($q['option_d']) ?>
              </p>
              <span class="badge badge-success">Correct: <?= strtoupper($q['correct_option']) ?></span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-list"></i><p>No questions added to this quiz yet.</p></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </main>
</div>

<div class="modal-overlay" id="addQuizModal">
  <div class="modal-box">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-circle-question"></i> Create New Quiz</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group">
        <label>Course</label>
        <select name="course_id" required>
          <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Quiz Title</label><input type="text" name="title" required></div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="2"></textarea></div>
      <div class="form-group">
        <label>Difficulty</label>
        <select name="difficulty">
          <option value="easy">Easy</option><option value="medium">Medium</option>
          <option value="hard">Hard</option><option value="company">Company Level</option>
        </select>
      </div>
      <button type="submit" name="add_quiz" class="btn btn-primary btn-block">Create Quiz</button>
    </form>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

