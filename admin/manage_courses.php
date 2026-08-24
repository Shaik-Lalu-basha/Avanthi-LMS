<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'courses';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['add_course'])) {
        $title = trim($_POST['title']);
        $module = trim($_POST['module']);
        $description = trim($_POST['description']);
        $stage = trim($_POST['stage']);
        $faculty_id = $_POST['faculty_id'] ?: null;

        $stmt = $pdo->prepare("INSERT INTO courses (title, module, description, stage, faculty_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $module, $description, $stage, $faculty_id]);
        $success = "Course added successfully!";
    }

    if (isset($_POST['delete_course'])) {
        $id = (int)$_POST['course_id'];
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Course deleted successfully!";
    }
}

$courses = $pdo->query("
    SELECT c.*, u.full_name as faculty_name,
    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) as enrolled_count
    FROM courses c LEFT JOIN users u ON c.faculty_id = u.id
    ORDER BY c.created_at DESC
")->fetchAll();

$facultyList = $pdo->query("SELECT id, full_name FROM users WHERE role='faculty' AND status='active'")->fetchAll();

$modules = ['PythonVerse','WebVerse','AIVerse','CloudVerse','DataVerse','AppVerse','CareerVerse'];
$stages = ['Stage 1 - Foundation','Stage 2 - Programming','Stage 3 - Software Development','Stage 4 - Advanced Technologies','Stage 5 - Industry Experience','Stage 6 - Placement Preparation'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Courses | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Manage Courses</h1>
        <p>Create and manage learning modules and courses.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addCourseModal"><i class="fa-solid fa-plus"></i> Add Course</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="grid grid-3">
      <?php foreach ($courses as $c): ?>
        <div class="card">
          <div class="icon-box"><i class="fa-solid fa-layer-group"></i></div>
          <span class="badge badge-info" style="margin-bottom:10px;"><?= e($c['module']) ?></span>
          <h3><?= e($c['title']) ?></h3>
          <p><?= e($c['description']) ?></p>
          <p style="margin-top:10px; font-size:12px; color:var(--text-muted);">
            <i class="fa-solid fa-chalkboard-user"></i> <?= e($c['faculty_name'] ?: 'Not Assigned') ?> &nbsp;|&nbsp;
            <i class="fa-solid fa-user-graduate"></i> <?= (int)$c['enrolled_count'] ?> enrolled
          </p>
          <form method="POST" style="margin-top:14px;" onsubmit="return confirm('Delete this course permanently?');">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
            <button type="submit" name="delete_course" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i> Delete</button>
          </form>
        </div>
      <?php endforeach; ?>
      <?php if (!$courses): ?>
        <div class="empty-state"><i class="fa-solid fa-layer-group"></i><p>No courses added yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<div class="modal-overlay" id="addCourseModal">
  <div class="modal-box">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-layer-group"></i> Add New Course</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group"><label>Course Title</label><input type="text" name="title" required></div>
      <div class="form-group">
        <label>Module</label>
        <select name="module" required>
          <?php foreach ($modules as $m): ?><option value="<?= e($m) ?>"><?= e($m) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Learning Stage</label>
        <select name="stage" required>
          <?php foreach ($stages as $s): ?><option value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Assign Faculty</label>
        <select name="faculty_id">
          <option value="">-- Not Assigned --</option>
          <?php foreach ($facultyList as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['full_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="3" required></textarea></div>
      <button type="submit" name="add_course" class="btn btn-primary btn-block">Add Course</button>
    </form>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

