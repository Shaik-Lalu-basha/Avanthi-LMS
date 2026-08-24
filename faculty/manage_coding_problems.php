<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'coding_problems';
$facultyId = (int) $_SESSION['user_id'];
$success = '';
$error = '';

function facultyOwnsProblem(PDO $pdo, int $problemId, int $facultyId): bool {
    $stmt = $pdo->prepare("SELECT id FROM coding_problems WHERE id = ? AND created_by = ?");
    $stmt->execute([$problemId, $facultyId]);
    return (bool)$stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['add_problem'])) {
        $title = trim($_POST['title'] ?? '');
        $statement = trim($_POST['statement'] ?? '');
        $difficulty = in_array($_POST['difficulty'] ?? '', ['easy','medium','hard','company']) ? $_POST['difficulty'] : 'easy';
        $starterCode = trim($_POST['starter_code'] ?? '');
        $inputFormat = trim($_POST['input_format'] ?? '');
        $outputFormat = trim($_POST['output_format'] ?? '');
        $constraints = trim($_POST['constraints'] ?? '');
        $sampleInput = trim($_POST['sample_input'] ?? '');
        $sampleOutput = trim($_POST['sample_output'] ?? '');
        $testInputs = array_map('trim', $_POST['test_input'] ?? []);
        $testOutputs = array_map('trim', $_POST['test_output'] ?? []);

        if ($title !== '' && $statement !== '') {
            $stmt = $pdo->prepare("INSERT INTO coding_problems (title, statement, difficulty, starter_code, input_format, output_format, constraints, sample_input, sample_output, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $statement, $difficulty, $starterCode, $inputFormat, $outputFormat, $constraints, $sampleInput, $sampleOutput, $facultyId]);
            $problemId = (int)$pdo->lastInsertId();

            foreach ($testInputs as $index => $inputData) {
                $expected = $testOutputs[$index] ?? '';
                if ($inputData !== '' || $expected !== '') {
                    $tc = $pdo->prepare("INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output) VALUES (?, ?, ?)");
                    $tc->execute([$problemId, $inputData, $expected]);
                }
            }
            $success = 'Coding problem created successfully.';
        } else {
            $error = 'Title and statement are required.';
        }
    }

    if (isset($_POST['delete_problem'])) {
        $problemId = (int)($_POST['problem_id'] ?? 0);
        if ($problemId > 0 && facultyOwnsProblem($pdo, $problemId, $facultyId)) {
            $pdo->prepare("DELETE FROM coding_problems WHERE id = ?")->execute([$problemId]);
            $success = 'Coding problem removed.';
        }
    }
}

$problems = $pdo->prepare("SELECT * FROM coding_problems WHERE created_by = ? ORDER BY created_at DESC");
$problems->execute([$facultyId]);
$problems = $problems->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Coding Problems | AVANTHI INSTITUTE</title>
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
        <h1><i class="fa-solid fa-code"></i> Manage Coding Problems</h1>
        <p>Create practice coding challenges for your students with hidden test cases.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addProblemModal"><i class="fa-solid fa-plus"></i> New Problem</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-list"></i> My Problems</h3></div>
      <?php if ($problems): ?>
        <?php foreach ($problems as $problem): ?>
          <div style="padding:14px 0;border-bottom:1px solid #f1f1f8;display:flex;justify-content:space-between;align-items:center;gap:12px;">
            <div>
              <strong><?= e($problem['title']) ?></strong>
              <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Difficulty: <?= e($problem['difficulty']) ?> | Active: <?= (int)$problem['is_active'] ? 'Yes' : 'No' ?></div>
            </div>
            <form method="POST" onsubmit="return confirm('Remove this problem from the platform?');">
              <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
              <input type="hidden" name="problem_id" value="<?= (int)$problem['id'] ?>">
              <button type="submit" name="delete_problem" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
            </form>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-code"></i><p>No problems created yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<div class="modal-overlay" id="addProblemModal">
  <div class="modal-box" style="max-width:720px;">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-code"></i> Add Coding Problem</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
      <div class="form-group"><label>Statement</label><textarea name="statement" rows="4" required></textarea></div>
      <div class="form-group"><label>Difficulty</label><select name="difficulty"><option value="easy">Easy</option><option value="medium">Medium</option><option value="hard">Hard</option><option value="company">Company</option></select></div>
      <div class="form-group"><label>Starter Code</label><textarea name="starter_code" rows="4" placeholder="Provide Python starter code"></textarea></div>
      <div class="form-group"><label>Input Format</label><textarea name="input_format" rows="2"></textarea></div>
      <div class="form-group"><label>Output Format</label><textarea name="output_format" rows="2"></textarea></div>
      <div class="form-group"><label>Constraints</label><textarea name="constraints" rows="2"></textarea></div>
      <div class="form-group"><label>Sample Input</label><textarea name="sample_input" rows="2"></textarea></div>
      <div class="form-group"><label>Sample Output</label><textarea name="sample_output" rows="2"></textarea></div>
      <div class="panel" style="padding:12px;">
        <h4 style="margin-top:0;">Hidden Test Cases</h4>
        <div id="testCaseContainer">
          <div class="form-group"><label>Input</label><textarea name="test_input[]" rows="2"></textarea></div>
          <div class="form-group"><label>Expected Output</label><textarea name="test_output[]" rows="2"></textarea></div>
        </div>
        <button type="button" class="btn btn-outline btn-sm" onclick="addTestCase()"><i class="fa-solid fa-plus"></i> Add Another Case</button>
      </div>
      <button type="submit" name="add_problem" class="btn btn-primary btn-block">Create Problem</button>
    </form>
  </div>
</div>
<script>
function addTestCase(){
  const container = document.getElementById('testCaseContainer');
  const wrapper = document.createElement('div');
  wrapper.innerHTML = '<div class="form-group"><label>Input</label><textarea name="test_input[]" rows="2"></textarea></div><div class="form-group"><label>Expected Output</label><textarea name="test_output[]" rows="2"></textarea></div>';
  container.appendChild(wrapper);
}
</script>
<script src="../assets/js/main.js"></script>
</body>
</html>
