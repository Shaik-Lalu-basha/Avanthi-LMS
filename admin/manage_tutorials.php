<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'tutorials';
$success = '';
$error = '';

$modules = ['PythonVerse','WebVerse','AIVerse','CloudVerse','DataVerse','AppVerse','CareerVerse'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['add_tutorial'])) {
        $module = trim($_POST['module']);
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $video_url = trim($_POST['video_url']);
        $resource_link = trim($_POST['resource_link']);

        $stmt = $pdo->prepare("INSERT INTO tutorials (module, title, content, video_url, resource_link, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$module, $title, $content, $video_url ?: null, $resource_link ?: null, $_SESSION['user_id']]);
        $success = "Tutorial published successfully!";
    }

    if (isset($_POST['delete_tutorial'])) {
        $id = (int)$_POST['tutorial_id'];
        $pdo->prepare("DELETE FROM tutorials WHERE id = ?")->execute([$id]);
        $success = "Tutorial deleted.";
    }
}

$tutorials = $pdo->query("
    SELECT t.*, u.full_name as author FROM tutorials t
    LEFT JOIN users u ON t.created_by = u.id
    ORDER BY t.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Tutorials | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <p>Publish standalone knowledge-base articles, available to all students.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addTutorialModal"><i class="fa-solid fa-plus"></i> New Tutorial</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="grid grid-3">
      <?php foreach ($tutorials as $t): ?>
        <div class="card">
          <div class="icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
          <span class="badge badge-info" style="margin-bottom:10px;"><?= e($t['module']) ?></span>
          <h3><?= e($t['title']) ?></h3>
          <p><?= e(mb_strimwidth($t['content'], 0, 140, '...')) ?></p>
          <p style="font-size:12px; color:var(--text-muted); margin:10px 0;">By <?= e($t['author'] ?: 'AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY') ?> &nbsp;|&nbsp; <?= date('d M Y', strtotime($t['created_at'])) ?></p>
          <form method="POST" onsubmit="return confirm('Delete this tutorial?');">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <input type="hidden" name="tutorial_id" value="<?= $t['id'] ?>">
            <button type="submit" name="delete_tutorial" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i> Delete</button>
          </form>
        </div>
      <?php endforeach; ?>
      <?php if (!$tutorials): ?>
        <div class="empty-state"><i class="fa-solid fa-graduation-cap"></i><p>No tutorials published yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<div class="modal-overlay" id="addTutorialModal">
  <div class="modal-box" style="max-width:560px;">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-graduation-cap"></i> Publish New Tutorial</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group">
        <label>Module</label>
        <select name="module" required>
          <?php foreach ($modules as $m): ?><option value="<?= e($m) ?>"><?= e($m) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
      <div class="form-group"><label>Content</label><textarea name="content" rows="6" required placeholder="Write the tutorial content here..."></textarea></div>
      <div class="form-group"><label>Video URL (optional)</label><input type="url" name="video_url" placeholder="https://www.youtube.com/embed/VIDEO_ID"></div>
      <div class="form-group"><label>Resource Link (optional)</label><input type="url" name="resource_link"></div>
      <button type="submit" name="add_tutorial" class="btn btn-primary btn-block">Publish Tutorial</button>
    </form>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

