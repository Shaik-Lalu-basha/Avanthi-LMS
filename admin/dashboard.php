<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'dashboard';

$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$totalFaculty  = $pdo->query("SELECT COUNT(*) FROM users WHERE role='faculty'")->fetchColumn();
$totalCourses  = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalProjects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$totalPendingCodeReviews = $pdo->query("SELECT COUNT(*) FROM lesson_submissions WHERE status='pending'")->fetchColumn();

$recentStudents = $pdo->query("SELECT * FROM users WHERE role='student' ORDER BY created_at DESC LIMIT 5")->fetchAll();
$allStudents = $pdo->query("SELECT * FROM users WHERE role='student' ORDER BY created_at DESC")->fetchAll();
$recentActivity = $pdo->query("SELECT a.*, u.full_name, u.role FROM activity_log a JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT 8")->fetchAll();

$courseEnrollCounts = $pdo->query("
    SELECT c.title, c.module, COUNT(e.id) as enrolled
    FROM courses c LEFT JOIN enrollments e ON c.id = e.course_id
    GROUP BY c.id ORDER BY enrolled DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Welcome back, <?= e(explode(' ', $_SESSION['full_name'])[0]) ?> 👋</h1>
        <p>Here's what's happening across AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY today.</p>
      </div>
      <div class="topbar-right">
        <a href="manage_courses.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Course</a>
        <a href="database.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-database"></i> Database Records</a>
      </div>
    </div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-main);"><i class="fa-solid fa-user-graduate"></i></div>
        <div><h3 data-counter="<?= (int)$totalStudents ?>">0</h3><p>Total Students</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-warm);"><i class="fa-solid fa-chalkboard-user"></i></div>
        <div><h3 data-counter="<?= (int)$totalFaculty ?>">0</h3><p>Total Faculty</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#00c9ff,#92fe9d);"><i class="fa-solid fa-layer-group"></i></div>
        <div><h3 data-counter="<?= (int)$totalCourses ?>">0</h3><p>Active Courses</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#f7971e,#ffd200);"><i class="fa-solid fa-diagram-project"></i></div>
        <div><h3 data-counter="<?= (int)$totalProjects ?>">0</h3><p>Projects Submitted</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#7b82ff,#d4b8ff);"><i class="fa-solid fa-code"></i></div>
        <div><h3 data-counter="<?= (int)$totalPendingCodeReviews ?>">0</h3><p>Pending Code Reviews</p></div>
      </div>
    </div>

    <div class="grid" style="grid-template-columns: 1.4fr 1fr;">
      <div class="panel">
        <div class="panel-header">
          <h3><i class="fa-solid fa-user-plus"></i> Student Directory</h3>
          <a href="manage_students.php" class="btn btn-outline btn-sm">Manage All</a>
        </div>
        <?php if ($allStudents): ?>
        <table>
          <thead><tr><th>Student</th><th>Contact</th><th>Year / Branch</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($allStudents as $s): ?>
            <tr>
              <td>
                <div style="display:flex; align-items:center; gap:10px;">
                  <img src="<?= SITE_URL ?>/<?= e($s['profile_image'] ?? 'assets/images/default-avatar.png') ?>" alt="avatar" style="width:38px; height:38px; border-radius:50%; object-fit:cover; border:2px solid #e8ebf8;">
                  <div>
                    <strong><?= e($s['full_name']) ?></strong><br>
                    <span style="font-size:12px; color:var(--text-muted);"><?= e($s['email']) ?></span>
                  </div>
                </div>
              </td>
              <td><?= e($s['phone'] ?: '—') ?></td>
              <td><?= e(($s['year'] ?: '—') . ($s['branch'] ? ' / ' . $s['branch'] : '')) ?></td>
              <td><span class="badge <?= $s['status']==='active'?'badge-success':'badge-danger' ?>"><?= ucfirst($s['status']) ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-user-graduate"></i><p>No students yet.</p></div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-bolt"></i> Recent Activity</h3></div>
        <?php if ($recentActivity): ?>
          <?php foreach ($recentActivity as $act): ?>
            <div style="display:flex; justify-content:space-between; padding:12px 0; border-bottom:1px solid #f1f1f8;">
              <div>
                <strong style="font-size:13px;"><?= e($act['full_name']) ?></strong>
                <p style="font-size:12px; color:var(--text-muted);"><?= e($act['activity']) ?></p>
              </div>
              <span style="font-size:11px; color:var(--text-muted);"><?= date('d M, h:i A', strtotime($act['created_at'])) ?></span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-clock"></i><p>No recent activity.</p></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-fire"></i> Top Enrolled Courses</h3></div>
      <?php if ($courseEnrollCounts): ?>
      <table>
        <thead><tr><th>Course</th><th>Module</th><th>Enrollments</th></tr></thead>
        <tbody>
        <?php foreach ($courseEnrollCounts as $c): ?>
          <tr>
            <td><?= e($c['title']) ?></td>
            <td><span class="badge badge-info"><?= e($c['module']) ?></span></td>
            <td><?= (int)$c['enrolled'] ?> students</td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-layer-group"></i><p>No courses added yet.</p></div>
      <?php endif; ?>
    </div>

    <div class="panel" style="margin-top:20px;">
      <div class="panel-header">
        <h3><i class="fa-solid fa-database"></i> Complete Database</h3>
        <a href="database.php" class="btn btn-outline btn-sm">View All Records</a>
      </div>
      <p style="color:var(--text-muted);">Open every live database table, including enrollments, attendance, submissions, progress, notifications, battles, and placement profiles.</p>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

