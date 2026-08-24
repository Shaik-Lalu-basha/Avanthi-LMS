<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'reports';

$moduleStats = $pdo->query("
    SELECT module, COUNT(*) as total_courses,
    (SELECT COUNT(*) FROM enrollments e JOIN courses c2 WHERE c2.id = e.course_id AND c2.module = c.module) as total_enrollments
    FROM courses c GROUP BY module
")->fetchAll();

$topStudents = $pdo->query("SELECT full_name, email, xp_points FROM users WHERE role='student' ORDER BY xp_points DESC LIMIT 10")->fetchAll();

$attendanceStats = $pdo->query("
    SELECT status, COUNT(*) as total FROM attendance GROUP BY status
")->fetchAll();

$totalAssignments = $pdo->query("SELECT COUNT(*) FROM assignments")->fetchColumn();
$totalSubmissions = $pdo->query("SELECT COUNT(*) FROM submissions")->fetchColumn();
$pendingProjects = $pdo->query("SELECT COUNT(*) FROM projects WHERE status='pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports &amp; Analytics | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Reports &amp; Analytics</h1>
        <p>Platform-wide performance and engagement insights.</p>
      </div>
    </div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-main);"><i class="fa-solid fa-file-pen"></i></div>
        <div><h3><?= (int)$totalAssignments ?></h3><p>Assignments Created</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-warm);"><i class="fa-solid fa-paper-plane"></i></div>
        <div><h3><?= (int)$totalSubmissions ?></h3><p>Submissions Received</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#f7971e,#ffd200);"><i class="fa-solid fa-hourglass-half"></i></div>
        <div><h3><?= (int)$pendingProjects ?></h3><p>Pending Project Reviews</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#00c9ff,#92fe9d);"><i class="fa-solid fa-clipboard-check"></i></div>
        <div>
          <?php
            $present = 0; $absent = 0;
            foreach ($attendanceStats as $a) { if ($a['status']==='present') $present = $a['total']; else $absent = $a['total']; }
            $total = $present + $absent;
            $pct = $total > 0 ? round(($present/$total)*100) : 0;
          ?>
          <h3><?= $pct ?>%</h3><p>Overall Attendance</p>
        </div>
      </div>
    </div>

    <div class="grid" style="grid-template-columns: 1.3fr 1fr;">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-chart-simple"></i> Module Performance</h3></div>
        <?php if ($moduleStats): ?>
        <table>
          <thead><tr><th>Module</th><th>Courses</th><th>Enrollments</th></tr></thead>
          <tbody>
          <?php foreach ($moduleStats as $m): ?>
            <tr>
              <td><span class="badge badge-info"><?= e($m['module']) ?></span></td>
              <td><?= (int)$m['total_courses'] ?></td>
              <td><?= (int)$m['total_enrollments'] ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-chart-simple"></i><p>No data available yet.</p></div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-ranking-star"></i> Top Students (by XP)</h3></div>
        <?php if ($topStudents): ?>
          <?php foreach ($topStudents as $i => $s): ?>
            <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #f1f1f8;">
              <div style="display:flex; align-items:center; gap:10px;">
                <span class="badge badge-info">#<?= $i+1 ?></span>
                <div>
                  <strong style="font-size:13px;"><?= e($s['full_name']) ?></strong>
                  <p style="font-size:11px; color:var(--text-muted);"><?= e($s['email']) ?></p>
                </div>
              </div>
              <span class="badge badge-success"><?= (int)$s['xp_points'] ?> XP</span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-ranking-star"></i><p>No student data yet.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

