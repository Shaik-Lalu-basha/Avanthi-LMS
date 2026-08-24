<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'quizzes';
$studentId = $_SESSION['user_id'];

$quizzes = $pdo->prepare("
    SELECT z.*, c.title as course_title,
    (SELECT COUNT(*) FROM quiz_questions q WHERE q.quiz_id = z.id) as question_count,
    (SELECT MAX(score) FROM quiz_attempts qa WHERE qa.quiz_id = z.id AND qa.student_id = ?) as best_score,
    (SELECT COUNT(*) FROM quiz_attempts qa2 WHERE qa2.quiz_id = z.id AND qa2.student_id = ?) as attempt_count
    FROM quizzes z
    JOIN courses c ON z.course_id = c.id
    JOIN enrollments e ON e.course_id = c.id
    WHERE e.student_id = ?
    ORDER BY z.created_at DESC
");
$quizzes->execute([$studentId, $studentId, $studentId]);
$quizzes = $quizzes->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Practice Quizzes | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Practice Quizzes</h1>
        <p>Test your knowledge with daily coding challenges and interview-style questions.</p>
      </div>
    </div>

    <div class="grid grid-3">
      <?php foreach ($quizzes as $q):
        $diffClass = match($q['difficulty']) {
            'easy' => 'badge-success', 'medium' => 'badge-warning', 'hard' => 'badge-danger', default => 'badge-info'
        };
      ?>
        <div class="card">
          <div class="icon-box"><i class="fa-solid fa-circle-question"></i></div>
          <span class="badge badge-info" style="margin-right:6px;"><?= e($q['course_title']) ?></span>
          <span class="badge <?= $diffClass ?>"><?= ucfirst($q['difficulty']) ?></span>
          <h3 style="margin-top:12px;"><?= e($q['title']) ?></h3>
          <p><?= e($q['description']) ?></p>
          <p style="font-size:12px; color:var(--text-muted); margin:10px 0;">
            <i class="fa-solid fa-list"></i> <?= (int)$q['question_count'] ?> questions
            <?php if ($q['attempt_count'] > 0): ?>
              &nbsp;|&nbsp; Best: <?= (int)$q['best_score'] ?>/<?= (int)$q['question_count'] ?>
            <?php endif; ?>
          </p>
          <a href="take_quiz.php?id=<?= $q['id'] ?>" class="btn btn-primary btn-block btn-sm">
            <?= $q['attempt_count'] > 0 ? 'Retake Quiz' : 'Start Quiz' ?>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (!$quizzes): ?>
        <div class="empty-state"><i class="fa-solid fa-circle-question"></i><p>No quizzes available yet. Enroll in a course to unlock practice quizzes.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

