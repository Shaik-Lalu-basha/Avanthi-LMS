<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'attendance';
$studentId = $_SESSION['user_id'];

$attendance = $pdo->prepare("
    SELECT a.*, c.title as course_title FROM attendance a
    JOIN courses c ON a.course_id = c.id
    WHERE a.student_id = ? ORDER BY a.attendance_date DESC
");
$attendance->execute([$studentId]);
$attendance = $attendance->fetchAll();

$present = count(array_filter($attendance, fn($a) => $a['status'] === 'present'));
$total = count($attendance);
$pct = $total > 0 ? round(($present / $total) * 100) : 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Attendance | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>My Attendance</h1>
        <p>Track your attendance across all enrolled courses.</p>
      </div>
    </div>

    <div class="stat-grid" style="grid-template-columns: repeat(3, 1fr);">
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-main);"><i class="fa-solid fa-percent"></i></div>
        <div><h3><?= $pct ?>%</h3><p>Overall Attendance</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--success);"><i class="fa-solid fa-check"></i></div>
        <div><h3><?= $present ?></h3><p>Days Present</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--danger);"><i class="fa-solid fa-xmark"></i></div>
        <div><h3><?= $total - $present ?></h3><p>Days Absent</p></div>
      </div>
    </div>

    <div class="panel">
      <?php if ($attendance): ?>
      <table>
        <thead><tr><th>Date</th><th>Course</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($attendance as $a): ?>
          <tr>
            <td><?= date('d M Y (D)', strtotime($a['attendance_date'])) ?></td>
            <td><?= e($a['course_title']) ?></td>
            <td><span class="badge <?= $a['status']==='present'?'badge-success':'badge-danger' ?>"><?= ucfirst($a['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-clipboard-check"></i><p>No attendance records yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

