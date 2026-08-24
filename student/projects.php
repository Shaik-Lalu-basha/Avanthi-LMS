<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'projects';
$studentId = $_SESSION['user_id'];
$success = '';
$error = '';

$myCourses = $pdo->prepare("SELECT c.id, c.title FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE e.student_id = ?");
$myCourses->execute([$studentId]);
$myCourses = $myCourses->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $title = trim($_POST['project_title']);
    $link = trim($_POST['project_link']);
    $description = trim($_POST['description']);
    $course_id = $_POST['course_id'] ?: null;

    if (empty($title)) {
        $error = "Project title is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO projects (student_id, course_id, project_title, project_link, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$studentId, $course_id, $title, $link, $description]);
        $success = "Project submitted for review!";
    }
}

$myProjects = $pdo->prepare("
    SELECT p.*, c.title as course_title FROM projects p
    LEFT JOIN courses c ON p.course_id = c.id
    WHERE p.student_id = ? ORDER BY p.created_at DESC
");
$myProjects->execute([$studentId]);
$myProjects = $myProjects->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Projects | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>My Projects</h1>
        <p>Submit your mini &amp; major projects for faculty review.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addProjectModal"><i class="fa-solid fa-plus"></i> Submit Project</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <?php if ($myProjects): ?>
      <table>
        <thead><tr><th>Project</th><th>Course</th><th>Link</th><th>Status</th><th>Submitted</th></tr></thead>
        <tbody>
        <?php foreach ($myProjects as $p): ?>
          <tr>
            <td><?= e($p['project_title']) ?></td>
            <td><?= e($p['course_title'] ?: '—') ?></td>
            <td><?php if ($p['project_link']): ?><a href="<?= e($p['project_link']) ?>" target="_blank" rel="noopener">View <i class="fa-solid fa-up-right-from-square"></i></a><?php else: ?>—<?php endif; ?></td>
            <td><span class="badge <?= $p['status']==='approved'?'badge-success':($p['status']==='rejected'?'badge-danger':'badge-warning') ?>"><?= ucfirst($p['status']) ?></span></td>
            <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-diagram-project"></i><p>You haven't submitted any projects yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<div class="modal-overlay" id="addProjectModal">
  <div class="modal-box">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-diagram-project"></i> Submit New Project</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group"><label>Project Title</label><input type="text" name="project_title" required></div>
      <div class="form-group">
        <label>Related Course (optional)</label>
        <select name="course_id">
          <option value="">-- None --</option>
          <?php foreach ($myCourses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Project Link (GitHub / Live Demo)</label><input type="url" name="project_link" placeholder="https://github.com/..."></div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
      <button type="submit" class="btn btn-primary btn-block">Submit for Review</button>
    </form>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

