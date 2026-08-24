<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<meta name="description" content="AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY - Learn Beyond Code. Build the Future. AI-powered technology learning platform.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<?php if (($pageTitle ?? '') === 'Home'): ?>
<section class="institution-banner" aria-label="Avanthi Institute accreditations">
  <div class="institution-banner-inner">
    <div class="institution-brand">
      
      <div>
        <img src="assets/images/logo.png" alt=" Logo">
        
      </div>
    </div>
    <div class="institution-accreditations">
      <div class="institution-code">EAPCET / ECET / ICET / PGECET CODE : <strong>AVIH</strong></div><br>
      <div class="institution-marks" aria-label="Accreditation and institutional marks">

    <div class="institution-mark mark-years">
        <img src="assets/images/35-years-logo.png" alt="35 Logo">
        <span>YEARS<br>ESTD 1991</span>
    </div>

    <div class="institution-mark mark-naac">
         <img src="assets/images/naac-logo.png" alt="NAAC Logo">
        <span>NAAC<br>ACCREDITED</span>
    </div>

    <div class="institution-mark mark-iso">
         <img src="assets/images/iso-logo.png" alt="ISO Logo">
        <span>CERTIFIED</span>
    </div>

    <div class="institution-mark mark-ncc">
        <img src="assets/images/ncc-logo.png" alt="NCC Logo">
        <span>NCC</span>
    </div>

    <div class="institution-mark mark-ssc">
        <img src="assets/images/nasscom-logo.png" alt="NASSCOM IT-ITeS SSC Logo">
        <span>NASSCOM<br>IT-ITeS SSC</span>
    </div>

    <div class="institution-mark mark-msme">
        <img src="assets/images/msme-logo.png" alt="MSME Logo">
        <span>MSME</span>
    </div>

</div>
    </div>
    <div class="institution-chairman">
      <img src="<?= SITE_URL ?>/assets/images/chairman.jpg" alt="Chairman">
      <div><strong style="font-size: 1.2em;">Sri M. Srinivasa Rao</strong><span>FOUNDER & CHAIRMAN of AVANTHI GROUPS</span></div>
    </div>
  </div>
</section>
<?php endif; ?>

<nav class="navbar">
  <div class="container">
    <a href="<?= SITE_URL ?>/index.php" class="logo"> AVANTHI <span>GROUPS</span></a>
    <ul class="nav-links">
      <li><a href="<?= SITE_URL ?>/index.php#home">Home</a></li>
      <li><a href="<?= SITE_URL ?>/index.php#modules">Modules</a></li>
      <li><a href="<?= SITE_URL ?>/index.php#features">Features</a></li>
      <li><a href="<?= SITE_URL ?>/index.php#about">About</a></li>
      <li><a href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
    </ul>
    <div class="nav-cta">
      <?php if (isLoggedIn()): ?>
        <a href="<?= SITE_URL ?>/<?= $_SESSION['role'] ?>/dashboard.php" class="btn btn-outline btn-sm">Dashboard</a>
        <a href="<?= SITE_URL ?>/logout.php" class="btn btn-primary btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/login.php" class="btn btn-outline btn-sm">Login</a>
        <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-sm">Get Started</a>
      <?php endif; ?>
    </div>
    <div class="menu-toggle"><i class="fa-solid fa-bars"></i></div>
  </div>
</nav>
