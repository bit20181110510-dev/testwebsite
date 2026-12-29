<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/email-verification.php';
require_once __DIR__ . '/includes/applicant-two-factor.php';

if (isset($_SESSION['user_id'])) {
    redirect('my-patents.php');
    exit;
}

$error = '';

if (
    empty($_SESSION['login_csrf'])
    || !is_string($_SESSION['login_csrf'])
) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');

    if (
        empty($_SESSION['login_csrf']) ||
        !hash_equals($_SESSION['login_csrf'], $csrf)
    ) {
        $error = 'انتهت صلاحية الطلب. حدّث الصفحة وحاول مرة أخرى.';
    } else {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $error = 'يرجى إدخال البريد الجامعي وكلمة المرور.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'يرجى إدخال بريد إلكتروني صحيح.';
        } elseif (!isAllowedUniversityEmail($email)) {
            $error = 'يُسمح بتسجيل الدخول باستخدام البريد الجامعي فقط.';
        } else {
            $stmt = $pdo->prepare("
                SELECT
                    id,
                    full_name,
                    email,
                    password_hash,
                    role,
                    is_active,
                    email_verified_at
                FROM users
                WHERE email = :email
                LIMIT 1
            ");

            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                !$user ||
                ($user['role'] ?? '') !== 'applicant' ||
                !password_verify($password, (string) $user['password_hash'])
            ) {
                $error = 'البريد الجامعي أو كلمة المرور غير صحيحة.';
            } elseif (empty($user['email_verified_at'])) {
                // الحساب لم يُفعَّل: إرسال رمز جديد (مع احترام فترة الانتظار)
                // ثم التوجه إلى صفحة إدخال الرمز.
                try {
                    $sendResult = issueVerificationCode($pdo, $email, (string) $user['full_name']);
                } catch (Throwable $exception) {
                    error_log('Login verification send error: ' . $exception->getMessage());
                    $sendResult = ['ok' => false, 'error' => 'تعذر إرسال رمز التحقق حالياً.', 'wait' => 0];
                }

                $_SESSION['pending_verification_email'] = $email;
                $_SESSION['verify_flash'] = $sendResult['ok']
                    ? ['type' => 'success', 'text' => 'حسابك غير مفعّل بعد. أرسلنا رمز تحقق جديداً إلى بريدك الجامعي.']
                    : ['type' => 'error', 'text' => 'حسابك غير مفعّل بعد. ' . $sendResult['error']];

                redirect('verify-email.php');
                exit;
            } elseif ((int) $user['is_active'] !== 1) {
                $error = 'الحساب غير مفعّل. يرجى مراجعة إدارة النظام.';
            } else {
                // لا ننشئ جلسة دخول مكتملة قبل التحقق من الرمز المرسل للبريد.
                try {
                    $twoFactorResult = issueApplicantLoginCode(
                        $pdo,
                        (int) $user['id'],
                        (string) $user['email'],
                        (string) $user['full_name']
                    );
                } catch (Throwable $exception) {
                    error_log('Applicant 2FA send error: ' . $exception->getMessage());
                    $twoFactorResult = ['ok' => false, 'error' => 'تعذر إرسال رمز تسجيل الدخول حالياً. حاول لاحقاً.'];
                }

                if (!$twoFactorResult['ok']) {
                    $error = $twoFactorResult['error'];
                } else {
                    session_regenerate_id(true);
                    unset(
                        $_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role'],
                        $_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_email'],
                        $_SESSION['staff_id'], $_SESSION['staff_role'], $_SESSION['staff_name'],
                        $_SESSION['staff_csrf'], $_SESSION['staff_formation_id'], $_SESSION['staff_formation_name'],
                        $_SESSION['staff_formation_csrf'], $_SESSION['staff_scientific_id'], $_SESSION['staff_scientific_name'],
                        $_SESSION['staff_scientific_csrf'], $_SESSION['auth_type']
                    );
                    $_SESSION['pending_applicant_2fa_id'] = (int) $user['id'];
                    $_SESSION['pending_applicant_2fa_email'] = (string) $user['email'];
                    $_SESSION['applicant_2fa_csrf'] = bin2hex(random_bytes(32));
                    unset($_SESSION['login_csrf']);
                    redirect('verify-login.php');
                    exit;
                }
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<!-- خط Cairo -->
<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet"
>


<style>

/* =====================================================
   APPLICANT LOGIN - RESPONSIVE SCREEN FIT
   نفس التصميم والألوان - حجم متوازن للشاشة
===================================================== */

.applicant-login-wrapper,
.applicant-login-wrapper *,
.applicant-login-wrapper *::before,
.applicant-login-wrapper *::after {
    font-family: 'Cairo', sans-serif !important;
    box-sizing: border-box;
}

.applicant-login-wrapper {
    direction: rtl;
    width: 100%;
    max-width: 900px;
    margin: 25px auto 35px;
    padding: 0 15px;
    position: relative;
    z-index: 1;
    animation: applicantPageAppear .65s ease both;
}

.applicant-login-layout {
    display: grid;
    grid-template-columns: .95fr 1.05fr;
    min-height: 490px;
    background: #fff;
    border-radius: 21px;
    overflow: hidden;

    box-shadow:
        0 22px 60px rgba(0, 0, 0, .16),
        0 4px 15px rgba(0, 0, 0, .06);
}

/* الجانب التعريفي */

.applicant-login-intro {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 32px 30px;
    overflow: hidden;
    color: #fff;

    background:
        linear-gradient(
            145deg,
            #026070 0%,
            #014b56 48%,
            #650000 100%
        );
}

.applicant-login-intro::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    border: 1px solid rgba(255, 255, 255, .10);
    border-radius: 50%;
    top: -130px;
    right: -130px;

    box-shadow:
        0 0 0 22px rgba(255, 255, 255, .025),
        0 0 0 45px rgba(255, 255, 255, .018);
}

.applicant-login-intro::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(200, 169, 107, .23);
    border-radius: 50%;
    bottom: -100px;
    left: -80px;
}

.applicant-intro-content,
.applicant-intro-footer,
.applicant-intro-brand {
    position: relative;
    z-index: 1;
}

.applicant-intro-brand {
    display: flex;
    align-items: center;
    gap: 11px;
}

.applicant-intro-brand img {
    width: 55px;
    height: 55px;
    padding: 5px;
    object-fit: contain;
    background: #fff;
    border-radius: 13px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
}

.applicant-intro-brand-text strong {
    display: block;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.applicant-intro-brand-text span {
    display: block;
    font-size: 10px;
    color: rgba(255, 255, 255, .78);
    font-weight: 500;
}

.applicant-intro-content {
    margin-top: 20px;
    margin-bottom: 20px;
}

.applicant-intro-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 11px;
    border: 1px solid rgba(200, 169, 107, .38);
    border-radius: 30px;
    color: #e8d3a9;
    font-size: 11px;
    font-weight: 700;
    background: rgba(200, 169, 107, .08);
}

.applicant-intro-label span {
    width: 6px;
    height: 6px;
    background: #c8a96b;
    border-radius: 50%;
    box-shadow: 0 0 9px rgba(200, 169, 107, .8);
}

.applicant-intro-content h2 {
    margin: 17px 0 10px;
    font-size: 25px;
    line-height: 1.65;
    font-weight: 900;
    color: #fff;
}

.applicant-intro-content h2 em {
    display: block;
    color: #e5c98f;
    font-style: normal;
}

.applicant-intro-content p {
    margin: 0;
    max-width: 310px;
    color: rgba(255, 255, 255, .80);
    font-size: 12px;
    line-height: 2.1;
}

.applicant-intro-divider {
    width: 48px;
    height: 3px;
    margin-top: 19px;
    border-radius: 5px;
    background: #c8a96b;
}

.applicant-intro-footer {
    padding-top: 14px;
    border-top: 1px solid rgba(255, 255, 255, .16);
    color: rgba(255, 255, 255, .72);
    font-size: 10px;
    line-height: 1.9;
}

/* لوحة تسجيل الدخول */

.applicant-login-panel {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 35px 43px;
    background: #fff;
}

.applicant-panel-heading {
    margin-bottom: 24px;
}

.applicant-panel-heading .eyebrow {
    display: inline-block;
    margin-bottom: 7px;
    color: #026070;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .3px;
}

.applicant-panel-heading h1 {
    margin: 0 0 7px;
    color: #183940;
    font-size: 24px;
    font-weight: 900;
}

.applicant-panel-heading p {
    margin: 0;
    color: #82949a;
    font-size: 12px;
    line-height: 1.9;
}

/* الحقول */

.applicant-login-panel .form-group {
    margin-bottom: 16px;
}

.applicant-login-panel label {
    display: block;
    margin-bottom: 7px;
    color: #29444a;
    font-size: 12px;
    font-weight: 800;
}

.applicant-login-panel input {
    display: block;
    width: 100%;
    height: 47px;
    padding: 10px 14px;
    border: 1px solid #e5edef;
    border-radius: 10px;
    outline: none;
    background: #f9fbfb;
    color: #20343a;
    font-family: 'Cairo', sans-serif !important;
    font-size: 13px;

    transition:
        border-color .25s ease,
        background .25s ease,
        box-shadow .25s ease;
}

.applicant-login-panel input::placeholder {
    color: #a6b3b7;
    font-size: 11px;
}

.applicant-login-panel input:focus {
    border-color: #026070;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(2, 96, 112, .09);
}

/* زر الدخول */

.applicant-login-panel .login-button {
    width: 100%;
    min-height: 47px;
    margin-top: 5px;
    border: none;
    border-radius: 10px;

    background: linear-gradient(
        110deg,
        #026070 0%,
        #014b56 50%,
        #800000 100%
    );

    color: #fff;
    font-family: 'Cairo', sans-serif !important;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;

    box-shadow: 0 7px 17px rgba(2, 96, 112, .17);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        background .25s ease;
}

.applicant-login-panel .login-button:hover {
    transform: translateY(-2px);

    background: linear-gradient(
        110deg,
        #014b56 0%,
        #650000 100%
    );

    box-shadow: 0 10px 22px rgba(128, 0, 0, .20);
}

.applicant-login-panel .login-button:active {
    transform: translateY(0);
}

/* رسالة الخطأ */

.applicant-login-panel .login-error {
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
}

.applicant-login-panel .login-error svg {
    flex-shrink: 0;
    margin-top: 3px;
}

/* رابط إنشاء حساب */

.applicant-login-panel .register-link {
    text-align: center;
    margin-top: 19px;
    color: #71858a;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.9;
}

.applicant-login-panel .register-link a {
    color: #026070;
    font-weight: 800;
    text-decoration: none;
    transition: color .2s ease;
}

.applicant-login-panel .register-link a:hover {
    color: #800000;
}

/* العودة للموقع */

.applicant-back-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 12px;
    color: #71858a;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    transition: color .2s ease;
}

.applicant-back-link:hover {
    color: #800000;
}

.applicant-back-link svg {
    width: 15px;
    height: 15px;
}

/* ملاحظة الحماية */

.applicant-security-note {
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

.applicant-security-note svg {
    color: #026070;
}

/* الحركة */

@keyframes applicantPageAppear {
    from {
        opacity: 0;
        transform: translateY(14px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* شاشات اللابتوب القصيرة */

@media (max-height: 700px) and (min-width: 801px) {
    .applicant-login-wrapper {
        margin-top: 12px;
        margin-bottom: 15px;
    }

    .applicant-login-layout {
        min-height: 440px;
    }

    .applicant-login-intro {
        padding: 25px 28px;
    }

    .applicant-login-panel {
        padding-top: 23px;
        padding-bottom: 23px;
    }

    .applicant-panel-heading {
        margin-bottom: 17px;
    }

    .applicant-login-panel .form-group {
        margin-bottom: 12px;
    }

    .applicant-security-note {
        margin-top: 12px;
        padding-top: 9px;
    }
}

/* الأجهزة اللوحية */

@media (max-width: 800px) {

    .applicant-login-wrapper {
        max-width: 510px;
        margin-top: 25px;
        margin-bottom: 30px;
    }

    .applicant-login-layout {
        grid-template-columns: 1fr;
        min-height: auto;
    }

    .applicant-login-intro {
        padding: 25px 28px;
        min-height: 210px;
    }

    .applicant-intro-content {
        margin: 18px 0;
    }

    .applicant-intro-content h2 {
        font-size: 22px;
        margin: 13px 0 7px;
    }

    .applicant-intro-content p {
        font-size: 11px;
    }

    .applicant-intro-footer {
        display: none;
    }

    .applicant-login-panel {
        padding: 30px 32px;
    }

    .applicant-panel-heading {
        margin-bottom: 22px;
    }
}

/* الهواتف */

@media (max-width: 480px) {

    .applicant-login-wrapper {
        padding: 0 8px;
        margin-top: 15px;
        margin-bottom: 25px;
    }

    .applicant-login-layout {
        border-radius: 17px;
    }

    .applicant-login-intro {
        min-height: 185px;
        padding: 20px 19px;
    }

    .applicant-intro-brand img {
        width: 48px;
        height: 48px;
    }

    .applicant-intro-brand-text strong {
        font-size: 12px;
    }

    .applicant-intro-brand-text span {
        font-size: 9px;
    }

    .applicant-intro-content {
        margin: 15px 0 3px;
    }

    .applicant-intro-content h2 {
        font-size: 19px;
    }

    .applicant-intro-content p {
        font-size: 10px;
    }

    .applicant-intro-label {
        font-size: 9px;
    }

    .applicant-login-panel {
        padding: 26px 21px;
    }

    .applicant-panel-heading h1 {
        font-size: 21px;
    }

    .applicant-panel-heading p {
        font-size: 11px;
    }

    .applicant-login-panel input {
        height: 45px;
    }

    .applicant-login-panel .login-button {
        min-height: 46px;
    }

    .applicant-security-note {
        font-size: 8px;
    }
}

/* تقليل الحركة */

@media (prefers-reduced-motion: reduce) {
    .applicant-login-wrapper {
        animation: none;
    }

    .applicant-login-panel *,
    .applicant-login-intro * {
        transition-duration: .01ms !important;
    }
}
/* جعل النص الإرشادي داخل حقل البريد على اليمين */
.applicant-login-panel input#email::placeholder {
    direction: rtl;
    text-align: right;
}
</style>

<section class="applicant-login-wrapper">

    <main class="applicant-login-layout">

        <!-- الجانب التعريفي -->

        <section class="applicant-login-intro">

            <div class="applicant-intro-brand">

                <img
                    src="<?= e(APP_URL) ?>/assets/images/logo-stu.png"
                    alt="شعار الجامعة التقنية الجنوبية"
                >

                <div class="applicant-intro-brand-text">

                    <strong>الجامعة التقنية الجنوبية</strong>

                    <span>Southern Technical University</span>

                </div>

            </div>

            <div class="applicant-intro-content">

                <div class="applicant-intro-label">
                    <span></span>
                    منصة براءات الاختراع
                </div>

                <h2>
                    بوابتك نحو الابتكار
                    <em>وحماية الإبداع</em>
                </h2>

                <p>
                    سجّل الدخول إلى حسابك الجامعي لمتابعة طلبات براءات الاختراع
                    وإدارة بياناتك وتقديم طلبات جديدة بكل سهولة وأمان.
                </p>

                <div class="applicant-intro-divider"></div>

            </div>

            <div class="applicant-intro-footer">

                منصة براءات الاختراع<br>
                الجامعة التقنية الجنوبية – العراق

            </div>

        </section>

        <!-- لوحة تسجيل الدخول -->

        <section class="applicant-login-panel">

            <div class="applicant-panel-heading">

                <span class="eyebrow">مرحباً بك مجدداً</span>

                <h1>تسجيل الدخول</h1>

                <p>
                    سجّل الدخول باستخدام بريدك الجامعي لمتابعة طلبات
                    براءات الاختراع أو تقديم طلب جديد.
                </p>

            </div>

            <?php if ($error !== ''): ?>

                <div class="login-error" role="alert">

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

            <form method="post" action="" autocomplete="on">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['login_csrf']) ?>"
                >

                <div class="form-group">

                    <label for="email">البريد الجامعي</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="name@stu.edu.iq"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        autocomplete="username"
                        maxlength="254"
                        required
                        autofocus
                        dir="ltr"
                    >

                </div>

                <div class="form-group">

                    <label for="password">كلمة المرور</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="أدخل كلمة المرور"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button class="login-button" type="submit">
                    تسجيل الدخول
                </button>

            </form>

            <div class="register-link">

                ليس لديك حساب؟

                <a href="<?= e(rtrim(APP_URL, '/') . '/register.php') ?>">
                    إنشاء حساب جديد
                </a>

            </div>

            <a
                class="applicant-back-link"
                href="<?= e(rtrim(APP_URL, '/') . '/') ?>"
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

                العودة إلى الموقع الرئيسي

            </a>

            <div class="applicant-security-note">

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

                تسجيل دخول آمن باستخدام البريد الجامعي

            </div>

        </section>

    </main>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
