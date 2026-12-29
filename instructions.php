<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';

$supportedLanguages = ['ar', 'en'];

if (isset($_GET['lang']) && is_string($_GET['lang']) && in_array($_GET['lang'], $supportedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'ar';
$lang = in_array($lang, $supportedLanguages, true) ? $lang : 'ar';
$isArabic = ($lang === 'ar');
$dir = $isArabic ? 'rtl' : 'ltr';

$pageTitle = $isArabic
    ? 'تعليمات استخدام المنصة وتقديم الطلبات'
    : 'Platform Usage and Submission Instructions';

require_once __DIR__ . '/includes/header.php';

$txt = [
    'eyebrow' => $isArabic ? 'دليل المستخدم' : 'USER GUIDE',
    'title' => $isArabic ? 'تعليمات استخدام المنصة' : 'Platform Usage Instructions',
    'intro' => $isArabic
        ? 'يوضح هذا الدليل خطوات إنشاء الحساب وتقديم طلب براءة الاختراع ومتابعة مراحل مراجعته داخل منصة الجامعة التقنية الجنوبية.'
        : 'This guide explains how to create an account, submit a patent application, and follow its review stages through the Southern Technical University platform.',
    'start' => $isArabic ? 'البدء بتقديم طلب' : 'Start an Application',
    'account_title' => $isArabic ? 'أولاً: إنشاء الحساب وتسجيل الدخول' : '1. Create an Account and Sign In',
    'account_items' => $isArabic ? [
        'افتح صفحة تسجيل الحساب من واجهة المنصة.',
        'أدخل بياناتك الشخصية والبريد الإلكتروني الجامعي بصورة صحيحة.',
        'أكمل خطوة التحقق من البريد الإلكتروني باستخدام رمز التحقق المرسل إليك.',
        'بعد إتمام التحقق، سجّل الدخول إلى حسابك للانتقال إلى خدمات التقديم.'
    ] : [
        'Open the account registration page from the platform interface.',
        'Enter your personal details and university email address accurately.',
        'Verify your email address using the verification code sent to you.',
        'After verification, sign in to access the submission services.'
    ],
    'form_title' => $isArabic ? 'ثانياً: تعبئة استمارة طلب البراءة' : '2. Complete the Patent Application Form',
    'form_items' => $isArabic ? [
        'اختر خدمة تقديم براءة اختراع من القائمة الرئيسية.',
        'أدخل اسم المؤلف / المخترع وبيانات الاتصال المطلوبة.',
        'أدخل عنوان البراءة ورقمها والجهة المانحة وتاريخ الإصدار، بحسب الحقول المتاحة.',
        'حدد التشكيل والقسم والتصنيف ونوع البراءة من القوائم المخصصة.',
        'اكتب وصفاً واضحاً للطلب وأكمل جميع الحقول الإلزامية.',
        'أرفق ملف الطلب بالصيغة والحجم اللذين تسمح بهما الاستمارة.',
        'راجع البيانات والمرفق قبل الضغط على زر إرسال الطلب.'
    ] : [
        'Choose Submit a Patent from the main navigation menu.',
        'Enter the author/inventor name and the required contact details.',
        'Provide the patent title, number, granting authority, and issue date where applicable.',
        'Select the formation, department, category, and patent type from the available lists.',
        'Write a clear description and complete all required fields.',
        'Attach the application file in a format and size accepted by the form.',
        'Review all information and the attachment before submitting the application.'
    ],
    'tracking_title' => $isArabic ? 'ثالثاً: متابعة حالة الطلب' : '3. Track Your Application',
    'tracking_items' => $isArabic ? [
        'بعد إرسال الطلب، يمكنك متابعة حالته من خلال حسابك في المنصة.',
        'تظهر حالة الطلب وفق المرحلة التي وصل إليها أثناء التدقيق والمراجعة.',
        'قد تظهر ملاحظات أو طلبات استكمال؛ لذلك يُرجى متابعة الحساب والبريد الإلكتروني المسجل.'
    ] : [
        'After submission, you can follow the application status through your account.',
        'The displayed status reflects the stage reached during checking and review.',
        'Comments or requests for additional information may be provided; check your account and registered email regularly.'
    ],
    'workflow_title' => $isArabic ? 'رابعاً: مراحل معالجة الطلب' : '4. Application Processing Stages',
    'workflow' => $isArabic ? [
        ['title' => 'إرسال الطلب', 'desc' => 'يُسجل الطلب في المنصة بعد إكمال الاستمارة وإرسالها.'],
        ['title' => 'تدقيق التشكيل', 'desc' => 'يتولى مسؤول التشكيل المعني مراجعة البيانات والمرفقات الأولية.'],
        ['title' => 'الإحالة إلى الشؤون العلمية', 'desc' => 'بعد تدقيق التشكيل، يُحال الطلب إلى الشؤون العلمية لاستكمال المراجعة.'],
        ['title' => 'القرار النهائي', 'desc' => 'تتولى الشؤون العلمية اتخاذ قرار الموافقة أو الرفض وفق الإجراءات المعتمدة.'],
        ['title' => 'النشر', 'desc' => 'تظهر البراءة في الواجهة العامة بعد الموافقة النهائية وإكمال إجراء النشر.']
    ] : [
        ['title' => 'Application Submission', 'desc' => 'The application is recorded after the form is completed and submitted.'],
        ['title' => 'Formation Review', 'desc' => 'The relevant formation administrator checks the submitted details and initial attachments.'],
        ['title' => 'Referral to Scientific Affairs', 'desc' => 'After the formation review, the application is forwarded to Scientific Affairs.'],
        ['title' => 'Final Decision', 'desc' => 'Scientific Affairs makes the approval or rejection decision through the established process.'],
        ['title' => 'Publication', 'desc' => 'The patent appears on the public platform after final approval and completion of publication.']
    ],
    'notes_title' => $isArabic ? 'تنبيهات مهمة' : 'Important Reminders',
    'notes' => $isArabic ? [
        'تأكد من صحة البريد الإلكتروني ورقم الهاتف قبل إرسال الطلب.',
        'استخدم حسابك الشخصي ولا تشارك كلمة المرور أو رمز التحقق مع أي شخص.',
        'تأكد من وضوح الملفات المرفقة ورفع الملف الصحيح قبل الإرسال.',
        'لا ترسل طلباً مكرراً للموضوع نفسه؛ تابع الطلب المسجل من حسابك.',
        'إرسال الطلب لا يعني نشره مباشرة؛ إذ يمر بمراحل التدقيق والمراجعة والموافقة.'
    ] : [
        'Make sure your email address and phone number are correct before submitting.',
        'Use your own account and do not share your password or verification code.',
        'Ensure that attachments are readable and that the correct file is uploaded.',
        'Avoid submitting duplicate applications for the same subject; follow the existing application in your account.',
        'Submission does not mean immediate publication; the application must pass the review and approval stages.'
    ],
    'help' => $isArabic ? 'للبدء بتقديم طلبك، انتقل إلى صفحة تقديم براءة الاختراع بعد تسجيل الدخول والتحقق من بريدك الإلكتروني.' : 'To begin, sign in, verify your email address, and open the patent submission page.',
    'submit' => $isArabic ? 'الانتقال إلى تقديم طلب' : 'Go to Patent Submission',
];
?>

<main class="stu-instructions" dir="<?= e($dir) ?>">
    <section class="sti-hero">
        <div class="sti-hero-icon"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></div>
        <div class="sti-eyebrow"><?= e($txt['eyebrow']) ?></div>
        <h1><?= e($txt['title']) ?></h1>
        <p><?= e($txt['intro']) ?></p>
        <a class="sti-main-button" href="<?= e(APP_URL) ?>/submit-patent.php?lang=<?= e($lang) ?>">
            <i class="fa-solid fa-file-circle-plus" aria-hidden="true"></i>
            <?= e($txt['start']) ?>
        </a>
    </section>

    <div class="sti-layout">
        <section class="sti-card">
            <div class="sti-card-heading"><span class="sti-number">01</span><h2><?= e($txt['account_title']) ?></h2></div>
            <ol><?php foreach ($txt['account_items'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ol>
        </section>

        <section class="sti-card">
            <div class="sti-card-heading"><span class="sti-number">02</span><h2><?= e($txt['form_title']) ?></h2></div>
            <ol><?php foreach ($txt['form_items'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ol>
        </section>

        <section class="sti-card">
            <div class="sti-card-heading"><span class="sti-number">03</span><h2><?= e($txt['tracking_title']) ?></h2></div>
            <ol><?php foreach ($txt['tracking_items'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ol>
        </section>

        <section class="sti-card sti-workflow-card">
            <div class="sti-card-heading"><span class="sti-number">04</span><h2><?= e($txt['workflow_title']) ?></h2></div>
            <div class="sti-workflow">
                <?php foreach ($txt['workflow'] as $index => $step): ?>
                    <div class="sti-step">
                        <span class="sti-step-number"><?= (int) ($index + 1) ?></span>
                        <div><h3><?= e($step['title']) ?></h3><p><?= e($step['desc']) ?></p></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="sti-card sti-notes-card">
            <div class="sti-card-heading"><span class="sti-warning-icon"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i></span><h2><?= e($txt['notes_title']) ?></h2></div>
            <ul><?php foreach ($txt['notes'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
        </section>

        <section class="sti-bottom-cta">
            <p><?= e($txt['help']) ?></p>
            <a class="sti-main-button" href="<?= e(APP_URL) ?>/submit-patent.php?lang=<?= e($lang) ?>">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <?= e($txt['submit']) ?>
            </a>
        </section>
    </div>
</main>

<style>
.stu-instructions{--sti-teal:#026070;--sti-teal-dark:#014650;--sti-maroon:#800000;--sti-ink:#263f45;--sti-muted:#718489;--sti-line:#e5edef;width:100%;max-width:1180px;margin:0 auto;padding:38px 22px 64px;box-sizing:border-box;color:var(--sti-ink);font-family:'Cairo',Tahoma,Arial,sans-serif}
.stu-instructions *{box-sizing:border-box}
.sti-hero{position:relative;overflow:hidden;padding:42px 30px 38px;text-align:center;background:linear-gradient(135deg,#f2f8f8 0%,#fff 62%,#f8f3f3 100%);border:1px solid #e4eeee;border-radius:20px}
.sti-hero:before,.sti-hero:after{position:absolute;content:"";width:190px;height:190px;border:1px solid rgba(2,96,112,.09);border-radius:50%;pointer-events:none}
.sti-hero:before{top:-115px;inset-inline-start:-70px}.sti-hero:after{bottom:-135px;inset-inline-end:-60px}
.sti-hero-icon{display:flex;align-items:center;justify-content:center;width:64px;height:64px;margin:0 auto 13px;color:#fff;background:linear-gradient(135deg,var(--sti-teal),var(--sti-teal-dark));border-radius:18px;box-shadow:0 9px 22px rgba(2,96,112,.18);font-size:25px}
.sti-eyebrow{margin-bottom:7px;color:var(--sti-maroon);font-size:11px;font-weight:800;letter-spacing:1.4px}
.sti-hero h1{margin:0 0 12px;color:var(--sti-teal-dark);font-size:clamp(25px,4vw,35px);font-weight:900;line-height:1.5}
.sti-hero>p{max-width:760px;margin:0 auto 22px;color:#63777c;font-size:14px;line-height:2.1}
.sti-main-button{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:46px;padding:10px 22px;color:#fff!important;background:var(--sti-maroon);border:1px solid var(--sti-maroon);border-radius:10px;text-decoration:none!important;font-size:13px;font-weight:800;transition:.2s ease}
.sti-main-button:hover{background:#610000;border-color:#610000;transform:translateY(-2px);box-shadow:0 7px 17px rgba(128,0,0,.16)}
.sti-layout{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin-top:22px}
.sti-card{padding:23px 24px;background:#fff;border:1px solid var(--sti-line);border-radius:15px;box-shadow:0 5px 18px rgba(23,61,68,.045)}
.sti-card-heading{display:flex;align-items:center;gap:12px;margin-bottom:15px}
.sti-card-heading h2{margin:0;color:var(--sti-teal-dark);font-size:16px;font-weight:800;line-height:1.8}
.sti-number{display:flex;align-items:center;justify-content:center;flex:0 0 39px;width:39px;height:39px;color:var(--sti-maroon);background:#f8eeee;border-radius:11px;font-size:12px;font-weight:900;direction:ltr}
.sti-card ol,.sti-card ul{margin:0;padding-inline-start:22px;color:#52676c;font-size:13px;line-height:2.15}
.sti-card li{padding-inline-start:4px;margin:5px 0}.sti-card li::marker{color:var(--sti-teal);font-weight:800}
.sti-workflow-card{grid-column:1/-1}
.sti-workflow{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}
.sti-step{position:relative;display:flex;gap:10px;align-items:flex-start;padding:15px 12px;background:#f7fafb;border:1px solid #e9f0f1;border-radius:12px}
.sti-step-number{display:flex;align-items:center;justify-content:center;flex:0 0 28px;width:28px;height:28px;color:#fff;background:var(--sti-teal);border-radius:50%;font-size:12px;font-weight:800}
.sti-step h3{margin:1px 0 5px;color:var(--sti-ink);font-size:12px;font-weight:800;line-height:1.8}.sti-step p{margin:0;color:var(--sti-muted);font-size:11px;line-height:1.9}
.sti-notes-card{grid-column:1/-1;background:#fffdf9;border-color:#f0e7d8}.sti-warning-icon{display:flex;align-items:center;justify-content:center;flex:0 0 39px;width:39px;height:39px;color:#94651c;background:#fff2d9;border-radius:11px;font-size:17px}
.sti-notes-card li::marker{color:#94651c}
.sti-bottom-cta{grid-column:1/-1;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 25px;background:#f1f7f8;border:1px solid #e1edef;border-radius:15px}
.sti-bottom-cta p{margin:0;color:#52676c;font-size:13px;line-height:2}
@media(max-width:850px){.sti-workflow{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){.stu-instructions{padding:22px 13px 40px}.sti-hero{padding:32px 18px}.sti-layout{grid-template-columns:1fr;gap:13px}.sti-card,.sti-workflow-card,.sti-notes-card,.sti-bottom-cta{grid-column:1}.sti-card{padding:19px}.sti-workflow{grid-template-columns:1fr}.sti-bottom-cta{align-items:stretch;flex-direction:column}.sti-bottom-cta .sti-main-button{width:100%}}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
