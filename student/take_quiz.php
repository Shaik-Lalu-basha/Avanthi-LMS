<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'quizzes';
$studentId = $_SESSION['user_id'];

$quizId = (int)($_GET['id'] ?? 0);

// Verify quiz exists and student is enrolled in its course
$quizStmt = $pdo->prepare("
    SELECT z.*, c.title as course_title FROM quizzes z
    JOIN courses c ON z.course_id = c.id
    JOIN enrollments e ON e.course_id = c.id
    WHERE z.id = ? AND e.student_id = ?
");
$quizStmt->execute([$quizId, $studentId]);
$quiz = $quizStmt->fetch();

if (!$quiz) {
    header('Location: quizzes.php');
    exit;
}

$questionsStmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY order_no, id");
$questionsStmt->execute([$quizId]);
$questions = $questionsStmt->fetchAll();

$results = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $answers = $_POST['answer'] ?? [];
    $score = 0;
    $results = [];

    foreach ($questions as $q) {
        $given = $answers[$q['id']] ?? null;
        $isCorrect = ($given === $q['correct_option']);
        if ($isCorrect) $score++;
        $results[$q['id']] = ['given' => $given, 'correct' => $isCorrect];
    }

    $total = count($questions);
    $stmt = $pdo->prepare("INSERT INTO quiz_attempts (student_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
    $stmt->execute([$studentId, $quizId, $score, $total]);

    // Award small XP based on performance
    $xpEarned = $score * 2;
    $pdo->prepare("UPDATE users SET xp_points = xp_points + ? WHERE id = ?")->execute([$xpEarned, $studentId]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($quiz['title']) ?> | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
  .quiz-q { padding:20px; border:1.5px solid #eef0fb; border-radius:14px; margin-bottom:16px; }
  .quiz-q.correct { border-color:#b7ebd7; background:#f0fdf9; }
  .quiz-q.wrong { border-color:#f5c6cb; background:#fdecea; }
  .option-row { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:10px; border:1.5px solid #eef0fb; margin-top:8px; cursor:pointer; transition:0.2s; }
  .option-row:hover { border-color:var(--primary); }
  .option-row input { margin:0; }
</style>
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <a href="quizzes.php" style="font-size:13px; color:var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Back to Quizzes</a>
        <h1 style="margin-top:6px;"><?= e($quiz['title']) ?></h1>
        <p><span class="badge badge-info"><?= e($quiz['course_title']) ?></span> &nbsp; <?= e($quiz['description']) ?></p>
      </div>
    </div>

    <?php if ($results !== null):
      $total = count($questions);
      $score = array_sum(array_map(fn($r) => $r['correct'] ? 1 : 0, $results));
      $pct = $total > 0 ? round(($score/$total)*100) : 0;
    ?>
      <div class="panel" style="text-align:center;">
        <h2 style="font-size:32px; color:var(--primary);"><?= $score ?> / <?= $total ?></h2>
        <p style="color:var(--text-muted);">You scored <?= $pct ?>% — +<?= $score*2 ?> XP earned!</p>
        <a href="take_quiz.php?id=<?= $quizId ?>" class="btn btn-outline btn-sm" style="margin-top:10px;">Retake Quiz</a>
        <a href="quizzes.php" class="btn btn-primary btn-sm" style="margin-top:10px;">Back to Quizzes</a>
      </div>

      <?php foreach ($questions as $i => $q):
        $r = $results[$q['id']];
      ?>
        <div class="quiz-q <?= $r['correct'] ? 'correct' : 'wrong' ?>">
          <strong>Q<?= $i+1 ?>. <?= e($q['question_text']) ?></strong>
          <p style="margin-top:8px; font-size:14px;">
            Your answer: <strong><?= $r['given'] ? strtoupper($r['given']) . ') ' . e($q['option_' . $r['given']]) : 'Not answered' ?></strong>
            <?php if (!$r['correct']): ?>
              <br>Correct answer: <strong><?= strtoupper($q['correct_option']) ?>) <?= e($q['option_' . $q['correct_option']]) ?></strong>
            <?php endif; ?>
          </p>
          <?php if ($q['explanation']): ?>
            <p style="font-size:13px; color:var(--text-muted); margin-top:6px;"><i class="fa-solid fa-lightbulb"></i> <?= e($q['explanation']) ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

    <?php else: ?>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <?php foreach ($questions as $i => $q): ?>
          <div class="quiz-q">
            <strong>Q<?= $i+1 ?>. <?= e($q['question_text']) ?></strong>
            <?php foreach (['a','b','c','d'] as $opt): ?>
              <label class="option-row">
                <input type="radio" name="answer[<?= $q['id'] ?>]" value="<?= $opt ?>" required>
                <span><?= strtoupper($opt) ?>) <?= e($q['option_' . $opt]) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>

        <?php if ($questions): ?>
          <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-paper-plane"></i> Submit Quiz</button>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-circle-question"></i><p>This quiz has no questions yet.</p></div>
        <?php endif; ?>
      </form>
    <?php endif; ?>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

