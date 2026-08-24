<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'badges';
$facultyId = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['award_badge'])) {
        $badgeId = (int)$_POST['badge_id'];
        $studentId = (int)$_POST['student_id'];
        $notes = trim($_POST['notes']);

        $badgeCheck = $pdo->prepare("SELECT id FROM badges WHERE id = ?");
        $badgeCheck->execute([$badgeId]);
        if (!$badgeCheck->fetch()) {
            $error = 'Selected badge does not exist.';
        } else {
            $studentCheck = $pdo->prepare(
                "SELECT DISTINCT u.id FROM users u
                 JOIN enrollments e ON e.student_id = u.id
                 JOIN courses c ON c.id = e.course_id
                 WHERE u.id = ? AND c.faculty_id = ?"
            );
            $studentCheck->execute([$studentId, $facultyId]);
            if (!$studentCheck->fetch()) {
                $error = 'Student is not enrolled in one of your courses.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO user_badges (badge_id, student_id, awarded_by, notes) VALUES (?, ?, ?, ?)");
                $stmt->execute([$badgeId, $studentId, $facultyId, $notes ?: null]);
                $success = 'Badge awarded successfully.';
            }
        }
    }
}

$badges = $pdo->query("SELECT * FROM badges ORDER BY title ASC")->fetchAll();
$students = $pdo->prepare(
    "SELECT DISTINCT u.id, u.full_name, u.email FROM users u
     JOIN enrollments e ON e.student_id = u.id
     JOIN courses c ON c.id = e.course_id
     WHERE c.faculty_id = ? AND u.role = 'student'
     ORDER BY u.full_name"
);
$students->execute([$facultyId]);
$students = $students->fetchAll();
$awards = $pdo->prepare(
    "SELECT ub.*, b.title, b.language, u.full_name as student_name
     FROM user_badges ub
     JOIN badges b ON b.id = ub.badge_id
     JOIN users u ON u.id = ub.student_id
     WHERE ub.awarded_by = ?
     ORDER BY ub.awarded_at DESC"
);
$awards->execute([$facultyId]);
$awards = $awards->fetchAll();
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
        <h1>Badge Awards</h1>
        <p>Award badges to students in your courses after reviewing their coding progress.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-award"></i> Award a Badge</h3></div>
      <form method="POST" class="needs-validation">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <div class="form-group"><label>Available Badge</label><select name="badge_id" required><option value="">Select badge</option><?php foreach ($badges as $badge): ?><option value="<?= $badge['id'] ?>"><?= e($badge['language'] ? $badge['language'] . ': ' : '') ?><?= e($badge['title']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Student</label><select name="student_id" required><option value="">Select student</option><?php foreach ($students as $student): ?><option value="<?= $student['id'] ?>"><?= e($student['full_name']) ?> (<?= e($student['email']) ?>)</option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Notes</label><textarea name="notes" rows="2" placeholder="Optional badge note"></textarea></div>
        <button type="submit" name="award_badge" class="btn btn-primary btn-block">Award Badge</button>
      </form>
    </div>

    <div class="panel" style="margin-top:20px;">
      <div class="panel-header"><h3><i class="fa-solid fa-list"></i> Badges You Have Awarded</h3></div>
      <?php if ($awards): ?>
      <table>
        <thead><tr><th>Badge</th><th>Language</th><th>Student</th><th>Date</th></tr></thead>
        <tbody>
          <?php foreach ($awards as $award): ?>
          <tr>
            <td><?= e($award['title']) ?></td>
            <td><?= e($award['language'] ?: 'General') ?></td>
            <td><?= e($award['student_name']) ?></td>
            <td><?= date('d M Y', strtotime($award['awarded_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-award"></i><p>You haven't awarded any badges yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

