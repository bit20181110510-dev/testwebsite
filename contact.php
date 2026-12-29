<?php

/* =========================================================
   INITIALIZATION
========================================================= */

if (session_status() !== PHP_SESSION_ACTIVE) {
    require_once __DIR__ . '/config/session.php';
}

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/staff-notify.php';

/* =========================================================
   LANGUAGE
========================================================= */

$supportedLanguages = ['ar', 'en'];

$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'ar');

if (!in_array($lang, $supportedLanguages, true)) {
    $lang = 'ar';
}

$_SESSION['lang'] = $lang;

$isArabic = ($lang === 'ar');
$dir = $isArabic ? 'rtl' : 'ltr';

/* =========================================================
   CONTACT INFORMATION
========================================================= */

$contactEmail = 'sc@stu.edu.iq';
$contactPhone = '07716621870';

$address = $isArabic
    ? 'طريق الزبير العام – البصرة – العراق – مقابل مدينة البصرة الرياضية'
    : 'Al-Zubair Main Road – Basra – Iraq – Opposite Basra Sports City';

/* =========================================================
   PROCESS CONTACT FORM
========================================================= */

if (isPostRequest()) {

    $name    = trim((string) ($_POST['name'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $phone   = trim((string) ($_POST['phone'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $csrf    = $_POST['csrf_token'] ?? null;

    $errorMessage = '';

    // CSRF protection
    if (!verifyCsrfToken($csrf)) {
        $errorMessage = $isArabic
            ? 'تعذر التحقق من الطلب. حدّث الصفحة وحاول مرة أخرى.'
            : 'Request verification failed. Please refresh the page and try again.';
    } elseif (!empty($_POST['website'] ?? '')) {
        // Ignore bot submissions without exposing internal details.
        $errorMessage = $isArabic
            ? 'تعذر إرسال الرسالة.'
            : 'Unable to submit the message.';
    } elseif ($name === '' || $email === '' || $subject === '' || $message === '') {
        $errorMessage = $isArabic
            ? 'يرجى ملء جميع الحقول المطلوبة.'
            : 'Please complete all required fields.';
    } elseif (
        mb_strlen($name, 'UTF-8') > 150 ||
        mb_strlen($email, 'UTF-8') > 190 ||
        mb_strlen($phone, 'UTF-8') > 30 ||
        mb_strlen($subject, 'UTF-8') > 200 ||
        mb_strlen($message, 'UTF-8') > 5000
    ) {
        $errorMessage = $isArabic
            ? 'تجاوز أحد الحقول الحد الأقصى المسموح به.'
            : 'One or more fields exceed the maximum allowed length.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = $isArabic
            ? 'يرجى إدخال بريد إلكتروني صحيح.'
            : 'Please enter a valid email address.';
    }

    if ($errorMessage === '') {
        try {
            if (!isset($pdo) || !($pdo instanceof PDO)) {
                throw new RuntimeException('PDO connection is not available.');
            }

            /*
             * Ensure the contact table exists in the database selected
             * by config/database.php before attempting to save a message.
             */
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS contact_messages (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    sender_name VARCHAR(150) NOT NULL,
                    sender_email VARCHAR(190) NOT NULL,
                    sender_phone VARCHAR(30) DEFAULT NULL,
                    subject VARCHAR(200) NOT NULL,
                    message TEXT NOT NULL,
                    status ENUM('new','in_progress','answered') NOT NULL DEFAULT 'new',
                    admin_reply TEXT DEFAULT NULL,
                    replied_by BIGINT UNSIGNED DEFAULT NULL,
                    replied_at DATETIME DEFAULT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_contact_status (status),
                    INDEX idx_contact_created (created_at),
                    INDEX idx_contact_email (sender_email)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $stmt = $pdo->prepare("
                INSERT INTO contact_messages
                    (sender_name, sender_email, sender_phone, subject, message, status)
                VALUES
                    (:sender_name, :sender_email, :sender_phone, :subject, :message, 'new')
            ");

            $stmt->execute([
                ':sender_name'  => $name,
                ':sender_email' => $email,
                ':sender_phone' => ($phone !== '' ? $phone : null),
                ':subject'      => $subject,
                ':message'      => $message,
            ]);

            /* إرسال تنبيه إلى حسابات الشؤون العلمية عبر نظام الجرس الحالي */
            try {
                $scientificStaff = $pdo->query(
                    "SELECT id FROM users
                     WHERE role = 'scientific' AND is_active = 1"
                )->fetchAll(PDO::FETCH_COLUMN);

                $notificationText = 'رسالة تواصل جديدة من ' . $name . ' — ' . $subject;

                foreach ($scientificStaff as $scientificUserId) {
                    staffNotifyUser($pdo, (int)$scientificUserId, null, $notificationText);
                }
            } catch (Throwable $notificationError) {
                /* لا نعتبر حفظ رسالة الزائر فاشلاً إذا تعذر إنشاء التنبيه */
                error_log('CONTACT_NOTIFICATION_ERROR: ' . $notificationError->getMessage());
            }

            unset($_SESSION['csrf_token']);

            $_SESSION['contact_flash'] = [
                'type' => 'success',
                'message' => $isArabic
                    ? 'تم استلام رسالتكم بنجاح، وستظهر لدى الشؤون العلمية لمتابعتها.'
                    : 'Your message has been received and is available to Scientific Affairs.',
            ];

        } catch (Throwable $e) {
            error_log(
                'CONTACT_FORM_ERROR: ' . $e->getMessage() .
                ' | File: ' . $e->getFile() .
                ' | Line: ' . $e->getLine()
            );

            $_SESSION['contact_flash'] = [
                'type' => 'error',
                'message' => $isArabic
                    ? 'تعذر حفظ الرسالة حالياً. يرجى المحاولة مرة أخرى.'
                    : 'The message could not be saved. Please try again.',
            ];
        }
    } else {
        $_SESSION['contact_flash'] = [
            'type' => 'error',
            'message' => $errorMessage,
        ];
    }

    header('Location: contact.php?lang=' . urlencode($lang));
    exit;
}

/* =========================================================
   FLASH MESSAGE
========================================================= */

$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

/* =========================================================
   PAGE TEXTS
========================================================= */

$contactTexts = [

    'page_title' => $isArabic ? 'تواصل معنا' : 'Contact Us',

    'page_subtitle' => $isArabic
        ? 'نسعد بتواصلكم واستفساراتكم، ويسرّنا استقبال رسائلكم وملاحظاتكم عبر الشؤون العلمية في الجامعة التقنية الجنوبية.'
        : 'We welcome your inquiries and feedback. The Scientific Affairs Department at Southern Technical University is pleased to receive your messages.',

    'department' => $isArabic ? 'الجهة المسؤولة' : 'Responsible Department',
    'department_name' => $isArabic ? 'قسم الشؤون العلمية' : 'Scientific Affairs Department',

    'email' => $isArabic ? 'البريد الإلكتروني' : 'Email Address',
    'phone' => $isArabic ? 'رقم الهاتف' : 'Phone Number',
    'address' => $isArabic ? 'العنوان' : 'Address',

    'form_title' => $isArabic ? 'أرسل لنا رسالة' : 'Send Us a Message',

    'form_subtitle' => $isArabic
        ? 'يرجى ملء الحقول أدناه وسيتولى فريق الشؤون العلمية متابعة رسالتكم.'
        : 'Please complete the fields below. Our Scientific Affairs team will review your message.',

    'name' => $isArabic ? 'الاسم الكامل' : 'Full Name',
    'email_field' => $isArabic ? 'البريد الإلكتروني' : 'Email Address',
    'phone_field' => $isArabic ? 'رقم الهاتف (اختياري)' : 'Phone Number (Optional)',
    'subject' => $isArabic ? 'موضوع الرسالة' : 'Message Subject',
    'message' => $isArabic ? 'نص الرسالة' : 'Message',

    'name_placeholder' => $isArabic ? 'أدخل اسمك الكامل' : 'Enter your full name',
    'email_placeholder' => 'example@email.com',
    'phone_placeholder' => $isArabic ? 'أدخل رقم هاتفك' : 'Enter your phone number',
    'subject_placeholder' => $isArabic ? 'اكتب موضوع الرسالة' : 'Enter message subject',
    'message_placeholder' => $isArabic ? 'اكتب رسالتك هنا...' : 'Write your message here...',

    'send' => $isArabic ? 'إرسال الرسالة' : 'Send Message',
    'required' => $isArabic ? 'الحقول المشار إليها مطلوبة' : 'Fields marked as required are mandatory',

    'help_title' => $isArabic ? 'هل تحتاج إلى مساعدة في استخدام المنصة؟' : 'Need Help Using the Platform?',

    'official' => $isArabic ? 'الجامعة التقنية الجنوبية' : 'Southern Technical University',

    'response_note' => $isArabic
        ? 'تُوجَّه جميع الرسائل المرسلة من هذه الصفحة إلى الشؤون العلمية حصراً.'
        : 'All messages submitted through this page are directed exclusively to Scientific Affairs.',
];

$instructionsUrl = APP_URL . '/instructions.php?lang=' . urlencode($lang);

$csrf = csrfToken();

require_once __DIR__ . '/includes/header.php';

?>

<main class="stu-contact-page" dir="<?= e($dir) ?>">

    <!-- HERO -->

    <section class="contact-hero">

        <div class="contact-hero-decoration contact-decoration-one"></div>
        <div class="contact-hero-decoration contact-decoration-two"></div>

        <div class="contact-hero-content">

            <div class="contact-hero-icon">
                <i class="fa-solid fa-headset"></i>
            </div>

            <div class="contact-kicker">
                <span></span>
                <?= e($contactTexts['official']) ?>
                <span></span>
            </div>

            <h1><?= e($contactTexts['page_title']) ?></h1>

            <div class="contact-title-line"></div>

            <p><?= e($contactTexts['page_subtitle']) ?></p>

        </div>

    </section>

    <section class="contact-content">

        <!-- CONTACT INFORMATION -->

        <div class="contact-section-heading">

            <span class="contact-section-label">
                <?= $isArabic ? 'معلومات التواصل' : 'CONTACT INFORMATION' ?>
            </span>

            <h2>
                <?= $isArabic ? 'نحن هنا للاستماع إليكم' : 'We Are Here to Hear You' ?>
            </h2>

            <p>
                <?= $isArabic
                    ? 'يمكنكم التواصل مع الشؤون العلمية عبر قنوات الاتصال الرسمية التالية.'
                    : 'You can contact Scientific Affairs through the following official channels.' ?>
            </p>

        </div>

        <div class="contact-info-grid">

            <article class="contact-info-card">

                <div class="contact-info-icon teal">
                    <i class="fa-solid fa-building-columns"></i>
                </div>

                <div class="contact-info-text">

                    <span><?= e($contactTexts['department']) ?></span>

                    <h3><?= e($contactTexts['department_name']) ?></h3>

                    <small><?= e($contactTexts['official']) ?></small>

                </div>

            </article>

            <article class="contact-info-card">

                <div class="contact-info-icon maroon">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div class="contact-info-text">

                    <span><?= e($contactTexts['email']) ?></span>

                    <h3 class="contact-ltr"><?= e($contactEmail) ?></h3>

                    <a href="mailto:<?= e($contactEmail) ?>">
                        <?= $isArabic ? 'إرسال بريد إلكتروني' : 'Send an Email' ?>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>

                </div>

            </article>

           

            <article class="contact-info-card contact-address-card">

                <div class="contact-info-icon maroon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div class="contact-info-text">

                    <span><?= e($contactTexts['address']) ?></span>

                    <h3><?= e($address) ?></h3>

                    <small><?= e($contactTexts['official']) ?></small>

                </div>

            </article>

        </div>

        <!-- MAIN CONTENT -->

        <div class="contact-main-grid">

            <!-- CONTACT FORM -->

            <section class="contact-form-card">

                <div class="contact-form-heading">

                    <div class="contact-form-heading-icon">
                        <i class="fa-regular fa-paper-plane"></i>
                    </div>

                    <div>
                        <h2><?= e($contactTexts['form_title']) ?></h2>
                        <p><?= e($contactTexts['form_subtitle']) ?></p>
                    </div>

                </div>

                <div class="contact-form-notice">

                    <i class="fa-solid fa-circle-info"></i>

                    <span><?= e($contactTexts['response_note']) ?></span>

                </div>

                <!-- SERVER RESPONSE -->

                <?php if ($flash): ?>

                    <div class="contact-alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">

                        <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>

                        <span><?= e($flash['message']) ?></span>

                    </div>

                <?php endif; ?>

                <form action="" method="post" class="stu-contact-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($csrf) ?>"
                    >

                    <!-- Honeypot -->
                    <div class="contact-honeypot" aria-hidden="true">
                        <label for="contact_website">Website</label>
                        <input
                            type="text"
                            id="contact_website"
                            name="website"
                            tabindex="-1"
                            autocomplete="off"
                        >
                    </div>

                    <div class="contact-form-row">

                        <div class="contact-field">

                            <label for="contact_name">
                                <?= e($contactTexts['name']) ?>
                                <span>*</span>
                            </label>

                            <div class="contact-input-wrap">

                                <i class="fa-regular fa-user"></i>

                                <input
                                    type="text"
                                    id="contact_name"
                                    name="name"
                                    placeholder="<?= e($contactTexts['name_placeholder']) ?>"
                                    maxlength="150"
                                    autocomplete="name"
                                    required
                                >

                            </div>

                        </div>

                        <div class="contact-field">

                            <label for="contact_email">
                                <?= e($contactTexts['email_field']) ?>
                                <span>*</span>
                            </label>

                            <div class="contact-input-wrap">

                                <i class="fa-regular fa-envelope"></i>

                                <input
                                    type="email"
                                    id="contact_email"
                                    name="email"
                                    placeholder="<?= e($contactTexts['email_placeholder']) ?>"
                                    maxlength="190"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                        </div>

                    </div>

                    <div class="contact-form-row">

                        <div class="contact-field">

                            <label for="contact_phone">
                                <?= e($contactTexts['phone_field']) ?>
                            </label>

                            <div class="contact-input-wrap">

                                <i class="fa-solid fa-phone"></i>

                                <input
                                    type="tel"
                                    id="contact_phone"
                                    name="phone"
                                    placeholder="<?= e($contactTexts['phone_placeholder']) ?>"
                                    maxlength="30"
                                    autocomplete="tel"
                                >

                            </div>

                        </div>

                        <div class="contact-field">

                            <label for="contact_subject">
                                <?= e($contactTexts['subject']) ?>
                                <span>*</span>
                            </label>

                            <div class="contact-input-wrap">

                                <i class="fa-solid fa-tag"></i>

                                <input
                                    type="text"
                                    id="contact_subject"
                                    name="subject"
                                    placeholder="<?= e($contactTexts['subject_placeholder']) ?>"
                                    maxlength="200"
                                    required
                                >

                            </div>

                        </div>

                    </div>

                    <div class="contact-field">

                        <label for="contact_message">
                            <?= e($contactTexts['message']) ?>
                            <span>*</span>
                        </label>

                        <div class="contact-input-wrap contact-textarea-wrap">

                            <i class="fa-regular fa-comment-dots"></i>

                            <textarea
                                id="contact_message"
                                name="message"
                                rows="6"
                                maxlength="5000"
                                placeholder="<?= e($contactTexts['message_placeholder']) ?>"
                                required
                            ></textarea>

                        </div>

                    </div>

                    <div class="contact-form-footer">

                        <small>
                            <i class="fa-solid fa-asterisk"></i>
                            <?= e($contactTexts['required']) ?>
                        </small>

                        <button type="submit">

                            <i class="fa-regular fa-paper-plane"></i>

                            <?= e($contactTexts['send']) ?>

                        </button>

                    </div>

                </form>

            </section>

            <!-- SIDE PANEL -->

            <aside class="contact-side-panel">

                <div class="contact-side-top">

                    <div class="contact-side-icon">
                        <i class="fa-solid fa-comments"></i>
                    </div>

                    <span>
                        <?= $isArabic ? 'نرحب بتواصلكم' : 'WE WELCOME YOUR MESSAGES' ?>
                    </span>

                    <h2>
                        <?= $isArabic
                            ? 'رأيكم واستفساراتكم محل اهتمامنا'
                            : 'Your Feedback Matters to Us' ?>
                    </h2>

                    <p>
                        <?= $isArabic
                            ? 'يعمل فريق الشؤون العلمية على متابعة المراسلات والاستفسارات المتعلقة بمنصة براءات الاختراع.'
                            : 'The Scientific Affairs team follows up on inquiries and correspondence related to the Patent Platform.' ?>
                    </p>

                </div>

                <div class="contact-side-divider"></div>

                <div class="contact-side-detail">

                    <i class="fa-solid fa-shield-halved"></i>

                    <div>

                        <strong>
                            <?= $isArabic ? 'قناة تواصل رسمية' : 'Official Communication Channel' ?>
                        </strong>

                        <p>
                            <?= $isArabic
                                ? 'تصل جميع الرسائل إلى الجهة المختصة في الشؤون العلمية.'
                                : 'All messages are directed to the responsible Scientific Affairs department.' ?>
                        </p>

                    </div>

                </div>

                <div class="contact-side-detail">

                    <i class="fa-solid fa-circle-question"></i>

                    <div>

                        <strong>
                            <?= $isArabic ? 'تحتاج إلى إرشادات؟' : 'Need Guidance?' ?>
                        </strong>

                        <p>
                            <?= $isArabic
                                ? 'اطلع على التعليمات لمعرفة خطوات استخدام المنصة وتقديم الطلبات.'
                                : 'Review the instructions to learn how to use the platform and submit applications.' ?>
                        </p>

                        <a href="<?= e($instructionsUrl) ?>">

                            <?= $isArabic ? 'الاطلاع على التعليمات' : 'View Instructions' ?>

                            <i class="fa-solid fa-arrow-left"></i>

                        </a>

                    </div>

                </div>

            </aside>

        </div>

        <div class="contact-bottom-note">

            <i class="fa-solid fa-landmark"></i>

            <span><?= e($contactTexts['official']) ?></span>

            <span class="contact-bottom-separator"></span>

            <span><?= $isArabic ? 'الشؤون العلمية' : 'Scientific Affairs' ?></span>

        </div>

    </section>

</main>

<style>

.stu-contact-page {
    --contact-teal: #026070;
    --contact-dark: #014650;
    --contact-maroon: #800000;
    --contact-gold: #c7a45b;
    --contact-text: #26383d;
    --contact-muted: #78868a;
    --contact-border: #e8edef;

    direction: <?= $isArabic ? 'rtl' : 'ltr' ?>;
    background: #fff;
    color: var(--contact-text);
    font-family: 'Cairo', sans-serif;
    padding-bottom: 55px;
}

.stu-contact-page * {
    box-sizing: border-box;
}

.stu-contact-page a {
    text-decoration: none;
}

/* HERO */

.contact-hero {
    max-width: 1180px;
    min-height: 285px;
    margin: 35px auto 0;
    padding: 42px 30px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    border: 1px solid #e8eeee;
    border-radius: 20px;
    background: linear-gradient(125deg, #f5fafa, #fff 52%, #faf6f6);
    isolation: isolate;
}

.contact-hero-decoration {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: -1;
}

.contact-decoration-one {
    width: 260px;
    height: 260px;
    top: -155px;
    right: -65px;
    border: 35px solid rgba(2, 96, 112, .045);
}

.contact-decoration-two {
    width: 220px;
    height: 220px;
    bottom: -155px;
    left: -65px;
    border: 30px solid rgba(128, 0, 0, .045);
}

.contact-hero-content {
    max-width: 760px;
    animation: contactHeroEnter .8s ease both;
}

.contact-hero-icon {
    width: 55px;
    height: 55px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    color: var(--contact-teal);
    background: #e9f4f4;
    font-size: 22px;
    box-shadow: 0 8px 20px rgba(2, 96, 112, .08);
}

.contact-kicker {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: var(--contact-maroon);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 8px;
}

.contact-kicker span {
    width: 22px;
    height: 2px;
    background: var(--contact-gold);
    border-radius: 5px;
}

.contact-hero h1 {
    margin: 0;
    color: var(--contact-dark);
    font-size: clamp(27px, 4vw, 39px);
    font-weight: 900;
    line-height: 1.5;
}

.contact-title-line {
    width: 58px;
    height: 3px;
    border-radius: 5px;
    background: linear-gradient(90deg, var(--contact-teal), var(--contact-gold));
    margin: 10px auto 12px;
}

.contact-hero-content > p {
    color: #68787c;
    font-size: 14px;
    line-height: 2;
    margin: 0 auto;
}

/* CONTENT */

.contact-content {
    max-width: 1180px;
    margin: 0 auto;
    padding: 55px 20px 0;
}

.contact-section-heading {
    text-align: center;
    margin-bottom: 28px;
}

.contact-section-label {
    color: var(--contact-maroon);
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 1.2px;
}

.contact-section-heading h2 {
    color: var(--contact-dark);
    font-size: 25px;
    font-weight: 900;
    margin: 8px 0 5px;
}

.contact-section-heading p {
    color: var(--contact-muted);
    font-size: 13px;
    margin: 0;
    line-height: 1.9;
}

/* INFORMATION CARDS */

.contact-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 48px;
}

.contact-info-card {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 21px;
    background: #fff;
    border: 1px solid var(--contact-border);
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(25, 55, 60, .035);
    transition: .25s ease;
}

.contact-info-card:hover {
    transform: translateY(-4px);
    border-color: rgba(2, 96, 112, .22);
    box-shadow: 0 12px 28px rgba(25, 55, 60, .08);
}

.contact-info-icon {
    flex: 0 0 53px;
    width: 53px;
    height: 53px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 20px;
}

.contact-info-icon.teal {
    color: var(--contact-teal);
    background: #eaf4f4;
}

.contact-info-icon.maroon {
    color: var(--contact-maroon);
    background: #f8eeee;
}

.contact-info-text {
    min-width: 0;
}

.contact-info-text > span {
    color: #879397;
    font-size: 11px;
    font-weight: 700;
}

.contact-info-text h3 {
    color: var(--contact-dark);
    font-size: 15px;
    font-weight: 800;
    line-height: 1.8;
    margin: 3px 0;
    overflow-wrap: anywhere;
}

.contact-info-text small {
    color: #929da0;
    font-size: 11px;
    line-height: 1.8;
}

.contact-info-text a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 4px;
    color: var(--contact-teal);
    font-size: 11px;
    font-weight: 800;
}

.contact-info-text a:hover {
    color: var(--contact-maroon);
}

.contact-ltr {
    direction: ltr;
    text-align: <?= $isArabic ? 'right' : 'left' ?>;
    unicode-bidi: plaintext;
}

/* MAIN GRID */

.contact-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) minmax(270px, .85fr);
    gap: 22px;
    align-items: stretch;
}

.contact-form-card {
    padding: 28px;
    background: #fff;
    border: 1px solid var(--contact-border);
    border-radius: 17px;
    box-shadow: 0 8px 30px rgba(25, 55, 60, .045);
}

.contact-form-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}

.contact-form-heading-icon {
    flex: 0 0 48px;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    color: #fff;
    background: var(--contact-teal);
    font-size: 19px;
}

.contact-form-heading h2 {
    color: var(--contact-dark);
    font-size: 21px;
    font-weight: 900;
    margin: 0 0 3px;
}

.contact-form-heading p {
    color: var(--contact-muted);
    font-size: 11px;
    line-height: 1.8;
    margin: 0;
}

.contact-form-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    margin-bottom: 23px;
    border: 1px solid #dcebec;
    border-radius: 10px;
    color: var(--contact-teal);
    background: #f3f9f9;
    font-size: 11px;
    line-height: 1.9;
}

.contact-form-notice i {
    margin-top: 4px;
}

/* ALERTS */

.contact-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 14px 16px;
    margin-bottom: 20px;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.9;
}

.contact-alert.success {
    color: #17633c;
    background: #edf8f1;
    border: 1px solid #ccebd6;
}

.contact-alert.error {
    color: #922b2b;
    background: #fff1f1;
    border: 1px solid #f2d0d0;
}

.contact-alert i {
    margin-top: 4px;
}

/* FORM */

.contact-form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.contact-field {
    margin-bottom: 17px;
}

.contact-field label {
    display: block;
    margin-bottom: 8px;
    color: #34484d;
    font-size: 12px;
    font-weight: 800;
}

.contact-field label span {
    color: var(--contact-maroon);
}

.contact-input-wrap {
    position: relative;
}

.contact-input-wrap > i {
    position: absolute;
    top: 50%;
    <?= $isArabic ? 'right' : 'left' ?>: 15px;
    transform: translateY(-50%);
    color: #91a0a3;
    font-size: 14px;
    pointer-events: none;
}

.contact-input-wrap input,
.contact-input-wrap textarea {
    width: 100%;
    border: 1px solid #e2e9eb;
    border-radius: 10px;
    background: #fbfcfc;
    color: var(--contact-text);
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .2s ease;
}

.contact-input-wrap input {
    height: 48px;
    padding: 0 42px 0 13px;
}

.contact-input-wrap textarea {
    min-height: 145px;
    resize: vertical;
    padding: 14px 42px 14px 13px;
    line-height: 1.9;
}

.contact-textarea-wrap > i {
    top: 20px;
    transform: none;
}

.contact-input-wrap input:focus,
.contact-input-wrap textarea:focus {
    background: #fff;
    border-color: var(--contact-teal);
    box-shadow: 0 0 0 3px rgba(2, 96, 112, .08);
}

.contact-input-wrap input::placeholder,
.contact-input-wrap textarea::placeholder {
    color: #aab4b6;
}

.contact-form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 5px;
}

.contact-form-footer small {
    color: #929da0;
    font-size: 10px;
}

.contact-form-footer small i {
    color: var(--contact-maroon);
    font-size: 8px;
}

.contact-form-footer button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 46px;
    padding: 0 23px;
    border: 0;
    border-radius: 9px;
    color: #fff;
    background: var(--contact-teal);
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.contact-form-footer button:hover {
    background: var(--contact-dark);
    transform: translateY(-2px);
}

.contact-honeypot {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
}

/* SIDE PANEL */

.contact-side-panel {
    display: flex;
    flex-direction: column;
    padding: 27px;
    border-radius: 17px;
    color: #fff;
    background: linear-gradient(145deg, #014650, #026070 70%, #075260);
    box-shadow: 0 12px 30px rgba(1, 70, 80, .13);
    overflow: hidden;
    position: relative;
    isolation: isolate;
}

.contact-side-panel::before {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    top: -130px;
    left: -90px;
    border: 30px solid rgba(255,255,255,.045);
    border-radius: 50%;
    z-index: -1;
}

.contact-side-top {
    text-align: center;
    padding: 5px 0 15px;
}

.contact-side-icon {
    width: 57px;
    height: 57px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border-radius: 17px;
    color: #fff;
    background: rgba(255,255,255,.12);
    font-size: 23px;
}

.contact-side-top > span {
    color: #d8c18c;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1px;
}

.contact-side-top h2 {
    color: #fff;
    font-size: 21px;
    font-weight: 900;
    line-height: 1.7;
    margin: 10px 0;
}

.contact-side-top p {
    color: rgba(255,255,255,.72);
    font-size: 11px;
    line-height: 2;
    margin: 0;
}

.contact-side-divider {
    height: 1px;
    background: rgba(255,255,255,.15);
    margin: 12px 0 20px;
}

.contact-side-detail {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 21px;
}

.contact-side-detail > i {
    flex: 0 0 35px;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    color: #e4c98e;
    background: rgba(255,255,255,.10);
    font-size: 14px;
}

.contact-side-detail strong {
    display: block;
    color: #fff;
    font-size: 12px;
    margin-bottom: 4px;
}

.contact-side-detail p {
    color: rgba(255,255,255,.7);
    font-size: 10px;
    line-height: 1.9;
    margin: 0;
}

.contact-side-detail a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 9px;
    color: #e4c98e;
    font-size: 11px;
    font-weight: 800;
}

.contact-side-detail a:hover {
    color: #fff;
}

/* BOTTOM */

.contact-bottom-note {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 45px;
    padding-top: 22px;
    border-top: 1px solid #edf0f1;
    color: #879397;
    font-size: 11px;
    font-weight: 700;
}

.contact-bottom-note > i {
    color: var(--contact-teal);
}

.contact-bottom-separator {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--contact-gold);
}

/* RESPONSIVE */

@keyframes contactHeroEnter {
    from {
        opacity: 0;
        transform: translateY(13px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 850px) {

    .contact-main-grid {
        grid-template-columns: 1fr;
    }

    .contact-side-panel {
        min-height: auto;
    }

}

@media (max-width: 600px) {

    .contact-hero {
        min-height: 260px;
        margin: 18px 12px 0;
        padding: 30px 20px;
        border-radius: 15px;
    }

    .contact-content {
        padding: 40px 13px 0;
    }

    .contact-section-heading h2 {
        font-size: 21px;
    }

    .contact-info-grid {
        grid-template-columns: 1fr;
        gap: 11px;
        margin-bottom: 35px;
    }

    .contact-info-card {
        padding: 16px;
    }

    .contact-form-card {
        padding: 20px 15px;
    }

    .contact-form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .contact-form-heading h2 {
        font-size: 18px;
    }

    .contact-form-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .contact-form-footer button {
        width: 100%;
    }

    .contact-side-panel {
        padding: 23px 19px;
    }

    .contact-bottom-note {
        margin-top: 30px;
        font-size: 10px;
    }

}

@media (prefers-reduced-motion: reduce) {

    .contact-hero-content {
        animation: none;
    }

    .contact-info-card {
        transition: none;
    }

}
/* Address card: centered in the page */

.contact-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.contact-info-card.contact-address-card {
    grid-column: 1 / 3 !important;
    width: 50% !important;
    margin-left: auto !important;
    margin-right: auto !important;
    justify-self: center !important;
}

@media (max-width: 600px) {
    .contact-info-card.contact-address-card {
        grid-column: 1 !important;
        width: 100% !important;
    }
}
.stu-contact-page input[name="phone"] {
    direction: rtl;
    text-align: right;
}

.stu-contact-page input[name="phone"]::placeholder {
    text-align: right;
    direction: rtl;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
