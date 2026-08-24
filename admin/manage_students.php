<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
require_once __DIR__ . '/../includes/badge_medal.php';
$activePage = 'students';
$success = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['add_student'])) {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $year = trim($_POST['year'] ?? '');
        $branch = trim($_POST['branch'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($full_name === '' || $email === '' || $password === '') {
            $error = 'Please fill in the required student details.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "A user with this email already exists.";
            } else {
                $profileImagePath = 'assets/images/default-avatar.png';
                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                        $error = 'Profile image upload failed.';
                    } else {
                        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowedExt, true)) {
                            $error = 'Please upload a valid image file.';
                        } else {
                            $uploadDir = __DIR__ . '/../uploads/profile';
                            if (!is_dir($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                            $fileName = 'student_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                            $targetPath = $uploadDir . '/' . $fileName;
                            if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {
                                $error = 'Unable to save the uploaded profile image.';
                            } else {
                                $profileImagePath = 'uploads/profile/' . $fileName;
                            }
                        }
                    }
                }

                if ($error === '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, phone, profile_image, year, branch) VALUES (?, ?, ?, 'student', ?, ?, ?, ?)");
                    $stmt->execute([$full_name, $email, $hash, $phone, $profileImagePath, $year, $branch]);
                    $success = 'Student added successfully!';
                }
            }
        }
    }

    if (isset($_POST['toggle_status'])) {
        $id = (int)$_POST['user_id'];
        $newStatus = $_POST['new_status'] === 'active' ? 'active' : 'blocked';
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'student'");
        $stmt->execute([$newStatus, $id]);
        $success = "Student status updated!";
    }

    if (isset($_POST['delete_student'])) {
        $id = (int)$_POST['user_id'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $stmt->execute([$id]);
        $success = "Student removed successfully!";
    }
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role='student' AND (full_name LIKE ? OR email LIKE ?) ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM users WHERE role='student' ORDER BY created_at DESC");
}
$students = $stmt->fetchAll();
$studentAwards = [];
if ($students) {
  $studentIds = array_column($students, 'id');
  $placeholders = implode(',', array_fill(0, count($studentIds), '?'));
  $awardStmt = $pdo->prepare(
    "SELECT ub.student_id, ub.awarded_at, b.title, b.language
     FROM user_badges ub
     JOIN badges b ON b.id = ub.badge_id
     WHERE ub.student_id IN ($placeholders)
     ORDER BY ub.awarded_at DESC"
  );
  $awardStmt->execute($studentIds);
  foreach ($awardStmt->fetchAll() as $award) {
    $studentAwards[(int)$award['student_id']][] = $award;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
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
        <h1>Manage Students</h1>
        <p>View, add, and manage all registered students.</p>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" data-modal-target="#addStudentModal"><i class="fa-solid fa-plus"></i> Add Student</button>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="panel">
      <form method="GET" style="margin-bottom:20px; display:flex; gap:10px;">
        <input type="text" name="search" placeholder="Search by name or email..." value="<?= e($search) ?>" style="flex:1; padding:12px 16px; border-radius:12px; border:1.5px solid #e4e6f5;">
        <button type="submit" class="btn btn-outline"><i class="fa-solid fa-search"></i></button>
      </form>

      <?php if ($students): ?>
      <table>
        <thead><tr><th>Profile</th><th>Name</th><th>Email</th><th>Phone</th><th>Year / Branch</th><th>XP</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><img src="<?= SITE_URL ?>/<?= e($s['profile_image'] ?? 'assets/images/default-avatar.png') ?>" alt="avatar" style="width:42px; height:42px; border-radius:50%; object-fit:cover; border:2px solid #e8ebf8;"></td>
            <td><?= e($s['full_name']) ?></td>
            <td><?= e($s['email']) ?></td>
            <td><?= e($s['phone'] ?: '—') ?></td>
            <td><?= e(($s['year'] ?: '—') . ($s['branch'] ? ' / ' . $s['branch'] : '')) ?></td>
            <td><?= (int)$s['xp_points'] ?> XP</td>
            <td><span class="badge <?= $s['status']==='active'?'badge-success':'badge-danger' ?>"><?= ucfirst($s['status']) ?></span></td>
            <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
            <td style="display:flex; gap:6px; flex-wrap:wrap;">
              <button class="btn btn-sm btn-outline" data-modal-target="#studentModal<?= (int)$s['id'] ?>"><i class="fa-solid fa-eye"></i> View</button>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                <input type="hidden" name="new_status" value="<?= $s['status']==='active'?'blocked':'active' ?>">
                <button type="submit" name="toggle_status" class="btn btn-sm <?= $s['status']==='active'?'btn-danger':'btn-success' ?>">
                  <?= $s['status']==='active'?'Block':'Unblock' ?>
                </button>
              </form>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Remove this student permanently?');">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                <button type="submit" name="delete_student" class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-user-graduate"></i><p>No students found.</p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<!-- Add Student Modal -->
<div class="modal-overlay" id="addStudentModal">
  <div class="modal-box">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-user-plus"></i> Add New Student</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group"><label>Full Name</label><input type="text" name="full_name" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-group"><label>Mobile Number</label><input type="text" name="phone"></div>
      <div class="form-group"><label>Year of Study</label><input type="text" name="year" placeholder="e.g. 2nd Year"></div>
      <div class="form-group"><label>Branch</label><input type="text" name="branch" placeholder="e.g. CSE"></div>
      <div class="form-group"><label>Profile Picture</label><input type="file" name="profile_image" accept="image/*"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
      <button type="submit" name="add_student" class="btn btn-primary btn-block">Add Student</button>
    </form>
  </div>
</div>

<?php foreach ($students as $s): ?>
<div class="modal-overlay" id="studentModal<?= (int)$s['id'] ?>">
  <div class="modal-box" style="max-width:560px;">
    <span class="modal-close" data-modal-close>&times;</span>
    <h3><i class="fa-solid fa-user-circle"></i> Student Profile</h3>
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
      <img src="<?= SITE_URL ?>/<?= e($s['profile_image'] ?? 'assets/images/default-avatar.png') ?>" alt="Profile" style="width:84px; height:84px; border-radius:50%; object-fit:cover; border:3px solid #e8ebf8;">
      <div>
        <h4 style="margin-bottom:4px;"><?= e($s['full_name']) ?></h4>
        <p style="color:var(--text-muted); font-size:14px;"><?= e($s['email']) ?></p>
      </div>
    </div>
    <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px;">
      <div class="company-card"><strong>Mobile</strong><p><?= e($s['phone'] ?: '—') ?></p></div>
      <div class="company-card"><strong>Year</strong><p><?= e($s['year'] ?: '—') ?></p></div>
      <div class="company-card"><strong>Branch</strong><p><?= e($s['branch'] ?: '—') ?></p></div>
      <div class="company-card"><strong>Status</strong><p><?= e(ucfirst($s['status'])) ?></p></div>
      <div class="company-card"><strong>XP Points</strong><p><?= (int)$s['xp_points'] ?></p></div>
      <div class="company-card"><strong>Joined</strong><p><?= date('d M Y', strtotime($s['created_at'])) ?></p></div>
    </div>
    <div style="margin-top:20px;">
      <h4 style="margin-bottom:14px;"><i class="fa-solid fa-certificate"></i> Awarded Badges</h4>
      <?php if (!empty($studentAwards[(int)$s['id']])): ?>
        <div class="grid grid-3">
          <?php foreach ($studentAwards[(int)$s['id']] as $award): ?>
            <div style="text-align:center;">
              <?= renderBadgeMedal($award['title'], $s['full_name']) ?>
              <p style="font-size:12px;color:var(--text-muted);">Awarded <?= date('d M Y', strtotime($award['awarded_at'])) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="empty-state"><i class="fa-solid fa-award"></i><p>No badges awarded yet.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<script src="../assets/js/main.js"></script>
</body>
</html>

