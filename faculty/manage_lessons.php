<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'courses';
$facultyId = $_SESSION['user_id'];
$success = '';
$error = '';

$courses = $pdo->prepare("SELECT id, title FROM courses WHERE faculty_id = ? ORDER BY title");
$courses->execute([$facultyId]);
$courses = $courses->fetchAll();

$selectedCourse = (int)($_GET['course_id'] ?? ($courses[0]['id'] ?? 0));

// Security: make sure the selected course actually belongs to this faculty
$ownsCourse = false;
foreach ($courses as $c) { if ($c['id'] == $selectedCourse) { $ownsCourse = true; break; } }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $course_id = (int)$_POST['course_id'];
    $check = $pdo->prepare("SELECT id FROM courses WHERE id = ? AND faculty_id = ?");
    $check->execute([$course_id, $facultyId]);

    if ($check->fetch()) {
        if (isset($_POST['add_lesson'])) {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $concept = trim($_POST['concept']);
            $syntax = trim($_POST['syntax']);
            $coding_task = trim($_POST['coding_task']);
            $starter_code = trim($_POST['starter_code']);
            $expected_output = trim($_POST['expected_output']);
            $video_url = trim($_POST['video_url']);
            $resource_link = trim($_POST['resource_link']);
            $duration = (int)$_POST['duration_minutes'];
            $order_no = (int)$_POST['order_no'];
            $difficulty = trim($_POST['exercise_difficulty'] ?: 'easy');

            $stmt = $pdo->prepare("INSERT INTO lessons (course_id, title, description, concept, syntax, coding_task, starter_code, expected_output, video_url, resource_link, duration_minutes, order_no, exercise_difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$course_id, $title, $description, $concept ?: null, $syntax ?: null, $coding_task ?: null, $starter_code ?: null, $expected_output ?: null, $video_url ?: null, $resource_link ?: null, $duration ?: 10, $order_no, $difficulty]);
            $success = "Lesson added to syllabus!";
        }

        if (isset($_POST['delete_lesson'])) {
            $lesson_id = (int)$_POST['lesson_id'];
            $pdo->prepare("DELETE FROM lessons WHERE id = ? AND course_id = ?")->execute([$lesson_id, $course_id]);
            $success = "Lesson removed!";
        }
        $selectedCourse = $course_id;
    } else {
        $error = "You are not assigned to this course.";
    }
}

$lessons = [];
if ($selectedCourse && $ownsCourse) {
    $stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY order_no ASC, id ASC");
    $stmt->execute([$selectedCourse]);
    $lessons = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Syllabus | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Manage Course Syllabus</h1>
        <p>Add lessons, videos and resources to the courses you teach.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <?php if (!$courses): ?>
      <div class="panel"><div class="empty-state"><i class="fa-solid fa-layer-group"></i><p>You don't have any assigned courses yet. Contact your admin.</p></div></div>
    <?php else: ?>

    <div class="panel">
      <form method="GET" style="margin-bottom:0;">
        <div class="form-group" style="max-width:400px;">
          <label>Select Course</label>
          <select name="course_id" onchange="this.form.submit()">
            <?php foreach ($courses as $c): ?>
              <option value="<?= $c['id'] ?>" <?= $selectedCourse == $c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 1.3fr;">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-plus"></i> Add Lesson</h3></div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <input type="hidden" name="course_id" value="<?= $selectedCourse ?>">
          <div class="form-group"><label>Lesson Title</label><input type="text" name="title" required></div>
          <div class="form-group"><label>Description</label><textarea name="description" rows="3" required></textarea></div>
          <div class="form-group"><label>Concept / Explanation</label><textarea name="concept" rows="4" placeholder="Explain what this lesson teaches..." required></textarea></div>
          <div class="form-group"><label>Syntax Reference</label><textarea name="syntax" rows="4" placeholder="Show example syntax for the topic..." required></textarea></div>
          <div class="form-group"><label>Coding Task</label><textarea name="coding_task" rows="4" placeholder="Describe the practical coding challenge students must complete..." required></textarea></div>
          <div class="form-group"><label>Starter Code</label><textarea name="starter_code" rows="4" placeholder="Provide starting code for the student to modify..."></textarea></div>
          <div class="form-group"><label>Expected Output</label><input type="text" name="expected_output" placeholder="Exact output expected from the task"></div>
          <div class="form-group"><label>Exercise Difficulty</label>
            <select name="exercise_difficulty">
              <option value="easy">Easy</option>
              <option value="medium">Medium</option>
              <option value="hard">Hard</option>
              <option value="advanced">Advanced</option>
            </select>
          </div>
          <div class="form-group"><label>Video URL (YouTube embed link, optional)</label><input type="url" name="video_url" placeholder="https://www.youtube.com/embed/VIDEO_ID"></div>
          <div class="form-group"><label>Resource Link (optional)</label><input type="url" name="resource_link"></div>
          <div class="form-group"><label>Duration (minutes)</label><input type="number" name="duration_minutes" value="15" min="1"></div>
          <div class="form-group"><label>Order Number</label><input type="number" name="order_no" value="<?= count($lessons) + 1 ?>" min="0"></div>
          <button type="submit" name="add_lesson" class="btn btn-primary btn-block">Add to Syllabus</button>
        </form>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-list-check"></i> Current Syllabus</h3></div>
        <?php if ($lessons): ?>
          <?php foreach ($lessons as $l): ?>
            <div style="display:flex; justify-content:space-between; align-items:flex-start; padding:14px 0; border-bottom:1px solid #f1f1f8;">
              <div>
                <strong style="font-size:14px;">#<?= (int)$l['order_no'] ?> &nbsp; <?= e($l['title']) ?></strong>
                <p style="font-size:12px; color:var(--text-muted); margin-top:4px;"><?= e($l['description']) ?></p>
                <span style="font-size:11px; color:var(--text-muted);"><i class="fa-solid fa-clock"></i> <?= (int)$l['duration_minutes'] ?> min <?= $l['video_url'] ? ' &nbsp;|&nbsp; 🎥 Has video' : '' ?></span>
              </div>
              <form method="POST" onsubmit="return confirm('Delete this lesson?');">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="lesson_id" value="<?= $l['id'] ?>">
                <input type="hidden" name="course_id" value="<?= $selectedCourse ?>">
                <button type="submit" name="delete_lesson" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button>
              </form>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-list-check"></i><p>No lessons added to this course yet. Add the first one!</p></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

