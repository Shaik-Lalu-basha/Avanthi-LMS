<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$activePage = 'notifications';
$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['mark_all_read'])) {
        markAllNotificationsRead($pdo, $userId);
    } elseif (isset($_POST['notification_id'])) {
        markNotificationRead($pdo, $userId, (int)$_POST['notification_id']);
    }
}

$notifications = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notifications->execute([$userId]);
$notifications = $notifications->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <h1>Notifications</h1>
        <p>All updates from course reviews, approvals, rejections, and system alerts.</p>
      </div>
      <div class="topbar-right">
        <form method="POST" style="display:inline-block;">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <button type="submit" name="mark_all_read" class="btn btn-primary btn-sm"><i class="fa-solid fa-check-double"></i> Mark all read</button>
        </form>
      </div>
    </div>

    <div class="panel">
      <?php if ($notifications): ?>
        <?php foreach ($notifications as $notification): ?>
          <div class="notification-item <?= $notification['is_read'] ? 'read' : 'unread' ?>" style="padding:16px; border-bottom:1px solid #f3f4fb; display:flex; justify-content:space-between; align-items:start; gap:12px;">
            <div>
              <p style="margin:0; font-size:14px; color:var(--text-dark);"><?= e($notification['message']) ?></p>
              <?php if ($notification['link']): ?>
                <a href="<?= e($notification['link']) ?>" style="font-size:12px; color:var(--primary);">View details</a>
              <?php endif; ?>
              <p style="margin:8px 0 0 0; font-size:11px; color:#888;"><?= date('d M Y, h:i A', strtotime($notification['created_at'])) ?></p>
            </div>
            <?php if (!$notification['is_read']): ?>
              <form method="POST" style="margin:0;">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="notification_id" value="<?= $notification['id'] ?>">
                <button type="submit" class="btn btn-sm btn-outline">Mark read</button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-bell-slash"></i><p>No notifications yet. Your dashboard will show alerts here.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>

