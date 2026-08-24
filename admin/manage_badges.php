<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'badges';
require_once __DIR__ . '/../includes/badge_medal.php';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['add_badge'])) {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $criteria = trim($_POST['criteria']);
        $language = trim($_POST['language'] ?? '');

        if (!$title || !$description || !$criteria) {
            $error = 'Title, description, and criteria are required to create a badge.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO badges (title, description, criteria, language) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $criteria, $language ?: null]);
            $success = 'Badge created successfully.';
        }
    }
        if (isset($_POST['add_recommended_badges'])) {
          $recommendedBadges = [
            ['Bronze', 'The first achievement level in the AVANTHI GROUPS coding journey.', 'Begin your coding journey and complete your first learning task.'],
            ['Silver', 'A growing coding level showing consistent progress.', 'Build consistent progress across coding and learning activities.'],
            ['Gold', 'A high coding level earned through strong performance.', 'Reach a high standard across coding challenges and achievements.'],
            ['Diamond', 'An outstanding coding level for exceptional performance.', 'Demonstrate exceptional coding performance across the platform.'],
            ['Legend', 'The highest AVANTHI GROUPS coding progression level.', 'Reach the highest overall coding level and achievement standard.'],
            ['Code Rookie', 'Beginner who starts their coding journey.', 'Complete your first coding lesson.'],
            ['Problem Solver', 'Solves coding challenges.', 'Solve coding problems successfully.'],
            ['Speed Coder', 'Solves problems in less time.', 'Complete timed coding challenges efficiently.'],
            ['Streak Master', 'Maintains a consistent coding streak.', 'Practice coding consistently for seven days.'],
            ['Bug Hunter', 'Identifies and fixes bugs.', 'Fix errors in coding exercises.'],
            ['Logic Master', 'Shows excellent logical thinking.', 'Demonstrate strong logic across coding tasks.'],
            ['Code Warrior', 'Actively solves coding problems.', 'Complete multiple coding challenges.'],
            ['Tech Explorer', 'Learns and explores multiple technologies.', 'Complete learning activities across multiple modules.'],
            ['Gold Hacker', 'High-level coding achievement.', 'Reach advanced coding performance.'],
            ['Diamond Hacker', 'Outstanding coding performance.', 'Reach exceptional coding performance.'],
            ['TechVerse Legend', 'Highest-level achievement.', 'Reach the highest overall coding level.'],
            ['AVANTHI GROUPS Champion', 'Top performer in the LMS.', 'Become a top-performing student on the platform.']
          ];
          $insertBadge = $pdo->prepare('INSERT INTO badges (title, description, criteria) SELECT ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM badges WHERE title = ?)');
          foreach ($recommendedBadges as $recommendedBadge) {
            $insertBadge->execute([$recommendedBadge[0], $recommendedBadge[1], $recommendedBadge[2], $recommendedBadge[0]]);
          }
          $pdo->prepare("UPDATE badges SET title = 'AVANTHI GROUPS Champion' WHERE title = 'SLB Champion'")->execute();
          $success = 'Recommended achievement badges are ready in the catalog.';
        }
    if (isset($_POST['award_badge'])) {
        $badgeId = (int)$_POST['badge_id'];
        $studentId = (int)$_POST['student_id'];
        $notes = trim($_POST['notes']);

        $validate = $pdo->prepare("SELECT id FROM badges WHERE id = ?");
        $validate->execute([$badgeId]);
        if (!$validate->fetch()) {
            $error = 'Selected badge does not exist.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO user_badges (badge_id, student_id, awarded_by, notes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$badgeId, $studentId, $_SESSION['user_id'], $notes ?: null]);
            $success = 'Badge awarded to student.';
        }
    }
    if (isset($_POST['delete_badge'])) {
        $badgeId = (int)$_POST['badge_id'];
        $pdo->prepare("DELETE FROM badges WHERE id = ?")->execute([$badgeId]);
        $success = 'Badge deleted successfully.';
    }
}

$badges = $pdo->query("SELECT * FROM badges ORDER BY created_at DESC")->fetchAll();
$students = $pdo->query("SELECT id, full_name, email FROM users WHERE role='student' ORDER BY full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Badges | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Badge Management</h1>
        <p>Create badge milestones and award them to students after reviewing progress.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="grid" style="grid-template-columns: 1fr 1fr; gap:20px;">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-award"></i> Create New Badge</h3></div>
        <form method="POST" style="margin-bottom:16px;">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <button type="submit" name="add_recommended_badges" class="btn btn-outline btn-block"><i class="fa-solid fa-wand-magic-sparkles"></i> Add 12 Recommended Badges</button>
        </form>
        <form method="POST" class="needs-validation">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <div class="form-group"><label>Badge Title</label><input type="text" name="title" required></div>
          <div class="form-group"><label>Programming Language</label><input type="text" name="language" placeholder="Python, JavaScript, Java, PHP, C++"></div>
          <div class="form-group"><label>Description</label><textarea name="description" rows="3" required></textarea></div>
          <div class="form-group"><label>Criteria</label><textarea name="criteria" rows="3" required></textarea></div>
          <button type="submit" name="add_badge" class="btn btn-primary btn-block">Create Badge</button>
        </form>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-user-plus"></i> Award Badge</h3></div>
        <form method="POST" class="needs-validation">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <div class="form-group"><label>Select Badge</label><select name="badge_id" required><option value="">Select a badge</option><?php foreach ($badges as $badge): ?><option value="<?= $badge['id'] ?>"><?= e($badge['language'] ? $badge['language'] . ': ' : '') ?><?= e($badge['title']) ?></option><?php endforeach; ?></select></div>
          <div class="form-group"><label>Select Student</label><select name="student_id" required><option value="">Select a student</option><?php foreach ($students as $student): ?><option value="<?= $student['id'] ?>"><?= e($student['full_name']) ?> (<?= e($student['email']) ?>)</option><?php endforeach; ?></select></div>
          <div class="form-group"><label>Notes</label><textarea name="notes" rows="2" placeholder="Optional note for the student"></textarea></div>
          <button type="submit" name="award_badge" class="btn btn-primary btn-block">Award Badge</button>
        </form>
      </div>
    </div>

    <div class="panel" style="margin-top:20px;">
      <div class="panel-header"><h3><i class="fa-solid fa-list"></i> Badge Catalog</h3></div>
      <?php if ($badges): ?>
      <table>
        <thead><tr><th>Title</th><th>Language</th><th>Criteria</th><th>Created</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($badges as $badge): ?>
            <tr>
              <td><?= e($badge['title']) ?></td>
              <td><?= e($badge['language'] ?: 'General') ?></td>
              <td><?= e($badge['criteria']) ?></td>
              <td><?= date('d M Y', strtotime($badge['created_at'])) ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Delete this badge?');">
                  <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                  <input type="hidden" name="badge_id" value="<?= $badge['id'] ?>">
                  <button type="submit" name="delete_badge" class="btn btn-sm btn-outline">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-award"></i><p>No badges created yet.</p></div>
      <?php endif; ?>
    </div>

  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

