<?php
declare(strict_types=1);

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/email-verification.php';

$error = '';
$fullName = '';
$email = '';

if (!isset($_SESSION['register_csrf'])) {
    $_SESSION['register_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (
        !isset($_SESSION['register_csrf']) ||
        !hash_equals($_SESSION['register_csrf'], $csrfToken)
    ) {
        $error = 'انتهت صلاحية الطلب. حدّث الصفحة وحاول مرة أخرى.';
    } elseif (
        $fullName === '' ||
        $email === '' ||
        $password === '' ||
        $confirmPassword === ''
    ) {
        $error = 'يرجى ملء جميع الحقول.';
    } elseif (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 150) {
        $error = 'يجب أن يكون الاسم الكامل بين 3 و150 حرفاً.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'يرجى إدخال بريد إلكتروني صحيح.';
    } elseif (!isAllowedUniversityEmail($email)) {
        $error = 'التسجيل متاح باستخدام البريد الجامعي المنتهي بـ ' . allowedDomainLabel() . ' فقط.';
    } elseif (strlen($password) < 8) {
        $error = 'يجب ألا تقل كلمة المرور عن 8 أحرف.';
    } elseif ($password !== $confirmPassword) {
        $error = 'كلمتا المرور غير متطابقتين.';
    } else {
        try {
            $pdo->beginTransaction();

            $check = $pdo->prepare(
                'SELECT id, email_verified_at
                 FROM users
                 WHERE email = :email
                 LIMIT 1
                 FOR UPDATE'
            );

            $check->execute(['email' => $email]);
            $existingUser = $check->fetch(PDO::FETCH_ASSOC);

            if ($existingUser && $existingUser['email_verified_at'] !== null) {
                $pdo->rollBack();
                $error = 'هذا البريد مسجل مسبقاً. يرجى تسجيل الدخول.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                if ($existingUser) {
                    // حساب سابق لم يُفعَّل بعد: تحديث بياناته وإرسال رمز جديد.
                    $updateUser = $pdo->prepare(
                        'UPDATE users
                         SET full_name = :full_name,
                             password_hash = :password_hash
                         WHERE id = :id
                           AND email_verified_at IS NULL'
                    );

                    $updateUser->execute([
                        'full_name' => $fullName,
                        'password_hash' => $passwordHash,
                        'id' => (int) $existingUser['id'],
                    ]);
                } else {
                    // إنشاء حساب جديد غير مفعّل حتى يتم التحقق من البريد.
                    $insertUser = $pdo->prepare(
                        'INSERT INTO users
                            (full_name, email, password_hash, role, is_active, email_verified_at)
                         VALUES
                            (:full_name, :email, :password_hash, :role, 0, NULL)'
                    );

                    $insertUser->execute([
                        'full_name' => $fullName,
                        'email' => $email,
                        'password_hash' => $passwordHash,
                        'role' => 'applicant',
                    ]);
                }

                $pdo->commit();

                // إرسال رمز التحقق إلى البريد الجامعي.
                $sendResult = issueVerificationCode($pdo, $email, $fullName);

                $_SESSION['pending_verification_email'] = $email;
                $_SESSION['verify_flash'] = $sendResult['ok']
                    ? ['type' => 'success', 'text' => 'تم إرسال رمز التحقق إلى بريدك الجامعي. تحقق من صندوق الوارد أو البريد غير المرغوب (Spam).']
                    : ['type' => 'error', 'text' => $sendResult['error']];

                unset($_SESSION['register_csrf']);

                redirect('verify-email.php');
                exit;
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Registration error: ' . $exception->getMessage());

            $error = 'حدث خطأ أثناء إنشاء الحساب. حاول مرة أخرى.';
        }
    }
}

$pageTitle = 'إنشاء حساب جديد';
require_once __DIR__ . '/includes/header.php';
?>

<style>
.register-page {
    max-width: 560px;
    margin: 35px auto;
    padding: 30px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 28px rgba(0, 0, 0, .08);
    direction: rtl;
    font-family: "Cairo", "Tahoma", sans-serif;
}

.register-page h1 {
    margin: 0 0 10px;
    color: #026070;
    text-align: center;
    font-size: 27px;
}

.register-intro {
    color: #666;
    text-align: center;
    line-height: 1.9;
    margin-bottom: 24px;
}

.register-page .field {
    margin-bottom: 17px;
}

.register-page label {
    display: block;
    margin-bottom: 7px;
    font-weight: 700;
    color: #333;
}

.register-page input {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 13px;
    border: 1px solid #d8dfe2;
    border-radius: 9px;
    font-size: 15px;
    outline: none;
    background: #fff;
}

.register-page input:focus {
    border-color: #026070;
    box-shadow: 0 0 0 3px rgba(2, 96, 112, .10);
}

.register-page .submit-btn {
    width: 100%;
    border: 0;
    border-radius: 9px;
    padding: 13px;
    background: #026070;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
}

.register-page .submit-btn:hover {
    background: #014b58;
}

.register-error {
    background: #fff0f0;
    border: 1px solid #f1caca;
    color: #a32222;
    border-radius: 9px;
    padding: 12px;
    margin-bottom: 18px;
    line-height: 1.8;
}

.register-note {
    margin-top: 18px;
    color: #666;
    font-size: 13px;
    line-height: 1.9;
}

.register-login {
    text-align: center;
    margin-top: 20px;
}

.register-login a {
    color: #026070;
    font-weight: 700;
}
</style>

<section class="register-page">
    <h1>إنشاء حساب جديد</h1>

    <p class="register-intro">
        أنشئ حسابك باستخدام بريدك الجامعي لتتمكن من تسجيل الدخول
        وتقديم طلب براءة الاختراع.
    </p>

    <?php if ($error !== ''): ?>
        <div class="register-error" role="alert">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="register.php" autocomplete="on">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($_SESSION['register_csrf']) ?>"
        >

        <div class="field">
            <label for="full_name">الاسم الكامل</label>
            <input
                id="full_name"
                name="full_name"
                type="text"
                maxlength="150"
                autocomplete="name"
                value="<?= e($fullName) ?>"
                required
            >
        </div>

        <div class="field">
            <label for="email">البريد الجامعي</label>
            <input
                id="email"
                name="email"
                type="email"
                maxlength="254"
                autocomplete="email"
                placeholder="name@<?= e(UNIVERSITY_EMAIL_DOMAIN) ?>"
                pattern="[A-Za-z0-9._%+\-]+@([A-Za-z0-9\-]+\.)*<?= e(preg_quote(UNIVERSITY_EMAIL_DOMAIN)) ?>"
                title="يجب أن ينتهي البريد بـ <?= e(allowedDomainLabel()) ?>"
                value="<?= e($email) ?>"
                required
            >
        </div>

        <div class="field">
            <label for="password">كلمة المرور</label>
            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="field">
            <label for="confirm_password">تأكيد كلمة المرور</label>
            <input
                id="confirm_password"
                name="confirm_password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <button class="submit-btn" type="submit">
            إنشاء الحساب
        </button>
    </form>

    <p class="register-note">
        بعد الضغط على «إنشاء الحساب» سيصلك رمز تحقق من 6 أرقام على
        بريدك الجامعي (<?= e(allowedDomainLabel()) ?>)، أدخله لتفعيل الحساب.
    </p>

    <div class="register-login">
        لديك حساب بالفعل؟
        <a href="login.php">تسجيل الدخول</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
