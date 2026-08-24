<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'assignments';
$studentId = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $assignment_id = (int)$_POST['assignment_id'];
    $remarks = trim($_POST['remarks'] ?? '');
    $hasSubmissionFile = !empty($_FILES['submission_file']['name']);

    if (!$hasSubmissionFile && $remarks === '') {
      $error = "Please upload your assignment file or enter remarks before submitting.";
    }

    // Verify the student is enrolled in the assignment's course
    $check = $pdo->prepare("
        SELECT a.id FROM assignments a
        JOIN enrollments e ON e.course_id = a.course_id
        WHERE a.id = ? AND e.student_id = ?
    ");
    $check->execute([$assignment_id, $studentId]);

    if ($check->fetch()) {
      if (!$error) {
        $filePath = null;

        if (!empty($_FILES['submission_file']['name'])) {
            $allowedExt = ['pdf','doc','docx','zip','txt','png','jpg','jpeg'];
            $ext = strtolower(pathinfo($_FILES['submission_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt)) {
                $error = "Invalid file type. Allowed: " . implode(', ', $allowedExt);
            } elseif ($_FILES['submission_file']['size'] > 10 * 1024 * 1024) {
                $error = "File too large. Max size is 10MB.";
            } else {
                $uploadDir = __DIR__ . '/../uploads/assignments/';
                $fileName = 'sub_' . $studentId . '_' . $assignment_id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $uploadDir . $fileName)) {
                    $filePath = 'uploads/assignments/' . $fileName;
                } else {
                    $error = "File upload failed. Please try again.";
                }
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, file_path, remarks) VALUES (?, ?, ?, ?)");
            $stmt->execute([$assignment_id, $studentId, $filePath, $remarks]);
            $success = "Assignment submitted successfully!";
        }
      }
    } else {
        $error = "Invalid assignment.";
    }
}

$assignments = $pdo->prepare("
    SELECT a.*, c.title as course_title,
    (SELECT s.grade FROM submissions s WHERE s.assignment_id = a.id AND s.student_id = ? ORDER BY s.submitted_at DESC LIMIT 1) as my_grade,
    (SELECT COUNT(*) FROM submissions s2 WHERE s2.assignment_id = a.id AND s2.student_id = ?) as submitted
    FROM assignments a
    JOIN enrollments e ON e.course_id = a.course_id
    JOIN courses c ON a.course_id = c.id
    WHERE e.student_id = ?
    ORDER BY a.due_date IS NULL, a.due_date ASC
");
$assignments->execute([$studentId, $studentId, $studentId]);
$assignments = $assignments->fetchAll();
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
        <p>Complete and submit assignments from your enrolled courses.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="grid grid-3">
      <?php foreach ($assignments as $a): ?>
        <div class="card">
          <div class="icon-box"><i class="fa-solid fa-file-pen"></i></div>
          <span class="badge badge-info" style="margin-bottom:10px;"><?= e($a['course_title']) ?></span>
          <h3><?= e($a['title']) ?></h3>
          <p><?= e($a['description']) ?></p>
          <p style="font-size:12px; color:var(--text-muted); margin:10px 0;">
            <i class="fa-solid fa-calendar"></i> Due: <?= $a['due_date'] ? date('d M Y', strtotime($a['due_date'])) : 'No deadline' ?>
          </p>
          <?php if ($a['my_grade']): ?>
            <span class="badge badge-success">Graded: <?= e($a['my_grade']) ?></span>
          <?php elseif ($a['submitted'] > 0): ?>
            <span class="badge badge-warning">Submitted - Awaiting Grade</span>
          <?php else: ?>
            <button class="btn btn-primary btn-sm btn-block" data-modal-target="#submitModal<?= $a['id'] ?>" style="margin-top:10px;">Submit Work</button>
          <?php endif; ?>
        </div>

        <div class="modal-overlay" id="submitModal<?= $a['id'] ?>">
          <div class="modal-box">
            <span class="modal-close" data-modal-close>&times;</span>
            <h3><i class="fa-solid fa-paper-plane"></i> Submit: <?= e($a['title']) ?></h3>
              <form method="POST" enctype="multipart/form-data" class="assignment-submit-form">
              <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
              <input type="hidden" name="assignment_id" value="<?= $a['id'] ?>">
              <div class="form-group"><label>Upload File (PDF, DOC, ZIP, Image)</label><input type="file" name="submission_file"></div>
              <div class="form-group"><label>Remarks / Notes</label><textarea name="remarks" rows="3" placeholder="Any notes for your faculty..."></textarea></div>
              <button type="submit" class="btn btn-primary btn-block">Submit Assignment</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (!$assignments): ?>
        <div class="empty-state"><i class="fa-solid fa-file-pen"></i><p>No assignments available. Enroll in a course first.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
<script>
  document.querySelectorAll('.assignment-submit-form').forEach(form => {
    form.addEventListener('submit', event => {
      const file = form.querySelector('input[name="submission_file"]').files.length;
      const remarks = form.querySelector('textarea[name="remarks"]').value.trim();
      if (!file && !remarks) {
        event.preventDefault();
        alert('Please upload your assignment file or enter remarks before submitting.');
      }
    });
  });
</script>
</body>
</html>

