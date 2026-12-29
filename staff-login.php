<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    require_once __DIR__ . '/config/session.php';
}

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

/*
|--------------------------------------------------------------------------
| الحسابات المسجلة حالياً
|--------------------------------------------------------------------------
*/

$currentStaffRoles = [];

foreach (['formation', 'scientific'] as $r) {
    if (!empty($_SESSION['staff_' . $r . '_id'])) {
        $currentStaffRoles[] = (string) (
            $_SESSION['staff_' . $r . '_name'] ?? ('حساب ' . $r)
        );
    }
}

if (!$currentStaffRoles && !empty($_SESSION['staff_id'])) {
    $currentStaffRoles[] = (string) (
        $_SESSION['staff_name'] ?? 'موظف'
    );
}

/*
|--------------------------------------------------------------------------
| CSRF
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['staff_login_csrf'])) {
    $_SESSION['staff_login_csrf'] = bin2hex(random_bytes(32));
}

$error = '';
$email = '';

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

if (isPostRequest()) {

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'انتهت صلاحية الطلب، حدّث الصفحة وحاول مجدداً.';

    } else {

        $q = $pdo->prepare("
            SELECT
                id,
                full_name,
                email,
                password_hash,
                role,
                formation_id,
                is_active
            FROM users
            WHERE email = ?
              AND role IN ('formation', 'scientific')
            LIMIT 1
        ");

        $q->execute([$email]);
        $u = $q->fetch();

        if (
            !$u ||
            (int) $u['is_active'] !== 1 ||
            !password_verify($password, $u['password_hash'])
        ) {

            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';

        } elseif (
            $u['role'] === 'formation' &&
            empty($u['formation_id'])
        ) {

            $error = 'هذا الحساب غير مرتبط بتشكيل. راجع مسؤول النظام.';

        } else {

            session_regenerate_id(true);

            unset(
                $_SESSION['user_id'],
                $_SESSION['user_name'],
                $_SESSION['user_email'],
                $_SESSION['user_role'],

                $_SESSION['admin_id'],
                $_SESSION['admin_username'],
                $_SESSION['admin_email'],

                $_SESSION['staff_id'],
                $_SESSION['staff_role'],
                $_SESSION['staff_name'],
                $_SESSION['staff_csrf'],

                $_SESSION['staff_formation_id'],
                $_SESSION['staff_formation_name'],
                $_SESSION['staff_formation_csrf'],

                $_SESSION['staff_scientific_id'],
                $_SESSION['staff_scientific_name'],
                $_SESSION['staff_scientific_csrf'],

                $_SESSION['auth_type']
            );

            $role = (string) $u['role'];

            $_SESSION['auth_type'] = $role;

            $_SESSION['staff_' . $role . '_id'] = (int) $u['id'];

            $_SESSION['staff_' . $role . '_name'] =
                (string) $u['full_name'];

            $_SESSION['staff_' . $role . '_csrf'] =
                bin2hex(random_bytes(32));

            // مفاتيح توافق للصفحات القديمة.
            $_SESSION['staff_id'] = (int) $u['id'];
            $_SESSION['staff_role'] = $role;
            $_SESSION['staff_name'] = (string) $u['full_name'];

            $_SESSION['staff_csrf'] =
                $_SESSION['staff_' . $role . '_csrf'];

            redirect(
                $role === 'formation'
                    ? '/formation/dashboard.php'
                    : '/scientific/dashboard.php'
            );
        }
    }
}

?>
<!doctype html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>دخول الموظفين | منصة براءات الاختراع</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <style>

/* =====================================================
   STAFF LOGIN - PREMIUM LUXURY DESIGN
   TURQUOISE / MAROON / GOLD
===================================================== */

*,
*::before,
*::after {
    box-sizing: border-box;
}

html {
    min-height: 100%;
}

body {
    position: relative;
    isolation: isolate;

    margin: 0;
    min-height: 100vh;
    min-height: 100dvh;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 24px;

    overflow-x: hidden;

    background:
        radial-gradient(
            ellipse at 12% 12%,
            rgba(11, 135, 151, .25),
            transparent 35%
        ),
        radial-gradient(
            ellipse at 88% 80%,
            rgba(128, 0, 0, .22),
            transparent 34%
        ),
        radial-gradient(
            ellipse at 50% 100%,
            rgba(200, 169, 107, .10),
            transparent 45%
        ),
        linear-gradient(
            135deg,
            #061b22 0%,
            #092c35 38%,
            #071a22 72%,
            #160f18 100%
        );

    font-family: 'Cairo', Arial, sans-serif;
}

/* شبكة هندسية في الخلفية */

body::before {
    content: "";

    position: fixed;
    inset: 0;
    z-index: -1;

    pointer-events: none;

    background-image:
        linear-gradient(
            rgba(255,255,255,.025) 1px,
            transparent 1px
        ),
        linear-gradient(
            90deg,
            rgba(255,255,255,.025) 1px,
            transparent 1px
        );

    background-size: 48px 48px;

    mask-image: linear-gradient(
        to bottom,
        rgba(0,0,0,.7),
        transparent 95%
    );
}

/* توهج زخرفي */

body::after {
    content: "";

    position: fixed;

    width: 520px;
    height: 520px;

    top: -230px;
    left: -170px;

    z-index: -1;
    pointer-events: none;

    border: 1px solid rgba(200,169,107,.16);
    border-radius: 50%;

    box-shadow:
        0 0 0 25px rgba(200,169,107,.025),
        0 0 0 55px rgba(200,169,107,.018),
        0 0 0 90px rgba(2,96,112,.025),
        0 0 100px rgba(2,96,112,.12);
}

/* الحاوية الرئيسية */

.staff-login-wrapper {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 900px;

    margin: auto;

    animation: staffPageAppear .8s cubic-bezier(.2,.8,.2,1) both;
}

/* إطار زخرفي خارجي */

.staff-login-wrapper::before {
    content: "";

    position: absolute;

    inset: -12px;

    z-index: -1;

    border: 1px solid rgba(200,169,107,.17);
    border-radius: 30px;

    pointer-events: none;

    box-shadow:
        0 0 35px rgba(2,96,112,.09),
        inset 0 0 30px rgba(200,169,107,.025);
}

/* البطاقة الرئيسية */

.staff-login-layout {
    display: grid;
    grid-template-columns: .95fr 1.05fr;

    min-height: 490px;

    overflow: hidden;

    background: #fff;

    border: 1px solid rgba(255,255,255,.6);
    border-radius: 21px;

    box-shadow:
        0 35px 90px rgba(0,0,0,.38),
        0 12px 30px rgba(0,0,0,.17),
        0 0 0 1px rgba(200,169,107,.12);
}

/* =====================================================
   الجانب التعريفي
===================================================== */

.staff-login-intro {
    position: relative;

    display: flex;
    flex-direction: column;
    justify-content: space-between;

    padding: 32px 30px;

    overflow: hidden;

    color: #fff;

    background:
        radial-gradient(
            circle at 15% 15%,
            rgba(255,255,255,.13),
            transparent 32%
        ),
        radial-gradient(
            circle at 90% 90%,
            rgba(200,169,107,.14),
            transparent 35%
        ),
        linear-gradient(
            145deg,
            #087889 0%,
            #02515e 42%,
            #07343d 70%,
            #570b19 100%
        );
}

/* زخرفة دائرية */

.staff-login-intro::before {
    content: "";

    position: absolute;

    width: 390px;
    height: 390px;

    top: -185px;
    right: -165px;

    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;

    box-shadow:
        0 0 0 18px rgba(255,255,255,.035),
        0 0 0 40px rgba(255,255,255,.025),
        0 0 0 68px rgba(200,169,107,.035),
        0 0 70px rgba(255,255,255,.06);
}

/* زخرفة سفلية */

.staff-login-intro::after {
    content: "";

    position: absolute;

    width: 260px;
    height: 260px;

    bottom: -150px;
    left: -110px;

    border: 1px solid rgba(200,169,107,.36);
    border-radius: 50%;

    box-shadow:
        0 0 0 16px rgba(200,169,107,.045),
        0 0 0 35px rgba(255,255,255,.025),
        0 0 60px rgba(200,169,107,.12);
}

.staff-intro-brand,
.staff-intro-content,
.staff-intro-footer {
    position: relative;
    z-index: 2;
}

/* لمسات ضوئية */

.staff-login-intro .staff-light-line {
    position: absolute;

    width: 170px;
    height: 1px;

    top: 50%;
    left: -50px;

    transform: rotate(-45deg);

    background: linear-gradient(
        90deg,
        transparent,
        rgba(200,169,107,.45),
        transparent
    );

    pointer-events: none;
}

/* شعار الجامعة */

.staff-intro-brand {
    display: flex;
    align-items: center;
    gap: 11px;
}

.staff-intro-brand img {
    width: 55px;
    height: 55px;

    padding: 5px;

    object-fit: contain;

    background: #fff;
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 13px;

    box-shadow:
        0 8px 25px rgba(0,0,0,.22),
        0 0 20px rgba(255,255,255,.10);
}

.staff-intro-brand-text strong {
    display: block;

    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;

    color: #fff;
}

.staff-intro-brand-text span {
    display: block;

    font-size: 10px;
    font-weight: 500;

    color: rgba(255,255,255,.78);
}

/* المحتوى التعريفي */

.staff-intro-content {
    margin-top: 20px;
    margin-bottom: 20px;
}

.staff-intro-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 7px 13px;

    border: 1px solid rgba(225,199,145,.48);
    border-radius: 30px;

    color: #f1dfb8;

    font-size: 11px;
    font-weight: 700;

    background: rgba(200,169,107,.12);

    box-shadow:
        inset 0 0 15px rgba(200,169,107,.05),
        0 4px 15px rgba(0,0,0,.08);

    backdrop-filter: blur(8px);
}

.staff-intro-label span {
    width: 7px;
    height: 7px;

    background: #e6c47e;
    border-radius: 50%;

    box-shadow:
        0 0 8px #e6c47e,
        0 0 17px rgba(230,196,126,.8);
}

.staff-intro-content h2 {
    margin: 19px 0 11px;

    font-size: 25px;
    line-height: 1.7;
    font-weight: 900;

    color: #fff;

    text-shadow: 0 3px 15px rgba(0,0,0,.15);
}

.staff-intro-content h2 em {
    display: block;

    color: #f0d49a;

    font-style: normal;

    text-shadow: 0 2px 15px rgba(200,169,107,.18);
}

.staff-intro-content p {
    margin: 0;
    max-width: 310px;

    color: rgba(255,255,255,.82);

    font-size: 12px;
    line-height: 2.1;
}

.staff-intro-divider {
    width: 60px;
    height: 3px;

    margin-top: 20px;

    border-radius: 5px;

    background: linear-gradient(
        90deg,
        #f0d49a,
        rgba(240,212,154,.15)
    );

    box-shadow: 0 0 15px rgba(240,212,154,.3);
}

/* أسفل الجانب التعريفي */

.staff-intro-footer {
    padding-top: 14px;

    border-top: 1px solid rgba(255,255,255,.17);

    color: rgba(255,255,255,.74);

    font-size: 10px;
    line-height: 1.9;
}

/* =====================================================
   لوحة تسجيل الدخول
===================================================== */

.staff-login-panel {
    position: relative;

    display: flex;
    flex-direction: column;
    justify-content: center;

    padding: 35px 43px;

    background:
        radial-gradient(
            circle at 100% 0%,
            rgba(2,96,112,.035),
            transparent 35%
        ),
        linear-gradient(
            145deg,
            #ffffff,
            #fcfdfd
        );

    direction: rtl;
    text-align: right;
}

/* خط زخرفي علوي */

.staff-login-panel::before {
    content: "";

    position: absolute;

    top: 0;
    right: 0;

    width: 100%;
    height: 3px;

    background: linear-gradient(
        90deg,
        #800000,
        #c8a96b,
        #026070
    );
}

.staff-panel-heading {
    margin-bottom: 24px;

    text-align: right;
}

.staff-panel-heading .eyebrow {
    display: inline-block;

    margin-bottom: 7px;

    color: #026070;

    font-size: 11px;
    font-weight: 800;
    letter-spacing: .3px;
}

.staff-panel-heading h1 {
    margin: 0 0 7px;

    color: #183940;

    font-size: 24px;
    font-weight: 900;
}

.staff-panel-heading p {
    margin: 0;

    color: #82949a;

    font-size: 12px;
    line-height: 1.9;
}

/* =====================================================
   الحسابات المسجلة
===================================================== */

.staff-current-accounts {
    display: flex;
    align-items: flex-start;
    gap: 9px;

    margin-bottom: 17px;
    padding: 11px 12px;

    border: 1px solid #cfe3f2;
    border-radius: 9px;

    background: #eef7ff;
    color: #164e73;

    font-size: 11px;
    line-height: 1.9;

    text-align: right;
}

.staff-current-accounts svg {
    flex-shrink: 0;
    margin-top: 3px;
}

/* =====================================================
   رسالة الخطأ
===================================================== */

.staff-login-error {
    display: flex;
    align-items: flex-start;
    gap: 9px;

    margin-bottom: 17px;
    padding: 10px 12px;

    border: 1px solid #f0d0d0;
    border-radius: 9px;

    background: #fff6f6;
    color: #922d2d;

    font-size: 11px;
    line-height: 1.8;

    text-align: right;
}

.staff-login-error svg {
    flex-shrink: 0;
    margin-top: 3px;
}

/* =====================================================
   الحقول - المحاذاة إلى اليمين
===================================================== */

.staff-login-panel .form-group {
    margin-bottom: 16px;

    direction: rtl;
    text-align: right;
}

.staff-login-panel label {
    display: block;

    width: 100%;

    margin-bottom: 8px;

    color: #29444a;

    font-size: 12px;
    font-weight: 800;

    text-align: right;
    direction: rtl;
}

.staff-login-panel input {
    display: block;

    width: 100%;
    height: 47px;

    padding: 10px 14px;

    border: 1px solid #e5edef;
    border-radius: 10px;

    outline: none;

    background: #f9fbfb;
    color: #20343a;

    font-family: 'Cairo', sans-serif;
    font-size: 13px;

    text-align: right;
    direction: rtl;

    transition:
        border-color .25s ease,
        background .25s ease,
        box-shadow .25s ease;
}

.staff-login-panel input::placeholder {
    color: #a6b3b7;

    font-family: 'Cairo', sans-serif;
    font-size: 11px;

    text-align: right;
    direction: rtl;
}

/* البريد يبقى LTR لكن محاذاة النص إلى اليمين */

.staff-login-panel input[type="email"] {
    direction: ltr;
    text-align: right;
}

.staff-login-panel input[type="email"]::placeholder {
    direction: rtl;
    text-align: right;
}

/* كلمة المرور */

.staff-login-panel input[type="password"] {
    direction: rtl;
    text-align: right;
}

.staff-login-panel input:focus {
    border-color: #026070;

    background: #fff;

    box-shadow:
        0 0 0 4px rgba(2,96,112,.09),
        0 5px 15px rgba(2,96,112,.04);
}

/* =====================================================
   زر تسجيل الدخول
===================================================== */

.staff-login-panel .staff-login-button {
    display: block;

    width: 100%;
    min-height: 47px;

    margin-top: 5px;
    padding: 10px 15px;

    border: 1px solid rgba(255,255,255,.16);
    border-radius: 10px;

    background:
        linear-gradient(
            110deg,
            #026070 0%,
            #014b56 48%,
            #800000 100%
        );

    color: #fff;

    font-family: 'Cairo', sans-serif;
    font-size: 13px;
    font-weight: 800;

    cursor: pointer;

    box-shadow:
        0 8px 20px rgba(2,96,112,.20),
        0 3px 8px rgba(128,0,0,.10);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        filter .25s ease;
}

.staff-login-panel .staff-login-button:hover {
    transform: translateY(-2px);

    filter: brightness(1.08);

    box-shadow:
        0 12px 25px rgba(2,96,112,.23),
        0 5px 13px rgba(128,0,0,.17);
}

.staff-login-panel .staff-login-button:active {
    transform: translateY(0);
}

/* =====================================================
   العودة للموقع الرئيسي
===================================================== */

.staff-home-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    margin-top: 19px;

    color: #71858a;

    text-decoration: none;

    font-size: 11px;
    font-weight: 700;

    transition: color .2s ease;
}

.staff-home-link:hover {
    color: #800000;
}

.staff-home-link svg {
    width: 15px;
    height: 15px;
}

/* =====================================================
   ملاحظة الحماية
===================================================== */

.staff-security-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    margin-top: 18px;
    padding-top: 13px;

    border-top: 1px solid #edf1f2;

    color: #9aa9ad;
    font-size: 9px;
}

.staff-security-note svg {
    color: #026070;
}

/* =====================================================
   الحركة
===================================================== */

@keyframes staffPageAppear {
    from {
        opacity: 0;
        transform: translateY(18px) scale(.99);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* =====================================================
   شاشات اللابتوب القصيرة
===================================================== */

@media (max-height: 700px) and (min-width: 801px) {

    body {
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .staff-login-layout {
        min-height: 440px;
    }

    .staff-login-intro {
        padding: 25px 28px;
    }

    .staff-login-panel {
        padding-top: 23px;
        padding-bottom: 23px;
    }

    .staff-panel-heading {
        margin-bottom: 17px;
    }

    .staff-login-panel .form-group {
        margin-bottom: 12px;
    }

    .staff-security-note {
        margin-top: 12px;
        padding-top: 9px;
    }
}

/* =====================================================
   الأجهزة اللوحية
===================================================== */

@media (max-width: 800px) {

    body {
        padding: 20px 14px;
    }

    .staff-login-wrapper {
        max-width: 510px;
    }

    .staff-login-layout {
        grid-template-columns: 1fr;
        min-height: auto;
    }

    .staff-login-intro {
        padding: 25px 28px;
        min-height: 210px;
    }

    .staff-intro-content {
        margin: 18px 0;
    }

    .staff-intro-content h2 {
        font-size: 22px;
        margin: 13px 0 7px;
    }

    .staff-intro-content p {
        font-size: 11px;
    }

    .staff-intro-footer {
        display: none;
    }

    .staff-login-panel {
        padding: 30px 32px;
    }

    .staff-panel-heading {
        margin-bottom: 22px;
    }
}

/* =====================================================
   الهواتف
===================================================== */

@media (max-width: 480px) {

    body {
        padding: 14px 10px;
    }

    .staff-login-wrapper::before {
        inset: -6px;
        border-radius: 23px;
    }

    .staff-login-layout {
        border-radius: 17px;
    }

    .staff-login-intro {
        min-height: 185px;
        padding: 20px 19px;
    }

    .staff-intro-brand img {
        width: 48px;
        height: 48px;
    }

    .staff-intro-brand-text strong {
        font-size: 12px;
    }

    .staff-intro-brand-text span {
        font-size: 9px;
    }

    .staff-intro-content {
        margin: 15px 0 3px;
    }

    .staff-intro-content h2 {
        font-size: 19px;
    }

    .staff-intro-content p {
        font-size: 10px;
    }

    .staff-intro-label {
        font-size: 9px;
    }

    .staff-login-panel {
        padding: 26px 21px;
    }

    .staff-panel-heading h1 {
        font-size: 21px;
    }

    .staff-panel-heading p {
        font-size: 11px;
    }

    .staff-login-panel input {
        height: 45px;
    }

    .staff-login-panel .staff-login-button {
        min-height: 46px;
    }

    .staff-security-note {
        font-size: 8px;
    }
}

/* =====================================================
   تقليل الحركة
===================================================== */

@media (prefers-reduced-motion: reduce) {

    .staff-login-wrapper {
        animation: none;
    }

    .staff-login-panel *,
    .staff-login-intro * {
        transition-duration: .01ms !important;
    }
}
/* جعل النص الإرشادي داخل حقل البريد على اليمين */
.applicant-login-panel input#email::placeholder {
    direction: rtl;
    text-align: right;
}
    </style>

    <!-- Vercel Speed Insights -->
    <script type="module">
        import { injectSpeedInsights } from 'https://cdn.jsdelivr.net/npm/@vercel/speed-insights@1/dist/index.mjs';
        injectSpeedInsights();
    </script>

</head>

<body>

<div class="staff-login-wrapper">

    <main class="staff-login-layout">

        <!-- الجانب التعريفي -->

        <section class="staff-login-intro">

            <div class="staff-intro-brand">

                <img
                    src="<?= e(APP_URL) ?>/assets/images/logo-stu.png"
                    alt="شعار الجامعة التقنية الجنوبية"
                >

                <div class="staff-intro-brand-text">

                    <strong>الجامعة التقنية الجنوبية</strong>

                    <span>Southern Technical University</span>

                </div>

            </div>

            <div class="staff-intro-content">

                <div class="staff-intro-label">
                    <span></span>
                    منصة براءات الاختراع
                </div>

                <h2>
                    إدارة ومتابعة
                    <em>طلبات براءات الاختراع</em>
                </h2>

                <div class="staff-intro-divider"></div>

            </div>

            <div class="staff-intro-footer">

                منصة براءات الاختراع<br>
                الجامعة التقنية الجنوبية – العراق

            </div>

            <div class="staff-light-line"></div>

        </section>

        <!-- لوحة تسجيل الدخول -->

        <section class="staff-login-panel">

            <div class="staff-panel-heading">

                <span class="eyebrow">
                    بوابة الموظفين الرسمية
                </span>

                <h1>تسجيل الدخول</h1>

            </div>

            <!-- الحسابات المسجلة -->

            <?php if (!empty($currentStaffRoles)): ?>

                <div class="staff-current-accounts" role="status">

                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                    </svg>

                    <span>
                        الحسابات المسجلة في هذا المتصفح:
                        <?= e(implode(' — ', $currentStaffRoles)) ?>.
                        تسجيل الدخول بدور آخر لن يلغي جلسة الدور السابق.
                    </span>

                </div>

            <?php endif; ?>

            <!-- رسالة الخطأ -->

            <?php if ($error !== ''): ?>

                <div class="staff-login-error" role="alert">

                    <svg
                        width="19"
                        height="19"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>

                    <span><?= e($error) ?></span>

                </div>

            <?php endif; ?>

            <!-- نموذج الدخول -->

            <form method="post" action="" autocomplete="on">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <div class="form-group">

                    <label for="staff-email">
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        id="staff-email"
                        name="email"
                        placeholder="أدخل البريد الإلكتروني"
                        value="<?= e($email) ?>"
                        autocomplete="username"
                        maxlength="254"
                        required
                        autofocus
                        dir="ltr"
                    >

                </div>

                <div class="form-group">

                    <label for="staff-password">
                        كلمة المرور
                    </label>

                    <input
                        type="password"
                        id="staff-password"
                        name="password"
                        placeholder="أدخل كلمة المرور"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button
                    class="staff-login-button"
                    type="submit"
                >
                    تسجيل الدخول
                </button>

            </form>

            <!-- العودة للموقع الرئيسي -->

            <a
                class="staff-home-link"
                href="<?= e(APP_URL) ?>/index.php"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 12H5"></path>
                    <path d="m12 19-7-7 7-7"></path>
                </svg>

                العودة إلى الواجهة الرئيسية

            </a>

            <!-- الحماية -->

            <div class="staff-security-note">

                <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>

                بوابة آمنة ومخصصة لموظفي النظام

            </div>

        </section>

    </main>

</div>

</body>
</html>
