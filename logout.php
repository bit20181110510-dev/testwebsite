<?php
declare(strict_types=1);

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';

$isAdmin = isset($_SESSION['admin_id'])
    || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'] ?? '/',
        $params['domain'] ?? '',
        (bool) ($params['secure'] ?? false),
        (bool) ($params['httponly'] ?? true)
    );
}

session_destroy();

$destination = $isAdmin ? '/admin/login.php' : '/login.php';

header('Location: ' . rtrim(APP_URL, '/') . $destination);
exit;
