<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'assignments';
$facultyId = $_SESSION['user_id'];
$success = '';
$error = '';

$myCourses = $pdo->prepare("SELECT id, title FROM courses WHERE faculty_id = ?");
$myCourses->execute([$facultyId]);
$myCourses = $myCourses->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['add_assignment'])) {
        $course_id = (int)$_POST['course_id'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $due_date = $_POST['due_date'] ?: null;

        // Ensure course belongs to this faculty
        $check = $pdo->prepare("SELECT id FROM courses WHERE id = ? AND faculty_id = ?");
        $check->execute([$course_id, $facultyId]);
        if ($check->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO assignments (course_id, faculty_id, title, description, due_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$course_id, $facultyId, $title, $description, $due_date]);
            $success = "Assignment created successfully!";
        } else {
            $error = "Invalid course selected.";
        }
    }

    if (isset($_POST['grade_submission'])) {
        $submission_id = (int)$_POST['submission_id'];
        $grade = trim($_POST['grade']);
      $studentStmt = $pdo->prepare("SELECT s.student_id, s.grade, a.title FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE s.id = ? AND a.faculty_id = ?");
      $studentStmt->execute([$submission_id, $facultyId]);
      $submissionInfo = $studentStmt->fetch();
        $stmt = $pdo->prepare("
            UPDATE submissions s
            JOIN assignments a ON s.assignment_id = a.id
            SET s.grade = ?
            WHERE s.id = ? AND a.faculty_id = ?
        ");
        $stmt->execute([$grade, $submission_id, $facultyId]);

        // Award XP for graded work
        if ($submissionInfo && $grade !== '') {
          if ($submissionInfo['grade'] === null || $submissionInfo['grade'] === '') {
            $pdo->prepare("UPDATE users SET xp_points = xp_points + 10 WHERE id = ?")->execute([$submissionInfo['student_id']]);
          }
          addNotification($pdo, (int)$submissionInfo['student_id'], "Your assignment '{$submissionInfo['title']}' has been graded: {$grade}.", 'student/assignments.php');
        }
        $success = "Submission graded successfully!";
    }

      if (isset($_POST['delete_assignment'])) {
        $assignmentId = (int)($_POST['assignment_id'] ?? 0);
        $fileStmt = $pdo->prepare("SELECT s.file_path FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE a.id = ? AND a.faculty_id = ? AND s.file_path IS NOT NULL");
        $fileStmt->execute([$assignmentId, $facultyId]);
        $submissionFiles = $fileStmt->fetchAll(PDO::FETCH_COLUMN);

        $deleteStmt = $pdo->prepare("DELETE FROM assignments WHERE id = ? AND faculty_id = ?");
        $deleteStmt->execute([$assignmentId, $facultyId]);

        if ($deleteStmt->rowCount() > 0) {
          foreach ($submissionFiles as $filePath) {
            $absolutePath = __DIR__ . '/../' . ltrim($filePath, '/\\');
            if (is_file($absolutePath)) {
              unlink($absolutePath);
            }
          }
          $success = "Assignment deleted successfully.";
        } else {
          $error = "Assignment not found or you do not have permission to delete it.";
        }
      }
}

$assignments = $pdo->prepare("
    SELECT a.*, c.title as course_title,
    (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id) as submission_count
    FROM assignments a JOIN courses c ON a.course_id = c.id
    WHERE a.faculty_id = ? ORDER BY a.created_at DESC
");
$assignments->execute([$facultyId]);
$assignments = $assignments->fetchAll();

$submissions = $pdo->prepare("
    SELECT s.*, u.full_name as student_name, a.title as assignment_title
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    JOIN users u ON s.student_id = u.id
    WHERE a.faculty_id = ? AND (s.grade IS NULL OR s.grade = '') ORDER BY s.submitted_at DESC
");
$submissions->execute([$facultyId]);
$submissions = $submissions->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assignments | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Assignments</h1>
        <p>Create assignments and grade student submissions.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addAssignmentModal"><i class="fa-solid fa-plus"></i> New Assignment</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-file-pen"></i> My Assignments</h3></div>
      <?php if ($assignments): ?>
      <table>
        <thead><tr><th>Title</th><th>Course</th><th>Due Date</th><th>Submissions</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($assignments as $a): ?>
          <tr>
            <td><?= e($a['title']) ?></td>
            <td><span class="badge badge-info"><?= e($a['course_title']) ?></span></td>
            <td><?= $a['due_date'] ? date('d M Y', strtotime($a['due_date'])) : 'No deadline' ?></td>
            <td><?= (int)$a['submission_count'] ?> received</td>
            <td>
              <form method="POST" onsubmit="return confirm('Delete this assignment and all student submissions?');">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="assignment_id" value="<?= (int)$a['id'] ?>">
                <button type="submit" name="delete_assignment" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-file-pen"></i><p>No assignments created yet.</p></div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-hourglass-half"></i> Student Submissions (Pending Review)</h3></div>
      <?php if ($submissions): ?>
      <table>
        <thead><tr><th>Student</th><th>Assignment</th><th>Submission Details</th><th>Submitted</th><th>Grade</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($submissions as $s): ?>
          <tr>
            <td><?= e($s['student_name']) ?></td>
            <td><?= e($s['assignment_title']) ?></td>
            <td class="submission-details">
              <?php if ($s['file_path']): ?>
                <a href="<?= SITE_URL ?>/<?= e($s['file_path']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-paperclip"></i> View submitted file</a>
              <?php endif; ?>
              <?php if ($s['remarks']): ?><span><i class="fa-solid fa-message"></i> <?= e($s['remarks']) ?></span><?php endif; ?>
              <?php if (!$s['file_path'] && !$s['remarks']): ?><span class="text-muted">No details provided</span><?php endif; ?>
            </td>
            <td><?= date('d M Y, h:i A', strtotime($s['submitted_at'])) ?></td>
            <td><?= $s['grade'] ? '<span class="badge badge-success">'.e($s['grade']).'</span>' : '<span class="badge badge-warning">Pending</span>' ?></td>
            <td>
              <form method="POST" style="display:flex; gap:6px;">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                <input type="text" name="grade" placeholder="A / B / 85%" value="<?= e($s['grade']) ?>" style="width:100px; padding:8px; border-radius:8px; border:1.5px solid #e4e6f5;">
                <button type="submit" name="grade_submission" class="btn btn-sm btn-primary">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-paper-plane"></i><p>No submissions received yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<div class="modal-overlay" id="addAssignmentModal">
  <div class="modal-box">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-file-pen"></i> Create New Assignment</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group">
        <label>Course</label>
        <select name="course_id" required>
          <?php foreach ($myCourses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Assignment Title</label><input type="text" name="title" required></div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="3" required></textarea></div>
      <div class="form-group"><label>Due Date</label><input type="date" name="due_date"></div>
      <button type="submit" name="add_assignment" class="btn btn-primary btn-block">Create Assignment</button>
    </form>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

