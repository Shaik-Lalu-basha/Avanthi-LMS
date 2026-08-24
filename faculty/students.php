<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'students';
$facultyId = $_SESSION['user_id'];

$students = $pdo->prepare("
    SELECT DISTINCT u.id, u.full_name, u.email, u.phone, u.xp_points,
    (SELECT COUNT(*) FROM enrollments e2 JOIN courses c2 ON e2.course_id = c2.id WHERE e2.student_id = u.id AND c2.faculty_id = ?) as enrolled_courses
    FROM users u
    JOIN enrollments e ON e.student_id = u.id
    JOIN courses c ON e.course_id = c.id
    WHERE c.faculty_id = ? AND u.role = 'student'
    ORDER BY u.full_name
");
$students->execute([$facultyId, $facultyId]);
$students = $students->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Students | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>My Students</h1>
        <p>Students enrolled in your courses.</p>
      </div>
    </div>

    <div class="panel">
      <?php if ($students): ?>
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Courses with You</th><th>XP</th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?= e($s['full_name']) ?></td>
            <td><?= e($s['email']) ?></td>
            <td><?= e($s['phone'] ?: '—') ?></td>
            <td><span class="badge badge-info"><?= (int)$s['enrolled_courses'] ?></span></td>
            <td><span class="badge badge-success"><?= (int)$s['xp_points'] ?> XP</span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-user-graduate"></i><p>No students enrolled in your courses yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

