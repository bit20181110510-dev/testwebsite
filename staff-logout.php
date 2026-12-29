<?php
if (session_status() !== PHP_SESSION_ACTIVE) require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
$path = (string)(parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?: '');
$role = strpos($path, '/scientific/') !== false ? 'scientific' : (strpos($path, '/formation/') !== false ? 'formation' : (string)($_GET['role'] ?? ''));
if (!in_array($role, ['formation','scientific'], true)) $role = (string)($_SESSION['staff_role'] ?? '');
if (in_array($role, ['formation','scientific'], true)) {
    unset($_SESSION['staff_'.$role.'_id'], $_SESSION['staff_'.$role.'_name'], $_SESSION['staff_'.$role.'_csrf']);
    if (($_SESSION['staff_role'] ?? '') === $role) {
        unset($_SESSION['staff_id'], $_SESSION['staff_role'], $_SESSION['staff_name'], $_SESSION['staff_csrf'], $_SESSION['auth_type']);
    }
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Location: ' . rtrim(APP_URL, '/') . '/staff-login.php');
exit;
