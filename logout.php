<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    logActivity($pdo, $_SESSION['user_id'], "Logged out");
}

$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
