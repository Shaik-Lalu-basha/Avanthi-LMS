<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'tutorials';

$module = trim($_GET['module'] ?? '');
if ($module !== '') {
    $stmt = $pdo->prepare("SELECT t.*, u.full_name as author FROM tutorials t LEFT JOIN users u ON t.created_by = u.id WHERE t.module = ? ORDER BY t.created_at DESC");
    $stmt->execute([$module]);
} else {
    $stmt = $pdo->query("SELECT t.*, u.full_name as author FROM tutorials t LEFT JOIN users u ON t.created_by = u.id ORDER BY t.created_at DESC");
}
$tutorials = $stmt->fetchAll();

$modules = ['PythonVerse','WebVerse','AIVerse','CloudVerse','DataVerse','AppVerse','CareerVerse'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tutorials | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Tutorials Library</h1>
        <p>Quick-reference articles and concept explainers across all modules.</p>
      </div>
    </div>

    <div class="panel" style="display:flex; gap:10px; flex-wrap:wrap;">
      <a href="tutorials.php" class="btn btn-sm <?= $module==='' ? 'btn-primary' : 'btn-outline' ?>">All</a>
      <?php foreach ($modules as $m): ?>
        <a href="tutorials.php?module=<?= urlencode($m) ?>" class="btn btn-sm <?= $module===$m ? 'btn-primary' : 'btn-outline' ?>"><?= e($m) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="grid grid-3">
      <?php foreach ($tutorials as $t): ?>
        <div class="card">
          <div class="icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
          <span class="badge badge-info" style="margin-bottom:10px;"><?= e($t['module']) ?></span>
          <h3><?= e($t['title']) ?></h3>
          <p><?= e(mb_strimwidth($t['content'], 0, 120, '...')) ?></p>
          <p style="font-size:12px; color:var(--text-muted); margin:10px 0;">By <?= e($t['author'] ?: 'AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY') ?></p>
          <button class="btn btn-primary btn-sm btn-block" data-modal-target="#readModal<?= $t['id'] ?>">Read Tutorial</button>
        </div>

        <div class="modal-overlay" id="readModal<?= $t['id'] ?>">
          <div class="modal-box" style="max-width:600px; max-height:85vh; overflow-y:auto;">
            <span class="modal-close" data-modal-close>&times;</span>
            <span class="badge badge-info"><?= e($t['module']) ?></span>
            <h3 style="margin-top:10px;"><?= e($t['title']) ?></h3>
            <?php if ($t['video_url']): ?>
              <div style="margin:14px 0; border-radius:12px; overflow:hidden;">
                <iframe src="<?= e($t['video_url']) ?>" style="width:100%; height:220px; border:0;" allowfullscreen loading="lazy"></iframe>
              </div>
            <?php endif; ?>
            <p style="font-size:14px; line-height:1.8; white-space:pre-line; margin-top:10px;"><?= e($t['content']) ?></p>
            <?php if ($t['resource_link']): ?>
              <a href="<?= e($t['resource_link']) ?>" target="_blank" rel="noopener" style="font-size:13px; color:var(--primary); display:inline-block; margin-top:12px;">
                <i class="fa-solid fa-paperclip"></i> View Additional Resource
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (!$tutorials): ?>
        <div class="empty-state"><i class="fa-solid fa-graduation-cap"></i><p>No tutorials available for this filter yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

