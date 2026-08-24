<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$activePage = 'profile';
$success = '';
$error = '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {

    if (isset($_POST['update_profile'])) {
        $full_name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $year = trim($_POST['year'] ?? '');
        $branch = trim($_POST['branch'] ?? '');
        $profileImagePath = $user['profile_image'] ?? 'assets/images/default-avatar.png';

        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                $error = "Profile image upload failed.";
            } else {
                $allowedExt = ['jpg','jpeg','png','gif','webp'];
                $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowedExt, true)) {
                    $error = "Please upload a valid image file (JPG, PNG, GIF or WEBP).";
                } else {
                    $uploadDir = __DIR__ . '/uploads/profile';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $fileName = 'user_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $targetPath = $uploadDir . '/' . $fileName;
                    if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {
                        $error = "Unable to save the uploaded profile image.";
                    } else {
                        $profileImagePath = 'uploads/profile/' . $fileName;
                    }
                }
            }
        }

        if ($error === '' && $full_name === '') {
            $error = "Full name cannot be empty.";
        } elseif ($error === '' && $user['role'] === 'student' && ($phone === '' || $year === '' || $branch === '')) {
            $error = "Please fill in your mobile number, year, and branch.";
        } elseif ($error === '') {
            if ($user['role'] === 'student') {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, profile_image = ?, year = ?, branch = ? WHERE id = ?");
                $stmt->execute([$full_name, $phone, $profileImagePath, $year, $branch, $_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, profile_image = ? WHERE id = ?");
                $stmt->execute([$full_name, $phone, $profileImagePath, $_SESSION['user_id']]);
            }
            $_SESSION['full_name'] = $full_name;
            $_SESSION['profile_image'] = $profileImagePath;
            $success = "Profile updated successfully!";
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
        }
    }

    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_new_password'];

        if (!password_verify($current, $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif (strlen($new) < 6) {
            $error = "New password must be at least 6 characters.";
        } elseif ($new !== $confirm) {
            $error = "New passwords do not match.";
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hash, $_SESSION['user_id']]);
            $success = "Password changed successfully!";
        }
    }
}

$pageTitle = "My Profile";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/includes/sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div><i class="fa-solid fa-bars menu-toggle-dash"></i>
        <h1>My Profile</h1>
        <p>Manage your personal information and account security.</p>
      </div>
    </div>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="grid grid-3" style="grid-template-columns: 1fr 1fr;">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-id-card"></i> Basic Information</h3></div>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <div style="text-align:center; margin-bottom:18px;">
            <img src="<?= SITE_URL ?>/<?= e($user['profile_image'] ?? 'assets/images/default-avatar.png') ?>" alt="Profile" style="width:110px; height:110px; border-radius:50%; object-fit:cover; border:4px solid #e8ebf8; margin:0 auto 12px;">
            <div class="form-group" style="margin-bottom:0;"><label>Upload New Profile Picture</label><input type="file" name="profile_image" accept="image/*"></div>
          </div>
          <div class="form-group"><label>Full Name</label><input type="text" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
          <div class="form-group"><label>Email Address</label><input type="email" value="<?= e($user['email']) ?>" disabled style="background:#f1f1f8;"></div>
          <div class="form-group"><label>Mobile Number</label><input type="text" name="phone" value="<?= e($user['phone']) ?>" required></div>
          <?php if ($user['role'] === 'student'): ?>
            <div class="form-group"><label>Year of Study</label><input type="text" name="year" value="<?= e($user['year'] ?? '') ?>" required></div>
            <div class="form-group"><label>Branch</label><input type="text" name="branch" value="<?= e($user['branch'] ?? '') ?>" required></div>
          <?php endif; ?>
          <div class="form-group"><label>Role</label><input type="text" value="<?= e(ucfirst($user['role'])) ?>" disabled style="background:#f1f1f8;"></div>
          <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
        </form>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-lock"></i> Change Password</h3></div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
          <div class="form-group"><label>Current Password</label><input type="password" name="current_password" required></div>
          <div class="form-group"><label>New Password</label><input type="password" name="new_password" required></div>
          <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_new_password" required></div>
          <button type="submit" name="change_password" class="btn btn-primary">Update Password</button>
        </form>
      </div>
    </div>
  </main>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>

