<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

/*
|--------------------------------------------------------------------------
| Language handling
|--------------------------------------------------------------------------
*/
if (isset($_GET['lang'])) {
    $requestedLang = (string) $_GET['lang'];

    if (in_array($requestedLang, ['ar', 'en'], true)) {
        $_SESSION['lang'] = $requestedLang;
    }
}

$lang = $_SESSION['lang'] ?? 'ar';

if (!in_array($lang, ['ar', 'en'], true)) {
    $lang = 'ar';
    $_SESSION['lang'] = 'ar';
}

$isArabic = ($lang === 'ar');

$patentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$patentId || $patentId < 1) {
    http_response_code(400);
    exit($isArabic ? 'رقم البراءة غير صحيح.' : 'Invalid patent ID.');
}

$stmt = $pdo->prepare("
    SELECT
        p.id,
        p.title,
        p.patent_number,
        p.inventor_name,
        p.applicant_name,
        p.applicant_email,
        p.applicant_phone,
        p.granting_authority,
        p.beneficiary,
        p.issue_date,
        p.department,
        p.category,
        p.specialization,
        p.description,
        p.file_path,
        p.formation_id,
        f.name_ar AS formation_name_ar,
        f.name_en AS formation_name_en
    FROM patents p
    LEFT JOIN formations f ON f.id = p.formation_id
    WHERE p.id = :id
      AND p.status IN ('منشورة', 'published')
    LIMIT 1
");

$stmt->execute(['id' => $patentId]);
$patent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patent) {
    http_response_code(404);
    $pageTitle = $isArabic ? 'البراءة غير موجودة' : 'Patent Not Found';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <div dir="<?= $isArabic ? 'rtl' : 'ltr' ?>" style="padding:40px 0;text-align:center;font-family:'Cairo',Tahoma,Arial,sans-serif;">
        <h1><?= $isArabic ? 'براءة الاختراع غير موجودة' : 'Patent not found' ?></h1>
        <p>
            <?= $isArabic
                ? 'قد تكون البراءة غير منشورة أو أن الرابط غير صحيح.'
                : 'The patent may be unpublished or the link may be invalid.' ?>
        </p>
        <a href="<?= e(APP_URL) ?>/formations.php?lang=<?= e($lang) ?>">
            <?= $isArabic ? 'العودة إلى التشكيلات' : 'Back to formations' ?>
        </a>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$formationName = $isArabic
    ? trim((string) ($patent['formation_name_ar'] ?? ''))
    : trim((string) ($patent['formation_name_en'] ?? ''));

if ($formationName === '') {
    $formationName = $isArabic
        ? ($patent['formation_name_en'] ?? '')
        : ($patent['formation_name_ar'] ?? '');
}

/* رابط العودة لصفحة براءات التشكيل */
$formationUrl = !empty($patent['formation_id'])
    ? APP_URL . '/formation-patents.php?id=' . (int) $patent['formation_id'] . '&lang=' . $lang
    : APP_URL . '/formations.php?lang=' . $lang;

/* تاريخ الإصدار */
$issueTimestamp = !empty($patent['issue_date'])
    ? strtotime((string) $patent['issue_date'])
    : false;

$issueDate = $issueTimestamp ? date('Y-m-d', $issueTimestamp) : '';

/*
 * التحقق من الملف المرفق (PDF أو صورة):
 * - السماح بالمسارات النسبية داخل مجلد المشروع فقط.
 * - رفض المسارات المطلقة ومحاولات الخروج من مجلد المشروع.
 * - التأكد من وجود الملف وأن امتداده مسموح.
 */
$fileUrl = '';
$fileName = '';
$fileExtension = '';

$allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp'];

$storedPath = trim((string) ($patent['file_path'] ?? ''));

if ($storedPath !== '') {
    $normalizedPath = str_replace('\\', '/', $storedPath);
    $pathParts = explode('/', $normalizedPath);
    $extension = strtolower(pathinfo($normalizedPath, PATHINFO_EXTENSION));

    $isSafePath =
        !str_contains($normalizedPath, "\0")
        && !str_starts_with($normalizedPath, '/')
        && !preg_match('/^[a-zA-Z]:/', $normalizedPath)
        && !preg_match('/^[a-zA-Z][a-zA-Z0-9+.-]*:/', $normalizedPath)
        && !in_array('..', $pathParts, true)
        && in_array($extension, $allowedExtensions, true);

    if ($isSafePath) {
        $projectRoot = realpath(__DIR__);
        $absoluteFile = realpath(__DIR__ . '/' . $normalizedPath);

        if ($projectRoot !== false && $absoluteFile !== false) {
            $rootPrefix = rtrim($projectRoot, DIRECTORY_SEPARATOR)
                . DIRECTORY_SEPARATOR;

            $isInsideProject = strncmp(
                $absoluteFile,
                $rootPrefix,
                strlen($rootPrefix)
            ) === 0;

            if (
                $isInsideProject
                && is_file($absoluteFile)
                && is_readable($absoluteFile)
            ) {
                $fileUrl = rtrim(APP_URL, '/') . '/patent-file.php?id=' . (int) $patent['id'];

                $fileName = basename($normalizedPath);
                $fileExtension = $extension;
            }
        }
    }
}

$isPdf = $fileUrl !== '' && $fileExtension === 'pdf';
$isImage = $fileUrl !== '' && $fileExtension !== 'pdf';

$participantsStmt = $pdo->prepare("SELECT full_name, participant_order, affiliation, is_account_owner FROM patent_participants WHERE patent_id = ? ORDER BY participant_order ASC, id ASC");
$participantsStmt->execute([$patentId]);
$participants = $participantsStmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = (string) $patent['title'];

require_once __DIR__ . '/includes/header.php';

$notAvailable = $isArabic ? 'غير متوفر' : 'Not available';

/* اسم مقدم الطلب (وإن كان فارغاً يُعرض اسم المخترع) */
$applicantDisplayName = trim((string) ($patent['applicant_name'] ?? ''));

if ($applicantDisplayName === '') {
    $applicantDisplayName = trim((string) ($patent['inventor_name'] ?? ''));
}

/* نفس الحقول المعروضة في صفحة view-patent.php */
$details = [
    [$isArabic ? 'اسم المؤلف / المخترع' : 'Author / Inventor Name', $applicantDisplayName],
    [$isArabic ? 'البريد الإلكتروني الجامعي' : 'University Email', $patent['applicant_email']],
    [$isArabic ? 'رقم الهاتف' : 'Phone Number', $patent['applicant_phone']],
    [$isArabic ? 'عنوان براءة الاختراع' : 'Patent Title', $patent['title']],
    [$isArabic ? 'رقم براءة الاختراع' : 'Patent Number', $patent['patent_number']],
    [$isArabic ? 'الجهة المانحة' : 'Granting Authority', $patent['granting_authority']],
    [$isArabic ? 'الجهة المستفيدة' : 'Beneficiary', $patent['beneficiary']],
    [$isArabic ? 'تاريخ الإصدار' : 'Issue Date', $issueDate],
    [$isArabic ? 'مكان العمل / التشكيل' : 'Workplace / Formation', $formationName],
    [$isArabic ? 'القسم' : 'Department', $patent['department']],
    [$isArabic ? 'صنف براءة الاختراع' : 'Patent Category', $patent['category']],
    [$isArabic ? 'نوع البراءة' : 'Patent Type', $patent['specialization']],
];

?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet"
>

<style>
.ph-patents {
    --ph-primary: #026070;
    --ph-primary-dark: #034650;
    --ph-accent: #7b1e3a;
    --ph-ink: #0f2e35;
    --ph-muted: #4f656b;
    --ph-line: #e2eaec;
    --ph-soft: #f2f8f9;

    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    padding: 30px clamp(16px, 4vw, 48px) 60px;
    font-family: 'Cairo', 'Segoe UI', Tahoma, Arial, sans-serif;
    direction: <?= $isArabic ? 'rtl' : 'ltr' ?>;
    text-align: <?= $isArabic ? 'right' : 'left' ?>;
}

.ph-patents,
.ph-patents * {
    box-sizing: border-box;
}

.ph-patents a,
.ph-patents h1,
.ph-patents h2,
.ph-patents p,
.ph-patents span,
.ph-patents div,
.ph-patents strong {
    font-family: inherit;
}

/* =========================================================
   HERO CARD
========================================================= */
.ph-hero {
    --hero-gold-1: #fbe3a8;
    --hero-gold-2: #e0a94f;
    --hero-gold-3: #b9852f;

    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
    color: #fff;
    border-radius: 22px;
    background:
        radial-gradient(ellipse 55% 130% at 0% 0%, rgba(20, 160, 182, .38), transparent 62%),
        radial-gradient(ellipse 45% 130% at 100% 100%, rgba(150, 25, 50, .5), transparent 62%),
        repeating-linear-gradient(45deg, rgba(255, 255, 255, .03) 0 1px, transparent 1px 16px),
        repeating-linear-gradient(-45deg, rgba(255, 255, 255, .03) 0 1px, transparent 1px 16px),
        linear-gradient(135deg, #02343c 0%, #014650 55%, #2e0710 100%);
    box-shadow:
        0 20px 44px rgba(1, 50, 60, .28),
        inset 0 0 0 1px rgba(255, 255, 255, .08);
    animation: ph-hero-rise .6s ease both;
}

.ph-hero::before {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    z-index: 2;
    height: 3px;
    background: linear-gradient(
        90deg,
        transparent,
        var(--hero-gold-2) 20%,
        var(--hero-gold-1) 50%,
        var(--hero-gold-2) 80%,
        transparent
    );
    content: "";
}

.ph-hero::after {
    position: absolute;
    top: -150px;
    inset-inline-end: -150px;
    z-index: 0;
    width: 420px;
    height: 420px;
    background: repeating-radial-gradient(
        circle at center,
        transparent 0 30px,
        rgba(255, 255, 255, .07) 30px 31px
    );
    border-radius: 50%;
    pointer-events: none;
    content: "";
}

.ph-hero__line {
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 2;
    height: 4px;
    background: linear-gradient(
        90deg,
        #026070 0%,
        var(--hero-gold-2) 35%,
        #7b1e3a 70%,
        #a3304f 100%
    );
}

/* ---------- Layout ---------- */
.ph-hero__inner {
    position: relative;
    z-index: 1;
    padding: 30px 34px 34px;
}

/* ---------- Text ---------- */
.ph-hero__text {
    min-width: 0;
    flex: 1 1 auto;
}

.ph-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
    color: var(--hero-gold-1);
    font-size: 12.5px;
    font-weight: 800;
}

.ph-hero__eyebrow::before {
    width: 26px;
    height: 2px;
    background: linear-gradient(90deg, var(--hero-gold-2), var(--hero-gold-1));
    border-radius: 2px;
    content: "";
}

.ph-patents .ph-hero__title {
    margin: 0 0 8px;
    color: #fff;
    font-size: clamp(21px, 3.2vw, 30px);
    font-weight: 900;
    line-height: 1.6;
    overflow-wrap: anywhere;
    text-shadow: 0 2px 10px rgba(0, 0, 0, .3);
}

@keyframes ph-hero-rise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

@media (prefers-reduced-motion: reduce) {
    .ph-hero {
        animation: none;
    }
}

/* =========================================================
   SECTIONS
========================================================= */
.ph-section {
    position: relative;
    margin-top: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--ph-line);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(16, 52, 60, .05);
}

.ph-section::before {
    display: block;
    height: 3px;
    background: linear-gradient(90deg, var(--ph-accent), #a3304f);
    content: "";
}

.ph-section__body {
    padding: 20px 22px 22px;
}

.ph-patents .ph-section__title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 16px;
    color: var(--ph-ink);
    font-size: 19px;
    font-weight: 900;
    line-height: 1.6;
}

.ph-section__title-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 32px;
    height: 32px;
    color: var(--ph-primary);
    background: var(--ph-soft);
    border-radius: 9px;
}

.ph-section__title-icon svg {
    width: 18px;
    height: 18px;
}

/* ---------- Info grid ---------- */
.ph-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.ph-item {
    min-width: 0;
    padding: 12px 14px;
    background: var(--ph-soft);
    border: 1px solid transparent;
    border-radius: 10px;
    transition: border-color .2s ease, background-color .2s ease;
}

.ph-item:hover {
    background: #fff;
    border-color: #d9a9b8;
}

.ph-item__label {
    display: block;
    margin-bottom: 4px;
    color: var(--ph-muted);
    font-size: 13px;
    font-weight: 700;
}

.ph-item__value {
    color: var(--ph-ink);
    font-size: 14.5px;
    font-weight: 800;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.ph-item__value.is-empty {
    color: #8aa0a5;
    font-weight: 600;
}

/* ---------- Description ---------- */
.ph-description {
    margin: 0;
    padding: 14px 16px;
    color: var(--ph-muted);
    background: var(--ph-soft);
    border-radius: 10px;
    font-size: 14.5px;
    font-weight: 500;
    line-height: 2;
    overflow-wrap: anywhere;
}

/* ---------- File ---------- */
.ph-file-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 16px;
}

.ph-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    padding: 0 20px;
    color: #fff;
    background: linear-gradient(135deg, #8d2243, var(--ph-accent));
    border: 1px solid transparent;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: opacity .2s ease, background-color .2s ease;
}

.ph-btn:hover {
    color: #fff;
    opacity: .9;
}

.ph-btn--outline {
    color: var(--ph-primary-dark);
    background: #fff;
    border-color: var(--ph-primary);
}

.ph-btn--outline:hover {
    color: var(--ph-primary-dark);
    background: #eaf5f6;
    opacity: 1;
}

.ph-pdf-frame {
    display: block;
    width: 100%;
    height: 650px;
    background: var(--ph-soft);
    border: 1px solid #d3e1e4;
    border-radius: 12px;
}

.ph-image-wrap {
    overflow: hidden;
    background: var(--ph-soft);
    border: 1px solid #d3e1e4;
    border-radius: 12px;
}

.ph-image-wrap img {
    display: block;
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 800px;
    margin: 0 auto;
    object-fit: contain;
}

.ph-note {
    margin: 12px 0 0;
    color: var(--ph-muted);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.8;
}

.ph-no-file {
    margin: 0;
    padding: 28px 20px;
    color: var(--ph-muted);
    text-align: center;
    background: var(--ph-soft);
    border: 1px dashed #ccdadd;
    border-radius: 12px;
    font-weight: 700;
    line-height: 2;
}

/* ---------- Back link ---------- */
.ph-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 22px;
    color: var(--ph-accent);
    font-size: 14px;
    font-weight: 900;
    text-decoration: none;
}

.ph-back:hover {
    text-decoration: underline;
}

@media (max-width: 800px) {
    .ph-hero__inner {
        padding: 24px 22px 28px;
    }
}

@media (max-width: 620px) {
    .ph-grid {
        grid-template-columns: 1fr;
    }

    .ph-hero {
        border-radius: 18px;
    }

    .ph-hero__eyebrow {
        font-size: 11.5px;
    }

    .ph-section__body {
        padding: 16px;
    }

    .ph-pdf-frame {
        height: 450px;
    }

    .ph-file-actions {
        flex-direction: column;
    }

    .ph-btn {
        width: 100%;
    }
}
</style>

<section class="ph-patents" lang="<?= $isArabic ? 'ar' : 'en' ?>">

    <!-- =====================================================
         HERO CARD (PATENT + FORMATION LOGO)
    ====================================================== -->

    <header class="ph-hero">

        <div class="ph-hero__inner">

            <div class="ph-hero__text">

                <span class="ph-hero__eyebrow">
                    <?= $isArabic ? 'تفاصيل براءة الاختراع' : 'Patent Details' ?>
                </span>

                <h1 class="ph-hero__title"><?= e($patent['title']) ?></h1>

            </div>

        </div>

        <span class="ph-hero__line" aria-hidden="true"></span>

    </header>

    <!-- =====================================================
         BASIC INFORMATION
    ====================================================== -->

    <section class="ph-section">
        <div class="ph-section__body">

            <h2 class="ph-section__title">
                <span class="ph-section__title-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>
                </span>
                <?= $isArabic ? 'المعلومات الأساسية' : 'Basic Information' ?>
            </h2>

            <div class="ph-grid">
                <?php foreach ($details as [$label, $value]): ?>
                    <?php $value = trim((string) ($value ?? '')); ?>
                    <div class="ph-item">
                        <span class="ph-item__label"><?= e($label) ?></span>
                        <div class="ph-item__value<?= $value === '' ? ' is-empty' : '' ?>">
                            <?= $value !== '' ? nl2br(e($value)) : e($notAvailable) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($participants): ?>
                <h3 style="margin:24px 0 12px;color:#034753"><?= $isArabic ? 'المشاركون في براءة الاختراع' : 'Patent Participants' ?></h3>
                <div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;min-width:520px">
                    <thead><tr><th style="text-align:<?= $isArabic ? 'right' : 'left' ?>;padding:10px;border-bottom:1px solid #dce6e8"><?= $isArabic ? 'الاسم' : 'Name' ?></th><th style="text-align:<?= $isArabic ? 'right' : 'left' ?>;padding:10px;border-bottom:1px solid #dce6e8"><?= $isArabic ? 'التصنيف' : 'Classification' ?></th><th style="text-align:<?= $isArabic ? 'right' : 'left' ?>;padding:10px;border-bottom:1px solid #dce6e8"><?= $isArabic ? 'جهة الانتساب' : 'Affiliation' ?></th></tr></thead>
                    <tbody><?php foreach ($participants as $participant): ?><tr>
                        <td style="padding:10px;border-bottom:1px solid #edf1f2"><?= e($participant['full_name']) ?></td>
                        <td style="padding:10px;border-bottom:1px solid #edf1f2"><?php $n=(int)$participant['participant_order']; $ord=['','الأول','الثاني','الثالث','الرابع','الخامس','السادس','السابع','الثامن','التاسع','العاشر']; ?><?= $isArabic ? e($ord[$n] ?? ('رقم '.$n)) : e((string)$n) ?></td>
                        <td style="padding:10px;border-bottom:1px solid #edf1f2"><?= !empty($participant['is_account_owner']) ? e($formationName) : e($participant['affiliation']) ?></td>
                    </tr><?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>

        </div>
    </section>

    <!-- =====================================================
         DESCRIPTION
    ====================================================== -->

    <section class="ph-section">
        <div class="ph-section__body">

            <h2 class="ph-section__title">
                <span class="ph-section__title-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </span>
                <?= $isArabic ? 'وصف براءة الاختراع' : 'Patent Description' ?>
            </h2>

            <?php $description = trim((string) ($patent['description'] ?? '')); ?>

            <p class="ph-description">
                <?= $description !== '' ? nl2br(e($description)) : e($notAvailable) ?>
            </p>

        </div>
    </section>

    <!-- =====================================================
         ATTACHED FILE
    ====================================================== -->

    <section class="ph-section">
        <div class="ph-section__body">

            <h2 class="ph-section__title">
                <span class="ph-section__title-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21 12-8.5 8.5a5 5 0 0 1-7-7L14 5a3.5 3.5 0 0 1 5 5l-8.5 8.5a2 2 0 0 1-3-3L15 8"/>
                    </svg>
                </span>
                <?= $isArabic ? 'الملف المرفق' : 'Attached File' ?>
            </h2>

            <?php if ($fileUrl !== ''): ?>

                <div class="ph-file-actions">
                    <a
                        class="ph-btn"
                        href="<?= e($fileUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <?= $isArabic ? 'فتح الملف في نافذة جديدة' : 'Open file in a new tab' ?>
                    </a>

                    <a
                        class="ph-btn ph-btn--outline"
                        href="<?= e($fileUrl) ?>"
                        download="<?= e($fileName) ?>"
                    >
                        <?= $isArabic ? 'تنزيل الملف' : 'Download file' ?>
                    </a>
                </div>

                <?php if ($isPdf): ?>

                    <iframe
                        class="ph-pdf-frame"
                        src="<?= e($fileUrl) ?>#toolbar=1&navpanes=0"
                        title="<?= e($isArabic ? 'ملف براءة الاختراع' : 'Patent PDF') ?>"
                        loading="lazy"
                    ></iframe>

                    <p class="ph-note">
                        <?= $isArabic
                            ? 'إذا لم يظهر الملف داخل الصفحة، استخدم زر فتح الملف.'
                            : 'If the file does not appear here, use the Open file button.' ?>
                    </p>

                <?php elseif ($isImage): ?>

                    <div class="ph-image-wrap">
                        <img
                            src="<?= e($fileUrl) ?>"
                            alt="<?= e($isArabic ? 'الملف المرفق للبراءة' : 'Patent attachment') ?>"
                        >
                    </div>

                <?php endif; ?>

            <?php else: ?>

                <p class="ph-no-file">
                    <?= $isArabic
                        ? 'لا يوجد ملف متاح لهذه البراءة حالياً.'
                        : 'No file is currently available for this patent.' ?>
                </p>

            <?php endif; ?>

        </div>
    </section>

   

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>