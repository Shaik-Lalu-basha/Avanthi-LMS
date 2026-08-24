<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'courses';
$studentId = $_SESSION['user_id'];

$courseId = (int)($_GET['id'] ?? 0);

$courseStmt = $pdo->prepare("SELECT c.*, u.full_name as faculty_name FROM courses c LEFT JOIN users u ON c.faculty_id = u.id WHERE c.id = ?");
$courseStmt->execute([$courseId]);
$course = $courseStmt->fetch();

if (!$course) {
    header('Location: courses.php');
    exit;
}

// Confirm enrollment
$enrollStmt = $pdo->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
$enrollStmt->execute([$studentId, $courseId]);
$enrollment = $enrollStmt->fetch();

if (!$enrollment) {
    // Auto-redirect to enroll first
    header('Location: courses.php?enroll_required=1');
    exit;
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['toggle_lesson'])) {
        $lessonId = (int)$_POST['lesson_id'];
        // Verify lesson belongs to this course
        $check = $pdo->prepare("SELECT id FROM lessons WHERE id = ? AND course_id = ?");
        $check->execute([$lessonId, $courseId]);

        if ($check->fetch()) {
            $existing = $pdo->prepare("SELECT id FROM lesson_progress WHERE student_id = ? AND lesson_id = ?");
            $existing->execute([$studentId, $lessonId]);
            if ($existing->fetch()) {
                $pdo->prepare("DELETE FROM lesson_progress WHERE student_id = ? AND lesson_id = ?")->execute([$studentId, $lessonId]);
            } else {
                $pdo->prepare("INSERT INTO lesson_progress (student_id, lesson_id, completed) VALUES (?, ?, 1)")->execute([$studentId, $lessonId]);
            }
            recalculateCourseProgress($pdo, $studentId, $courseId);
            $success = "Progress updated!";
        }
    }
}

// Fetch syllabus (lessons) with completion status
$lessons = $pdo->prepare("
    SELECT l.*, lp.completed, lp.completed_at
    FROM lessons l
    LEFT JOIN lesson_progress lp ON lp.lesson_id = l.id AND lp.student_id = ?
    WHERE l.course_id = ?
    ORDER BY l.order_no ASC, l.id ASC
");
$lessons->execute([$studentId, $courseId]);
$lessons = $lessons->fetchAll();

$totalLessons = count($lessons);
$completedLessons = count(array_filter($lessons, fn($l) => (int)$l['completed'] === 1));
$progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

// Assignments specific to this course
$assignments = $pdo->prepare("
    SELECT a.*,
    (SELECT s.grade FROM submissions s WHERE s.assignment_id = a.id AND s.student_id = ? ORDER BY s.submitted_at DESC LIMIT 1) as my_grade,
    (SELECT COUNT(*) FROM submissions s2 WHERE s2.assignment_id = a.id AND s2.student_id = ?) as submitted
    FROM assignments a
    WHERE a.course_id = ?
    ORDER BY a.due_date IS NULL, a.due_date ASC
");
$assignments->execute([$studentId, $studentId, $courseId]);
$assignments = $assignments->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($course['title']) ?> | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
  .lesson-item { display:flex; align-items:flex-start; gap:14px; padding:18px; border-radius:14px; border:1.5px solid #eef0fb; margin-bottom:12px; transition: all 0.25s ease; }
  .lesson-item.done { background:#f0fdf9; border-color:#b7ebd7; }
  .lesson-check { width:26px; height:26px; border-radius:50%; border:2px solid #d5d5ea; display:flex; align-items:center; justify-content:center; flex-shrink:0; cursor:pointer; background:#fff; transition: all 0.2s ease; margin-top:2px; }
  .lesson-check.checked { background: var(--success); border-color: var(--success); color:#fff; }
  .lesson-video { margin-top:12px; border-radius:12px; overflow:hidden; }
  .lesson-video iframe { width:100%; height:220px; border:0; }
  .syllabus-progress-wrap { display:flex; align-items:center; gap:16px; margin-bottom:24px; }
</style>
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <a href="courses.php" style="font-size:13px; color:var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Back to Courses</a>
        <h1 style="margin-top:6px;"><?= e($course['title']) ?></h1>
        <p><span class="badge badge-info"><?= e($course['module']) ?></span> &nbsp; <?= e($course['stage']) ?> &nbsp;|&nbsp; Faculty: <?= e($course['faculty_name'] ?: 'Not Assigned') ?></p>
      </div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <div class="syllabus-progress-wrap">
        <div style="flex:1;">
          <div class="progress-bar" style="height:12px;"><span style="width:<?= $progress ?>%;"></span></div>
        </div>
        <strong style="font-size:18px; color:var(--primary);"><?= $progress ?>%</strong>
      </div>
      <p style="color:var(--text-muted); font-size:14px; margin-bottom:0;"><?= $completedLessons ?> of <?= $totalLessons ?> lessons completed &nbsp;|&nbsp; <?= e($course['description']) ?></p>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-list-check"></i> Course Syllabus</h3></div>

      <?php if ($lessons): ?>
        <?php foreach ($lessons as $i => $l):
          $isDone = (int)$l['completed'] === 1;
        ?>
          <div class="lesson-item <?= $isDone ? 'done' : '' ?>">
            <?php if ($l['expected_output']): ?>
              <div class="lesson-check <?= $isDone ? 'checked' : '' ?>" title="This lesson is completed by code review">
                <?php if ($isDone): ?><i class="fa-solid fa-check" style="font-size:12px;"></i><?php else: ?><span style="font-size:11px; color:#aaa;"><?= $i+1 ?></span><?php endif; ?>
              </div>
            <?php else: ?>
              <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="lesson_id" value="<?= $l['id'] ?>">
                <button type="submit" name="toggle_lesson" class="lesson-check <?= $isDone ? 'checked' : '' ?>" style="border:none;" title="Mark as <?= $isDone ? 'incomplete' : 'complete' ?>">
                  <?php if ($isDone): ?><i class="fa-solid fa-check" style="font-size:12px;"></i><?php else: ?><span style="font-size:11px; color:#aaa;"><?= $i+1 ?></span><?php endif; ?>
                </button>
              </form>
            <?php endif; ?>
            <div style="flex:1;">
              <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                <h4 style="font-size:15px; margin:0;"><?= e($l['title']) ?></h4>
                <span style="font-size:12px; color:var(--text-muted);"><i class="fa-solid fa-clock"></i> <?= (int)$l['duration_minutes'] ?> min</span>
              </div>
              <p style="font-size:13px; color:var(--text-muted); margin-top:4px;"><?= e($l['description']) ?></p>

              <?php if ($l['concept']): ?>
                <div style="margin-top:10px; padding:14px; border-radius:12px; background:#f9fbff; border:1px solid #e8efff;">
                  <strong>Concept:</strong>
                  <p style="margin:8px 0 0 0; font-size:13px; color:var(--text-muted); line-height:1.6; white-space:pre-line;"><?= e($l['concept']) ?></p>
                </div>
              <?php endif; ?>

              <?php if ($l['syntax']): ?>
                <div style="margin-top:10px; padding:14px; border-radius:12px; background:#fff8f1; border:1px solid #f8e6d3;">
                  <strong>Syntax Reference:</strong>
                  <pre style="margin:8px 0 0 0; font-size:13px; color:#333; white-space:pre-wrap;"><?= e($l['syntax']) ?></pre>
                </div>
              <?php endif; ?>

              <div style="margin-top:14px; display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                <a href="lesson.php?id=<?= $l['id'] ?>" class="btn btn-primary btn-sm">Open Lesson</a>
                <?php if ($l['expected_output']): ?>
                  <span class="badge badge-info" style="font-size:12px;">Live Coding Task</span>
                <?php endif; ?>
              </div>
              <?php if ($l['expected_output']): ?>
                <div style="margin-top:8px; font-size:12px; color:var(--text-muted);">
                  Status: <strong><?= e(ucfirst($l['last_status'] ?? 'not submitted')) ?></strong>
                </div>
              <?php endif; ?>

              <?php if ($l['video_url']): ?>
                <div class="lesson-video" style="margin-top:14px;">
                  <iframe src="<?= e($l['video_url']) ?>" title="<?= e($l['title']) ?>" allowfullscreen loading="lazy"></iframe>
                </div>
              <?php endif; ?>
              <?php if ($l['resource_link']): ?>
                <a href="<?= e($l['resource_link']) ?>" target="_blank" rel="noopener" style="font-size:13px; color:var(--primary); display:inline-block; margin-top:8px;">
                  <i class="fa-solid fa-paperclip"></i> View Resource
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-list-check"></i><p>No syllabus content has been added for this course yet. Please check back soon.</p></div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div class="panel-header">
        <h3><i class="fa-solid fa-file-pen"></i> Assignments for this Course</h3>
        <a href="assignments.php" class="btn btn-outline btn-sm">All Assignments</a>
      </div>
      <?php if ($assignments): ?>
      <table>
        <thead><tr><th>Title</th><th>Due Date</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($assignments as $a): ?>
          <tr>
            <td><?= e($a['title']) ?></td>
            <td><?= $a['due_date'] ? date('d M Y', strtotime($a['due_date'])) : 'No deadline' ?></td>
            <td>
              <?php if ($a['my_grade']): ?>
                <span class="badge badge-success">Graded: <?= e($a['my_grade']) ?></span>
              <?php elseif ($a['submitted'] > 0): ?>
                <span class="badge badge-warning">Submitted</span>
              <?php else: ?>
                <a href="assignments.php" class="badge badge-danger" style="text-decoration:none;">Not Submitted</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-file-pen"></i><p>No assignments have been posted for this course yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

