<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';

$lang = $_SESSION['lang'] ?? 'ar';
$lang = in_array($lang, ['ar', 'en'], true) ? $lang : 'ar';
$isArabic = $lang === 'ar';

$pageTitle = $isArabic
    ? 'منصة براءات الاختراع'
    : 'Patent Platform';

require_once __DIR__ . '/includes/header.php';

$content = [

    'eyebrow' => $isArabic
        ? '   '
        : ' ',

    'title_first' => $isArabic ? 'من الفكرة' : 'From an Idea',
    'title_second' => $isArabic ? 'يبدأ' : 'Begins',
    'title_highlight' => $isArabic ? 'الابتكار' : 'Innovation',

    'description' => $isArabic
        ? 'منصة رقمية متخصصة في توثيق براءات الاختراع وإبراز الأنتاجات الإبداعية لمنتسبي الجامعة التقنية الجنوبية دعمًا لمسيرة البحث العلمي وصناعة المستقبل.'
        : 'A dedicated digital platform for documenting patents and showcasing the scientific and creative achievements of Southern Technical University, advancing research and shaping the future.',

    'scroll' => $isArabic ? 'اكتشف المنصة' : 'Discover the Platform',

    'seal_text' => $isArabic
        ? "الجامعة التقنية الجنوبية\u{00A0}•\u{00A0}منصة براءات الاختراع\u{00A0}•"
        : 'SOUTHERN TECHNICAL UNIVERSITY • PATENT PLATFORM •',

    'section_label' => $isArabic
        ? 'نحو غدٍ أكثر ابتكارًا وإبداعًا'
        : 'TOWARDS A MORE INNOVATIVE FUTURE',

    'section_title' => $isArabic
        ? 'الأفكار المبدعة تستحق أن تُرى'
        : 'Great Ideas Deserve to Be Seen',

    'section_description' => $isArabic
        ? 'تقدّم المنصة بيئة رقمية متكاملة تُعنى بتنظيم براءات الاختراع الجامعية وعرضها بصورة مهنية، وتتيح متابعة مراحل تقديمها ومراجعتها وفق آلية العمل المعتمدة، بما يضمن الوضوح والدقة وسهولة الوصول إلى المعلومة.'
        : 'The platform provides a digital environment to organize university patents, showcase inventions, and follow submission and review procedures through the established workflow.',

    'feature1_title' => $isArabic ? 'حفظ وتوثيق الابتكارات' : 'Document Innovation',
    'feature1_desc' => $isArabic
        ? 'حفظ بيانات براءات الاختراع وتنظيمها وأرشفتها ضمن منصة جامعية موحدة، تضمن سهولة الرجوع إليها وصون حقوق المخترعين.'
        : 'Record and organize patent information within a unified university platform.',

    'feature2_title' => $isArabic ? 'إبراز المنجزات' : 'Showcase Achievements',
    'feature2_desc' => $isArabic
        ? 'التعريف بالنتاجات العلمية المنشورة وتسليط الضوء على جهود المخترعين وإسهاماتهم، بما يعزز حضور الجامعة في ميدان البحث والابتكار.'
        : 'Present published scientific achievements and highlight inventors’ work.',

    'feature3_title' => $isArabic ? 'تتبّع الطلبات' : 'Track Applications',
    'feature3_desc' => $isArabic
        ? 'دعم مسار تقديم البراءات ومراجعتها عبر إجراءات منظمة وواضحة، تتيح لمقدّم الطلب معرفة حالة طلبه في كل مرحلة.'
        : 'Support patent submissions and reviews through an organized process.',

];

?>

<style>
    /* جميع التنسيقات محصورة بصفحة index.php */

    .patent-home {
        --ph-teal: #026070;
        --ph-teal-light: #39b9bd;
        --ph-maroon: #800000;
        --ph-ink: #18343a;
        --ph-muted: #687b80;
        --ph-line: #e3ebed;
        --ph-surface: #ffffff;

        width: 100%;
        max-width: 1440px;
        margin-inline: auto;
        padding-inline: 24px;
        color: var(--ph-ink);
        font-family: 'Cairo', sans-serif;
        overflow: hidden;
        direction: inherit;
    }

    .patent-home *,
    .patent-home *::before,
    .patent-home *::after {
        box-sizing: border-box;
    }

    .patent-home *:not(i):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
        font-family: 'Cairo', sans-serif;
    }

    /* ---------- الإطار المتوهج ---------- */

    .patent-home .ph-hero-frame {
        position: relative;
        margin: 24px 0 0;
        padding: 4px;
        border-radius: 34px;
        border-end-end-radius: 150px;
        background: linear-gradient(120deg, #026070, #39b9bd, #800000, #026070);
        box-shadow: 0 24px 56px rgba(2, 96, 112, .24);
    }

    .patent-home .ph-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        min-height: clamp(540px, 76vh, 760px);
        margin: 0;
        overflow: hidden;
        color: #fff;
        background: #05262c;
        border-radius: 30px;
        border-end-end-radius: 146px;
        transform: translateZ(0);
    }

    /* ---------- الفيديو ---------- */

    .patent-home .ph-video {
        position: absolute;
        inset: 0;
        z-index: -4;
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: translateZ(0);
        backface-visibility: hidden;
    }

    .patent-home .ph-hero-overlay {
        position: absolute;
        inset: 0;
        z-index: -3;
        background:
            linear-gradient(180deg, transparent 45%, rgba(4, 29, 34, .88) 100%),
            linear-gradient(
                115deg,
                rgba(2, 96, 112, .88) 0%,
                rgba(4, 29, 34, .78) 48%,
                rgba(128, 0, 0, .38) 100%
            );
    }

    .patent-home:lang(ar) .ph-hero-overlay {
        background:
            linear-gradient(180deg, transparent 45%, rgba(4, 29, 34, .88) 100%),
            linear-gradient(
                245deg,
                rgba(2, 96, 112, .88) 0%,
                rgba(4, 29, 34, .78) 48%,
                rgba(128, 0, 0, .38) 100%
            );
    }

    /* شبكة هندسية تتلاشى */
    .patent-home .ph-hero::before {
        position: absolute;
        inset: 0;
        z-index: -2;
        background-image:
            linear-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .07) 1px, transparent 1px);
        background-size: 56px 56px;
        opacity: .55;
        content: "";
        pointer-events: none;
    }

    /* شعاع ضوئي يمسح الفيديو */
    .patent-home .ph-scan {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: -1;
        width: 180px;
        will-change: transform;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(110, 224, 213, .16),
            transparent
        );
        transform: translateX(-220px) skewX(-18deg);
        animation: ph-scan 9s linear infinite;
        pointer-events: none;
    }

    /* ---------- المحتوى ---------- */

    .patent-home .ph-hero-inner {
        width: min(1120px, calc(100% - 64px));
        margin-inline: auto;
        padding: 90px 0 112px;
        animation: ph-rise .8s ease both;
    }

    @media (min-width: 1101px) {
        .patent-home .ph-hero-inner {
            padding-inline-end: 290px;
        }
    }

    .patent-home .ph-hero-title {
        max-width: 850px;
        margin: 0;
        color: #fff;
        font-size: clamp(38px, 5.5vw, 72px);
        font-weight: 800;
        line-height: 1.48;
        letter-spacing: -.8px;
        text-wrap: balance;
        text-shadow: 0 4px 24px rgba(0, 0, 0, .35);
    }

    .patent-home .ph-hero-title .ph-highlight {
        display: inline-block;
        background: linear-gradient(90deg, #6ee0d5, #ffffff, #6ee0d5);
        background-size: 200% 100%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: none;
    }

    .patent-home .ph-hero-description {
        max-width: 690px;
        margin: 22px 0 0;
        color: rgba(255, 255, 255, .88);
        font-size: 16px;
        line-height: 2.15;
    }

    .patent-home .ph-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 34px;
    }

    /* ---------- الأزرار ---------- */

    .patent-home .ph-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 54px;
        padding: 13px 28px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
        text-align: center;
        text-decoration: none;
        transition:
            background .22s ease,
            border-color .22s ease,
            box-shadow .22s ease,
            transform .22s ease;
    }

    .patent-home .ph-button:hover {
        transform: translateY(-3px);
    }

    .patent-home .ph-button-primary {
        color: #fff;
        background: linear-gradient(135deg, #a00b0b, #680000);
        border-color: rgba(255, 255, 255, .18);
        box-shadow: 0 10px 26px rgba(128, 0, 0, .4);
    }

    .patent-home .ph-button-primary:hover {
        color: #fff;
        background: linear-gradient(135deg, #b81212, #7a0000);
        box-shadow: 0 14px 32px rgba(128, 0, 0, .52);
    }

    .patent-home .ph-button-outline {
        color: #fff;
        background: rgba(255, 255, 255, .08);
        border-color: rgba(255, 255, 255, .45);
    }

    .patent-home .ph-button-outline:hover {
        color: #fff;
        background: rgba(255, 255, 255, .18);
        border-color: #fff;
    }

    .patent-home .ph-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        background: rgba(255, 255, 255, .18);
        border-radius: 50%;
        font-size: 15px;
        line-height: 1;
        transition: transform .22s ease;
    }

    .patent-home .ph-button:hover .ph-arrow {
        transform: translateX(3px);
    }

    .patent-home:lang(ar) .ph-button:hover .ph-arrow {
        transform: translateX(-3px);
    }

    /* ---------- بطاقات زجاجية عائمة ---------- */

    .patent-home .ph-chips {
        position: absolute;
        top: 56%;
        inset-inline-end: 4.5%;
        display: flex;
        flex-direction: column;
        gap: 16px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .patent-home .ph-chip {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 235px;
        padding: 12px 22px 12px 12px;
        color: #fff;
        background: rgba(4, 29, 34, .5);
        border: 1px solid rgba(255, 255, 255, .26);
        border-radius: 20px;
        box-shadow: 0 14px 34px rgba(0, 0, 0, .24);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
        animation: ph-float 6s ease-in-out infinite;
    }

    .patent-home:lang(ar) .ph-chip {
        padding: 12px 12px 12px 22px;
    }

    .patent-home .ph-chip:nth-child(2) {
        margin-inline-start: 34px;
        animation-delay: -2s;
    }

    .patent-home .ph-chip:nth-child(3) {
        animation-delay: -4s;
    }

    .patent-home .ph-chip-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        color: #fff;
        background: linear-gradient(135deg, #39b9bd, #026070);
        border-radius: 14px;
        box-shadow: 0 6px 14px rgba(0, 0, 0, .25);
        font-size: 17px;
    }

    .patent-home .ph-chip:nth-child(2) .ph-chip-icon {
        background: linear-gradient(135deg, #c21a1a, #800000);
    }

    /* ---------- ختم دوّار ---------- */

    .patent-home .ph-seal {
        position: absolute;
        top: 28px;
        inset-inline-end: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 108px;
        height: 108px;
        background: rgba(4, 29, 34, .5);
        border: 1px solid rgba(255, 255, 255, .26);
        border-radius: 50%;
        pointer-events: none;
    }

    .patent-home .ph-seal svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        animation: ph-spin-reverse 26s linear infinite;
    }

    .patent-home .ph-seal svg,
    .patent-home .ph-seal text,
    .patent-home .ph-seal textPath {
        direction: ltr;
        unicode-bidi: isolate;
        text-anchor: start;
    }

    .patent-home .ph-seal text {
        fill: rgba(255, 255, 255, .88);
        font-family: 'Cairo', sans-serif;
        font-size: 8px;
        font-weight: 800;
    }

    .patent-home:lang(ar) .ph-seal text {
        font-size: 10px;
    }

    /* العربية: يدور الختم مع عقارب الساعة (عكس الإنكليزية) */
    .patent-home .ph-seal.ph-seal-rtl svg {
        animation: ph-spin 26s linear infinite;
    }

    @keyframes ph-spin-reverse {
        from { transform: rotate(0deg); }
        to   { transform: rotate(-360deg); }
    }

    .patent-home .ph-seal-core {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        color: #fff;
        background: linear-gradient(135deg, #a00b0b, #680000);
        border-radius: 50%;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .3);
        font-size: 18px;
    }

    /* ---------- مؤشر التمرير ---------- */

    .patent-home .ph-scroll {
        position: absolute;
        bottom: 30px;
        inset-inline-start: 40px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: rgba(255, 255, 255, .85);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .patent-home .ph-scroll-line {
        width: 38px;
        height: 2px;
        background: var(--ph-teal-light);
        border-radius: 2px;
        transform-origin: left center;
        animation: ph-line 2.4s ease-in-out infinite;
    }

    /* ---------- ما بعد الهيرو ---------- */

    .patent-home .ph-hero-frame + .ph-identity {
        margin-top: 22px;
        border-top: 1px solid var(--ph-line);
        border-radius: 18px;
    }

    /* ---------- الحركات ---------- */

    @keyframes ph-border {
        0%   { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }

    @keyframes ph-zoom {
        from { transform: scale(1); }
        to   { transform: scale(1.12); }
    }

    @keyframes ph-scan {
        from { transform: translateX(-220px) skewX(-18deg); }
        to   { transform: translateX(100vw) skewX(-18deg); }
    }

    @keyframes ph-shimmer {
        from { background-position: 0% 0; }
        to   { background-position: 200% 0; }
    }

    @keyframes ph-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(110, 224, 213, .6); }
        100% { box-shadow: 0 0 0 12px rgba(110, 224, 213, 0); }
    }

    @keyframes ph-float {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-10px); }
    }

    @keyframes ph-spin {
        to { transform: rotate(360deg); }
    }

    @keyframes ph-line {
        0%, 100% { transform: scaleX(.4); opacity: .6; }
        50%      { transform: scaleX(1);  opacity: 1; }
    }

    /* ---------- الاستجابة ---------- */

    @media (max-width: 1100px) {
        .patent-home .ph-hero-frame .ph-chips {
            display: none;
        }
    }

    @media (max-width: 850px) {
        .patent-home .ph-hero-frame {
            margin-top: 18px;
            border-radius: 24px;
            border-end-end-radius: 80px;
        }

        .patent-home .ph-hero-frame .ph-hero {
            margin: 0;
            min-height: 590px;
            border-radius: 21px;
            border-end-end-radius: 77px;
        }

        .patent-home .ph-hero-frame .ph-seal {
            top: 20px;
            inset-inline-end: 20px;
            width: 84px;
            height: 84px;
        }

        .patent-home .ph-hero-frame .ph-seal-core {
            width: 34px;
            height: 34px;
            font-size: 14px;
        }

        .patent-home .ph-hero-frame .ph-scroll {
            inset-inline-start: 24px;
        }
    }

    @media (max-width: 600px) {
        .patent-home .ph-hero-frame {
            margin-top: 12px;
            padding: 3px;
            border-radius: 20px;
            border-end-end-radius: 56px;
        }

        .patent-home .ph-hero-frame .ph-hero {
            min-height: 560px;
            border-radius: 17px;
            border-end-end-radius: 53px;
        }

        .patent-home .ph-hero-frame .ph-seal {
            display: none;
        }

        .patent-home .ph-hero-frame .ph-scroll {
            bottom: 20px;
            inset-inline-start: 18px;
            font-size: 9px;
        }
    }

    /* شريط الهوية */
    .patent-home .ph-identity {
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: center;
        gap: 25px;
        padding: 28px 32px;
        border: 1px solid var(--ph-line);
        border-top: 0;
        background: #ffffff;
    }

    .patent-home .ph-identity-label {
        margin: 0 0 5px;
        color: var(--ph-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    .patent-home .ph-identity-title {
        margin: 0;
        color: var(--ph-teal);
        font-size: 17px;
        font-weight: 800;
        line-height: 1.8;
    }

    .patent-home .ph-identity-mark {
        width: 62px;
        height: 62px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #d7e8e9;
        background: #f6fbfb;
        color: var(--ph-teal);
        font-size: 27px;
        font-weight: 800;
    }

    /* الأقسام العامة */
    .patent-home .ph-section {
        padding: 92px 0;
    }

    .patent-home .ph-section-inner {
        width: 100%;
        max-width: 1120px;
        margin-inline: auto;
    }

    .patent-home .ph-section-heading {
        max-width: 760px;
        margin-bottom: 42px;
    }

    .patent-home .ph-section-label {
        display: inline-block;
        margin-bottom: 13px;
        color: var(--ph-teal);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        line-height: 1.8;
    }

    .patent-home .ph-section-title {
        margin: 0;
        color: var(--ph-ink);
        font-size: clamp(27px, 3.4vw, 42px);
        font-weight: 800;
        line-height: 1.55;
        text-wrap: balance;
    }

    .patent-home .ph-section-description {
        max-width: 700px;
        margin: 16px 0 0;
        color: var(--ph-muted);
        font-size: 15px;
        line-height: 2.1;
    }

    /* بطاقات مزايا المنصة */
    .patent-home .ph-features {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .patent-home .ph-feature {
        position: relative;
        min-width: 0;
        padding: 30px 26px 32px;
        border: 1px solid var(--ph-line);
        border-bottom: 3px solid transparent;
        background: #ffffff;
        transition:
            transform .24s ease,
            border-color .24s ease,
            box-shadow .24s ease;
    }

    .patent-home .ph-feature:hover {
        transform: translateY(-5px);
        border-bottom-color: var(--ph-teal);
        box-shadow: 0 15px 35px rgba(2, 96, 112, .08);
    }

    .patent-home .ph-feature-number {
        display: block;
        margin-bottom: 28px;
        color: #a9cacc;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .patent-home .ph-feature-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        background: #eaf5f5;
        color: var(--ph-teal);
        font-size: 21px;
        font-weight: 800;
    }

    .patent-home .ph-feature:nth-child(2) .ph-feature-icon {
        background: #f8eded;
        color: var(--ph-maroon);
    }

    .patent-home .ph-feature-title {
        margin: 0 0 12px;
        color: var(--ph-ink);
        font-size: 19px;
        font-weight: 800;
        line-height: 1.7;
    }

    .patent-home .ph-feature-description {
        margin: 0;
        color: var(--ph-muted);
        font-size: 14px;
        line-height: 2.05;
    }

    /* مسار الإجراءات */
    .patent-home .ph-process {
        position: relative;
        padding: 78px 0;
        background: #f0f6f6;
        border-top: 1px solid #e5eeee;
        border-bottom: 1px solid #e5eeee;
    }

    .patent-home .ph-process .ph-section-heading {
        margin-bottom: 36px;
    }

    .patent-home .ph-steps {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0;
    }

    .patent-home .ph-step {
        position: relative;
        padding: 0 22px;
        text-align: center;
    }

    .patent-home .ph-step + .ph-step {
        border-inline-start: 1px solid #d9e6e7;
    }

    .patent-home .ph-step-number {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border: 1px solid #b9d4d6;
        background: #ffffff;
        color: var(--ph-teal);
        font-size: 14px;
        font-weight: 800;
    }

    .patent-home .ph-step:last-child .ph-step-number {
        border-color: var(--ph-maroon);
        background: var(--ph-maroon);
        color: #ffffff;
    }

    .patent-home .ph-step-title {
        margin: 0;
        color: var(--ph-ink);
        font-size: 15px;
        font-weight: 800;
        line-height: 1.8;
    }

    /* الدعوة الختامية */
    .patent-home .ph-cta {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        margin: 70px 0 20px;
        padding: 55px 35px;
        background: #073d46;
        color: #ffffff;
    }

    .patent-home .ph-cta::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 230px;
        height: 230px;
        inset-inline-end: -90px;
        top: -120px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 50%;
        box-shadow:
            0 0 0 30px rgba(255, 255, 255, .035),
            0 0 0 65px rgba(255, 255, 255, .025);
        pointer-events: none;
    }

    .patent-home .ph-cta-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
    }

    .patent-home .ph-cta-title {
        margin: 0;
        color: #ffffff;
        font-size: clamp(23px, 3vw, 33px);
        font-weight: 800;
        line-height: 1.6;
    }

    .patent-home .ph-cta-description {
        max-width: 680px;
        margin: 10px 0 0;
        color: rgba(255, 255, 255, .78);
        font-size: 14px;
        line-height: 2;
    }

    .patent-home .ph-cta .ph-button {
        flex-shrink: 0;
    }

    /* الحركة */
    @keyframes ph-rise {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .patent-home *,
        .patent-home *::before,
        .patent-home *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }

    /* الشاشات المتوسطة */
    @media (max-width: 850px) {
        .patent-home {
            padding-inline: 18px;
        }

        .patent-home .ph-hero-inner {
            width: calc(100% - 44px);
            padding: 80px 0 105px;
        }

        .patent-home .ph-features {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .patent-home .ph-feature {
            padding: 25px;
        }

        .patent-home .ph-feature-number {
            margin-bottom: 17px;
        }

        .patent-home .ph-steps {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            row-gap: 30px;
        }

        .patent-home .ph-step:nth-child(3) {
            border-inline-start: 0;
        }

        .patent-home .ph-cta-inner {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    /* الهواتف */
    @media (max-width: 600px) {
        .patent-home {
            padding-inline: 12px;
        }

        .patent-home .ph-hero-inner {
            width: calc(100% - 34px);
            padding: 62px 0 94px;
        }

        .patent-home .ph-eyebrow {
            margin-bottom: 18px;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .patent-home .ph-hero-title {
            font-size: clamp(33px, 9vw, 47px);
            line-height: 1.55;
        }

        .patent-home .ph-hero-description {
            margin-top: 16px;
            font-size: 14px;
            line-height: 2;
        }

        .patent-home .ph-hero-actions {
            align-items: stretch;
            flex-direction: column;
            gap: 11px;
            margin-top: 25px;
        }

        .patent-home .ph-button {
            width: 100%;
            min-height: 50px;
        }

        .patent-home .ph-identity {
            padding: 21px 14px;
            gap: 12px;
        }

        .patent-home .ph-identity-title {
            font-size: 14px;
        }

        .patent-home .ph-identity-mark {
            width: 47px;
            height: 47px;
            font-size: 21px;
        }

        .patent-home .ph-section {
            padding: 62px 0;
        }

        .patent-home .ph-section-inner {
            padding-inline: 4px;
        }

        .patent-home .ph-section-heading {
            margin-bottom: 28px;
        }

        .patent-home .ph-section-title {
            font-size: 27px;
        }

        .patent-home .ph-section-description {
            font-size: 14px;
        }

        .patent-home .ph-feature-title {
            font-size: 17px;
        }

        .patent-home .ph-process {
            padding: 60px 0;
        }

        .patent-home .ph-steps {
            row-gap: 26px;
        }

        .patent-home .ph-step {
            padding: 0 9px;
        }

        .patent-home .ph-step-title {
            font-size: 13px;
        }

        .patent-home .ph-cta {
            margin-top: 40px;
            padding: 35px 18px;
        }

        .patent-home .ph-cta-title {
            font-size: 24px;
        }
    }

    /* =========================================
       محاذاة المحتوى حسب لغة الصفحة
    ========================================= */

    /* العربية */
    .patent-home:lang(ar) {
        direction: rtl;
        text-align: right;
    }

    .patent-home:lang(ar) .ph-hero-inner,
    .patent-home:lang(ar) .ph-section-heading,
    .patent-home:lang(ar) .ph-feature,
    .patent-home:lang(ar) .ph-identity > div:first-child,
    .patent-home:lang(ar) .ph-cta-inner > div {
        text-align: right;
    }

    /* الإنكليزية */
    .patent-home:lang(en) {
        direction: ltr;
        text-align: left;
    }

    .patent-home:lang(en) .ph-hero-inner,
    .patent-home:lang(en) .ph-section-heading,
    .patent-home:lang(en) .ph-feature,
    .patent-home:lang(en) .ph-identity > div:first-child,
    .patent-home:lang(en) .ph-cta-inner > div {
        text-align: left;
    }

    /* الأزرار تبقى في الوسط */
    .patent-home .ph-button {
        text-align: center;
    }

    /* مراحل البراءة تبقى في الوسط */
    .patent-home .ph-step {
        text-align: center;
    }

    /* اتجاه العناصر حسب اللغة */
    .patent-home:lang(ar) .ph-identity,
    .patent-home:lang(ar) .ph-cta-inner,
    .patent-home:lang(ar) .ph-hero-actions {
        direction: rtl;
    }

    .patent-home:lang(en) .ph-identity,
    .patent-home:lang(en) .ph-cta-inner,
    .patent-home:lang(en) .ph-hero-actions {
        direction: ltr;
    }

    /* تعليمات التقديم أسفل الإحصائيات */
    .patent-home .patent-instructions {
        margin: 32px 0 45px;
        padding: 28px;
        background: #fff;
        border: 1px solid #e1eaec;
        border-radius: 18px;
        box-shadow: 0 8px 28px rgba(2, 96, 112, .07);
    }

    .patent-home .patent-instructions-heading {
        display: flex;
        align-items: center;
        gap: 17px;
        margin-bottom: 25px;
    }

    .patent-home .patent-instructions-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 58px;
        width: 58px;
        height: 58px;
        color: #fff;
        background: linear-gradient(135deg, #026070, #168b96);
        border-radius: 15px;
        font-size: 23px;
    }

    .patent-home .patent-instructions-label {
        color: #026070;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .patent-home .patent-instructions-heading h2 {
        margin: 3px 0 5px;
        color: #20343a;
        font-size: 21px;
        font-weight: 800;
        line-height: 1.7;
    }

    .patent-home .patent-instructions-heading p {
        margin: 0;
        color: #687b80;
        font-size: 13px;
        line-height: 1.9;
    }

    .patent-home .patent-instructions-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .patent-home .patent-instruction-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 6px;
        background: #f8fbfb;
        border: 1px solid #e5eeee;
        border-radius: 13px;
        transition: border-color .2s ease, transform .2s ease;
    }

    .patent-home .patent-instruction-item:hover {
        border-color: #9dc9ce;
        transform: translateY(-2px);
    }

    .patent-home .patent-instruction-number {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 43px;
        width: 43px;
        height: 43px;
        color: #026070;
        background: #e6f3f4;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 800;
    }

    .patent-home .patent-instruction-content {
        min-width: 0;
    }

    .patent-home .patent-instruction-content h3 {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 7px;
        color: #20343a;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.8;
    }

    .patent-home .patent-instruction-content h3 i {
        color: #026070;
        font-size: 14px;
    }

    .patent-home .patent-instruction-content p {
        margin: 0;
        color: #687b80;
        font-size: 12px;
        line-height: 2;
    }

    .patent-home .patent-instructions-last {
        grid-column: 1 / -1;
    }

    .patent-home .patent-instructions-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-top: 20px;
        padding: 15px 17px;
        color: #72551d;
        background: #fff9ed;
        border: 1px solid #f0e4c8;
        border-radius: 11px;
    }

    .patent-home .patent-instructions-note > i {
        margin-top: 5px;
        color: #a77920;
    }

    .patent-home .patent-instructions-note p {
        margin: 0;
        font-size: 12px;
        line-height: 2;
    }

    @media (max-width: 650px) {
        .patent-home .patent-instructions {
            margin: 23px 0 32px;
            padding: 19px 15px;
            border-radius: 14px;
        }

        .patent-home .patent-instructions-heading {
            align-items: flex-start;
            gap: 12px;
        }

        .patent-home .patent-instructions-icon {
            flex-basis: 46px;
            width: 46px;
            height: 46px;
            font-size: 19px;
        }

        .patent-home .patent-instructions-heading h2 {
            font-size: 17px;
        }

        .patent-home .patent-instructions-grid {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .patent-home .patent-instructions-last {
            grid-column: auto;
        }

        .patent-home .patent-instruction-item {
            padding: 15px 12px;
        }
    }

    .patent-home .patent-instructions-more {
        display: flex;
        justify-content: center;
        margin-top: 22px;
    }

    .patent-home .patent-read-more {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 44px;
        padding: 10px 24px;
        color: #026070;
        background: #fff;
        border: 1px solid #026070;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .patent-home .patent-read-more:hover {
        color: #fff;
        background: #026070;
    }

    .patent-home .patent-read-more i {
        transition: transform .2s ease;
    }

    .patent-home .patent-read-more[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    .patent-home .patent-instructions-extra {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 15px;
    }

    .patent-home .patent-instructions-extra[hidden] {
        display: none;
    }

    .patent-home .patent-instruction-extra-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        background: #f4f9f9;
        border: 1px solid #e1eaec;
        border-radius: 12px;
    }

    .patent-home .patent-instruction-extra-card > i {
        margin-top: 5px;
        color: #026070;
    }

    .patent-home .patent-instruction-extra-card p {
        margin: 0;
        color: #526970;
        font-size: 12px;
        line-height: 2;
    }

    @media (max-width: 650px) {
        .patent-home .patent-instructions-extra {
            grid-template-columns: 1fr;
        }
    }

    /* =========================================================
       قسم التعريف بالمنصة (تصميم جديد)
    ========================================================= */

    .patent-home .ph-about {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        margin: 40px 0 30px;
        padding: 84px 40px 90px;
        background:
            radial-gradient(circle at 12% 8%, rgba(2, 96, 112, .09), transparent 38%),
            radial-gradient(circle at 92% 92%, rgba(128, 0, 0, .07), transparent 38%),
            linear-gradient(165deg, #f2fafa 0%, #ffffff 48%, #fdf5f5 100%);
        border: 1px solid #e1ecee;
        border-radius: 34px;
        box-shadow: 0 20px 50px rgba(2, 96, 112, .07);
    }

    /* نقاط زخرفية */
    .patent-home .ph-about::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background-image: radial-gradient(rgba(2, 96, 112, .16) 1.2px, transparent 1.2px);
        background-size: 26px 26px;
        -webkit-mask-image: linear-gradient(180deg, #000 0%, transparent 55%);
        mask-image: linear-gradient(180deg, #000 0%, transparent 55%);
        pointer-events: none;
    }

    /* دوائر ضبابية */
    .patent-home .ph-about-blob {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        filter: blur(60px);
        opacity: .5;
        pointer-events: none;
    }

    .patent-home .ph-about-blob--1 {
        top: -90px;
        inset-inline-start: -70px;
        width: 260px;
        height: 260px;
        background: #39b9bd;
        opacity: .22;
    }

    .patent-home .ph-about-blob--2 {
        bottom: -110px;
        inset-inline-end: -80px;
        width: 300px;
        height: 300px;
        background: #d65a5a;
        opacity: .16;
    }

    .patent-home .ph-about-inner {
        width: 100%;
        max-width: 1120px;
        margin-inline: auto;
    }

    /* ---------- العنوان ---------- */

    .patent-home .ph-about-heading,
    .patent-home:lang(ar) .ph-about-heading,
    .patent-home:lang(en) .ph-about-heading {
        max-width: 780px;
        margin: 0 auto 56px;
        text-align: center;
    }

    .patent-home .ph-about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 16px;
        padding: 7px 20px;
        color: #026070;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .6px;
        line-height: 1.8;
        background: linear-gradient(90deg, #dff3f4, #f7eaec);
        border: 1px solid #d6e4e7;
        border-radius: 999px;
        box-shadow: 0 6px 16px rgba(2, 96, 112, .08);
    }

    .patent-home .ph-about-eyebrow i {
        color: #800000;
        font-size: 13px;
    }

    .patent-home .ph-about-title {
        margin: 0;
        font-size: clamp(28px, 3.8vw, 46px);
        font-weight: 900;
        line-height: 1.6;
        text-wrap: balance;
        color: #18343a;
        background: linear-gradient(90deg, #026070 0%, #0a8196 36%, #8d1a1a 72%, #800000 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .patent-home .ph-about-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin: 18px 0 20px;
    }

    .patent-home .ph-about-divider span {
        width: 70px;
        height: 3px;
        border-radius: 3px;
        background: linear-gradient(90deg, transparent, #026070);
    }

    .patent-home .ph-about-divider span:last-child {
        background: linear-gradient(90deg, #800000, transparent);
    }

    .patent-home .ph-about-divider i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        color: #fff;
        font-size: 15px;
        background: linear-gradient(135deg, #026070, #800000);
        border-radius: 12px;
        box-shadow: 0 8px 18px rgba(2, 96, 112, .28);
        transform: rotate(-8deg);
    }

    .patent-home .ph-about-desc {
        max-width: 720px;
        margin: 0 auto;
        color: #4f686e;
        font-size: 16px;
        font-weight: 500;
        line-height: 2.2;
    }

    /* ---------- البطاقات ---------- */

    .patent-home .ph-about-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }

    .patent-home .ph-about-card {
        --c: #026070;
        --c2: #3aa9b4;
        --soft: #e6f4f5;
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 40px 30px 34px;
        background: linear-gradient(170deg, #ffffff 50%, var(--soft) 100%);
        border: 1px solid color-mix(in srgb, var(--c) 16%, #fff);
        border-radius: 26px;
        box-shadow: 0 12px 30px color-mix(in srgb, var(--c) 10%, transparent);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .patent-home .ph-about-card--maroon { --c: #800000; --c2: #d65a5a; --soft: #fbe9e9; }
    .patent-home .ph-about-card--gold   { --c: #026070; --c2: #800000; --soft: #f5eff1; }

    .patent-home .ph-about-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 26px 48px color-mix(in srgb, var(--c) 24%, transparent);
    }

    /* شريط لوني علوي */
    .patent-home .ph-about-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 6px;
        background: linear-gradient(90deg, var(--c), var(--c2));
    }

    /* دائرة زخرفية */
    .patent-home .ph-about-card::after {
        content: "";
        position: absolute;
        bottom: -70px;
        inset-inline-end: -60px;
        width: 190px;
        height: 190px;
        background: radial-gradient(circle, var(--c2), transparent 70%);
        border-radius: 50%;
        opacity: .16;
        pointer-events: none;
    }

    /* الرقم الكبير الباهت */
    .patent-home .ph-about-num {
        position: absolute;
        top: 20px;
        color: var(--c);
        font-size: 66px;
        font-weight: 900;
        line-height: 1;
        letter-spacing: -2px;
        opacity: .1;
        direction: ltr;
        user-select: none;
        transition: opacity .3s ease, transform .3s ease;
    }

    /* العربية: الأيقونة يمين، فالرقم يذهب لليسار */
    .patent-home:lang(ar) .ph-about-num {
        left: 26px;
        right: auto;
    }

    /* الإنكليزية: الأيقونة يسار، فالرقم يذهب لليمين */
    .patent-home:lang(en) .ph-about-num {
        right: 26px;
        left: auto;
    }

    .patent-home .ph-about-card:hover .ph-about-num {
        opacity: .2;
        transform: scale(1.08);
    }

    .patent-home .ph-about-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 68px;
        height: 68px;
        margin-bottom: 26px;
        color: #fff;
        font-size: 27px;
        background: linear-gradient(135deg, var(--c), var(--c2));
        border-radius: 22px;
        box-shadow: 0 12px 24px color-mix(in srgb, var(--c) 36%, transparent);
        transform: rotate(-7deg);
        transition: transform .3s ease;
    }

    .patent-home .ph-about-card:hover .ph-about-icon {
        transform: rotate(0deg) scale(1.1);
    }

    .patent-home .ph-about-card h3 {
        position: relative;
        z-index: 1;
        margin: 0 0 12px;
        color: var(--c);
        font-size: 21px;
        font-weight: 800;
        line-height: 1.7;
    }

    .patent-home .ph-about-card p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #4f686e;
        font-size: 14.5px;
        line-height: 2.1;
    }

    /* خط التمييز السفلي */
    .patent-home .ph-about-line {
        position: relative;
        z-index: 1;
        display: block;
        width: 46px;
        height: 4px;
        margin-top: 26px;
        background: linear-gradient(90deg, var(--c), var(--c2));
        border-radius: 4px;
        transition: width .35s ease;
    }

    .patent-home .ph-about-card:hover .ph-about-line {
        width: 100%;
    }

    /* محاذاة نص البطاقات حسب اللغة */
    .patent-home:lang(ar) .ph-about-card { text-align: right; }
    .patent-home:lang(en) .ph-about-card { text-align: left; }

    /* ---------- الاستجابة ---------- */

    @media (max-width: 1000px) {
        .patent-home .ph-about { padding: 64px 28px 70px; }
        .patent-home .ph-about-cards { gap: 18px; }
        .patent-home .ph-about-card { padding: 34px 22px 28px; }
        .patent-home .ph-about-card h3 { font-size: 18px; }
    }

    @media (max-width: 800px) {
        .patent-home .ph-about-cards { grid-template-columns: 1fr; gap: 16px; }
        .patent-home .ph-about-heading { margin-bottom: 38px; }
    }

    @media (max-width: 600px) {
        .patent-home .ph-about {
            margin: 28px 0 20px;
            padding: 48px 16px 52px;
            border-radius: 24px;
        }
        .patent-home .ph-about-desc { font-size: 14px; line-height: 2.1; }
        .patent-home .ph-about-divider span { width: 44px; }
        .patent-home .ph-about-num { font-size: 52px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .patent-home .ph-about-card,
        .patent-home .ph-about-icon,
        .patent-home .ph-about-line,
        .patent-home .ph-about-num {
            transition: none !important;
        }
    }
</style>

<div class="patent-home" lang="<?= e($lang) ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- الواجهة السينمائية الرئيسية -->
    <section class="ph-hero-frame">

        <div class="ph-hero">

           
<video
    class="ph-video"
    autoplay
    muted
    playsinline
    preload="auto"
    disablepictureinpicture
    aria-hidden="true"
    tabindex="-1"
>
    <source
        src="<?= e(APP_URL) ?>/assets/videos/intro.mp4"
        type="video/mp4"
    >
</video>


<script>
(function () {
    const video = document.querySelector('.patent-home .ph-video');

    if (!video) return;

    const videos = [
        'intro.mp4',
        'intro2.mp4',
        'intro3.mp4',
        'intro4.mp4'
    ];

    let current = 0;

    video.addEventListener('ended', function () {

        // الانتقال للفيديو التالي، والعودة للأول بعد الثالث
        current = (current + 1) % videos.length;

        video.src = '<?= e(APP_URL) ?>/assets/videos/' + videos[current];

        video.load();

        const playPromise = video.play();

        if (playPromise !== undefined) {
            playPromise.catch(function (error) {
                console.log('تعذر تشغيل الفيديو:', error);
            });
        }
    });

})();
</script>

            <div class="ph-hero-overlay"></div>
            <div class="ph-scan" aria-hidden="true"></div>

            <!-- ختم دوّار -->
            <div class="ph-seal<?= $isArabic ? ' ph-seal-rtl' : '' ?>" aria-hidden="true">

                <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" direction="ltr">
                    <defs>
                        <path
                            id="ph-ring-path"
                            d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"
                        />
                    </defs>
                    <text direction="ltr" text-anchor="start">
                        <textPath
                            href="#ph-ring-path"
                            textLength="272"
                            lengthAdjust="<?= $isArabic ? 'spacingAndGlyphs' : 'spacing' ?>"
                        ><?= e($content['seal_text']) ?></textPath>
                    </text>
                </svg>

                <span class="ph-seal-core">
                    <i class="fa-solid fa-lightbulb"></i>
                </span>

            </div>

            <div class="ph-hero-inner">

                <div class="ph-eyebrow">
                    <?= e($content['eyebrow']) ?>
                </div>

                <h1 class="ph-hero-title">
                    <?= e($content['title_first']) ?>
                    <?= e($content['title_second']) ?>
                    <span class="ph-highlight">
                        <?= e($content['title_highlight']) ?>
                    </span>
                </h1>

                <p class="ph-hero-description">
                    <?= e($content['description']) ?>
                </p>

            </div>

            <!-- بطاقات زجاجية عائمة -->
            <div class="ph-chips" aria-hidden="true">

                <div class="ph-chip">
                    <span class="ph-chip-icon">
                        <i class="fa-solid fa-lightbulb"></i>
                    </span>
                    <?= e($content['feature1_title']) ?>
                </div>

                <div class="ph-chip">
                    <span class="ph-chip-icon">
                        <i class="fa-solid fa-award"></i>
                    </span>
                    <?= e($content['feature2_title']) ?>
                </div>

                <div class="ph-chip">
                    <span class="ph-chip-icon">
                        <i class="fa-solid fa-route"></i>
                    </span>
                    <?= e($content['feature3_title']) ?>
                </div>

            </div>

            <div class="ph-scroll" aria-hidden="true">
                <span class="ph-scroll-line"></span>
                <?= e($content['scroll']) ?>
            </div>

        </div>

    </section>

    <!-- إحصائيات المنصة (من قاعدة البيانات) -->

    <!-- مخططات إحصائية إضافية؛ لا تستبدل الإحصائيات الحالية -->
    <?php require_once __DIR__ . '/includes/home-charts.php'; ?>

<!-- تعليمات التقديم على براءة الاختراع -->
<section class="patent-instructions" id="patent-instructions">

    <div class="patent-instructions-heading">
        <div class="patent-instructions-icon">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
        </div>

        <div>
            <span class="patent-instructions-label">
                <?= $isArabic ? 'دليل مقدم الطلب' : 'APPLICANT GUIDE' ?>
            </span>

            <h2>
                <?= $isArabic
                    ? 'تعليمات التقديم على براءة الاختراع'
                    : 'Patent Application Instructions' ?>
            </h2>

            <p>
                <?= $isArabic
                    ? 'يرجى الاطلاع على التعليمات التالية قبل تقديم طلب براءة الاختراع.'
                    : 'Please review the following instructions before submitting your patent application.' ?>
            </p>
        </div>
    </div>

    <div class="patent-instructions-grid">

        <article class="patent-instruction-item">
            <div class="patent-instruction-number">01</div>
            <div class="patent-instruction-content">
                <h3>
                    <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
                    <?= $isArabic ? 'جدة البراءة' : 'Patent Novelty' ?>
                </h3>
                <p>
                    <?= $isArabic
                        ? 'يجب أن تكون البراءة جديدة وغير منشورة مسبقًا.'
                        : 'The patent must be new and not previously published.' ?>
                </p>
            </div>
        </article>

        <article class="patent-instruction-item">
            <div class="patent-instruction-number">02</div>
            <div class="patent-instruction-content">
                <h3>
                    <i class="fa-solid fa-clipboard-list" aria-hidden="true"></i>
                    <?= $isArabic ? 'تعبئة نموذج الطلب' : 'Complete the Application' ?>
                </h3>
                <p>
                    <?= $isArabic
                        ? 'يجب تعبئة نموذج الطلب بجميع المعلومات المطلوبة بدقة.'
                        : 'Complete the application form accurately with all required information.' ?>
                </p>
            </div>
        </article>

        <article class="patent-instruction-item">
            <div class="patent-instruction-number">03</div>
            <div class="patent-instruction-content">
                <h3>
                    <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                    <?= $isArabic ? 'إرفاق الوثائق والمخططات' : 'Attach Documents and Diagrams' ?>
                </h3>
                <p>
                    <?= $isArabic
                        ? 'يجب إرفاق الوثائق والمخططات الخاصة بالبراءة.'
                        : 'Attach the documents and diagrams related to the patent.' ?>
                </p>
            </div>
        </article>

        <article class="patent-instruction-item">
            <div class="patent-instruction-number">04</div>
            <div class="patent-instruction-content">
                <h3>
                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                    <?= $isArabic ? 'مراجعة الطلب' : 'Application Review' ?>
                </h3>
                <p>
                    <?= $isArabic
                        ? 'تتم مراجعة الطلب من قبل اللجنة المختصة.'
                        : 'The application will be reviewed by the relevant committee.' ?>
                </p>
            </div>
        </article>

        <article class="patent-instruction-item patent-instructions-last">
            <div class="patent-instruction-number">05</div>
            <div class="patent-instruction-content">
                <h3>
                    <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    <?= $isArabic ? 'إشعار مقدم الطلب' : 'Applicant Notification' ?>
                </h3>
                <p>
                    <?= $isArabic
                        ? 'سيتم إشعار مقدم الطلب بقرار القبول أو الرفض.'
                        : 'The applicant will be notified of the acceptance or rejection decision.' ?>
                </p>
            </div>
        </article>

    </div>

    <div class="">

<?php
// غيّر الرابط لاسم صفحتك الفعلية
$instructionsUrl = 'instructions.php';
?>

<div class="patent-instructions-more">
    <a href="<?= e($instructionsUrl) ?>" class="patent-read-more">

        <span class="patent-read-more-text">
            <?= $isArabic ? 'قراءة المزيد' : 'Read More' ?>
        </span>

        <span class="patent-read-more-icon">
            <i class="fa-solid <?= $isArabic ? 'fa-arrow-left' : 'fa-arrow-right' ?>"
               aria-hidden="true"></i>
        </span>
    </a>
</div>

<style>
    .patent-instructions-more {
        display: flex;
        align-items: center;
        gap: 18px;
        margin: 28px 0;
    }

    /* الخطوط الجانبية */
    .patent-instructions-more::before,
    .patent-instructions-more::after {
        content: "";
        flex: 1;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(2, 96, 112, .35), transparent);
    }

    .patent-read-more {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        display: inline-flex;
        align-items: center;
        gap: 14px;
        padding-block: 9px;
        padding-inline: 28px 9px;
        border-radius: 999px;
        text-decoration: none;
        font-family: inherit;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: .3px;
        color: #ffffff;
        background: linear-gradient(135deg, #026070 0%, #038aa0 55%, #026070 100%);
        background-size: 200% 200%;
        border: 2px solid #9d0000;
        box-shadow:
            0 10px 24px rgba(2, 96, 112, .35),
            0 0 0 0 rgba(233, 31, 31, 0.55);
        animation: patentPulse 2.6s infinite;
        transition: transform .3s ease, box-shadow .3s ease, background-position .6s ease;
    }

    /* لمعة تمرّ على الزر */
    .patent-read-more::before {
        content: "";
        position: absolute;
        z-index: -1;
        top: 0;
        left: -90%;
        width: 50%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .45), transparent);
        transform: skewX(-20deg);
        transition: left .8s ease;
    }

    .patent-read-more:hover {
        transform: translateY(-4px);
        background-position: 100% 0;
        color: #ffffff;
        box-shadow:
            0 16px 32px rgba(2, 96, 112, .5),
            0 0 0 0 rgba(224, 168, 46, 0);
        animation: none;
    }

    .patent-read-more:hover::before {
        left: 140%;
    }

    .patent-read-more:active {
        transform: translateY(-1px) scale(.97);
    }

    .patent-read-more:focus-visible {
        outline: 3px solid #e04f2e;
        outline-offset: 4px;
    }

    /* دائرة السهم */
    .patent-read-more-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #75120b, #7f0404);
        color: #ecf4f6;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .25);
        transition: transform .3s ease;
    }

    .patent-read-more:hover .patent-read-more-icon {
        transform: scale(1.12) rotate(360deg);
    }

    /* حركة السهم باتجاه الانتقال */
    .patent-read-more-icon i {
        animation: patentArrowRtl 1.4s ease-in-out infinite;
    }

    [dir="ltr"] .patent-read-more-icon i,
    html[lang="en"] .patent-read-more-icon i {
        animation-name: patentArrowLtr;
    }

    @keyframes patentArrowRtl {
        0%, 100% { transform: translateX(0); }
        50%      { transform: translateX(-4px); }
    }

    @keyframes patentArrowLtr {
        0%, 100% { transform: translateX(0); }
        50%      { transform: translateX(4px); }
    }

    /* نبضة ذهبية هادئة */
    @keyframes patentPulse {
        0%   { box-shadow: 0 10px 24px rgba(2, 96, 112, .35), 0 0 0 0 rgba(224, 168, 46, .55); }
        70%  { box-shadow: 0 10px 24px rgba(2, 96, 112, .35), 0 0 0 14px rgba(224, 168, 46, 0); }
        100% { box-shadow: 0 10px 24px rgba(2, 96, 112, .35), 0 0 0 0 rgba(224, 168, 46, 0); }
    }

    /* احترام من يفضّل تقليل الحركة */
    @media (prefers-reduced-motion: reduce) {
        .patent-read-more,
        .patent-read-more-icon i {
            animation: none;
        }
    }

    @media (max-width: 600px) {
        .patent-instructions-more {
            justify-content: center;
        }

        .patent-instructions-more::before,
        .patent-instructions-more::after {
            display: none;
        }
    }
</style>

<div class="patent-instructions-extra"
     id="patentInstructionsExtra"
     hidden>

    <div class="patent-instruction-extra-card">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
        <p>
            <?= $isArabic
                ? 'تأكد من مراجعة جميع المعلومات والوثائق قبل إرسال الطلب.'
                : 'Review all information and documents before submitting your application.' ?>
        </p>
    </div>

    <div class="patent-instruction-extra-card">
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
        <p>
            <?= $isArabic
                ? 'تابع إشعارات بريدك الإلكتروني لمعرفة مستجدات حالة الطلب.'
                : 'Check your email notifications for updates on your application status.' ?>
        </p>
    </div>
</div>
    </div>

</section>

    <!-- شريط الهوية الجامعية -->
    <div >

        <div>
            <p class="ph-identity-label">
                <?= e($content['eyebrow']) ?>
            </p>

            <p class="ph-identity-title">
            </p>
        </div>
    </div>

    <!-- التعريف بالمنصة -->
    <section class="ph-about" id="about-platform">

        <span class="ph-about-blob ph-about-blob--1" aria-hidden="true"></span>
        <span class="ph-about-blob ph-about-blob--2" aria-hidden="true"></span>

        <div class="ph-about-inner">

            <div class="ph-about-heading">

                <span class="ph-about-eyebrow">
                    <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>
                    <?= e($content['section_label']) ?>
                </span>

                <h2 class="ph-about-title">
                    <?= e($content['section_title']) ?>
                </h2>

                <div class="ph-about-divider" aria-hidden="true">
                    <span></span>
                    <i class="fa-solid fa-lightbulb"></i>
                    <span></span>
                </div>

                <p class="ph-about-desc">
                    <?= e($content['section_description']) ?>
                </p>

            </div>

            <div class="ph-about-cards">

                <article class="ph-about-card ph-about-card--teal">
                    <span class="ph-about-num" aria-hidden="true">01</span>

                    <div class="ph-about-icon" aria-hidden="true">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>

                    <h3><?= e($content['feature1_title']) ?></h3>
                    <p><?= e($content['feature1_desc']) ?></p>

                    <span class="ph-about-line" aria-hidden="true"></span>
                </article>

                <article class="ph-about-card ph-about-card--maroon">
                    <span class="ph-about-num" aria-hidden="true">02</span>

                    <div class="ph-about-icon" aria-hidden="true">
                        <i class="fa-solid fa-trophy"></i>
                    </div>

                    <h3><?= e($content['feature2_title']) ?></h3>
                    <p><?= e($content['feature2_desc']) ?></p>

                    <span class="ph-about-line" aria-hidden="true"></span>
                </article>

                <article class="ph-about-card ph-about-card--gold">
                    <span class="ph-about-num" aria-hidden="true">03</span>

                    <div class="ph-about-icon" aria-hidden="true">
                        <i class="fa-solid fa-bars-progress"></i>
                    </div>

                    <h3><?= e($content['feature3_title']) ?></h3>
                    <p><?= e($content['feature3_desc']) ?></p>

                    <span class="ph-about-line" aria-hidden="true"></span>
                </article>

            </div>

        </div>

    </section>

    <!-- مراحل سير البراءة -->

</div><!-- /.patent-home --></div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>