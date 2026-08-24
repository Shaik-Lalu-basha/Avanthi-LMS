<?php
/**
 * AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY - Authentication & Session Helper
 * Handles login sessions, role-based access control, and CSRF protection.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

require_once __DIR__ . '/../config/db.php';

/** Check if a user is logged in */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/** Force login - redirect to login page if not authenticated */
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

/** Restrict page access to a specific role (admin / faculty / student) */
function requireRole(string $role): void {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . SITE_URL . '/unauthorized.php');
        exit;
    }
}

/** Generate a CSRF token for forms */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Validate CSRF token submitted from a form */
function verifyCsrfToken(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/** Sanitize output text to prevent XSS */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Log user activity for admin analytics */
function logActivity(PDO $pdo, int $userId, string $activity): void {
    $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, activity) VALUES (?, ?)");
    $stmt->execute([$userId, $activity]);
}

/** Add a notification for a specific user */
function addNotification(PDO $pdo, int $userId, string $message, ?string $link = null): void {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $message, $link]);
}

/** Mark one notification as read for the current user */
function markNotificationRead(PDO $pdo, int $notificationId, int $userId): void {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$notificationId, $userId]);
}

/** Mark all notifications as read for the current user */
function markAllNotificationsRead(PDO $pdo, int $userId): void {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$userId]);
}

/** Redirect a logged-in user to their correct dashboard based on role */
function redirectToDashboard(): void {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: ' . SITE_URL . '/admin/dashboard.php');
            break;
        case 'faculty':
            header('Location: ' . SITE_URL . '/faculty/dashboard.php');
            break;
        default:
            header('Location: ' . SITE_URL . '/student/dashboard.php');
    }
    exit;
}

/**
 * Recalculate a student's progress % for a course based on completed lessons,
 * update the enrollments table, and award XP the first time a course hits 100%.
 */
function recalculateCourseProgress(PDO $pdo, int $studentId, int $courseId): int {
    $totalStmt = $pdo->prepare("SELECT COUNT(*) FROM lessons WHERE course_id = ?");
    $totalStmt->execute([$courseId]);
    $total = (int)$totalStmt->fetchColumn();

    $doneStmt = $pdo->prepare("
        SELECT COUNT(*) FROM lesson_progress lp
        JOIN lessons l ON lp.lesson_id = l.id
        WHERE lp.student_id = ? AND l.course_id = ? AND lp.completed = 1
    ");
    $doneStmt->execute([$studentId, $courseId]);
    $done = (int)$doneStmt->fetchColumn();

    $progress = $total > 0 ? (int)round(($done / $total) * 100) : 0;

    $checkStmt = $pdo->prepare("SELECT progress FROM enrollments WHERE student_id = ? AND course_id = ?");
    $checkStmt->execute([$studentId, $courseId]);
    $previous = $checkStmt->fetchColumn();

    $updateStmt = $pdo->prepare("UPDATE enrollments SET progress = ? WHERE student_id = ? AND course_id = ?");
    $updateStmt->execute([$progress, $studentId, $courseId]);

    if ($progress === 100 && (int)$previous !== 100) {
        $pdo->prepare("UPDATE users SET xp_points = xp_points + 50 WHERE id = ?")->execute([$studentId]);
    }

    return $progress;
}

