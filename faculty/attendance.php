<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('faculty');
$activePage = 'attendance';
$facultyId = $_SESSION['user_id'];
$success = '';
$error = '';

$myCourses = $pdo->prepare("SELECT id, title FROM courses WHERE faculty_id = ?");
$myCourses->execute([$facultyId]);
$myCourses = $myCourses->fetchAll();

$selectedCourse = $_GET['course_id'] ?? ($myCourses[0]['id'] ?? null);
$selectedDate = $_GET['date'] ?? date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $course_id = (int)$_POST['course_id'];
    $att_date = $_POST['attendance_date'];
    $statuses = $_POST['status'] ?? [];

    // Verify course belongs to faculty
    $check = $pdo->prepare("SELECT id FROM courses WHERE id = ? AND faculty_id = ?");
    $check->execute([$course_id, $facultyId]);

    if ($check->fetch()) {
        foreach ($statuses as $studentId => $status) {
            $stmt = $pdo->prepare("
                INSERT INTO attendance (student_id, faculty_id, course_id, attendance_date, status)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE status = VALUES(status)
            ");
            $stmt->execute([(int)$studentId, $facultyId, $course_id, $att_date, $status]);
        }
        $success = "Attendance saved successfully for " . date('d M Y', strtotime($att_date)) . "!";
        $selectedCourse = $course_id;
        $selectedDate = $att_date;
    } else {
        $error = "Invalid course selected.";
    }
}

$students = [];
$existingAttendance = [];
if ($selectedCourse) {
    $stmt = $pdo->prepare("
        SELECT u.id, u.full_name, u.email FROM users u
        JOIN enrollments e ON e.student_id = u.id
        WHERE e.course_id = ? ORDER BY u.full_name
    ");
    $stmt->execute([$selectedCourse]);
    $students = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT student_id, status FROM attendance WHERE course_id = ? AND attendance_date = ?");
    $stmt->execute([$selectedCourse, $selectedDate]);
    foreach ($stmt->fetchAll() as $row) {
        $existingAttendance[$row['student_id']] = $row['status'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Attendance</h1>
        <p>Mark daily attendance for your course students.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <form method="GET" style="display:flex; gap:14px; margin-bottom:24px; flex-wrap:wrap;">
        <div class="form-group" style="flex:1; min-width:200px; margin-bottom:0;">
          <label>Course</label>
          <select name="course_id" onchange="this.form.submit()">
            <?php foreach ($myCourses as $c): ?>
              <option value="<?= $c['id'] ?>" <?= $selectedCourse == $c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="flex:1; min-width:200px; margin-bottom:0;">
          <label>Date</label>
          <input type="date" name="date" value="<?= e($selectedDate) ?>" onchange="this.form.submit()">
        </div>
      </form>

      <?php if ($students): ?>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <input type="hidden" name="course_id" value="<?= $selectedCourse ?>">
        <input type="hidden" name="attendance_date" value="<?= e($selectedDate) ?>">
        <table>
          <thead><tr><th>Student</th><th>Email</th><th>Present</th><th>Absent</th></tr></thead>
          <tbody>
          <?php foreach ($students as $s):
            $current = $existingAttendance[$s['id']] ?? 'present';
          ?>
            <tr>
              <td><?= e($s['full_name']) ?></td>
              <td><?= e($s['email']) ?></td>
              <td><input type="radio" name="status[<?= $s['id'] ?>]" value="present" <?= $current==='present'?'checked':'' ?>></td>
              <td><input type="radio" name="status[<?= $s['id'] ?>]" value="absent" <?= $current==='absent'?'checked':'' ?>></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <button type="submit" class="btn btn-primary" style="margin-top:20px;"><i class="fa-solid fa-save"></i> Save Attendance</button>
      </form>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-clipboard-check"></i><p>No students enrolled in this course yet.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

