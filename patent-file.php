<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

/* =========================================================
   1. التحقق من رقم البراءة
========================================================= */

$patentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$patentId || $patentId < 1) {
    http_response_code(400);
    exit('رقم الطلب غير صحيح.');
}

/* =========================================================
   2. جلب بيانات البراءة
========================================================= */

$stmt = $pdo->prepare("
    SELECT
        id,
        user_id,
        formation_id,
        status,
        deleted_at,
        file_path
    FROM patents
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$patentId]);
$patent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patent) {
    http_response_code(404);
    exit('الملف غير موجود.');
}

/* =========================================================
   3. التحقق من الصلاحيات
========================================================= */

$allowed = false;

$status = (string) $patent['status'];
$isDeleted = $patent['deleted_at'] !== null;

/*
 * الملفات المنشورة متاحة للزوار.
 * ندعم الحالتين العربية والإنجليزية.
 */

if (
    in_array($status, ['published', 'منشورة'], true)
    && !$isDeleted
) {
    $allowed = true;
}

/* =========================================================
   4. صلاحية صاحب الطلب
========================================================= */

if (
    !$allowed
    && !empty($_SESSION['user_id'])
    && (int) $patent['user_id'] === (int) $_SESSION['user_id']
    && !$isDeleted
) {
    $q = $pdo->prepare("
        SELECT id
        FROM users
        WHERE id = ?
          AND role = 'applicant'
          AND is_active = 1
        LIMIT 1
    ");

    $q->execute([(int) $_SESSION['user_id']]);
    $allowed = (bool) $q->fetchColumn();
}

/* =========================================================
   5. تحديد دور الموظف
========================================================= */

$requestedStaffRole = (string) (
    $_GET['role'] ?? $_SESSION['staff_role'] ?? ''
);

if (!in_array($requestedStaffRole, ['formation', 'scientific'], true)) {
    $requestedStaffRole = '';
}

$requestedStaffId = 0;

if ($requestedStaffRole !== '') {

    $requestedStaffId = (int) (
        $_SESSION['staff_' . $requestedStaffRole . '_id'] ?? 0
    );

    // دعم الجلسات القديمة
    if (
        $requestedStaffId < 1
        && ($_SESSION['staff_role'] ?? '') === $requestedStaffRole
    ) {
        $requestedStaffId = (int) ($_SESSION['staff_id'] ?? 0);
    }
}

/* =========================================================
   6. صلاحية موظف التشكيل
========================================================= */

if (
    !$allowed
    && $requestedStaffRole === 'formation'
    && $requestedStaffId > 0
    && !$isDeleted
) {

    $q = $pdo->prepare("
        SELECT formation_id
        FROM users
        WHERE id = ?
          AND role = 'formation'
          AND is_active = 1
        LIMIT 1
    ");

    $q->execute([$requestedStaffId]);

    $formationId = (int) $q->fetchColumn();

    if (
        $formationId > 0
        && $formationId === (int) $patent['formation_id']
    ) {
        $allowed = true;
    }
}

/* =========================================================
   7. صلاحية الشؤون العلمية
========================================================= */

if (
    !$allowed
    && $requestedStaffRole === 'scientific'
    && $requestedStaffId > 0
    && !$isDeleted
) {

    $q = $pdo->prepare("
        SELECT id
        FROM users
        WHERE id = ?
          AND role = 'scientific'
          AND is_active = 1
        LIMIT 1
    ");

    $q->execute([$requestedStaffId]);

    $staffExists = (bool) $q->fetchColumn();

    $allowedStatuses = [
        'scientific_review',
        'approved',
        'published',
        'منشورة'
    ];

    if (
        $staffExists
        && in_array($status, $allowedStatuses, true)
    ) {
        $allowed = true;
    }
}

/* =========================================================
   8. صلاحية مدير النظام
========================================================= */

if (
    !$allowed
    && !empty($_SESSION['admin_id'])
) {

    $q = $pdo->prepare("
        SELECT id
        FROM users
        WHERE id = ?
          AND role = 'admin'
          AND is_active = 1
        LIMIT 1
    ");

    $q->execute([(int) $_SESSION['admin_id']]);

    $allowed = (bool) $q->fetchColumn();
}

/* =========================================================
   9. رفض الوصول غير المصرح به
========================================================= */

if (!$allowed) {
    http_response_code(403);
    exit('ليس لديك صلاحية لفتح هذا الملف.');
}

/* =========================================================
   10. التحقق من مسار الملف
========================================================= */

$relative = str_replace(
    '\\',
    '/',
    trim((string) ($patent['file_path'] ?? ''))
);

$parts = explode('/', $relative);

if (
    $relative === ''
    || str_contains($relative, "\0")
    || str_starts_with($relative, '/')
    || preg_match('/^[a-zA-Z]:/', $relative)
    || in_array('..', $parts, true)
    || !str_starts_with($relative, 'uploads/patents/')
) {
    http_response_code(404);
    exit('مسار الملف غير صالح.');
}

/* =========================================================
   11. التأكد من وجود الملف داخل مجلد المشروع
========================================================= */

$root = realpath(__DIR__ . '/uploads/patents');

$file = realpath(__DIR__ . '/' . $relative);

if (
    $root === false
    || $file === false
    || !is_file($file)
    || !is_readable($file)
) {
    http_response_code(404);
    exit('تعذر العثور على الملف المرفق.');
}

$rootPrefix = rtrim($root, DIRECTORY_SEPARATOR)
    . DIRECTORY_SEPARATOR;

if (
    strncmp(
        $file,
        $rootPrefix,
        strlen($rootPrefix)
    ) !== 0
) {
    http_response_code(404);
    exit('مسار الملف غير مسموح.');
}

/* =========================================================
   12. تحديد نوع الملف
========================================================= */

$extension = strtolower(
    pathinfo($file, PATHINFO_EXTENSION)
);

$mimeMap = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp'
];

if (!isset($mimeMap[$extension])) {
    http_response_code(415);
    exit('نوع الملف غير مدعوم.');
}

/* =========================================================
   13. إرسال الملف إلى المتصفح
========================================================= */

if (headers_sent()) {
    exit('تعذر إرسال الملف بسبب وجود مخرجات سابقة.');
}

while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: ' . $mimeMap[$extension]);

header(
    'Content-Length: ' . (string) filesize($file)
);

header(
    'Content-Disposition: inline; filename="patent-'
    . (int) $patentId
    . '.'
    . $extension
    . '"'
);

header('X-Content-Type-Options: nosniff');

header('Cache-Control: private, no-store, max-age=0');

header('Pragma: no-cache');

readfile($file);

exit;
