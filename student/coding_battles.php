<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'battles';
$studentId = (int) $_SESSION['user_id'];

$battleStmt = $pdo->prepare("SELECT * FROM coding_battles WHERE status IN ('active','closed') ORDER BY start_time DESC");
$battleStmt->execute();
$battles = $battleStmt->fetchAll();

$participantStmt = $pdo->prepare("SELECT battle_id FROM battle_participants WHERE student_id = ?");
$participantStmt->execute([$studentId]);
$joinedBattleIds = array_column($participantStmt->fetchAll(), 'battle_id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $battleId = (int) ($_POST['battle_id'] ?? 0);
    $language = trim($_POST['language'] ?? 'python');
    $submissionText = trim($_POST['submission_text'] ?? '');
    $score = (int) (strlen($submissionText) / 10);

    if ($battleId > 0 && $submissionText !== '') {
        $stmt = $pdo->prepare("INSERT INTO battle_participants (battle_id, student_id, submission_text, language, score, status, submitted_at) VALUES (?, ?, ?, ?, ?, 'submitted', NOW()) ON DUPLICATE KEY UPDATE submission_text = VALUES(submission_text), language = VALUES(language), score = VALUES(score), status = 'submitted', submitted_at = NOW()");
        $stmt->execute([$battleId, $studentId, $submissionText, $language, $score]);

        $resultStmt = $pdo->prepare("INSERT INTO battle_results (battle_id, student_id, score, rank_position) VALUES (?, ?, ?, 0) ON DUPLICATE KEY UPDATE score = VALUES(score)");
        $resultStmt->execute([$battleId, $studentId, $score]);

        $successMessage = 'Battle submission saved successfully.';
    }
}

$leaderboardStmt = $pdo->prepare("SELECT u.full_name, br.score, br.rank_position FROM battle_results br JOIN users u ON u.id = br.student_id WHERE br.battle_id = (SELECT id FROM coding_battles WHERE status = 'active' ORDER BY start_time DESC LIMIT 1) ORDER BY br.score DESC, br.created_at ASC");
$leaderboardStmt->execute();
$leaderboard = $leaderboardStmt->fetchAll();

foreach ($leaderboard as $index => $row) {
    $rank = $index + 1;
    $pdo->prepare("UPDATE battle_results SET rank_position = ? WHERE battle_id = (SELECT id FROM coding_battles WHERE status = 'active' ORDER BY start_time DESC LIMIT 1) AND student_id = ?")
        ->execute([$rank, $row['student_id'] ?? 0]);
}

$leaderboardStmt->execute();
$leaderboard = $leaderboardStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Coding Battles | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1><i class="fa-solid fa-swords"></i> Coding Battles</h1>
        <p>Compete in real-time coding battles, submit solutions, and climb the leaderboard.</p>
      </div>
    </div>

    <?php if (!empty($successMessage)): ?>
      <div class="alert alert-success"><?= e($successMessage) ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-trophy"></i> Active Battles</h3></div>
      <?php if ($battles): ?>
        <?php foreach ($battles as $battle): ?>
          <div class="battle-card">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
              <div>
                <h4><?= e($battle['title']) ?></h4>
                <p><?= e($battle['description']) ?></p>
              </div>
              <span class="badge badge-primary"><?= e($battle['difficulty']) ?></span>
            </div>
            <div class="battle-meta">
              <span><i class="fa-solid fa-clock"></i> <?= (int) $battle['duration_minutes'] ?> mins</span>
              <span><i class="fa-solid fa-calendar"></i> <?= e($battle['start_time']) ?></span>
              <span><i class="fa-solid fa-user-group"></i> <?= in_array($battle['id'], $joinedBattleIds, true) ? 'Joined' : 'Open' ?></span>
            </div>
            <form method="post" class="placement-form">
              <input type="hidden" name="battle_id" value="<?= (int) $battle['id'] ?>">
              <div class="form-group">
                <label for="language_<?= (int) $battle['id'] ?>">Language</label>
                <select name="language" id="language_<?= (int) $battle['id'] ?>">
                  <option value="python">Python</option>
                  <option value="java">Java</option>
                  <option value="c">C</option>
                  <option value="javascript">JavaScript</option>
                </select>
              </div>
              <div class="form-group">
                <label for="submission_text_<?= (int) $battle['id'] ?>">Solution</label>
                <textarea name="submission_text" id="submission_text_<?= (int) $battle['id'] ?>" rows="5" placeholder="Write your solution for this challenge..."></textarea>
              </div>
              <button class="btn btn-primary btn-sm" type="submit">Submit Solution</button>
            </form>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-swords"></i><p>No battles are available right now. Faculty can create a new battle from the admin panel.</p></div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-ranking-star"></i> Leaderboards</h3></div>
      <?php if ($leaderboard): ?>
        <table>
          <thead>
            <tr><th>Rank</th><th>Student</th><th>Score</th></tr>
          </thead>
          <tbody>
            <?php foreach ($leaderboard as $index => $entry): ?>
              <tr>
                <td>#<?= (int) ($index + 1) ?></td>
                <td><?= e($entry['full_name']) ?></td>
                <td><?= (int) $entry['score'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-chart-line"></i><p>No leaderboard data is available yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

