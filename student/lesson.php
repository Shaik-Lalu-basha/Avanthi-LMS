<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'courses';
$studentId = $_SESSION['user_id'];
$lessonId = (int)($_GET['id'] ?? 0);

$lessonStmt = $pdo->prepare(
    "SELECT l.*, c.id as course_id, c.faculty_id, c.title as course_title, c.module, c.stage
     FROM lessons l
     JOIN courses c ON c.id = l.course_id
     JOIN enrollments e ON e.course_id = c.id
     WHERE l.id = ? AND e.student_id = ?"
);
$lessonStmt->execute([$lessonId, $studentId]);
$lesson = $lessonStmt->fetch();

if (!$lesson) {
    header('Location: courses.php');
    exit;
}

$submissionStmt = $pdo->prepare(
    "SELECT * FROM lesson_submissions WHERE lesson_id = ? AND student_id = ? ORDER BY submitted_at DESC LIMIT 1"
);
$submissionStmt->execute([$lessonId, $studentId]);
$lastSubmission = $submissionStmt->fetch();

$success = '';
$error = '';

function normalizeOutput(string $value): string {
    return trim(preg_replace('/\s+/', ' ', str_replace(["\r", "\n"], ' ', $value))); 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $code = trim($_POST['submitted_code'] ?? '');
    $output = trim($_POST['student_output'] ?? '');
    $expected = trim($lesson['expected_output'] ?? '');

    if ($code === '') {
        $error = 'Please enter your code before submitting.';
    } elseif ($expected !== '' && normalizeOutput($output) !== normalizeOutput($expected)) {
        $error = 'The output does not match the expected result. Update your code and try again.';
    } else {
        $status = 'pending';
        $stmt = $pdo->prepare(
            "INSERT INTO lesson_submissions (lesson_id, student_id, submitted_code, status, faculty_feedback) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$lessonId, $studentId, $code, $status, null]);

        $progressStmt = $pdo->prepare(
          "INSERT INTO lesson_progress (student_id, lesson_id, completed) VALUES (?, ?, 1)
           ON DUPLICATE KEY UPDATE completed = 1, completed_at = CURRENT_TIMESTAMP"
        );
        $progressStmt->execute([$studentId, $lessonId]);
        recalculateCourseProgress($pdo, $studentId, (int)$lesson['course_id']);

        if (!empty($lesson['faculty_id'])) {
            addNotification(
                $pdo,
                (int)$lesson['faculty_id'],
                "New code submission from {$_SESSION['full_name']} for lesson '{$lesson['title']}'. Review pending.",
                SITE_URL . '/faculty/review_submissions.php'
            );
        }

        $success = 'Lesson completed and your code submission was saved successfully. A faculty member will review it shortly.';
        $submissionStmt->execute([$lessonId, $studentId]);
        $lastSubmission = $submissionStmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($lesson['title']) ?> | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  .lesson-header { display:flex; justify-content:space-between; align-items:flex-start; gap:14px; flex-wrap:wrap; }
  .lesson-card { margin-top:24px; }
  pre.code-block { padding:18px; border-radius:14px; background:#f8fbff; border:1px solid #e2ecff; overflow-x:auto; white-space:pre-wrap; word-break:break-word; }
  .textarea-code { min-height:260px; font-family: 'Courier New', monospace; font-size:14px; }
  .status-pill { font-size:13px; padding:8px 12px; border-radius:999px; display:inline-flex; align-items:center; gap:8px; }
</style>
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <a href="course_detail.php?id=<?= $lesson['course_id'] ?>" style="font-size:13px; color:var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Back to Course</a>
        <h1 style="margin-top:6px;"><?= e($lesson['title']) ?></h1>
        <p><span class="badge badge-info"><?= e($lesson['module']) ?></span> &nbsp; <?= e($lesson['stage']) ?></p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="lesson-card panel">
      <div class="lesson-header">
        <div>
          <h2><?= e($lesson['title']) ?></h2>
          <p style="color:var(--text-muted);"><?= e($lesson['description']) ?></p>
        </div>
        <div style="text-align:right;">
          <span class="status-pill" style="background:#eef7ff;color:#0a5ccb;"><i class="fa-solid fa-code"></i> <?= e(ucfirst($lesson['exercise_difficulty'])) ?> Task</span>
          <p style="margin-top:8px; color:var(--text-muted); font-size:14px;">Duration: <?= (int)$lesson['duration_minutes'] ?> min</p>
        </div>
      </div>

      <?php if ($lesson['video_url']): ?>
      <div class="lesson-video" style="margin:20px 0; border-radius:16px; overflow:hidden;">
        <iframe src="<?= e($lesson['video_url']) ?>" title="<?= e($lesson['title']) ?>" allowfullscreen loading="lazy" style="width:100%; min-height:320px; border:0;"></iframe>
      </div>
      <?php endif; ?>

      <?php if ($lesson['concept']): ?>
      <div class="panel" style="margin-top:18px;">
        <h3>Concept</h3>
        <p style="white-space:pre-line; line-height:1.75; color:var(--text-muted);"><?= e($lesson['concept']) ?></p>
      </div>
      <?php endif; ?>

      <?php if ($lesson['syntax']): ?>
      <div class="panel" style="margin-top:18px;">
        <h3>Syntax Reference</h3>
        <pre class="code-block"><?= e($lesson['syntax']) ?></pre>
      </div>
      <?php endif; ?>

      <?php if ($lesson['coding_task']): ?>
      <div class="panel" style="margin-top:18px;">
        <h3>Live Coding Task</h3>
        <p><?= e($lesson['coding_task']) ?></p>
        <?php if ($lesson['starter_code']): ?>
          <h4>Starter Code</h4>
          <pre class="code-block"><?= e($lesson['starter_code']) ?></pre>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <div class="panel" style="margin-top:18px;">
        <h3>Code Submission</h3>
        <form method="POST" id="codeSubmissionForm">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <div class="form-group"><label>Your Python Code</label><textarea name="submitted_code" class="form-control textarea-code" id="submittedCode" required><?= e($_POST['submitted_code'] ?? $lesson['starter_code'] ?? '') ?></textarea></div>
          <div class="form-group" style="display:flex; gap:12px; align-items:center;">
            <button type="button" class="btn btn-secondary" id="runBtn"><i class="fa-solid fa-play"></i> Run Code</button>
            <span style="color:var(--text-muted); font-size:13px;">Click Run to execute your Python code and view output/errors.</span>
          </div>
          <div class="form-group"><label>Code Output / Runtime Errors</label><pre id="runOutput" class="code-block" style="min-height:120px; white-space:pre-wrap;">Type your code above and click Run Code.</pre></div>
          <?php if ($lesson['expected_output']): ?>
            <div class="form-group"><label>Expected Output</label><input type="text" class="form-control" value="<?= e($lesson['expected_output']) ?>" readonly></div>
            <div class="form-group"><label>Output from your code</label><textarea name="student_output" class="form-control" rows="3" id="studentOutput" required><?= e($_POST['student_output'] ?? '') ?></textarea></div>
            <p style="font-size:13px; color:var(--text-muted);">Run your code first. If the output does not match the expected result, the submission will be blocked until it is corrected.</p>
          <?php endif; ?>
          <button type="submit" class="btn btn-primary btn-block" id="submitBtn">Submit Code</button>
        </form>
      </div>

      <?php if ($lastSubmission): ?>
      <div class="panel" style="margin-top:18px;">
        <h3>Your Last Submission</h3>
        <p><strong>Status:</strong> <?= e(ucfirst($lastSubmission['status'])) ?> <?php if ($lastSubmission['faculty_feedback']): ?>| <strong>Feedback:</strong> <?= e($lastSubmission['faculty_feedback']) ?><?php endif; ?></p>
        <pre class="code-block"><?= e($lastSubmission['submitted_code']) ?></pre>
        <p style="font-size:13px; color:var(--text-muted);">Submitted at <?= date('d M Y, h:i A', strtotime($lastSubmission['submitted_at'])) ?></p>
      </div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script>
  const expectedOutput = <?= json_encode($lesson['expected_output'] ?? '') ?>;
  const submitBtn = document.getElementById('submitBtn');
  const studentOutput = document.getElementById('studentOutput');
  const runBtn = document.getElementById('runBtn');
  const submittedCode = document.getElementById('submittedCode');
  const runOutput = document.getElementById('runOutput');
  const codeSubmissionForm = document.getElementById('codeSubmissionForm');

  if (expectedOutput && studentOutput && submitBtn) {
    const validateOutput = () => {
      const actual = studentOutput.value.trim().replace(/\s+/g, ' ');
      const expected = expectedOutput.trim().replace(/\s+/g, ' ');
      const isMatch = actual === expected;
      submitBtn.disabled = false;
      submitBtn.title = isMatch ? '' : 'The output must match the expected result before submitting.';
      return isMatch;
    };

    studentOutput.addEventListener('input', validateOutput);
    validateOutput();

    if (codeSubmissionForm) {
      codeSubmissionForm.addEventListener('submit', (event) => {
        if (!validateOutput()) {
          event.preventDefault();
          runOutput.textContent = 'The output does not match the expected result. Run the code again and compare the output before submitting.';
          runOutput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      });
    }
  }

  if (runBtn && submittedCode && runOutput) {
    runBtn.addEventListener('click', async () => {
      runBtn.disabled = true;
      runBtn.textContent = 'Running...';
      runOutput.textContent = 'Executing your code securely...';

      try {
        const response = await fetch('run_code.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            code: submittedCode.value,
            csrf_token: '<?= generateCsrfToken() ?>'
          })
        });

        const data = await response.json();
        if (data.success) {
          const outputText = data.stdout || 'No output returned.';
          runOutput.textContent = outputText;
          if (studentOutput) {
            studentOutput.value = outputText;
            studentOutput.dispatchEvent(new Event('input', { bubbles: true }));
          }
        } else {
          const errorText = data.error ? 'Error:\n' + data.error : 'Unable to execute code. ' + (data.message || 'Please try again.');
          runOutput.textContent = errorText;
          if (studentOutput) {
            studentOutput.value = errorText;
            studentOutput.dispatchEvent(new Event('input', { bubbles: true }));
          }
        }
      } catch (error) {
        runOutput.textContent = 'A network error occurred while running your code.';
        if (studentOutput) {
          studentOutput.value = runOutput.textContent;
          studentOutput.dispatchEvent(new Event('input', { bubbles: true }));
        }
      }

      runBtn.disabled = false;
      runBtn.innerHTML = '<i class="fa-solid fa-play"></i> Run Code';
    });
  }
</script>
</body>
</html>

