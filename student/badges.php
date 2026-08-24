<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'badges';
$studentId = $_SESSION['user_id'];
require_once __DIR__ . '/../includes/badge_medal.php';

$badges = $pdo->prepare(
    "SELECT ub.*, b.title, b.description, b.criteria, b.image_url, b.language, u.full_name as awarded_by_name
     FROM user_badges ub
     JOIN badges b ON b.id = ub.badge_id
     LEFT JOIN users u ON u.id = ub.awarded_by
     WHERE ub.student_id = ?
     ORDER BY ub.awarded_at DESC"
);
$badges->execute([$studentId]);
$badges = $badges->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Badges | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>My Badges</h1>
        <p>Badges awarded for completing live coding tasks, modules, and faculty-reviewed progress.</p>
      </div>
    </div>

    <div class="grid grid-3">
      <?php if ($badges): ?>
        <?php foreach ($badges as $badge): ?>
          <div class="card">
            <?= renderBadgeMedal($badge['title'], $_SESSION['full_name']) ?>
            <?php if (!empty($badge['language'])): ?>
              <span class="badge badge-info" style="margin-bottom:10px; display:inline-block;"><?= e($badge['language']) ?></span>
            <?php endif; ?>
            <h3><?= e($badge['title']) ?></h3>
            <p><?= e($badge['description']) ?></p>
            <p style="font-size:13px; color:var(--text-muted); margin-top:8px;">Awarded by <?= e($badge['awarded_by_name'] ?: 'System') ?> on <?= date('d M Y', strtotime($badge['awarded_at'])) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-award"></i><p>No badges earned yet. Complete lessons and submit correct code to unlock your first badge.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

