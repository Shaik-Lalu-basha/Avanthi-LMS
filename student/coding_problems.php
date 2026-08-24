<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/problem_judge.php';
requireRole('student');
$activePage = 'problems';
$studentId = (int) $_SESSION['user_id'];
$success = '';
$error = '';
$details = [];

$problems = $pdo->prepare("SELECT * FROM coding_problems WHERE is_active = 1 ORDER BY FIELD(difficulty, 'easy','medium','hard','company'), id");
$problems->execute();
$problems = $problems->fetchAll();

$selectedProblemId = (int)($_GET['problem_id'] ?? 0);
$selectedProblem = null;
$testCases = [];
$submissionHistory = [];

if ($selectedProblemId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM coding_problems WHERE id = ? AND is_active = 1");
    $stmt->execute([$selectedProblemId]);
    $selectedProblem = $stmt->fetch();

    if ($selectedProblem) {
        $tests = $pdo->prepare("SELECT * FROM coding_problem_test_cases WHERE problem_id = ? ORDER BY id");
        $tests->execute([$selectedProblemId]);
        $testCases = $tests->fetchAll();

        $history = $pdo->prepare("SELECT * FROM coding_problem_submissions WHERE problem_id = ? AND student_id = ? ORDER BY submitted_at DESC LIMIT 10");
        $history->execute([$selectedProblemId, $studentId]);
        $submissionHistory = $history->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $problemId = (int)($_POST['problem_id'] ?? 0);
    $sourceCode = trim($_POST['source_code'] ?? '');
    $language = in_array($_POST['language'] ?? 'python', ['python','cpp','java']) ? $_POST['language'] : 'python';

    if ($problemId > 0 && $sourceCode !== '') {
        $stmt = $pdo->prepare("SELECT * FROM coding_problems WHERE id = ? AND is_active = 1");
        $stmt->execute([$problemId]);
        $problem = $stmt->fetch();

        if ($problem) {
            $testRows = $pdo->prepare("SELECT * FROM coding_problem_test_cases WHERE problem_id = ? ORDER BY id");
            $testRows->execute([$problemId]);
            $tests = $testRows->fetchAll();

            $accepted = true;
            $lastOutput = '';
            $lastError = '';
            $score = 0;
            $status = 'accepted';
            $details = [];

            foreach ($tests as $index => $test) {
                $result = runPythonSubmission($sourceCode, $test['input_data']);
                $passed = $result['exit_code'] === 0 && $result['error'] === '' && normalizeJudgeOutput($result['output']) === normalizeJudgeOutput($test['expected_output']);
                $details[] = [
                    'input' => $test['input_data'],
                    'expected' => $test['expected_output'],
                    'actual' => $result['output'],
                    'error' => $result['error'],
                    'passed' => $passed,
                ];
                $lastOutput = $result['output'];
                $lastError = $result['error'];

                if (!$passed) {
                    $accepted = false;
                    $status = $result['error'] !== '' ? 'runtime_error' : 'wrong_answer';
                    break;
                }
            }

            if ($accepted) {
                $score = 100;
                $status = 'accepted';
            }

            $insert = $pdo->prepare("INSERT INTO coding_problem_submissions (problem_id, student_id, language, source_code, status, score, executed_output, error_message, review_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending_review')");
            $insert->execute([$problemId, $studentId, $language, $sourceCode, $status, $score, $lastOutput, $lastError]);

            $success = $accepted ? 'Excellent! Your solution passed all included test cases and is now pending faculty/admin review.' : 'Your solution needs a bit more work. Review the output and try again.';
            $selectedProblemId = $problemId;
        } else {
            $error = 'The selected problem could not be found.';
        }
    } else {
        $error = 'Please write some code before submitting.';
    }
}

if ($selectedProblemId > 0 && !$selectedProblem) {
    $selectedProblem = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Coding Problems | AVANTHI INSTITUTE</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.problem-shell{display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start}.problem-list{display:flex;flex-direction:column;gap:12px}.problem-item{background:#fff;border:1px solid #e7eaf3;border-radius:16px;padding:14px;cursor:pointer;text-decoration:none;color:inherit;display:block}.problem-item.active{border-color:var(--primary);box-shadow:0 10px 25px rgba(14,105,255,.12)}.chip{display:inline-block;padding:4px 8px;border-radius:999px;font-size:12px;font-weight:600;text-transform:uppercase}.chip.easy{background:#e8f8ef;color:#0e8a4d}.chip.medium{background:#fff2db;color:#b96e00}.chip.hard{background:#ffe2e2;color:#c52929}.chip.company{background:#e6ebff;color:#3650c5}.editor-box{background:#0f172a;border-radius:18px;padding:16px;color:#f8fafc}.editor-box textarea{width:100%;min-height:280px;background:#020617;border:1px solid #334155;border-radius:12px;padding:14px;color:#f8fafc;font-family:Consolas,monospace}.output-box{background:#fff;border:1px solid #e7eaf3;border-radius:16px;padding:16px}.status-badge{display:inline-block;padding:6px 10px;border-radius:999px;font-size:13px;font-weight:600}.status-accepted{background:#e8f8ef;color:#0e8a4d}.status-wrong_answer{background:#fff2db;color:#b96e00}.status-runtime_error{background:#ffe2e2;color:#c52929}</style>
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div>
        <h1><i class="fa-solid fa-code"></i> Coding Problems</h1>
        <p>Practice algorithm-style problems directly inside the platform with hidden test cases and instant feedback.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="problem-shell">
      <div class="problem-list">
        <?php if ($problems): ?>
          <?php foreach ($problems as $problem): ?>
            <a href="?problem_id=<?= (int)$problem['id'] ?>" class="problem-item <?= ($selectedProblem && $selectedProblem['id'] === $problem['id']) ? 'active' : '' ?>">
              <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                <strong><?= e($problem['title']) ?></strong>
                <span class="chip <?= e($problem['difficulty']) ?>"><?= e($problem['difficulty']) ?></span>
              </div>
              <div style="font-size:13px;color:var(--text-muted);margin-top:6px;"><?= e($problem['input_format'] ?: 'Standard input and output') ?></div>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="panel"><div class="empty-state"><i class="fa-solid fa-code"></i><p>No problems are available yet. Faculty and admins can add a full problem bank here.</p></div></div>
        <?php endif; ?>
      </div>

      <div>
        <?php if ($selectedProblem): ?>
          <div class="panel">
            <div class="panel-header">
              <h3><i class="fa-solid fa-bolt"></i> <?= e($selectedProblem['title']) ?></h3>
              <span class="chip <?= e($selectedProblem['difficulty']) ?>"><?= e($selectedProblem['difficulty']) ?></span>
            </div>
            <p style="margin:0 0 12px; color:var(--text-muted);"><?= nl2br(e($selectedProblem['statement'])) ?></p>
            <div class="grid" style="grid-template-columns:1fr 1fr;gap:12px;">
              <div class="output-box">
                <h4 style="margin-top:0;">Input Format</h4>
                <p><?= nl2br(e($selectedProblem['input_format'] ?: 'Use the standard input format defined by the problem.')) ?></p>
              </div>
              <div class="output-box">
                <h4 style="margin-top:0;">Output Format</h4>
                <p><?= nl2br(e($selectedProblem['output_format'] ?: 'Print the required answer to standard output.')) ?></p>
              </div>
            </div>
            <div class="output-box" style="margin-top:12px;">
              <h4 style="margin-top:0;">Constraints</h4>
              <p><?= nl2br(e($selectedProblem['constraints'] ?: 'No specific constraints provided.')) ?></p>
            </div>
            <div class="output-box" style="margin-top:12px;">
              <h4 style="margin-top:0;">Sample</h4>
              <pre style="white-space:pre-wrap;">Input:<br><?= e($selectedProblem['sample_input'] ?: 'None') ?><br><br>Output:<br><?= e($selectedProblem['sample_output'] ?: 'None') ?></pre>
            </div>
          </div>

          <div class="panel" style="margin-top:16px;">
            <div class="panel-header"><h3><i class="fa-solid fa-terminal"></i> Submit Your Solution</h3></div>
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
              <input type="hidden" name="problem_id" value="<?= (int)$selectedProblem['id'] ?>">
              <div class="form-group">
                <label>Language</label>
                <select name="language">
                  <option value="python">Python</option>
                </select>
              </div>
              <div class="editor-box">
                <label>Code Editor</label>
                <textarea name="source_code" required><?= e($_POST['source_code'] ?? $selectedProblem['starter_code'] ?? '') ?></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-block" style="margin-top:12px;">Run &amp; Submit</button>
            </form>
          </div>

          <?php if (!empty($details)): ?>
            <div class="panel" style="margin-top:16px;">
              <div class="panel-header"><h3><i class="fa-solid fa-magnifying-glass"></i> Execution Feedback</h3></div>
              <?php foreach ($details as $detail): ?>
                <div style="padding:12px 0;border-bottom:1px solid #f1f1f8;">
                  <strong>Test Case</strong>
                  <pre style="white-space:pre-wrap;font-size:13px;">Input: <?= e($detail['input']) ?>
Expected: <?= e($detail['expected']) ?>
Actual: <?= e($detail['actual']) ?>
Error: <?= e($detail['error']) ?></pre>
                  <span class="status-badge <?= $detail['passed'] ? 'status-accepted' : 'status-wrong_answer' ?>"><?= $detail['passed'] ? 'Passed' : 'Failed' ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <div class="panel" style="margin-top:16px;">
            <div class="panel-header"><h3><i class="fa-solid fa-history"></i> Recent Attempts</h3></div>
            <?php if ($submissionHistory): ?>
              <?php foreach ($submissionHistory as $entry): ?>
                <div style="padding:12px 0;border-bottom:1px solid #f1f1f8;">
                  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                    <span class="status-badge status-<?= e($entry['status']) ?>"><?= e(ucwords(str_replace('_', ' ', $entry['status']))) ?></span>
                    <span style="font-size:13px;color:var(--text-muted);"><?= e($entry['submitted_at']) ?></span>
                  </div>
                  <div style="font-size:13px;color:var(--text-muted);margin-top:6px;">Score: <?= (int)$entry['score'] ?>/100</div>
                  <?php if (!empty($entry['error_message'])): ?><div style="font-size:13px;color:var(--danger);margin-top:6px;">Error: <?= e($entry['error_message']) ?></div><?php endif; ?>
                  <?php if ($entry['review_status'] === 'reviewed'): ?>
                    <div style="font-size:13px;color:var(--success);margin-top:6px;">Faculty review completed<?= !empty($entry['reviewed_at']) ? ' on ' . e($entry['reviewed_at']) : '' ?>.</div>
                    <?php if (!empty($entry['review_notes'])): ?><div style="font-size:13px;margin-top:6px;"><strong>Faculty feedback:</strong> <?= nl2br(e($entry['review_notes'])) ?></div><?php endif; ?>
                  <?php else: ?>
                    <div style="font-size:13px;color:var(--text-muted);margin-top:6px;">Awaiting faculty review.</div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="empty-state"><i class="fa-solid fa-history"></i><p>No attempts yet. Start with the sample and build your solution.</p></div>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="panel"><div class="empty-state"><i class="fa-solid fa-code"></i><p>Select a problem to begin practicing.</p></div></div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
