<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'review_submissions';
$facultyId = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $submissionId = (int)($_POST['submission_id'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['approved', 'rejected']) ? $_POST['status'] : 'pending';
    $feedback = trim($_POST['feedback'] ?? '');

    if ($submissionId > 0 && $status !== 'pending') {
        $stmt = $pdo->prepare("SELECT s.*, l.course_id, l.title as lesson_title, l.id as lesson_id, s.student_id
            FROM lesson_submissions s
            JOIN lessons l ON s.lesson_id = l.id
            WHERE s.id = ? AND l.course_id IN (SELECT id FROM courses WHERE faculty_id = ?)");
        $stmt->execute([$submissionId, $facultyId]);
        $submission = $stmt->fetch();

        if ($submission) {
            $pdo->prepare("UPDATE lesson_submissions SET status = ?, faculty_feedback = ?, reviewed_at = NOW() WHERE id = ?")
                ->execute([$status, $feedback ?: null, $submissionId]);

            if ($status === 'approved') {
                $progressCheck = $pdo->prepare("SELECT id FROM lesson_progress WHERE student_id = ? AND lesson_id = ?");
                $progressCheck->execute([$submission['student_id'], $submission['lesson_id']]);
                if (!$progressCheck->fetch()) {
                    $pdo->prepare("INSERT INTO lesson_progress (student_id, lesson_id, completed) VALUES (?, ?, 1)")
                        ->execute([$submission['student_id'], $submission['lesson_id']]);
                }
                recalculateCourseProgress($pdo, $submission['student_id'], $submission['course_id']);
                addNotification(
                    $pdo,
                    $submission['student_id'],
                    "Your code submission for lesson '{$submission['lesson_title']}' has been approved.",
                    SITE_URL . '/student/lesson.php?id=' . $submission['lesson_id']
                );
                $success = 'Submission approved and student progress updated.';
            } else {
                $pdo->prepare("DELETE FROM lesson_progress WHERE student_id = ? AND lesson_id = ?")
                    ->execute([$submission['student_id'], $submission['lesson_id']]);
                recalculateCourseProgress($pdo, $submission['student_id'], $submission['course_id']);
                addNotification(
                    $pdo,
                    $submission['student_id'],
                    "Your code submission for lesson '{$submission['lesson_title']}' was rejected. Feedback: " . ($feedback ?: 'Please try again.'),
                    SITE_URL . '/student/lesson.php?id=' . $submission['lesson_id']
                );
                $success = 'Submission rejected and student progress updated.';
            }
        } else {
            $error = 'Submission not found or not in your courses.';
        }
    } else {
        $error = 'Invalid action.';
    }
}

$submissions = $pdo->prepare(
    "SELECT s.*, u.full_name as student_name, u.email as student_email, l.title as lesson_title, c.title as course_title
     FROM lesson_submissions s
     JOIN users u ON u.id = s.student_id
     JOIN lessons l ON l.id = s.lesson_id
     LEFT JOIN courses c ON c.id = l.course_id
     WHERE s.status = 'pending' AND c.faculty_id = ?
     ORDER BY s.submitted_at DESC"
);
$submissions->execute([$facultyId]);
$submissions = $submissions->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Code Reviews | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Code Review Queue</h1>
        <p>Approve or reject code submissions from your course students.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <?php if ($submissions): ?>
      <table>
        <thead><tr><th>Student</th><th>Course</th><th>Lesson</th><th>Submitted At</th><th>Code</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($submissions as $s): ?>
          <tr>
            <td><?= e($s['student_name']) ?> <br><span style="font-size:12px; color:#777;"><?= e($s['student_email']) ?></span></td>
            <td><?= e($s['course_title'] ?: 'Unassigned') ?></td>
            <td><?= e($s['lesson_title']) ?></td>
            <td><?= date('d M Y, h:i A', strtotime($s['submitted_at'])) ?></td>
            <td><pre class="code-block" style="white-space:pre-wrap; max-height:160px; overflow:auto;"><?= e($s['submitted_code']) ?></pre></td>
            <td>
              <form method="POST" style="display:grid; gap:8px;">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                <textarea name="feedback" rows="3" placeholder="Optional feedback" style="width:200px; font-family:inherit;"></textarea>
                <button type="submit" name="status" value="approved" class="btn btn-sm btn-success">Approve</button>
                <button type="submit" name="status" value="rejected" class="btn btn-sm btn-danger">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-check-to-slot"></i><p>No pending submissions to review right now.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

