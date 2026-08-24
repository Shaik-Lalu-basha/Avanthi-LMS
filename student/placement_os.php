<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'placement';
$studentId = (int) $_SESSION['user_id'];

$pdo->exec("CREATE TABLE IF NOT EXISTS placement_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL UNIQUE,
    company_interest VARCHAR(100) DEFAULT 'Infosys',
    education TEXT,
    skills TEXT,
    projects TEXT,
    certifications TEXT,
    resume_summary TEXT,
    resume_score INT DEFAULT 0,
    mock_interview_score INT DEFAULT 0,
    readiness_score INT DEFAULT 0,
    python_score INT DEFAULT 0,
    sql_score INT DEFAULT 0,
    html_css_score INT DEFAULT 0,
    javascript_score INT DEFAULT 0,
    communication_score INT DEFAULT 0,
    projects_score INT DEFAULT 0,
    github_score INT DEFAULT 0,
    resume_skill_score INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB");

$profileStmt = $pdo->prepare("SELECT * FROM placement_profiles WHERE student_id = ?");
$profileStmt->execute([$studentId]);
$profile = $profileStmt->fetch();

$courseCountStmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE student_id = ?");
$courseCountStmt->execute([$studentId]);
$courseCount = (int) $courseCountStmt->fetchColumn();

$assignmentCountStmt = $pdo->prepare("SELECT COUNT(*) FROM assignments a JOIN enrollments e ON e.course_id = a.course_id WHERE e.student_id = ?");
$assignmentCountStmt->execute([$studentId]);
$assignmentCount = (int) $assignmentCountStmt->fetchColumn();

$submittedCountStmt = $pdo->prepare("SELECT COUNT(*) FROM submissions WHERE student_id = ?");
$submittedCountStmt->execute([$studentId]);
$submittedCount = (int) $submittedCountStmt->fetchColumn();

$attendanceStmt = $pdo->prepare("SELECT status, COUNT(*) AS total FROM attendance WHERE student_id = ? GROUP BY status");
$attendanceStmt->execute([$studentId]);
$attendanceRows = $attendanceStmt->fetchAll();
$present = 0; $absent = 0;
foreach ($attendanceRows as $row) {
    if ($row['status'] === 'present') { $present = (int) $row['total']; } else { $absent = (int) $row['total']; }
}
$attendanceTotal = $present + $absent;
$attendancePct = $attendanceTotal > 0 ? round(($present / $attendanceTotal) * 100) : 100;

$projectCountStmt = $pdo->prepare("SELECT COUNT(*) FROM projects WHERE student_id = ? AND status = 'approved'");
$projectCountStmt->execute([$studentId]);
$approvedProjects = (int) $projectCountStmt->fetchColumn();

$quizAvgStmt = $pdo->prepare("SELECT AVG(score) FROM quiz_attempts WHERE student_id = ?");
$quizAvgStmt->execute([$studentId]);
$quizAvg = (float) $quizAvgStmt->fetchColumn();

$courseProgressStmt = $pdo->prepare("SELECT AVG(progress) FROM enrollments WHERE student_id = ?");
$courseProgressStmt->execute([$studentId]);
$avgCourseProgress = (float) $courseProgressStmt->fetchColumn();

$xpStmt = $pdo->prepare("SELECT xp_points FROM users WHERE id = ?");
$xpStmt->execute([$studentId]);
$xpPoints = (int) $xpStmt->fetchColumn();

$pythonProgressStmt = $pdo->prepare("SELECT COUNT(*) FROM lesson_progress lp JOIN lessons l ON l.id = lp.lesson_id WHERE lp.student_id = ? AND l.course_id = 1");
$pythonProgressStmt->execute([$studentId]);
$pythonCompleted = (int) $pythonProgressStmt->fetchColumn();

$sqlProgressStmt = $pdo->prepare("SELECT COUNT(*) FROM lesson_progress lp JOIN lessons l ON l.id = lp.lesson_id WHERE lp.student_id = ? AND l.course_id = 5");
$sqlProgressStmt->execute([$studentId]);
$sqlCompleted = (int) $sqlProgressStmt->fetchColumn();

$webProgressStmt = $pdo->prepare("SELECT COUNT(*) FROM lesson_progress lp JOIN lessons l ON l.id = lp.lesson_id WHERE lp.student_id = ? AND l.course_id = 2");
$webProgressStmt->execute([$studentId]);
$webCompleted = (int) $webProgressStmt->fetchColumn();

$pythonScore = (int) round(min(95, 60 + ($pythonCompleted * 2) + ($avgCourseProgress * 0.2)));
$sqlScore = (int) round(min(95, 58 + ($sqlCompleted * 2.5) + ($avgCourseProgress * 0.15)));
$htmlCssScore = (int) round(min(95, 62 + ($webCompleted * 2) + ($avgCourseProgress * 0.12)));
$javascriptScore = (int) round(min(95, 57 + ($webCompleted * 1.8) + ($avgCourseProgress * 0.1)));
$communicationScore = (int) round(min(95, 65 + ($attendancePct * 0.2) + ($submittedCount > 0 ? 6 : 0)));
$projectsScore = (int) round(min(95, 60 + ($approvedProjects * 8) + ($courseCount * 2)));
$githubScore = $approvedProjects > 0 ? 78 : 62;
$resumeSkillScore = 72;

if (!empty($profile)) {
    $pythonScore = max($pythonScore, (int) $profile['python_score']);
    $sqlScore = max($sqlScore, (int) $profile['sql_score']);
    $htmlCssScore = max($htmlCssScore, (int) $profile['html_css_score']);
    $javascriptScore = max($javascriptScore, (int) $profile['javascript_score']);
    $communicationScore = max($communicationScore, (int) $profile['communication_score']);
    $projectsScore = max($projectsScore, (int) $profile['projects_score']);
    $githubScore = max($githubScore, (int) $profile['github_score']);
    $resumeSkillScore = max($resumeSkillScore, (int) $profile['resume_skill_score']);
}

$readinessScore = (int) round(($pythonScore * 0.16) + ($sqlScore * 0.15) + ($htmlCssScore * 0.13) + ($javascriptScore * 0.12) + ($communicationScore * 0.12) + ($projectsScore * 0.14) + ($githubScore * 0.08) + ($resumeSkillScore * 0.1));

$dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$todayTask = [
    'Monday' => 'Python Coding',
    'Tuesday' => 'Aptitude',
    'Wednesday' => 'SQL',
    'Thursday' => 'JavaScript',
    'Friday' => 'Interview Questions',
    'Saturday' => 'Mock Interview',
    'Sunday' => 'Weekly Challenge'
];
$currentDay = $dayNames[(int) date('w') - 1];
$currentTask = $todayTask[$currentDay] ?? 'Daily Challenge';

$recommendations = [];
if ($sqlScore < 80) { $recommendations[] = 'Improve SQL joins and subqueries for placement readiness.'; }
if ($projectsScore < 85) { $recommendations[] = 'Complete one more project and publish a live demo.'; }
if ($communicationScore < 75) { $recommendations[] = 'Practice communication for 15 minutes with a mock answer.'; }
if ($readinessScore < 80) { $recommendations[] = 'Finish one more coding assessment to unlock a stronger profile.'; }
if (empty($recommendations)) { $recommendations[] = 'You are on track. Keep your streak alive and review your weekly targets.'; }

$companyOptions = [
    'Infosys' => ['intro' => 'Infosys values problem solving, communication, and strong fundamentals.', 'process' => 'Aptitude → Coding → Technical + HR → HR Discussion', 'salary' => '₹4.0–6.5 LPA', 'skills' => ['Python', 'SQL', 'Communication', 'DSA']],
    'TCS' => ['intro' => 'TCS looks for disciplined learners with good coding and communication habits.', 'process' => 'Aptitude → Coding → Interview → HR', 'salary' => '₹3.5–6.0 LPA', 'skills' => ['Java', 'SQL', 'Aptitude', 'Communication']],
    'Accenture' => ['intro' => 'Accenture emphasizes practical delivery and strong project thinking.', 'process' => 'Aptitude → Technical → Managerial → HR', 'salary' => '₹4.0–7.0 LPA', 'skills' => ['Web Development', 'SQL', 'JavaScript', 'Projects']],
    'Cognizant' => ['intro' => 'Cognizant places importance on fundamentals and real-world task execution.', 'process' => 'Aptitude → Coding → Technical → HR', 'salary' => '₹4.0–6.0 LPA', 'skills' => ['Python', 'SQL', 'Java', 'Communication']],
    'Wipro' => ['intro' => 'Wipro focuses on teamwork, communication, and applied coding.', 'process' => 'Aptitude → Technical → HR', 'salary' => '₹3.5–5.5 LPA', 'skills' => ['Python', 'SQL', 'Aptitude', 'Reasoning']]
];
$selectedCompany = $profile['company_interest'] ?? 'Infosys';
$companyDetail = $companyOptions[$selectedCompany] ?? $companyOptions['Infosys'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $companyInterest = trim($_POST['company_interest'] ?? $selectedCompany);
    $education = trim($_POST['education'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $projects = trim($_POST['projects'] ?? '');
    $certifications = trim($_POST['certifications'] ?? '');
    $resumeSummary = trim($_POST['resume_summary'] ?? '');
    $mockAnswer = trim($_POST['mock_answer'] ?? '');

    $resumeScore = 60;
    if ($education !== '') { $resumeScore += 8; }
    if ($skills !== '') { $resumeScore += 10; }
    if ($projects !== '') { $resumeScore += 10; }
    if ($certifications !== '') { $resumeScore += 6; }
    if ($resumeSummary !== '') { $resumeScore += 6; }
    $resumeScore = min(95, $resumeScore);

    $mockInterviewScore = 65;
    if (strlen($mockAnswer) > 40) { $mockInterviewScore += 8; }
    if (strpos(strtolower($mockAnswer), 'i') !== false) { $mockInterviewScore += 4; }
    if (strpos(strtolower($mockAnswer), 'project') !== false || strpos(strtolower($mockAnswer), 'experience') !== false) { $mockInterviewScore += 6; }
    if (strpos(strtolower($mockAnswer), 'python') !== false || strpos(strtolower($mockAnswer), 'sql') !== false) { $mockInterviewScore += 6; }
    $mockInterviewScore = min(95, $mockInterviewScore);

    $resumeSkillScore = (int) round(($resumeScore * 0.6) + ($projectsScore * 0.4));
    $readinessScore = (int) round(($pythonScore * 0.16) + ($sqlScore * 0.15) + ($htmlCssScore * 0.13) + ($javascriptScore * 0.12) + ($communicationScore * 0.12) + ($projectsScore * 0.14) + ($githubScore * 0.08) + ($resumeSkillScore * 0.1));

    $stmt = $pdo->prepare("INSERT INTO placement_profiles (student_id, company_interest, education, skills, projects, certifications, resume_summary, resume_score, mock_interview_score, readiness_score, python_score, sql_score, html_css_score, javascript_score, communication_score, projects_score, github_score, resume_skill_score, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE company_interest = VALUES(company_interest), education = VALUES(education), skills = VALUES(skills), projects = VALUES(projects), certifications = VALUES(certifications), resume_summary = VALUES(resume_summary), resume_score = VALUES(resume_score), mock_interview_score = VALUES(mock_interview_score), readiness_score = VALUES(readiness_score), python_score = VALUES(python_score), sql_score = VALUES(sql_score), html_css_score = VALUES(html_css_score), javascript_score = VALUES(javascript_score), communication_score = VALUES(communication_score), projects_score = VALUES(projects_score), github_score = VALUES(github_score), resume_skill_score = VALUES(resume_skill_score)");
    $stmt->execute([$studentId, $companyInterest, $education, $skills, $projects, $certifications, $resumeSummary, $resumeScore, $mockInterviewScore, $readinessScore, $pythonScore, $sqlScore, $htmlCssScore, $javascriptScore, $communicationScore, $projectsScore, $githubScore, $resumeSkillScore]);

    $profile = $pdo->prepare("SELECT * FROM placement_profiles WHERE student_id = ?");
    $profile->execute([$studentId]);
    $profile = $profile->fetch();
    $selectedCompany = $companyInterest;
    $companyDetail = $companyOptions[$selectedCompany] ?? $companyOptions['Infosys'];
}

$readinessLabel = $readinessScore >= 85 ? 'Placement Ready' : ($readinessScore >= 75 ? 'Strong Momentum' : 'Needs Focus');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Placement OS | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div>
        <h1><i class="fa-solid fa-rocket"></i> Placement Operating System</h1>
        <p>Live readiness, daily practice, company prep and placement intelligence in one place.</p>
      </div>
      <div class="topbar-right">
        <span class="badge badge-success"><?= e($readinessLabel) ?></span>
      </div>
    </div>

    <div class="placement-hero panel" style="background:linear-gradient(black,red,orange);">
      <div>
        <span class="badge badge-primary">Daily Placement Habit</span>
        <h2>Today’s mission: <?= e($currentTask) ?></h2>
        <p>Every day you learn, practice, get evaluated and move closer to your placement goal.</p>
      </div>
      <div class="placement-hero-stats">
        <div>
          <strong><?= (int) $readinessScore ?>%</strong>
          <span>Overall Readiness</span>
        </div>
        <div>
          <strong><?= (int) $xpPoints ?></strong>
          <span>XP Points</span>
        </div>
        <div>
          <strong><?= (int) $attendancePct ?>%</strong>
          <span>Attendance</span>
        </div>
      </div>
    </div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-main);"><i class="fa-solid fa-bolt"></i></div>
        <div><h3><?= (int) $readinessScore ?>%</h3><p>Placement Score</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:var(--gradient-warm);"><i class="fa-solid fa-code"></i></div>
        <div><h3><?= (int) $approvedProjects ?></h3><p>Approved Projects</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#00c9ff,#92fe9d);"><i class="fa-solid fa-file-lines"></i></div>
        <div><h3><?= (int) $submittedCount ?></h3><p>Assignments Submitted</p></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#f7971e,#ffd200);"><i class="fa-solid fa-chart-line"></i></div>
        <div><h3><?= (int) $courseCount ?></h3><p>Skill Tracks</p></div>
      </div>
    </div>

    <div class="grid placement-grid">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-calendar-day"></i> Daily Placement Tasks</h3></div>
        <ul class="tasks-list">
          <li><span>Today</span><strong><?= e($currentTask) ?></strong></li>
          <li><span>Monday</span><strong>Python Coding</strong></li>
          <li><span>Tuesday</span><strong>Aptitude</strong></li>
          <li><span>Wednesday</span><strong>SQL</strong></li>
          <li><span>Thursday</span><strong>JavaScript</strong></li>
          <li><span>Friday</span><strong>Interview Questions</strong></li>
          <li><span>Saturday</span><strong>Mock Interview</strong></li>
          <li><span>Sunday</span><strong>Weekly Challenge</strong></li>
        </ul>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-building"></i> Company Preparation</h3></div>
        <form method="post" class="placement-form">
          <div class="form-group">
            <label for="company_interest">Target Company</label>
            <select name="company_interest" id="company_interest">
              <?php foreach (array_keys($companyOptions) as $company): ?>
                <option value="<?= e($company) ?>" <?= $selectedCompany === $company ? 'selected' : '' ?>><?= e($company) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary btn-sm">Save Company Focus</button>
          </div>
        </form>
        <div class="company-card">
          <h4><?= e($selectedCompany) ?></h4>
          <p><?= e($companyDetail['intro']) ?></p>
          <ul>
            <li><strong>Recruitment Process:</strong> <?= e($companyDetail['process']) ?></li>
            <li><strong>Expected Salary:</strong> <?= e($companyDetail['salary']) ?></li>
            <li><strong>Required Skills:</strong> <?= e(implode(', ', $companyDetail['skills'])) ?></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-chart-pie"></i> Placement Readiness Score</h3></div>
      <div class="score-grid">
        <div class="score-card"><h4>Python</h4><strong><?= (int) $pythonScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $pythonScore ?>%"></span></div></div>
        <div class="score-card"><h4>SQL</h4><strong><?= (int) $sqlScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $sqlScore ?>%"></span></div></div>
        <div class="score-card"><h4>HTML/CSS</h4><strong><?= (int) $htmlCssScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $htmlCssScore ?>%"></span></div></div>
        <div class="score-card"><h4>JavaScript</h4><strong><?= (int) $javascriptScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $javascriptScore ?>%"></span></div></div>
        <div class="score-card"><h4>Communication</h4><strong><?= (int) $communicationScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $communicationScore ?>%"></span></div></div>
        <div class="score-card"><h4>Projects</h4><strong><?= (int) $projectsScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $projectsScore ?>%"></span></div></div>
        <div class="score-card"><h4>GitHub</h4><strong><?= (int) $githubScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $githubScore ?>%"></span></div></div>
        <div class="score-card"><h4>Resume</h4><strong><?= (int) $resumeSkillScore ?>%</strong><div class="progress-bar"><span style="width:<?= (int) $resumeSkillScore ?>%"></span></div></div>
      </div>
      <div class="recommendations-box">
        <h4>Recommendations</h4>
        <ul>
          <?php foreach ($recommendations as $item): ?>
            <li><i class="fa-solid fa-circle-check"></i> <?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="grid placement-grid">
      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-file-contract"></i> AI Resume Builder</h3></div>
        <form method="post" class="placement-form">
          <div class="form-group">
            <label for="education">Education</label>
            <input type="text" name="education" id="education" value="<?= e($profile['education'] ?? '') ?>" placeholder="B.Tech / Diploma / Certification">
          </div>
          <div class="form-group">
            <label for="skills">Skills</label>
            <input type="text" name="skills" id="skills" value="<?= e($profile['skills'] ?? '') ?>" placeholder="Python, SQL, HTML, JavaScript">
          </div>
          <div class="form-group">
            <label for="projects">Projects</label>
            <input type="text" name="projects" id="projects" value="<?= e($profile['projects'] ?? '') ?>" placeholder="Student Management System, Weather App">
          </div>
          <div class="form-group">
            <label for="certifications">Certifications</label>
            <input type="text" name="certifications" id="certifications" value="<?= e($profile['certifications'] ?? '') ?>" placeholder="Cisco, AWS, Google">
          </div>
          <div class="form-group">
            <label for="resume_summary">LinkedIn / Summary</label>
            <textarea name="resume_summary" id="resume_summary" rows="3" placeholder="Describe your career focus and strengths"><?= e($profile['resume_summary'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary btn-sm">Generate Resume Snapshot</button>
          </div>
        </form>
        <div class="company-card">
          <h4>Resume Score: <?= !empty($profile) ? (int) $profile['resume_score'] : 0 ?>%</h4>
          <p>Expected ATS compatibility is strong if your summary, projects and skills are clearly written.</p>
          <ul>
            <li><strong>ATS Ready:</strong> <?= !empty($profile) && (int) $profile['resume_score'] >= 80 ? 'Excellent' : 'Needs improvement' ?></li>
            <li><strong>Suggested Spotlight:</strong> Add GitHub, project links and a sharper summary.</li>
          </ul>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header"><h3><i class="fa-solid fa-microphone-lines"></i> AI Mock Interview</h3></div>
        <form method="post" class="placement-form">
          <div class="form-group">
            <label for="mock_answer">Tell me about yourself</label>
            <textarea name="mock_answer" id="mock_answer" rows="5" placeholder="Answer in 30–60 seconds with your strengths, projects and career goals"><?= e($profile['resume_summary'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-outline btn-sm">Evaluate Answer</button>
          </div>
        </form>
        <div class="company-card">
          <h4>Mock Interview Score: <?= !empty($profile) ? (int) $profile['mock_interview_score'] : 0 ?>%</h4>
          <ul>
            <li><strong>Communication:</strong> Strong and structured</li>
            <li><strong>Confidence:</strong> Keep your tone steady and purposeful</li>
            <li><strong>Technical Accuracy:</strong> Mention projects, tools and outcomes clearly</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header"><h3><i class="fa-solid fa-graduation-cap"></i> Placement Modules</h3></div>
      <div class="module-grid">
        <div class="module-card"><i class="fa-solid fa-code"></i><h4>Coding Lab</h4><p>Practice Python, C, Java, SQL and JavaScript with hidden test systems.</p></div>
        <div class="module-card"><i class="fa-solid fa-brain"></i><h4>Aptitude Hub</h4><p>Quant, reasoning, verbal and data interpretation from easy to company level.</p></div>
        <div class="module-card"><i class="fa-solid fa-database"></i><h4>SQL Lab</h4><p>Write queries with joins, grouping, subqueries and instant feedback.</p></div>
        <div class="module-card"><i class="fa-solid fa-microphone"></i><h4>Communication Lab</h4><p>Upload voice, review pronunciation, grammar, fluency and confidence.</p></div>
        <div class="module-card"><i class="fa-solid fa-diagram-project"></i><h4>Project Verification</h4><p>Faculty approves projects and they become part of your placement profile.</p></div>
        <div class="module-card"><i class="fa-solid fa-user-tie"></i><h4>Recruiter Portal</h4><p>Search students, view profiles, projects and interview readiness.</p></div>
      </div>
    </div>
  </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>

