<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'projects';
$facultyId = $_SESSION['user_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $project_id = (int)$_POST['project_id'];
    $status = in_array($_POST['status'], ['approved','rejected']) ? $_POST['status'] : 'pending';

    $stmt = $pdo->prepare("UPDATE projects SET status = ? WHERE id = ?");
    $stmt->execute([$status, $project_id]);

    if ($status === 'approved') {
        $stmt2 = $pdo->prepare("SELECT student_id FROM projects WHERE id = ?");
        $stmt2->execute([$project_id]);
        $sid = $stmt2->fetchColumn();
        if ($sid) {
            $pdo->prepare("UPDATE users SET xp_points = xp_points + 25 WHERE id = ?")->execute([$sid]);
        }
    }
    $success = "Project status updated!";
}

$projects = $pdo->query("
    SELECT p.*, u.full_name as student_name, c.title as course_title
    FROM projects p
    JOIN users u ON p.student_id = u.id
    LEFT JOIN courses c ON p.course_id = c.id
    ORDER BY p.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project Reviews | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Project Reviews</h1>
        <p>Approve or reject student project submissions.</p>
      </div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <?php if ($projects): ?>
      <table>
        <thead><tr><th>Student</th><th>Project Title</th><th>Course</th><th>Link</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($projects as $p): ?>
          <tr>
            <td><?= e($p['student_name']) ?></td>
            <td><?= e($p['project_title']) ?></td>
            <td><?= e($p['course_title'] ?: '—') ?></td>
            <td><?php if ($p['project_link']): ?><a href="<?= e($p['project_link']) ?>" target="_blank" rel="noopener">View Link <i class="fa-solid fa-up-right-from-square"></i></a><?php else: ?>—<?php endif; ?></td>
            <td>
              <span class="badge <?= $p['status']==='approved'?'badge-success':($p['status']==='rejected'?'badge-danger':'badge-warning') ?>">
                <?= ucfirst($p['status']) ?>
              </span>
            </td>
            <td>
              <form method="POST" style="display:flex; gap:6px;">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                <button type="submit" name="status" value="approved" class="btn btn-sm btn-success">Approve</button>
                <button type="submit" name="status" value="rejected" class="btn btn-sm btn-danger">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-diagram-project"></i><p>No projects submitted yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

