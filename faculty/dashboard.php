<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'dashboard';
$facultyId = $_SESSION['user_id'];

$myCourses = $pdo->prepare("SELECT * FROM courses WHERE faculty_id = ?");
$myCourses->execute([$facultyId]);
$myCourses = $myCourses->fetchAll();
$courseIds = array_column($myCourses, 'id');

$totalStudents = 0;
$totalAssignments = 0;
$pendingSubmissions = 0;

if ($courseIds) {
    $in = implode(',', array_fill(0, count($courseIds), '?'));
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT student_id) FROM enrollments WHERE course_id IN ($in)");
    $stmt->execute($courseIds);
    $totalStudents = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM assignments WHERE course_id IN ($in)");
    $stmt->execute($courseIds);
    $totalAssignments = $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        WHERE a.course_id IN ($in) AND s.grade IS NULL
    ");
    $stmt->execute($courseIds);
    $pendingSubmissions = $stmt->fetchColumn();
}

$pendingProjects = $pdo->query("SELECT COUNT(*) FROM projects WHERE status='pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty Dashboard | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Welcome, <?= e(explode(' ', $_SESSION['full_name'])[0]) ?> 👨‍🏫</h1>
        <p>Here's an overview of your courses and students.</p>
      </div>
      <div class="topbar-right">
        <a href="assignments.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> New Assignment</a>
      </div>
    </div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-main);"><i class="fa-solid fa-layer-group"></i></div>
        <div><h3 data-counter="<?= count($myCourses) ?>">0</h3><p>My Courses</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-warm);"><i class="fa-solid fa-user-graduate"></i></div>
        <div><h3 data-counter="<?= (int)$totalStudents ?>">0</h3><p>Total Students</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#00c9ff,#92fe9d);"><i class="fa-solid fa-file-pen"></i></div>
        <div><h3 data-counter="<?= (int)$totalAssignments ?>">0</h3><p>Assignments Created</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#f7971e,#ffd200);"><i class="fa-solid fa-hourglass-half"></i></div>
        <div><h3 data-counter="<?= (int)$pendingSubmissions ?>">0</h3><p>Pending Grading</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#7b82ff,#d4b8ff);"><i class="fa-solid fa-code"></i></div>
        <div><h3 data-counter="<?= (int)$pendingCodeReviews ?? 0 ?>">0</h3><p>Pending Code Reviews</p></div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header">
        <h3><i class="fa-solid fa-layer-group"></i> My Assigned Courses</h3>
      </div>
      <?php if ($myCourses): ?>
      <table>
        <thead><tr><th>Course</th><th>Module</th><th>Stage</th></tr></thead>
        <tbody>
        <?php foreach ($myCourses as $c): ?>
          <tr>
            <td><?= e($c['title']) ?></td>
            <td><span class="badge badge-info"><?= e($c['module']) ?></span></td>
            <td><?= e($c['stage']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-layer-group"></i><p>No courses assigned to you yet. Contact your admin.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

