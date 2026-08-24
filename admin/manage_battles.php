<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'admin_battles';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $difficulty = trim($_POST['difficulty'] ?? 'medium');
    $duration = (int) ($_POST['duration_minutes'] ?? 30);
    $status = trim($_POST['status'] ?? 'active');
    $startTime = trim($_POST['start_time'] ?? date('Y-m-d H:i:s'));
    $endTime = trim($_POST['end_time'] ?? date('Y-m-d H:i:s', strtotime('+30 minutes')));

    if ($title !== '') {
        $stmt = $pdo->prepare("INSERT INTO coding_battles (title, description, difficulty, duration_minutes, start_time, end_time, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $difficulty, $duration, $startTime, $endTime, $status, $_SESSION['user_id']]);
        $successMessage = 'Coding battle created successfully.';
    }
}

$battleStmt = $pdo->prepare("SELECT cb.*, u.full_name FROM coding_battles cb LEFT JOIN users u ON u.id = cb.created_by ORDER BY cb.created_at DESC");
$battleStmt->execute();
$battles = $battleStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Coding Battles | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div><h1><i class="fa-solid fa-swords"></i> Manage Coding Battles</h1><p>Create live challenges and manage student participation.</p></div>
    </div>

    <?php if (!empty($successMessage)): ?><div class="alert alert-success"><?= e($successMessage) ?></div><?php endif; ?>

    <div class="panel">
      <div class="panel-header"><h3>Create New Battle</h3></div>
      <form method="post" class="placement-form">
        <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
        <div class="grid" style="grid-template-columns:repeat(3,1fr); gap:12px;">
          <div class="form-group"><label>Difficulty</label><select name="difficulty"><option value="easy">Easy</option><option value="medium" selected>Medium</option><option value="hard">Hard</option><option value="company">Company</option></select></div>
          <div class="form-group"><label>Duration (mins)</label><input type="number" name="duration_minutes" value="30"></div>
          <div class="form-group"><label>Status</label><select name="status"><option value="draft">Draft</option><option value="active" selected>Active</option><option value="closed">Closed</option></select></div>
        </div>
        <div class="grid" style="grid-template-columns:repeat(2,1fr); gap:12px;">
          <div class="form-group"><label>Start Time</label><input type="datetime-local" name="start_time" value="<?= date('Y-m-d\TH:i') ?>"></div>
          <div class="form-group"><label>End Time</label><input type="datetime-local" name="end_time" value="<?= date('Y-m-d\TH:i', strtotime('+30 minutes')) ?>"></div>
        </div>
        <button class="btn btn-primary btn-sm" type="submit">Create Battle</button>
      </form>
    </div>

    <div class="panel">
      <div class="panel-header"><h3>Existing Battles</h3></div>
      <?php if ($battles): ?>
        <table>
          <thead><tr><th>Title</th><th>Difficulty</th><th>Status</th><th>Duration</th><th>Created By</th></tr></thead>
          <tbody>
            <?php foreach ($battles as $battle): ?>
              <tr>
                <td><?= e($battle['title']) ?></td>
                <td><?= e($battle['difficulty']) ?></td>
                <td><?= e($battle['status']) ?></td>
                <td><?= (int) $battle['duration_minutes'] ?> mins</td>
                <td><?= e($battle['full_name'] ?? 'Admin') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?><div class="empty-state"><i class="fa-solid fa-swords"></i><p>No battles created yet.</p></div><?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

