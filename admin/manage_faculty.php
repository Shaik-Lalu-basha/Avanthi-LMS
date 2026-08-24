<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$activePage = 'faculty';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['add_faculty'])) {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "A user with this email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, phone) VALUES (?, ?, ?, 'faculty', ?)");
            $stmt->execute([$full_name, $email, $hash, $phone]);
            $success = "Faculty member added successfully!";
        }
    }

    if (isset($_POST['toggle_status'])) {
        $id = (int)$_POST['user_id'];
        $newStatus = $_POST['new_status'] === 'active' ? 'active' : 'blocked';
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'faculty'");
        $stmt->execute([$newStatus, $id]);
        $success = "Faculty status updated!";
    }

    if (isset($_POST['delete_faculty'])) {
        $id = (int)$_POST['user_id'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'faculty'");
        $stmt->execute([$id]);
        $success = "Faculty member removed successfully!";
    }
}

$faculty = $pdo->query("
    SELECT u.*, (SELECT COUNT(*) FROM courses c WHERE c.faculty_id = u.id) as course_count
    FROM users u WHERE role='faculty' ORDER BY created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Faculty | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Manage Faculty</h1>
        <p>View, add, and manage all faculty members.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addFacultyModal"><i class="fa-solid fa-plus"></i> Add Faculty</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <?php if ($faculty): ?>
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Courses</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($faculty as $f): ?>
          <tr>
            <td><?= e($f['full_name']) ?></td>
            <td><?= e($f['email']) ?></td>
            <td><?= e($f['phone'] ?: '—') ?></td>
            <td><span class="badge badge-info"><?= (int)$f['course_count'] ?> courses</span></td>
            <td><span class="badge <?= $f['status']==='active'?'badge-success':'badge-danger' ?>"><?= ucfirst($f['status']) ?></span></td>
            <td><?= date('d M Y', strtotime($f['created_at'])) ?></td>
            <td style="display:flex; gap:6px;">
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="user_id" value="<?= $f['id'] ?>">
                <input type="hidden" name="new_status" value="<?= $f['status']==='active'?'blocked':'active' ?>">
                <button type="submit" name="toggle_status" class="btn btn-sm <?= $f['status']==='active'?'btn-danger':'btn-success' ?>">
                  <?= $f['status']==='active'?'Block':'Unblock' ?>
                </button>
              </form>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Remove this faculty member permanently?');">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="user_id" value="<?= $f['id'] ?>">
                <button type="submit" name="delete_faculty" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-chalkboard-user"></i><p>No faculty members found.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<div class="modal-overlay" id="addFacultyModal">
  <div class="modal-box">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-chalkboard-user"></i> Add New Faculty</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group"><label>Full Name</label><input type="text" name="full_name" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-group"><label>Phone</label><input type="text" name="phone"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
      <button type="submit" name="add_faculty" class="btn btn-primary btn-block">Add Faculty</button>
    </form>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

