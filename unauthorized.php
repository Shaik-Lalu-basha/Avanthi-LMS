<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = "Unauthorized";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Unauthorized | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card" style="text-align:center;">
    <i class="fa-solid fa-lock" style="font-size:50px; color:var(--danger); margin-bottom:20px;"></i>
    <h2 style="margin-bottom:10px;">Access Denied</h2>
    <p class="subtitle">You don't have permission to view this page.</p>
    <?php if (isLoggedIn()): ?>
      <a href="<?= $_SESSION['role'] ?>/dashboard.php" class="btn btn-primary btn-block">Go to My Dashboard</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-primary btn-block">Go to Login</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>

