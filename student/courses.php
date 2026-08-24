<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'courses';
$studentId = $_SESSION['user_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['enroll_course'])) {
        $course_id = (int)$_POST['course_id'];
        $stmt = $pdo->prepare("INSERT IGNORE INTO enrollments (student_id, course_id, progress) VALUES (?, ?, 0)");
        $stmt->execute([$studentId, $course_id]);
        $success = "Enrolled successfully! Start learning now.";
    }
}

if (isset($_GET['enroll_required'])) {
    $success = "Please enroll in this course first to access its content.";
}

$allCourses = $pdo->query("
    SELECT c.*, u.full_name as faculty_name FROM courses c
    LEFT JOIN users u ON c.faculty_id = u.id ORDER BY c.module
")->fetchAll();

$myEnrollments = $pdo->prepare("SELECT course_id, progress FROM enrollments WHERE student_id = ?");
$myEnrollments->execute([$studentId]);
$enrolledMap = [];
foreach ($myEnrollments->fetchAll() as $row) { $enrolledMap[$row['course_id']] = $row['progress']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Courses | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Courses</h1>
        <p>Browse and enroll in learning modules.</p>
      </div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="grid grid-3">
      <?php foreach ($allCourses as $c):
        $isEnrolled = isset($enrolledMap[$c['id']]);
        $progress = $enrolledMap[$c['id']] ?? 0;
      ?>
        <div class="card">
          <div class="icon-box"><i class="fa-solid fa-layer-group"></i></div>
          <span class="badge badge-info" style="margin-bottom:10px;"><?= e($c['module']) ?></span>
          <h3><?= e($c['title']) ?></h3>
          <p><?= e($c['description']) ?></p>
          <p style="font-size:12px; color:var(--text-muted); margin:10px 0;">
            <i class="fa-solid fa-chalkboard-user"></i> <?= e($c['faculty_name'] ?: 'Not Assigned') ?>
          </p>

          <?php if ($isEnrolled): ?>
            <div class="progress-bar" style="margin-bottom:10px;"><span style="width:<?= (int)$progress ?>%;"></span></div>
            <p style="font-size:12px; color:var(--text-muted); margin-bottom:10px;"><?= (int)$progress ?>% complete</p>
            <a href="course_detail.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-block btn-sm">
              <i class="fa-solid fa-book-open"></i> Continue Learning
            </a>
          <?php else: ?>
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
              <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
              <button type="submit" name="enroll_course" class="btn btn-primary btn-block btn-sm">Enroll Now</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (!$allCourses): ?>
        <div class="empty-state"><i class="fa-solid fa-layer-group"></i><p>No courses available yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

