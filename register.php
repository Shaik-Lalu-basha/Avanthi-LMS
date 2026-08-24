<?php
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) { redirectToDashboard(); }

$error = '';
$old = ['full_name' => '', 'email' => '', 'phone' => '', 'role' => 'student', 'year' => '', 'branch' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = "Invalid session. Please refresh and try again.";
    } else {
        $old['full_name'] = trim($_POST['full_name'] ?? '');
        $old['email']     = trim($_POST['email'] ?? '');
        $old['phone']     = trim($_POST['phone'] ?? '');
        $old['year']      = trim($_POST['year'] ?? '');
        $old['branch']    = trim($_POST['branch'] ?? '');
        $old['role']      = in_array($_POST['role'] ?? '', ['student','faculty']) ? $_POST['role'] : 'student';
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['confirm_password'] ?? '';

        if (empty($old['full_name']) || empty($old['email']) || empty($password)) {
            $error = "Please fill in all required fields.";
        } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } elseif ($password !== $confirm) {
            $error = "Passwords do not match.";
        } elseif ($old['role'] === 'student' && (empty($old['phone']) || empty($old['year']) || empty($old['branch']))) {
            $error = "Please provide your mobile number, year, and branch.";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$old['email']]);
            if ($stmt->fetch()) {
                $error = "An account with this email already exists.";
            } else {
                $profileImagePath = 'assets/images/default-avatar.png';
                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                        $error = "Profile image upload failed. Please try again.";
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

                if ($error === '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, phone, profile_image, year, branch) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $old['full_name'],
                        $old['email'],
                        $hash,
                        $old['role'],
                        $old['phone'],
                        $profileImagePath,
                        $old['role'] === 'student' ? $old['year'] : null,
                        $old['role'] === 'student' ? $old['branch'] : null,
                    ]);
                    header('Location: login.php?registered=1');
                    exit;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-layout register-layout">
    <aside class="chairman-welcome">
      <img src="assets/images/chairman.jpg" alt="Sri M. Srinivasa Rao, Founder and Chairman">
      <p class="welcome-label">A message from our chairman</p>
      <h1>Welcome, future builders.</h1>
      <blockquote>“Every line of code you write is a step toward solving a real problem and shaping a better future.”</blockquote>
      <p class="chairman-name">Sri M. Srinivasa Rao</p>
      <p class="chairman-role">Founder &amp; Chairman, Avanthi Groups</p>
    </aside>

  <div class="auth-card register-card" style="max-width:480px;">
    <a href="index.php" class="logo" style="display:flex;"> AVANTHI <span>GROUPS</span></a>
    <p class="subtitle">Create your account and start building the future.</p>

    <?php if ($error): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>

    <form method="POST" class="needs-validation" novalidate enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

      <div class="role-select">
        <label><input type="radio" name="role" value="student" <?= $old['role']==='student'?'checked':'' ?>><span><i class="fa-solid fa-user-graduate"></i><br>Student</span></label>
        <label><input type="radio" name="role" value="faculty" <?= $old['role']==='faculty'?'checked':'' ?>><span><i class="fa-solid fa-chalkboard-user"></i><br>Faculty</span></label>
      </div>

      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" placeholder="Enter your full name" required value="<?= e($old['full_name']) ?>">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required value="<?= e($old['email']) ?>">
      </div>
      <div class="form-group">
        <label>Mobile Number</label>
        <input type="text" name="phone" placeholder="10-digit mobile number" value="<?= e($old['phone']) ?>" <?= $old['role'] === 'student' ? 'required' : '' ?>>
      </div>
      <div class="form-group">
        <label>Profile Picture</label>
        <input type="file" name="profile_image" accept="image/*">
        <small style="display:block; margin-top:8px; color:var(--text-muted); font-size:12px;">PNG, JPG, JPEG, or WEBP image preferred.</small>
      </div>
      <div id="studentExtraFields" style="display: <?= $old['role'] === 'student' ? 'block' : 'none' ?>;">
        <div class="form-group">
          <label>Year of Study</label>
          <select name="year" <?= $old['role'] === 'student' ? 'required' : '' ?>>
            <option value="">Select year</option>
            <option value="1st Year" <?= $old['year']==='1st Year'?'selected':'' ?>>1st Year</option>
            <option value="2nd Year" <?= $old['year']==='2nd Year'?'selected':'' ?>>2nd Year</option>
            <option value="3rd Year" <?= $old['year']==='3rd Year'?'selected':'' ?>>3rd Year</option>
            <option value="4th Year" <?= $old['year']==='4th Year'?'selected':'' ?>>4th Year</option>
          </select>
        </div>
        <div class="form-group">
          <label>Branch</label>
          <input type="text" name="branch" placeholder="e.g. CSE / ECE / MECH" value="<?= e($old['branch']) ?>" <?= $old['role'] === 'student' ? 'required' : '' ?>>
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Minimum 6 characters" required>
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Re-enter password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Create Account <i class="fa-solid fa-user-plus"></i></button>
    </form>

    <p class="auth-footer-link">Already have an account? <a href="login.php">Login</a></p>
  </div>
  </div>
</div>
<script src="assets/js/main.js"></script>
<script>
  const roleInputs = document.querySelectorAll('input[name="role"]');
  const studentExtraFields = document.getElementById('studentExtraFields');
  const toggleStudentFields = () => {
    const isStudent = document.querySelector('input[name="role"]:checked')?.value === 'student';
    if (studentExtraFields) {
      studentExtraFields.style.display = isStudent ? 'block' : 'none';
      const fields = studentExtraFields.querySelectorAll('select, input');
      fields.forEach(field => {
        field.required = isStudent;
      });
    }
  };
  roleInputs.forEach(input => input.addEventListener('change', toggleStudentFields));
  toggleStudentFields();
</script>
</body>
</html>
