# 🚀 AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY
### Learn Beyond Code. Build the Future.

AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY is a full-featured learning platform built with **PHP, MySQL, HTML, CSS, and JavaScript**. It supports secure role-based access for **Admin, Faculty, and Students** and includes a complete Python learning experience with real-time code tasks, progress tracking, badges, quizzes, assignments, tutorials, and a modern LMS dashboard.

**Developed by:** Shik Lalu Basha
**Phone:** 7993417685
**Email:** founder.escorttechhub@gmail.com

---

## 📌 Project Overview

AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY is designed as a single web application that helps learners discover and complete courses while giving faculty and admins the tools to manage curriculum, measure progress, and reward achievement.

Key project goals:
- Build a complete Python learning track from basics to advanced topics.
- Add lesson-level concept explanations, syntax reference, and coding exercises.
- Enable real-time student code submission workflows with faculty review.
- Award badges only after admin/faculty validation, not automatically.
- Track progress, quiz performance, assignments, projects, attendance, and XP.

---

## 📁 Folder Structure

```
slb-techverse/
│
├── admin/                     Admin panel (role: admin)
│   ├── dashboard.php          Admin summary, stats, charts, and platform analytics
│   ├── manage_students.php    Add / block / delete students
│   ├── manage_faculty.php     Add / block / delete faculty
│   ├── manage_courses.php     Create courses and assign faculty
│   ├── manage_lessons.php     Build course lessons with concept, syntax, video, and tasks
│   ├── manage_quizzes.php     Create quizzes and question banks
│   ├── manage_tutorials.php   Publish tutorial articles and learning resources
│   ├── manage_badges.php      Create badges and award them to students
│   └── reports.php            View platform-wide analytics, top students, and course progress
│
├── faculty/                   Faculty panel (role: faculty)
│   ├── dashboard.php          Faculty overview and course metrics
│   ├── students.php           View students enrolled in faculty courses
│   ├── manage_lessons.php     Add lessons with concept, syntax, and coding exercise details
│   ├── manage_quizzes.php     Manage quizzes for assigned courses
│   ├── assignments.php        Create assignments and view student submissions
│   ├── attendance.php         Record attendance for course sessions
│   ├── projects.php           Review and approve/reject project submissions
│   └── manage_badges.php      Award badges to students enrolled in your courses
│
├── student/                   Student panel (role: student)
│   ├── dashboard.php          Student summary, progress, XP, and enrolled courses
│   ├── ai_tutor.php           Student AI programming mentor and chat history
│   ├── ai_chat.php             Authenticated server-side AI API proxy
│   ├── courses.php            Browse courses and enroll in Python curriculum
│   ├── course_detail.php      View course syllabus, lesson previews, video, and progress
│   ├── lesson.php             Detailed lesson page with concept, syntax, starter code, and submission form
│   ├── tutorials.php          Browse tutorial articles by module
│   ├── quizzes.php            List available quizzes and practice sets
│   ├── take_quiz.php          Take quizzes with instant scoring and review
│   ├── assignments.php        Upload assignment files and see grading status
│   ├── projects.php           Submit project work and track approval status
│   ├── attendance.php         View attendance records and course attendance percentage
│   └── badges.php             View awarded badges, criteria, and issuer details
│
├── includes/
│   ├── auth.php               Session management, role guards, CSRF protection, and progress helper functions
│   ├── header.php / footer.php Shared public layout templates
│   ├── sidebar.php            Dashboard navigation menu with role-aware items
│   └── helpers.php            Utility helpers (if present for escaping, redirects, etc.)
│
├── config/
│   └── db.php                 PDO database settings and connection initialization
│
├── assets/
│   ├── css/style.css          UI theme, responsive layout, cards, tables, buttons, and dashboard styles
│   ├── js/main.js             Sidebar toggles, interactive UI controls, toast alerts, and form helpers
│   └── images/                Default avatars, thumbnails, and icon assets
│
├── database/
│   ├── slb_techverse.sql      Full schema and seed data for fresh installs
│   └── upgrade.sql            Migration script for upgrading older installs without data loss
│
├── uploads/
│   ├── assignments/           Student assignment uploads
│   └── profile/               Profile image uploads (reserved for future use)
│
├── index.php                  Public landing page
├── login.php                  Unified login page with role redirect
├── register.php               Registration page for students and faculty
├── logout.php                 Sign-out and session destroy
├── profile.php                Shared profile page and edit options
├── unauthorized.php          Access denied page for unauthorized roles
└── .htaccess                  Security rules and upload folder protection
```

---

## ⚙️ Installation (XAMPP / WAMP / LAMP)

1. Copy `slb-techverse` into your web server document root.
2. Start Apache and MySQL.
3. Import `database/slb_techverse.sql` in phpMyAdmin for a fresh setup.
4. If upgrading from an older schema, import only `database/upgrade.sql`.
5. Update database credentials in `config/db.php`.
6. Open `http://localhost/slb-techverse/index.php` in your browser.

### Enable SLB TechVerse AI

The AI mentor uses the OpenAI Responses API through the PHP backend. The browser never receives the API key.

1. Create an API key with your AI provider.
2. Configure these server environment values, then restart Apache:
   - `OPENAI_API_KEY` — replace `your-real-key` with your private API key; never commit it.
   - `OPENAI_MODEL` — use `gpt-4o-mini` or another model available to your account.
   - `OPENAI_API_URL` — use `https://api.openai.com/v1/responses` unless you use another compatible provider.
3. Log in as a student and open **TechVerse AI** from the sidebar.

On Windows, run `setx OPENAI_API_KEY "your-real-key"` with your actual key, then restart XAMPP/Apache. Never commit the key to PHP, JavaScript, `.htaccess`, or this repository. The feature requires PHP cURL, JSON, mbstring, and a reachable MySQL database.

---

## 🔑 Demo Login Credentials

| Role     | Email                        | Password      |
|----------|------------------------------|---------------|
| Admin    | admin@slbtechverse.com       | Admin@123     |
| Faculty  | faculty@slbtechverse.com     | Faculty@123   |
| Student  | student@slbtechverse.com     | Student@123   |

> Change demo passwords immediately when deploying.

---

## ✅ Core Features

### Authentication & Security
- Role-based login for **Admin**, **Faculty**, and **Student**.
- Secure session handling and route protection via `includes/auth.php`.
- CSRF tokens on all POST forms.
- Output escaping to prevent XSS.
- PDO prepared statements to prevent SQL injection.
- `.htaccess` safeguards for uploads and sensitive routes.

### Admin Functions
- Manage students and faculty accounts.
- Create, update, and delete courses.
- Build full lesson plans with:
  - concept explanations,
  - syntax reference,
  - coding tasks,
  - starter code,
  - expected output,
  - video links,
  - resource links,
  - lesson duration,
  - difficulty level.
- Create quizzes and multiple-choice questions.
- Publish tutorials and learning resources.
- Create badges and award them to students.
- Track platform-wide statistics and reports.

### Faculty Functions
- View only the students enrolled in their assigned courses.
- Add and manage lessons for their own courses.
- Create quizzes and question banks for students.
- Create and manage assignments for course students.
- Record student attendance for each course session.
- Review, approve, or reject student project submissions.
- Award badges to students after review.

### Student Functions
- Browse available courses and enroll.
- Access course details, syllabus, lesson previews, and learning resources.
- View lesson pages with:
  - concept notes,
  - syntax reference,
  - embedded instructional video,
  - coding task prompt,
  - starter code,
  - expected output,
  - submission form.
- Submit code in real-time workflows with output validation.
- Track lesson completion & course progress automatically.
- Take quizzes with instant scoring and review feedback.
- Submit assignments using file uploads.
- Submit projects with project link and description.
- View attendance records, progress, and XP earned.
- View badges awarded by admin or faculty.
- See a recommended next coding mission based on unsolved active problems.
- Track solved coding problems and launch the next challenge directly from the dashboard.
- Use SLB TechVerse AI for programming explanations, debugging, DSA hints, and project guidance.

### Badges & Gamification
- Badge system for achievement tracking.
- Badges are created by admin and awarded by admin/faculty only.
- Students can view earned badges and award metadata.
- Badges are not auto-awarded; they require validation.
- XP points are tracked on user profiles to reward progress.

### Real-Time Code Submission
- Student lesson pages include a code editor textarea and output field.
- Students can submit code samples along with expected output.
- The code submission workflow stores:
  - lesson ID,
  - student ID,
  - submitted code,
  - submission status,
  - faculty feedback,
  - timestamps.
- Faculty or admin can review submissions and update status.
- Lesson progress is marked complete after a code submission.

### Data Tracking & Progress
- Lesson progress stored per student per lesson.
- Course progress calculated from completed lessons.
- Quiz attempts and scores are saved.
- Assignment submissions and grades are tracked.
- Project approvals are recorded.
- Attendance is tracked per student and course.

---

## 🧠 Database Schema Highlights
- `users` — all users with roles and XP points.
- `courses` — course catalog and faculty assignment.
- `lessons` — enriched lesson schema with concept, syntax, tasks, and video.
- `lesson_progress` — completed lesson status per student.
- `lesson_submissions` — code submissions, status, feedback, and scoring.
- `quizzes` / `quiz_questions` / `quiz_attempts` — quiz engine data.
- `assignments` / `submissions` — assignment tracking.
- `projects` — project submissions and approvals.
- `badges` / `user_badges` — badge creation and awarded badge tracking.
- `attendance` — student attendance records.
- `ai_conversations` / `ai_messages` — student-owned AI chat history.

---

## 🌟 Why This Project is Powerful
This app is more than a simple LMS. It combines:
- course content management,
- interactive coding tasks,
- student progress tracking,
- role-based curriculum control,
- faculty-reviewed badge awards,
- and a complete Python education pathway.

It is ideal for final-year projects, practical training systems, and small academy deployments.

---

## 🚀 Next Enhancements
- Add a code execution sandbox with Judge0 or Piston APIs.
- Implement real-time WebSocket notifications for submission reviews.
- Add dashboard charts for lesson completion and badge adoption.
- Support profile image uploads and student portfolios.
- Add email notifications for assignment grading and attendance.

---

### 🏅 Brand Motto
**"Don't Just Learn Programming. Build the Future."**

&copy; AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY — Designed & Developed by **Shik Lalu Basha**.

