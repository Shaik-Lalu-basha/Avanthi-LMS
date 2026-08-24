<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'coding_reviews';
$facultyId = (int) $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $submissionId = (int)($_POST['submission_id'] ?? 0);
    $reviewStatus = 'reviewed';
    $reviewNotes = trim($_POST['review_notes'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['accepted','wrong_answer','runtime_error','compilation_error','pending_review','reviewed']) ? $_POST['status'] : 'reviewed';

    if ($submissionId > 0) {
      $submissionStmt = $pdo->prepare("SELECT s.*, p.title AS problem_title FROM coding_problem_submissions s JOIN coding_problems p ON p.id = s.problem_id WHERE s.id = ?");
      $submissionStmt->execute([$submissionId]);
      $submission = $submissionStmt->fetch();

      if (!$submission) {
        $error = 'Submission not found.';
      } else {
        $stmt = $pdo->prepare("UPDATE coding_problem_submissions SET review_status = ?, review_notes = ?, reviewed_by = ?, reviewed_at = NOW(), status = ? WHERE id = ?");
        $stmt->execute([$reviewStatus, $reviewNotes, $facultyId, $status, $submissionId]);
      $statusLabel = ucwords(str_replace('_', ' ', $status));
      addNotification(
        $pdo,
        (int)$submission['student_id'],
        "Your coding problem submission for '{$submission['problem_title']}' was reviewed: {$statusLabel}." . ($reviewNotes !== '' ? " Feedback: {$reviewNotes}" : ''),
        SITE_URL . '/student/coding_problems.php?problem_id=' . (int)$submission['problem_id']
      );
        $success = 'Submission reviewed and removed from the review queue.';
      }
    } else {
        $error = 'Invalid submission.';
    }
}

  $submissions = $pdo->query("SELECT s.*, u.full_name as student_name, p.title as problem_title FROM coding_problem_submissions s JOIN users u ON u.id = s.student_id JOIN coding_problems p ON p.id = s.problem_id WHERE s.review_status = 'pending_review' ORDER BY s.submitted_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Review Coding Submissions | AVANTHI</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div>
        <h1><i class="fa-solid fa-clipboard-check"></i> Review Coding Submissions</h1>
        <p>Review and mark student coding submissions.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <?php if ($submissions): ?>
        <?php foreach ($submissions as $submission): ?>
          <div style="padding:14px 0;border-bottom:1px solid #f1f1f8;">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
              <div>
                <strong><?= e($submission['problem_title']) ?></strong>
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Student: <?= e($submission['student_name']) ?> | Status: <?= e($submission['status']) ?></div>
              </div>
              <span class="badge badge-info">Review: <?= e($submission['review_status']) ?></span>
            </div>
            <pre style="white-space:pre-wrap;margin-top:10px;font-size:13px;">Code:
<?= e($submission['source_code']) ?></pre>
            <pre style="white-space:pre-wrap;font-size:13px;">Output:
<?= e($submission['executed_output']) ?></pre>
            <pre style="white-space:pre-wrap;font-size:13px;">Error:
<?= e($submission['error_message']) ?></pre>
            <form method="POST" style="margin-top:10px;">
              <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
              <input type="hidden" name="submission_id" value="<?= (int)$submission['id'] ?>">
              <input type="hidden" name="review_status" value="reviewed">
              <div class="form-group">
                <label>Final Status</label>
                <select name="status">
                  <option value="accepted" <?= $submission['status'] === 'accepted' ? 'selected' : '' ?>>Accepted</option>
                  <option value="wrong_answer" <?= $submission['status'] === 'wrong_answer' ? 'selected' : '' ?>>Wrong Answer</option>
                  <option value="runtime_error" <?= $submission['status'] === 'runtime_error' ? 'selected' : '' ?>>Runtime Error</option>
                  <option value="compilation_error" <?= $submission['status'] === 'compilation_error' ? 'selected' : '' ?>>Compilation Error</option>
                </select>
              </div>
              <div class="form-group"><label>Review Notes</label><textarea name="review_notes" rows="3"><?= e($submission['review_notes']) ?></textarea></div>
              <button type="submit" class="btn btn-primary btn-sm">Save Review</button>
            </form>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-clipboard-check"></i><p>No submissions yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
