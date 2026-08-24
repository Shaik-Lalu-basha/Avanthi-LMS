<?php
/**
 * Shared Sidebar for Admin / Faculty / Student dashboards.
 * Expects $activePage to be set by the including page (e.g. 'dashboard', 'students').
 */
$role = $_SESSION['role'];
$activePage = $activePage ?? '';
$unreadNotifications = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$unreadNotifications->execute([$_SESSION['user_id']]);
$unreadCount = (int)$unreadNotifications->fetchColumn();
?>
<aside class="sidebar">
  <a href="<?= SITE_URL ?>/index.php" class="logo">🚀 AVANTHI <span>INSTITUTE</span></a>

  <div class="sidebar-user">
    <img src="<?= SITE_URL ?>/<?= e($_SESSION['profile_image'] ?? 'assets/images/default-avatar.png') ?>" alt="avatar">
    <div>
      <h5><?= e($_SESSION['full_name']) ?></h5>
      <span><?= e($role) ?></span>
    </div>
  </div>
  <div class="sidebar-notifications">
    <a href="<?= SITE_URL ?>/notifications.php" class="btn btn-outline btn-sm" style="width:100%; display:flex; justify-content:space-between; align-items:center;">
      <span><i class="fa-solid fa-bell"></i> Notifications</span>
      <?php if ($unreadCount > 0): ?>
        <span class="badge badge-danger" style="font-size:12px; padding:4px 8px;"><?= $unreadCount ?></span>
      <?php endif; ?> 
    </a>
  </div>
  <br>

  <ul class="sidebar-menu">
    <?php if ($role === 'admin'): ?>
      <li><a href="<?= SITE_URL ?>/admin/dashboard.php" class="<?= $activePage==='dashboard'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_students.php" class="<?= $activePage==='students'?'active':'' ?>"><i class="fa-solid fa-user-graduate"></i> Students</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_faculty.php" class="<?= $activePage==='faculty'?'active':'' ?>"><i class="fa-solid fa-chalkboard-user"></i> Faculty</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_courses.php" class="<?= $activePage==='courses'?'active':'' ?>"><i class="fa-solid fa-layer-group"></i> Courses</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_lessons.php" class="<?= $activePage==='lessons'?'active':'' ?>"><i class="fa-solid fa-list-check"></i> Syllabus &amp; Lessons</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_quizzes.php" class="<?= $activePage==='quizzes'?'active':'' ?>"><i class="fa-solid fa-circle-question"></i> Quizzes &amp; Questions</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_badges.php" class="<?= $activePage==='badges'?'active':'' ?>"><i class="fa-solid fa-award"></i> Badges</a></li>
      <li><a href="<?= SITE_URL ?>/admin/review_submissions.php" class="<?= $activePage==='review_submissions'?'active':'' ?>"><i class="fa-solid fa-code"></i> Code Reviews</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_tutorials.php" class="<?= $activePage==='tutorials'?'active':'' ?>"><i class="fa-solid fa-graduation-cap"></i> Tutorials</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_coding_problems.php" class="<?= $activePage==='coding_problems'?'active':'' ?>"><i class="fa-solid fa-code"></i> Coding Problems</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_coding_submissions.php" class="<?= $activePage==='coding_submissions'?'active':'' ?>"><i class="fa-solid fa-clipboard-check"></i> Coding Reviews</a></li>
      <li><a href="<?= SITE_URL ?>/admin/reports.php" class="<?= $activePage==='reports'?'active':'' ?>"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
      <li><a href="<?= SITE_URL ?>/admin/database.php" class="<?= $activePage==='database'?'active':'' ?>"><i class="fa-solid fa-database"></i> Database Records</a></li>
      <li><a href="<?= SITE_URL ?>/admin/manage_battles.php" class="<?= $activePage==='admin_battles'?'active':'' ?>"><i class="fa-solid fa-swords"></i> Coding Battles</a></li>
      <li><a href="<?= SITE_URL ?>/profile.php" class="<?= $activePage==='profile'?'active':'' ?>"><i class="fa-solid fa-user-gear"></i> Profile</a></li>
    <?php elseif ($role === 'faculty'): ?>
      <li><a href="<?= SITE_URL ?>/faculty/dashboard.php" class="<?= $activePage==='dashboard'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/students.php" class="<?= $activePage==='students'?'active':'' ?>"><i class="fa-solid fa-user-graduate"></i> My Students</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/manage_lessons.php" class="<?= $activePage==='lessons'?'active':'' ?>"><i class="fa-solid fa-list-check"></i> Syllabus &amp; Lessons</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/manage_quizzes.php" class="<?= $activePage==='quizzes'?'active':'' ?>"><i class="fa-solid fa-circle-question"></i> Quizzes &amp; Questions</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/manage_badges.php" class="<?= $activePage==='badges'?'active':'' ?>"><i class="fa-solid fa-award"></i> Badges</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/manage_coding_problems.php" class="<?= $activePage==='coding_problems'?'active':'' ?>"><i class="fa-solid fa-code"></i> Coding Problems</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/review_coding_submissions.php" class="<?= $activePage==='coding_reviews'?'active':'' ?>"><i class="fa-solid fa-clipboard-check"></i> Coding Reviews</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/review_submissions.php" class="<?= $activePage==='review_submissions'?'active':'' ?>"><i class="fa-solid fa-code"></i> Code Reviews</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/assignments.php" class="<?= $activePage==='assignments'?'active':'' ?>"><i class="fa-solid fa-file-pen"></i> Assignments</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/attendance.php" class="<?= $activePage==='attendance'?'active':'' ?>"><i class="fa-solid fa-clipboard-check"></i> Attendance</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/projects.php" class="<?= $activePage==='projects'?'active':'' ?>"><i class="fa-solid fa-diagram-project"></i> Projects Review</a></li>
      <li><a href="<?= SITE_URL ?>/faculty/manage_battles.php" class="<?= $activePage==='faculty_battles'?'active':'' ?>"><i class="fa-solid fa-swords"></i> Battle Review</a></li>
      <li><a href="<?= SITE_URL ?>/profile.php" class="<?= $activePage==='profile'?'active':'' ?>"><i class="fa-solid fa-user-gear"></i> Profile</a></li>
    <?php else: ?>
      <li><a href="<?= SITE_URL ?>/student/dashboard.php" class="<?= $activePage==='dashboard'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li><a href="<?= SITE_URL ?>/student/courses.php" class="<?= $activePage==='courses'?'active':'' ?>"><i class="fa-solid fa-book-open"></i> My Courses</a></li>
      <li><a href="<?= SITE_URL ?>/student/tutorials.php" class="<?= $activePage==='tutorials'?'active':'' ?>"><i class="fa-solid fa-graduation-cap"></i> Tutorials</a></li>
      <li><a href="<?= SITE_URL ?>/student/quizzes.php" class="<?= $activePage==='quizzes'?'active':'' ?>"><i class="fa-solid fa-circle-question"></i> Practice Quizzes</a></li>
      <li><a href="<?= SITE_URL ?>/student/badges.php" class="<?= $activePage==='badges'?'active':'' ?>"><i class="fa-solid fa-award"></i> My Badges</a></li>
      <li><a href="<?= SITE_URL ?>/student/assignments.php" class="<?= $activePage==='assignments'?'active':'' ?>"><i class="fa-solid fa-file-pen"></i> Assignments</a></li>
      <li><a href="<?= SITE_URL ?>/student/projects.php" class="<?= $activePage==='projects'?'active':'' ?>"><i class="fa-solid fa-diagram-project"></i> Projects</a></li>
      <li><a href="<?= SITE_URL ?>/student/attendance.php" class="<?= $activePage==='attendance'?'active':'' ?>"><i class="fa-solid fa-clipboard-check"></i> Attendance</a></li>
      <li><a href="<?= SITE_URL ?>/student/coding_battles.php" class="<?= $activePage==='battles'?'active':'' ?>"><i class="fa-solid fa-swords"></i> Coding Battles</a></li>
      <li><a href="<?= SITE_URL ?>/student/placement_os.php" class="<?= $activePage==='placement'?'active':'' ?>"><i class="fa-solid fa-rocket"></i> Placement OS</a></li>
      <li><a href="<?= SITE_URL ?>/student/coding_problems.php" class="<?= $activePage==='problems'?'active':'' ?>"><i class="fa-solid fa-code"></i> Coding Problems</a></li>
      <li><a href="<?= SITE_URL ?>/student/ai_tutor.php" class="<?= $activePage==='ai_tutor'?'active':'' ?>"><i class="fa-solid fa-robot"></i> TechVerse AI</a></li>
      <li><a href="<?= SITE_URL ?>/profile.php" class="<?= $activePage==='profile'?'active':'' ?>"><i class="fa-solid fa-user-gear"></i> Profile</a></li>
    <?php endif; ?>
    <li class="logout-link"><a href="<?= SITE_URL ?>/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
  </ul>

  <div class="sidebar-credit">
    <div class="credit-pill"><i class="fa-solid fa-code"></i> Developed by</div>
    <strong>Shaik Lalu Basha</strong>
    <span>📱 79934176385</span>
    <div class="social-links" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;">
      <a class="contact-icon" href="mailto:founder.escorttechhub@gmail.com" aria-label="Email founder" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); color:#fff; text-decoration:none;"><i class="fa-solid fa-envelope"></i></a>
      <a class="contact-icon" href="tel:+9179934176385" aria-label="Call founder" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); color:#fff; text-decoration:none;"><i class="fa-solid fa-phone"></i></a>
      <a class="contact-icon" href="https://wa.me/9179934176385" target="_blank" aria-label="WhatsApp founder" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); color:#fff; text-decoration:none;"><i class="fa-brands fa-whatsapp"></i></a>
      <a class="contact-icon" href="https://www.instagram.com/shaik.lalbasha.963?igsh=eDdpenlyam9obTVh" target="_blank" aria-label="Instagram profile" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); color:#fff; text-decoration:none;"><i class="fa-brands fa-instagram"></i></a>
    </div>
  </div>
</aside>
