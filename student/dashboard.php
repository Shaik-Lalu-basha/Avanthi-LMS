<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'dashboard';
$studentId = $_SESSION['user_id'];

$enrolledCourses = $pdo->prepare("
    SELECT c.*, e.progress FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.student_id = ? ORDER BY e.enrolled_at DESC
");
$enrolledCourses->execute([$studentId]);
$enrolledCourses = $enrolledCourses->fetchAll();

$pendingAssignments = $pdo->prepare("
    SELECT COUNT(*) FROM assignments a
    JOIN enrollments e ON e.course_id = a.course_id
    WHERE e.student_id = ? AND a.id NOT IN (SELECT assignment_id FROM submissions WHERE student_id = ?)
");
$pendingAssignments->execute([$studentId, $studentId]);
$pendingAssignments = $pendingAssignments->fetchColumn();

$gradedAssignmentsStmt = $pdo->prepare("SELECT a.title, c.title AS course_title, s.grade, s.submitted_at FROM submissions s JOIN assignments a ON a.id = s.assignment_id JOIN courses c ON c.id = a.course_id WHERE s.student_id = ? AND s.grade IS NOT NULL AND s.grade <> '' ORDER BY s.submitted_at DESC LIMIT 5");
$gradedAssignmentsStmt->execute([$studentId]);
$gradedAssignments = $gradedAssignmentsStmt->fetchAll();

$attendanceStmt = $pdo->prepare("SELECT status, COUNT(*) as total FROM attendance WHERE student_id = ? GROUP BY status");
$attendanceStmt->execute([$studentId]);
$attRows = $attendanceStmt->fetchAll();
$present = 0; $absent = 0;
foreach ($attRows as $r) { if ($r['status']==='present') $present = $r['total']; else $absent = $r['total']; }
$attTotal = $present + $absent;
$attPct = $attTotal > 0 ? round(($present / $attTotal) * 100) : 100;

$xpStmt = $pdo->prepare("SELECT xp_points FROM users WHERE id = ?");
$xpStmt->execute([$studentId]);
$xp = $xpStmt->fetchColumn();

$myProjects = $pdo->prepare("SELECT COUNT(*) FROM projects WHERE student_id = ?");
$myProjects->execute([$studentId]);
$myProjects = $myProjects->fetchColumn();

$pendingCodeReviewsStmt = $pdo->prepare("SELECT COUNT(*) FROM lesson_submissions WHERE student_id = ? AND status = 'pending'");
$pendingCodeReviewsStmt->execute([$studentId]);
$pendingCodeReviews = $pendingCodeReviewsStmt->fetchColumn();

$rejectedCodeReviewsStmt = $pdo->prepare("SELECT COUNT(*) FROM lesson_submissions WHERE student_id = ? AND status = 'rejected'");
$rejectedCodeReviewsStmt->execute([$studentId]);
$rejectedCodeReviews = $rejectedCodeReviewsStmt->fetchColumn();

$pendingCodingProblemsStmt = $pdo->prepare("SELECT COUNT(*) FROM coding_problem_submissions WHERE student_id = ? AND review_status = 'pending_review'");
$pendingCodingProblemsStmt->execute([$studentId]);
$pendingCodingProblems = $pendingCodingProblemsStmt->fetchColumn();

$codingResultsStmt = $pdo->prepare("SELECT s.status, s.score, s.review_notes, s.reviewed_at, p.title AS problem_title FROM coding_problem_submissions s JOIN coding_problems p ON p.id = s.problem_id WHERE s.student_id = ? AND s.review_status = 'reviewed' ORDER BY s.reviewed_at DESC LIMIT 5");
$codingResultsStmt->execute([$studentId]);
$codingResults = $codingResultsStmt->fetchAll();

$codingStatsStmt = $pdo->prepare("SELECT
  (SELECT COUNT(*) FROM coding_problems WHERE is_active = 1) AS total_problems,
  (SELECT COUNT(DISTINCT problem_id) FROM coding_problem_submissions WHERE student_id = ? AND status = 'accepted') AS solved_problems
");
$codingStatsStmt->execute([$studentId]);
$codingStats = $codingStatsStmt->fetch();

$nextMissionStmt = $pdo->prepare("SELECT p.id, p.title, p.difficulty, p.statement
  FROM coding_problems p
  WHERE p.is_active = 1
    AND NOT EXISTS (
      SELECT 1 FROM coding_problem_submissions s
      WHERE s.problem_id = p.id AND s.student_id = ? AND s.status = 'accepted'
    )
  ORDER BY FIELD(p.difficulty, 'easy', 'medium', 'hard', 'company'), p.id
  LIMIT 1
");
$nextMissionStmt->execute([$studentId]);
$nextMission = $nextMissionStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Hi, <?= e($_SESSION['full_name']) ?> 👋</h1>
        <p>Keep going — your learning journey is glowing with momentum, creativity, and smart progress.</p>
      </div>
      <div class="topbar-right">
        <a href="courses.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Browse Courses</a>
        <a href="notifications.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-bell"></i> Notifications</a>
      </div>
    </div>

    <div class="dashboard-hero">
      <div class="hero-card-content">
        <div class="hero-copy">
          <span class="tag">AVANTHI Dashboard</span>
          <h2>Learning progress made visible.</h2>
          <p>Your dashboard now reflects your active courses, attendance and pending work in a polished, professional view.</p>
          <div class="hero-card-actions">
            <a href="courses.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-graduation-cap"></i> Explore Courses</a>
            <a href="notifications.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-bell"></i> View Alerts</a>
          </div>
        </div>
        <div class="hero-summary">
          <div class="summary-pill">
            <strong><?= count($enrolledCourses) ?></strong>
            <span>Active courses</span>
          </div>
          <div class="summary-pill">
            <strong><?= $attPct ?>%</strong>
            <span>Attendance score</span>
          </div>
          <div class="summary-pill">
            <strong><?= (int)$myProjects ?></strong>
            <span>Projects submitted</span>
          </div>
        </div>
      </div>
    </div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-main);"><i class="fa-solid fa-book-open"></i></div>
        <div><h3 data-counter="<?= count($enrolledCourses) ?>">0</h3><p>Enrolled Courses</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-warm);"><i class="fa-solid fa-star"></i></div>
        <div><h3 data-counter="<?= (int)$xp ?>">0</h3><p>XP Points</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#00c9ff,#92fe9d);"><i class="fa-solid fa-clipboard-check"></i></div>
        <div><h3><?= $attPct ?>%</h3><p>Attendance</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#f7971e,#ffd200);"><i class="fa-solid fa-file-pen"></i></div>
        <div><h3 data-counter="<?= (int)$pendingAssignments ?>">0</h3><p>Pending Assignments</p></div>
      </div>
    </div>

    <div class="grid" style="grid-template-columns: repeat(2, minmax(0, 1fr)); gap:20px; margin-top:20px;">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-hourglass-half"></i> Pending Code Reviews</h3></div>
        <p style="font-size:14px; color:var(--text-muted); margin:0 0 12px 0;">Your submitted code is waiting for faculty review before the lesson is marked complete.</p>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
          <span class="badge badge-warning">Pending: <?= (int)$pendingCodeReviews + (int)$pendingCodingProblems ?></span>
          <span class="badge badge-danger">Rejected: <?= (int)$rejectedCodeReviews ?></span>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-bell"></i> Notifications</h3></div>
        <p style="font-size:14px; color:var(--text-muted); margin:0 0 12px 0;">Check your dashboard notifications for review updates and alerts.</p>
        <a href="notifications.php" class="btn btn-primary btn-sm">View Notifications</a>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-award"></i> Assignment Results</h3></div>
      <?php if ($gradedAssignments): ?>
        <?php foreach ($gradedAssignments as $result): ?>
          <div style="padding:12px 0;border-bottom:1px solid #f1f1f8;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <div><strong><?= e($result['title']) ?></strong><div style="font-size:13px;color:var(--text-muted);margin-top:4px;"><?= e($result['course_title']) ?> | Submitted <?= date('d M Y, h:i A', strtotime($result['submitted_at'])) ?></div></div>
            <span class="badge badge-success">Grade: <?= e($result['grade']) ?></span>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-award"></i><p>No graded assignment results yet.</p></div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-code"></i> Coding Problem Results</h3></div>
      <?php if ($codingResults): ?>
        <?php foreach ($codingResults as $result): ?>
          <div style="padding:12px 0;border-bottom:1px solid #f1f1f8;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <div>
              <strong><?= e($result['problem_title']) ?></strong>
              <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Score: <?= (int)$result['score'] ?>/100<?= !empty($result['reviewed_at']) ? ' | Reviewed: ' . e($result['reviewed_at']) : '' ?></div>
              <?php if (!empty($result['review_notes'])): ?><div style="font-size:13px;margin-top:5px;"><strong>Feedback:</strong> <?= nl2br(e($result['review_notes'])) ?></div><?php endif; ?>
            </div>
            <span class="badge <?= $result['status'] === 'accepted' ? 'badge-success' : 'badge-danger' ?>"><?= e(ucwords(str_replace('_', ' ', $result['status']))) ?></span>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-code"></i><p>No reviewed coding problem submissions yet.</p></div>
      <?php endif; ?>
    </div>

    <div class="panel" style="border-left:4px solid var(--primary);">
      <div class="panel-header">
        <h3><i class="fa-solid fa-route"></i> Next Coding Mission</h3>
        <a href="coding_problems.php" class="btn btn-outline btn-sm">Practice Hub</a>
      </div>
      <?php if ($nextMission): ?>
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:18px;flex-wrap:wrap;">
          <div style="flex:1;min-width:240px;">
            <span class="badge badge-info">Recommended next</span>
            <h3 style="margin:10px 0 6px;"><?= e($nextMission['title']) ?></h3>
            <p style="color:var(--text-muted);margin:0;line-height:1.6;"><?= e(mb_strimwidth($nextMission['statement'], 0, 180, '...')) ?></p>
          </div>
          <div style="min-width:190px;">
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:7px;">
              <span>Coding journey</span>
              <strong><?= (int)$codingStats['solved_problems'] ?>/<?= (int)$codingStats['total_problems'] ?> solved</strong>
            </div>
            <div class="progress-bar"><span style="width:<?= (int)$codingStats['total_problems'] > 0 ? min(100, round(((int)$codingStats['solved_problems'] / (int)$codingStats['total_problems']) * 100)) : 0 ?>%;"></span></div>
            <a href="coding_problems.php?problem_id=<?= (int)$nextMission['id'] ?>" class="btn btn-primary btn-sm" style="margin-top:12px;width:100%;text-align:center;"><i class="fa-solid fa-play"></i> Start Mission</a>
          </div>
        </div>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-circle-check"></i><p>You have solved every active coding problem. Ask faculty for a new challenge.</p><a href="coding_problems.php" class="btn btn-primary btn-sm">Review Solutions</a></div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div class="panel-header">
        <h3><i class="fa-solid fa-book-open"></i> My Courses</h3>
        <a href="courses.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <?php if ($enrolledCourses): ?>
        <?php foreach ($enrolledCourses as $c): ?>
          <div style="padding:16px 0; border-bottom:1px solid #f1f1f8;">
            <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
              <div>
                <a href="course_detail.php?id=<?= $c['id'] ?>" style="font-weight:600; color:var(--dark);"><?= e($c['title']) ?></a>
                <span class="badge badge-info" style="margin-left:8px;"><?= e($c['module']) ?></span>
              </div>
              <span style="font-size:13px; color:var(--text-muted);"><?= (int)$c['progress'] ?>% complete</span>
            </div>
            <div class="progress-bar"><span style="width:<?= (int)$c['progress'] ?>%;"></span></div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-book-open"></i><p>You haven't enrolled in any courses yet.</p><a href="courses.php" class="btn btn-primary btn-sm" style="margin-top:10px;">Browse Courses</a></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

