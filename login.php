<?php
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) { redirectToDashboard(); }

$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = "Account created successfully! Please login to continue.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = "Invalid session. Please refresh and try again.";
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = "Please enter both email and password.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $error = "Invalid email or password.";
            } elseif ($user['status'] === 'blocked') {
                $error = "Your account has been blocked. Please contact the administrator.";
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id']       = $user['id'];
                $_SESSION['full_name']     = $user['full_name'];
                $_SESSION['email']         = $user['email'];
                $_SESSION['role']          = $user['role'];
                $_SESSION['profile_image'] = $user['profile_image'];

                logActivity($pdo, $user['id'], "Logged in");
                redirectToDashboard();
            }
        }
    }
}

$pageTitle = "Login";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-layout">
    <aside class="chairman-welcome">
      <img src="assets/images/chairman.jpg" alt="Sri M. Srinivasa Rao, Founder and Chairman">
      <p class="welcome-label">A message from our chairman</p>
      <h1>Welcome, future builders.</h1>
      <blockquote>“Every line of code you write is a step toward solving a real problem and shaping a better future.”</blockquote>
      <p class="chairman-name">Sri M. Srinivasa Rao</p>
      <p class="chairman-role">Founder &amp; Chairman, Avanthi Groups</p>
    </aside>

    <div class="auth-card">
    <a href="index.php" class="logo" style="display:flex;"> AVANTHI <span>GROUPS</span></a>
    <p class="subtitle">Welcome back! Login to continue your learning journey.</p>

    <?php if ($error): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($success) ?></div><?php endif; ?>

    <form method="POST" class="needs-validation" novalidate>
      <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <i class="fa-solid fa-eye toggle-password" data-target="#password" style="position:absolute; right:16px; top:41px; cursor:pointer; color:#8a8aa3;"></i>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Login <i class="fa-solid fa-arrow-right-to-bracket"></i></button>
    </form>

    <div class="demo-creds">
      <strong>Demo Credentials</strong><br>
      Admin: admin@slbtechverse.com / Admin@123<br>
      Faculty: faculty@slbtechverse.com / Faculty@123<br>
      Student: student@slbtechverse.com / Student@123
    </div>

    <p class="auth-footer-link">Don't have an account? <a href="register.php">Register Now</a></p>
    </div>
  </div>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
