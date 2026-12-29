
<?php

require_once __DIR__ . '/includes/header.php';

$isArabic = ($lang === 'ar');
$dir = $isArabic ? 'rtl' : 'ltr';

$aboutTexts = [
    'page_title' => $isArabic ? 'عن المنصة' : 'About the Platform',

    'page_subtitle' => $isArabic
        ? 'مساحة رقمية تجمع الابتكار والمعرفة وتحول الأفكار إلى إنجازات علمية.'
        : 'A digital space bringing innovation and knowledge together to transform ideas into scientific achievements.',

    'vision_title' => $isArabic ? 'رؤية المنصة' : 'Our Vision',
    'vision_text' => $isArabic
        ? 'أن تكون منصة براءات الاختراع في الجامعة التقنية الجنوبية بيئة رقمية متكاملة تسهم في ترسيخ ثقافة الابتكار والإبداع، وتدعم الباحثين والمخترعين، وتعزز حضور الجامعة في مجال النتاجات العلمية والتقنية.'
        : 'To make the Southern Technical University Patent Platform an integrated digital environment that promotes a culture of innovation and creativity, supports researchers and inventors, and strengthens the university’s presence in scientific and technological achievements.',

    'mission_title' => $isArabic ? 'رسالة المنصة' : 'Our Mission',
    'mission_text' => $isArabic
        ? 'توفير منظومة إلكترونية موحدة لتنظيم تقديم طلبات براءات الاختراع وتدقيقها ومتابعتها، وتسهيل إجراءات التنسيق بين التشكيلات الجامعية والشؤون العلمية، مع توثيق النتاجات المعتمدة وإتاحتها وفق الضوابط المعتمدة.'
        : 'To provide a unified electronic system for organizing patent applications, reviewing and tracking them, facilitating coordination between university formations and Scientific Affairs, and documenting approved achievements in accordance with applicable procedures.',

    'goals_title' => $isArabic ? 'أهداف المنصة' : 'Our Objectives',
    'goals_subtitle' => $isArabic
        ? 'نعمل على توفير بيئة إلكترونية تسهم في تطوير إدارة النتاجات الابتكارية.'
        : 'We aim to provide an electronic environment that advances the management of innovative achievements.',

    'goals' => $isArabic ? [
        'تسهيل تقديم طلبات براءات الاختراع إلكترونياً.',
        'تنظيم إجراءات تدقيق ومراجعة الطلبات ومتابعتها.',
        'تعزيز التواصل والتنسيق بين التشكيلات الجامعية والشؤون العلمية.',
        'توثيق بيانات براءات الاختراع وحفظها إلكترونياً.',
        'إتاحة البراءات المعتمدة والمنشورة للزوار والمهتمين.',
        'دعم الباحثين والمخترعين وتشجيع الابتكار والإبداع.'
    ] : [
        'Facilitate the electronic submission of patent applications.',
        'Organize application checking, review, and tracking procedures.',
        'Strengthen communication and coordination between university formations and Scientific Affairs.',
        'Document and electronically preserve patent information.',
        'Make approved and published patents accessible to visitors and interested parties.',
        'Support researchers and inventors and encourage innovation and creativity.'
    ],

    'beneficiaries_title' => $isArabic ? 'الفئات المستفيدة' : 'Who Benefits From the Platform',
    'beneficiaries_subtitle' => $isArabic
        ? 'تقدم المنصة خدماتها لمختلف الفئات العلمية والإدارية ضمن الجامعة.'
        : 'The platform serves various academic and administrative groups within the university.',

    'beneficiaries' => $isArabic ? [
        'التدريسيون والباحثون في الجامعة.',
        'المخترعون وأصحاب الابتكارات.',
        'التشكيلات التابعة للجامعة التقنية الجنوبية.',
        'الشؤون العلمية والجهات ذات العلاقة.'
    ] : [
        'University faculty members and researchers.',
        'Inventors and innovators.',
        'Formations affiliated with Southern Technical University.',
        'Scientific Affairs and relevant authorities.'
    ],

    // ================= TEAM =================

    'team_title' => $isArabic ? 'فريق العمل' : 'Our Team',

    'team_subtitle' => $isArabic
        ? 'نخبة من الكفاءات الأكاديمية والإدارية التي أسهمت في إعداد وتطوير منصة براءات الاختراع.'
        : 'A team of academic and administrative professionals contributing to the development of the Patent Platform.',

    'team_label' => $isArabic ? 'فريق الإنجاز' : 'THE TEAM BEHIND THE PLATFORM',

    'team_president' => $isArabic ? 'رئيس فريق العمل' : 'Team Leader',

    'team_member' => $isArabic ? 'عضو فريق العمل' : 'Team Member',

    'team' => [
        [
            'name' => $isArabic ? 'أ.م.د أياد عبد الخالق يحيى' : 'Asst. Prof. Dr. Iyad Abdul Khaliq Yahya',
            'role' => 'president',
            'icon' => 'fa-user-tie'
        ],
        [
            'name' => $isArabic ? 'أ.م.د عبدالناصر عبدالجبار' : 'Asst. Prof. Dr. Abdulnasser Abduljabbar',
            'role' => 'member',
            'icon' => 'fa-user-tie'
        ],
        [
            'name' => $isArabic ? 'م.م سناء جعفر حسن' : 'Asst. Lecturer Sanaa Jaafar Hassan',
            'role' => 'member',
            'icon' => 'fa-user'
        ],
        [
            'name' => $isArabic ? 'علي عبدالزهرة حسن' : 'Ali Abdulzahra Hassan',
            'role' => 'member',
            'icon' => 'fa-user-tie'
        ],
        [
            'name' => $isArabic ? 'كميلة توفيق فيصل' : 'Kamila Tawfiq Faisal',
            'role' => 'member',
            'icon' => 'fa-user'
        ],
        [
            'name' => $isArabic ? 'رند وليد محمد' : 'Rand Waleed Mohammed',
            'role' => 'member',
            'icon' => 'fa-user'
        ]
    ],

    'university' => $isArabic
        ? 'الجامعة التقنية الجنوبية'
        : 'Southern Technical University',

    'platform' => $isArabic
        ? 'منصة براءات الاختراع'
        : 'Patent Platform',

    'hero_label' => $isArabic ? 'الابتكار يبدأ بفكرة' : 'INNOVATION STARTS WITH AN IDEA',
    'vision_label' => $isArabic ? 'نحو المستقبل' : 'LOOKING AHEAD',
    'mission_label' => $isArabic ? 'ما نقوم به' : 'WHAT WE DO',
    'goals_label' => $isArabic ? 'غايتنا' : 'OUR PURPOSE',
    'beneficiaries_label' => $isArabic ? 'مجتمع الابتكار' : 'INNOVATION COMMUNITY',

    'closing' => $isArabic
        ? 'نؤمن بأن كل فكرة مبتكرة تستحق أن تتحول إلى إنجاز.'
        : 'We believe every innovative idea deserves to become an achievement.'
];

$goalIcons = [
    'fa-file-circle-plus',
    'fa-list-check',
    'fa-people-arrows-left-right',
    'fa-database',
    'fa-globe',
    'fa-lightbulb'
];

$beneficiaryIcons = [
    'fa-chalkboard-user',
    'fa-lightbulb',
    'fa-building-columns',
    'fa-users-gear'
];

?>

<main class="stu-about-premium" dir="<?= e($dir) ?>">

    <!-- ================= HERO ================= -->

    <section class="sap-hero">

        <div class="sap-hero-content">

            <div class="sap-hero-kicker">
                <span class="sap-kicker-line"></span>
                <?= e($aboutTexts['hero_label']) ?>
                <span class="sap-kicker-line"></span>
            </div>

            <div class="sap-hero-emblem">
                <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
            </div>

            <span class="sap-hero-university">
                <?= e($aboutTexts['university']) ?>
            </span>

            <h1><?= e($aboutTexts['page_title']) ?></h1>

            <div class="sap-hero-title-line"></div>

            <p><?= e($aboutTexts['page_subtitle']) ?></p>

        </div>

    </section>


    <!-- ================= VISION & MISSION ================= -->

    <section class="sap-purpose">

        <div class="sap-section-intro">

            <span class="sap-overline">
                <?= e($aboutTexts['university']) ?>
            </span>

            <h2>
                <?= $isArabic
                    ? 'الفكرة تصنع الفرق، والابتكار يصنع المستقبل.'
                    : 'Ideas make a difference. Innovation shapes the future.' ?>
            </h2>

            <div class="sap-intro-line"></div>

        </div>


        <div class="sap-purpose-grid">

            <article class="sap-purpose-block sap-vision">

                <div class="sap-purpose-number">01</div>

                <div class="sap-purpose-icon">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </div>

                <div class="sap-purpose-content">

                    <span class="sap-purpose-label">
                        <?= e($aboutTexts['vision_label']) ?>
                    </span>

                    <h3><?= e($aboutTexts['vision_title']) ?></h3>

                    <p><?= e($aboutTexts['vision_text']) ?></p>

                </div>

                <div class="sap-purpose-decoration"></div>

            </article>


            <article class="sap-purpose-block sap-mission">

                <div class="sap-purpose-number">02</div>

                <div class="sap-purpose-icon">
                    <i class="fa-solid fa-bullseye" aria-hidden="true"></i>
                </div>

                <div class="sap-purpose-content">

                    <span class="sap-purpose-label">
                        <?= e($aboutTexts['mission_label']) ?>
                    </span>

                    <h3><?= e($aboutTexts['mission_title']) ?></h3>

                    <p><?= e($aboutTexts['mission_text']) ?></p>

                </div>

                <div class="sap-purpose-decoration"></div>

            </article>

        </div>

    </section>


    <!-- ================= OBJECTIVES ================= -->

    <section class="sap-objectives">

        <div class="sap-section-heading">

            <div class="sap-heading-side">
                <span class="sap-heading-line"></span>
            </div>

            <div class="sap-heading-text">

                <span class="sap-overline">
                    <?= e($aboutTexts['goals_label']) ?>
                </span>

                <h2><?= e($aboutTexts['goals_title']) ?></h2>

                <p><?= e($aboutTexts['goals_subtitle']) ?></p>

            </div>

        </div>


        <div class="sap-objectives-list">

            <?php foreach ($aboutTexts['goals'] as $index => $goal): ?>

                <article class="sap-objective-item">

                    <div class="sap-objective-index">
                        <?= sprintf('%02d', $index + 1) ?>
                    </div>

                    <div class="sap-objective-icon">
                        <i class="fa-solid <?= e($goalIcons[$index]) ?>"
                           aria-hidden="true"></i>
                    </div>

                    <div class="sap-objective-text">
                        <p><?= e($goal) ?></p>
                    </div>

                    <div class="sap-objective-arrow">
                        <i class="fa-solid fa-arrow-up-left" aria-hidden="true"></i>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- ================= BENEFICIARIES ================= -->

    <section class="sap-community">

        <div class="sap-community-heading">

            <div>
                <span class="sap-overline">
                    <?= e($aboutTexts['beneficiaries_label']) ?>
                </span>

                <h2><?= e($aboutTexts['beneficiaries_title']) ?></h2>

                <p><?= e($aboutTexts['beneficiaries_subtitle']) ?></p>
            </div>

            <div class="sap-community-symbol">
                <i class="fa-solid fa-users" aria-hidden="true"></i>
            </div>

        </div>


        <div class="sap-community-grid">

            <?php foreach ($aboutTexts['beneficiaries'] as $index => $beneficiary): ?>

                <article class="sap-community-item">

                    <span class="sap-community-index">
                        <?= sprintf('%02d', $index + 1) ?>
                    </span>

                    <div class="sap-community-icon">
                        <i class="fa-solid <?= e($beneficiaryIcons[$index]) ?>"
                           aria-hidden="true"></i>
                    </div>

                    <p><?= e($beneficiary) ?></p>

                    <span class="sap-community-bottom"></span>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- ================= TEAM WORK ================= -->

<!-- ================= TEAM WORK ================= -->

<section class="sap-team">

    <div class="sap-team-heading">

        <span class="sap-overline">
            <?= e($aboutTexts['team_label']) ?>
        </span>

        <h2><?= e($aboutTexts['team_title']) ?></h2>

        <div class="sap-intro-line"></div>

        <p><?= e($aboutTexts['team_subtitle']) ?></p>

    </div>

    <!-- COMPLETE TEAM SLIDER -->

    <div class="sap-team-slider" dir="ltr">

        <div class="sap-team-track">

            <?php for ($copy = 0; $copy < 2; $copy++): ?>

                <div class="sap-team-group">

                    <?php foreach ($aboutTexts['team'] as $index => $member): ?>

                        <?php
                            $isPresident = ($index === 0);

                            if ($isPresident) {
                                $cardClass = 'sap-team-leader';
                            } else {
                                $cardClass = 'sap-team-member ' .
                                    (($index % 2 === 1)
                                        ? 'sap-team-tone-teal'
                                        : 'sap-team-tone-maroon');
                            }
                        ?>

                        <article
                            class="sap-team-card <?= $cardClass ?>"
                            dir="<?= e($dir) ?>"
                            <?= $copy === 1 ? 'aria-hidden="true"' : '' ?>
                        >

                            <?php if ($isPresident): ?>

                                <div class="sap-team-leader-badge">
                                    <i class="fa-solid fa-crown"></i>
                                    <?= e($aboutTexts['team_president']) ?>
                                </div>

                            <?php endif; ?>

                            <span class="sap-team-number">
                                <?= sprintf('%02d', $index + 1) ?>
                            </span>

                            <div class="sap-team-avatar <?= $isPresident ? 'sap-leader-avatar' : '' ?>">
                                <i
                                    class="fa-solid <?= e($member['icon']) ?>"
                                    aria-hidden="true"
                                ></i>
                            </div>

                            <div class="sap-team-info">

                                <h3><?= e($member['name']) ?></h3>

                                <span class="sap-team-role">
                                    <?= $isPresident
                                        ? e($aboutTexts['team_president'])
                                        : e($aboutTexts['team_member']) ?>
                                </span>

                            </div>

                            <div class="sap-team-card-decoration"></div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>

  

    <!-- ================= CLOSING ================= -->

    <section class="sap-closing">

        <div class="sap-closing-decoration"></div>

        <div class="sap-closing-icon">
            <i class="fa-solid fa-award" aria-hidden="true"></i>
        </div>

        <div class="sap-closing-content">

            <p><?= e($aboutTexts['closing']) ?></p>

            <strong><?= e($aboutTexts['university']) ?></strong>

            <span><?= e($aboutTexts['platform']) ?></span>

        </div>

        <div class="sap-closing-mark">STU</div>

    </section>

</main>


<style>

/* =====================================================
   STU ABOUT — PREMIUM ACADEMIC DESIGN
===================================================== */

.stu-about-premium {
    --sap-deep: #013d46;
    --sap-dark: #014f59;
    --sap-teal: #026070;
    --sap-maroon: #800000;
    --sap-gold: #c6a76b;
    --sap-ink: #203b41;
    --sap-muted: #73858a;
    --sap-line: #e7edef;

    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    padding: 30px 22px 65px;
    box-sizing: border-box;
    color: var(--sap-ink);
    font-family: 'Cairo', Tahoma, Arial, sans-serif;
    overflow: hidden;
}

.stu-about-premium *,
.stu-about-premium *::before,
.stu-about-premium *::after {
    box-sizing: border-box;
}

.stu-about-premium p,
.stu-about-premium h1,
.stu-about-premium h2,
.stu-about-premium h3 {
    overflow-wrap: break-word;
}


/* =====================================================
   HERO
===================================================== */

.sap-hero {
    position: relative;
    isolation: isolate;
    min-height: 275px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 35px 25px;
    color: var(--sap-deep);
    text-align: center;
    background: #fff;
    border: 1px solid #e9eeee;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(23,61,68,.045);
}

.sap-hero::before,
.sap-hero::after {
    position: absolute;
    content: "";
    pointer-events: none;
    border-radius: 50%;
}

.sap-hero::before {
    top: -100px;
    inset-inline-start: -80px;
    width: 220px;
    height: 220px;
    border: 1px solid rgba(2,96,112,.09);
    box-shadow:
        0 0 0 18px rgba(2,96,112,.025),
        0 0 0 38px rgba(2,96,112,.018);
}

.sap-hero::after {
    bottom: -115px;
    inset-inline-end: -70px;
    width: 230px;
    height: 230px;
    border: 1px solid rgba(128,0,0,.09);
    box-shadow:
        0 0 0 18px rgba(128,0,0,.025),
        0 0 0 38px rgba(128,0,0,.018);
}

.sap-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 690px;
    animation: sap-hero-enter .75s ease both;
}

.sap-hero-kicker {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 11px;
    margin-bottom: 12px;
    color: var(--sap-maroon);
    font-size: 11px;
    font-weight: 800;
}

.sap-kicker-line {
    display: block;
    width: 27px;
    height: 1px;
    background: var(--sap-gold);
}

.sap-hero-emblem {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 53px;
    height: 53px;
    margin: 0 auto 12px;
    color: var(--sap-teal);
    background: #f0f7f7;
    border: 1px solid #dcebec;
    border-radius: 15px;
    font-size: 22px;
    animation: sap-emblem-float 4s ease-in-out infinite;
}

.sap-hero-university {
    display: block;
    margin-bottom: 3px;
    color: #819195;
    font-size: 11px;
    font-weight: 700;
}

.sap-hero h1 {
    margin: 0;
    color: var(--sap-deep);
    font-size: clamp(27px, 4vw, 36px);
    font-weight: 900;
    line-height: 1.5;
}

.sap-hero-title-line {
    width: 43px;
    height: 3px;
    margin: 9px auto 10px;
    background: linear-gradient(90deg, var(--sap-teal), var(--sap-gold));
    border-radius: 5px;
}

.sap-hero-content > p {
    max-width: 600px;
    margin: 0 auto;
    color: #718287;
    font-size: 12px;
    line-height: 2;
}


/* =====================================================
   PURPOSE
===================================================== */

.sap-purpose {
    padding: 65px 0 30px;
}

.sap-section-intro {
    max-width: 690px;
    margin: 0 auto 38px;
    text-align: center;
}

.sap-overline {
    display: inline-block;
    margin-bottom: 9px;
    color: var(--sap-maroon);
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.2px;
}

.sap-section-intro h2 {
    margin: 0;
    color: var(--sap-deep);
    font-size: clamp(22px, 3vw, 29px);
    font-weight: 900;
    line-height: 1.8;
}

.sap-intro-line {
    width: 47px;
    height: 3px;
    margin: 17px auto 0;
    background: var(--sap-gold);
    border-radius: 5px;
}

.sap-purpose-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

.sap-purpose-block {
    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 290px;
    padding: 29px 29px 31px;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--sap-line);
    border-radius: 17px;
    box-shadow: 0 8px 30px rgba(23,61,68,.045);
    transition: transform .3s ease, box-shadow .3s ease;
}

.sap-purpose-block:hover {
    transform: translateY(-5px);
    box-shadow: 0 17px 36px rgba(23,61,68,.09);
}

.sap-vision {
    border-top: 3px solid var(--sap-teal);
}

.sap-mission {
    border-top: 3px solid var(--sap-maroon);
}

.sap-purpose-number {
    position: absolute;
    top: 12px;
    inset-inline-end: 22px;
    color: #edf1f2;
    font-size: 62px;
    font-weight: 900;
    line-height: 1;
    direction: ltr;
}

.sap-purpose-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    margin-bottom: 23px;
    color: var(--sap-teal);
    background: #edf5f6;
    border-radius: 14px;
    font-size: 22px;
}

.sap-mission .sap-purpose-icon {
    color: var(--sap-maroon);
    background: #f8eeee;
}

.sap-purpose-label {
    display: block;
    margin-bottom: 4px;
    color: var(--sap-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.sap-purpose-content h3 {
    margin: 0 0 13px;
    color: var(--sap-deep);
    font-size: 21px;
    font-weight: 900;
}

.sap-purpose-content p {
    margin: 0;
    color: #63767a;
    font-size: 13px;
    line-height: 2.3;
    text-align: justify;
}

.sap-purpose-decoration {
    position: absolute;
    bottom: -62px;
    inset-inline-end: -42px;
    width: 135px;
    height: 135px;
    border: 1px solid rgba(2,96,112,.08);
    border-radius: 50%;
    pointer-events: none;
}

.sap-purpose-decoration::before {
    position: absolute;
    inset: 14px;
    content: "";
    border: 1px solid rgba(2,96,112,.07);
    border-radius: 50%;
}


/* =====================================================
   OBJECTIVES
===================================================== */

.sap-objectives {
    padding: 45px 0 40px;
}

.sap-section-heading {
    display: flex;
    align-items: center;
    gap: 22px;
    margin-bottom: 27px;
}

.sap-heading-side {
    display: flex;
    align-items: center;
    gap: 11px;
}

.sap-heading-line {
    display: block;
    width: 2px;
    height: 55px;
    background: var(--sap-gold);
}

.sap-heading-text .sap-overline {
    margin-bottom: 2px;
}

.sap-heading-text h2 {
    margin: 0;
    color: var(--sap-deep);
    font-size: 26px;
    font-weight: 900;
}

.sap-heading-text p {
    margin: 4px 0 0;
    color: var(--sap-muted);
    font-size: 12px;
    line-height: 1.9;
}

.sap-objectives-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.sap-objective-item {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    min-height: 98px;
    padding: 17px 19px;
    background: #fff;
    border: 1px solid var(--sap-line);
    border-radius: 13px;
    transition: border-color .25s ease, background .25s ease,
                transform .25s ease, box-shadow .25s ease;
}

.sap-objective-item:hover {
    background: #f9fcfc;
    border-color: rgba(2,96,112,.3);
    transform: translateY(-3px);
    box-shadow: 0 9px 23px rgba(23,61,68,.055);
}

.sap-objective-index {
    flex: 0 0 34px;
    color: #c2d0d2;
    font-size: 17px;
    font-weight: 900;
    direction: ltr;
}

.sap-objective-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 43px;
    width: 43px;
    height: 43px;
    color: var(--sap-teal);
    background: #edf5f6;
    border-radius: 12px;
    font-size: 17px;
    transition: .25s ease;
}

.sap-objective-item:hover .sap-objective-icon {
    color: #fff;
    background: var(--sap-teal);
}

.sap-objective-text {
    flex: 1;
    min-width: 0;
}

.sap-objective-text p {
    margin: 0;
    color: #425d63;
    font-size: 12px;
    font-weight: 700;
    line-height: 2;
}

.sap-objective-arrow {
    flex: 0 0 24px;
    color: #c5d1d3;
    font-size: 12px;
    transition: transform .25s ease, color .25s ease;
}

.sap-objective-item:hover .sap-objective-arrow {
    color: var(--sap-maroon);
    transform: translate(-3px, -3px);
}


/* =====================================================
   COMMUNITY
===================================================== */

.sap-community {
    position: relative;
    padding: 35px 29px 31px;
    overflow: hidden;
    background: linear-gradient(130deg, #f0f6f7, #f9fbfb);
    border: 1px solid #e4edef;
    border-radius: 19px;
}

.sap-community-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.sap-community-heading h2 {
    margin: 0;
    color: var(--sap-deep);
    font-size: 25px;
    font-weight: 900;
}

.sap-community-heading p {
    margin: 6px 0 0;
    color: var(--sap-muted);
    font-size: 12px;
    line-height: 1.9;
}

.sap-community-symbol {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 58px;
    width: 58px;
    height: 58px;
    color: #fff;
    background: linear-gradient(140deg, var(--sap-teal), var(--sap-deep));
    border-radius: 17px;
    box-shadow: 0 9px 22px rgba(2,96,112,.16);
    font-size: 23px;
}

.sap-community-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.sap-community-item {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 165px;
    padding: 20px 12px 22px;
    overflow: hidden;
    text-align: center;
    background: #fff;
    border: 1px solid #e6edef;
    border-radius: 13px;
    transition: transform .3s ease, box-shadow .3s ease;
}

.sap-community-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 26px rgba(23,61,68,.08);
}

.sap-community-index {
    position: absolute;
    top: 10px;
    inset-inline-end: 13px;
    color: #dce5e6;
    font-size: 14px;
    font-weight: 900;
    direction: ltr;
}

.sap-community-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 49px;
    height: 49px;
    margin-bottom: 14px;
    color: var(--sap-teal);
    background: #edf5f6;
    border-radius: 14px;
    font-size: 20px;
    transition: .3s ease;
}

.sap-community-item:nth-child(even) .sap-community-icon {
    color: var(--sap-maroon);
    background: #f8eeee;
}

.sap-community-item:hover .sap-community-icon {
    transform: scale(1.08);
}

.sap-community-item p {
    margin: 0;
    color: var(--sap-ink);
    font-size: 12px;
    font-weight: 800;
    line-height: 1.9;
}

.sap-community-bottom {
    position: absolute;
    bottom: 0;
    inset-inline-start: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, var(--sap-teal), var(--sap-gold));
    transform: scaleX(0);
    transform-origin: right;
    transition: transform .3s ease;
}

.sap-community-item:hover .sap-community-bottom {
    transform: scaleX(1);
}


/* =====================================================
   TEAM WORK — PREMIUM DESIGN
===================================================== */

.sap-team {
    padding: 65px 0 35px;
}

.sap-team-heading {
    max-width: 700px;
    margin: 0 auto 35px;
    text-align: center;
}

.sap-team-heading h2 {
    margin: 0;
    color: var(--sap-deep);
    font-size: 29px;
    font-weight: 900;
}

.sap-team-heading p {
    margin: 14px 0 0;
    color: var(--sap-muted);
    font-size: 13px;
    line-height: 2.1;
}


/* Leader */

.sap-team-leader-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 24px;
}

.sap-team-card {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    text-align: center;
    background: #fff;
    border: 1px solid #e4edef;
    border-radius: 18px;
    transition: transform .3s ease, box-shadow .3s ease,
                border-color .3s ease;
}

.sap-team-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 35px rgba(1,61,70,.10);
    border-color: rgba(2,96,112,.28);
}

.sap-team-leader {
    width: 100%;
    max-width: 440px;
    min-height: 245px;
    padding: 36px 25px 27px;
    background:
        radial-gradient(circle at 50% 0%, rgba(198,167,107,.12), transparent 65%),
        linear-gradient(145deg, #fff, #f8fbfb);
    border: 1px solid rgba(198,167,107,.45);
    border-top: 4px solid var(--sap-gold);
    box-shadow: 0 9px 30px rgba(23,61,68,.055);
}

.sap-team-leader-badge {
    position: absolute;
    top: 14px;
    inset-inline-end: 15px;
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    color: #79591e;
    background: #f8f1e4;
    border: 1px solid #ead9b7;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 900;
}

.sap-team-leader-badge i {
    color: #b58b3e;
}

.sap-team-avatar {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 65px;
    height: 65px;
    margin-bottom: 17px;
    color: var(--sap-teal);
    background: #edf5f6;
    border: 1px solid #dcebec;
    border-radius: 20px;
    font-size: 25px;
    transition: transform .3s ease;
}

.sap-team-card:hover .sap-team-avatar {
    transform: translateY(-3px) scale(1.06);
}

.sap-leader-avatar {
    width: 75px;
    height: 75px;
    color: #fff;
    background: linear-gradient(145deg, #b18b4b, #80602c);
    border: 4px solid #f5ead5;
    box-shadow: 0 6px 18px rgba(181,139,62,.2);
    font-size: 29px;
}

.sap-team-info {
    position: relative;
    z-index: 1;
    width: 100%;
}

.sap-team-number {
    display: block;
    margin-bottom: 5px;
    color: #c1d0d2;
    font-size: 12px;
    font-weight: 900;
    direction: ltr;
}

.sap-team-info h3 {
    margin: 0 0 9px;
    color: var(--sap-deep);
    font-size: 16px;
    font-weight: 900;
    line-height: 1.9;
}

.sap-team-role {
    display: inline-block;
    padding: 5px 15px;
    color: var(--sap-teal);
    background: #edf5f6;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.sap-team-leader .sap-team-role {
    color: #79591e;
    background: #f8f1e4;
}


/* Members */

.sap-team-members {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.sap-team-member {
    min-height: 205px;
    padding: 28px 15px 23px;
    border-top: 3px solid var(--sap-teal);
    box-shadow: 0 7px 23px rgba(23,61,68,.035);
}

.sap-team-member:nth-child(even) {
    border-top-color: var(--sap-maroon);
}

.sap-team-member .sap-team-number {
    position: absolute;
    top: 12px;
    inset-inline-start: 15px;
    color: #dce5e6;
    font-size: 13px;
}

.sap-team-member .sap-team-info h3 {
    font-size: 14px;
}

.sap-team-member .sap-team-avatar {
    width: 55px;
    height: 55px;
    border-radius: 16px;
    font-size: 21px;
}

.sap-team-member:nth-child(even) .sap-team-avatar {
    color: var(--sap-maroon);
    background: #f8eeee;
    border-color: #f0dddd;
}

.sap-team-member .sap-team-card-decoration {
    position: absolute;
    bottom: -45px;
    inset-inline-end: -30px;
    width: 105px;
    height: 105px;
    border: 1px solid rgba(2,96,112,.07);
    border-radius: 50%;
    pointer-events: none;
}

.sap-team-member .sap-team-card-decoration::before {
    position: absolute;
    inset: 12px;
    content: "";
    border: 1px solid rgba(2,96,112,.06);
    border-radius: 50%;
}

.sap-team-leader .sap-team-card-decoration {
    position: absolute;
    bottom: -85px;
    inset-inline-end: -55px;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(198,167,107,.13);
    border-radius: 50%;
    pointer-events: none;
}

.sap-team-leader .sap-team-card-decoration::before {
    position: absolute;
    inset: 17px;
    content: "";
    border: 1px solid rgba(198,167,107,.10);
    border-radius: 50%;
}


/* =====================================================
   CLOSING
===================================================== */

.sap-closing {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    min-height: 135px;
    margin-top: 25px;
    padding: 24px 30px;
    overflow: hidden;
    color: #fff;
    background: linear-gradient(115deg, #014650, #01343d);
    border-radius: 16px;
}

.sap-closing-decoration {
    position: absolute;
    top: -90px;
    inset-inline-end: -20px;
    width: 220px;
    height: 220px;
    border: 1px solid rgba(198,167,107,.15);
    border-radius: 50%;
}

.sap-closing-decoration::before {
    position: absolute;
    inset: 17px;
    content: "";
    border: 1px solid rgba(198,167,107,.1);
    border-radius: 50%;
}

.sap-closing-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 49px;
    width: 49px;
    height: 49px;
    color: var(--sap-gold);
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(198,167,107,.35);
    border-radius: 14px;
    font-size: 21px;
}

.sap-closing-content {
    position: relative;
    z-index: 1;
}

.sap-closing-content p {
    margin: 0 0 8px;
    color: #fff;
    font-size: 15px;
    font-weight: 800;
    line-height: 1.9;
}

.sap-closing-content strong {
    display: block;
    color: #d9c69f;
    font-size: 11px;
    font-weight: 800;
}

.sap-closing-content > span {
    display: block;
    margin-top: 2px;
    color: rgba(255,255,255,.55);
    font-size: 10px;
}

.sap-closing-mark {
    position: absolute;
    bottom: -30px;
    inset-inline-end: 25px;
    color: rgba(255,255,255,.045);
    font-size: 100px;
    font-weight: 900;
    letter-spacing: -8px;
    direction: ltr;
}


/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes sap-hero-enter {
    from {
        opacity: 0;
        transform: translateY(15px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes sap-emblem-float {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-4px);
    }
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 900px) {

    .sap-community-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .sap-team-members {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 700px) {

    .stu-about-premium {
        padding: 20px 13px 42px;
    }

    .sap-hero {
        min-height: 245px;
        padding: 30px 16px;
        border-radius: 15px;
    }

    .sap-hero h1 {
        font-size: 29px;
    }

    .sap-hero-content > p {
        font-size: 11px;
    }

    .sap-purpose {
        padding-top: 42px;
    }

    .sap-section-intro {
        margin-bottom: 25px;
    }

    .sap-section-intro h2 {
        font-size: 21px;
    }

    .sap-purpose-grid {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .sap-purpose-block {
        min-height: auto;
        padding: 23px 20px 26px;
    }

    .sap-purpose-content p {
        font-size: 12px;
    }

    .sap-objectives {
        padding-top: 30px;
    }

    .sap-section-heading {
        gap: 13px;
    }

    .sap-heading-text h2 {
        font-size: 22px;
    }

    .sap-heading-text p {
        font-size: 11px;
    }

    .sap-objectives-list {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .sap-objective-item {
        min-height: 84px;
        padding: 13px;
        gap: 11px;
    }

    .sap-objective-index {
        flex-basis: 27px;
        font-size: 14px;
    }

    .sap-objective-icon {
        flex-basis: 38px;
        width: 38px;
        height: 38px;
        font-size: 15px;
    }

    .sap-objective-text p {
        font-size: 11px;
    }

    .sap-community {
        padding: 23px 14px;
    }

    .sap-community-heading {
        align-items: flex-start;
        gap: 10px;
    }

    .sap-community-heading h2 {
        font-size: 21px;
    }

    .sap-community-heading p {
        font-size: 11px;
    }

    .sap-community-symbol {
        flex-basis: 44px;
        width: 44px;
        height: 44px;
        font-size: 18px;
    }

    .sap-community-grid {
        gap: 9px;
    }

    .sap-community-item {
        min-height: 145px;
        padding: 17px 8px;
    }

    .sap-community-item p {
        font-size: 11px;
    }

    /* Team responsive */

    .sap-team {
        padding: 45px 0 25px;
    }

    .sap-team-heading {
        margin-bottom: 25px;
    }

    .sap-team-heading h2 {
        font-size: 24px;
    }

    .sap-team-heading p {
        font-size: 11px;
    }

    .sap-team-leader {
        min-height: 225px;
        padding: 38px 15px 23px;
    }

    .sap-team-members {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .sap-team-member {
        min-height: 150px;
        padding: 22px 12px;
    }

    .sap-team-member .sap-team-info h3 {
        font-size: 13px;
    }

    .sap-closing {
        justify-content: flex-start;
        gap: 13px;
        padding: 22px 16px;
    }

    .sap-closing-content p {
        font-size: 12px;
    }

    .sap-closing-mark {
        font-size: 75px;
    }

}


/* =====================================================
   REDUCED MOTION
===================================================== */

@media (prefers-reduced-motion: reduce) {

    .stu-about-premium *,
    .stu-about-premium *::before,
    .stu-about-premium *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }

}


/* =====================================================
   COMPLETE TEAM SLIDER — SLOW SMOOTH ANIMATION
===================================================== */

.sap-team-slider {
    position: relative;
    width: 100%;
    overflow: hidden;
    padding: 12px 2px 22px;
    direction: ltr;
}

.sap-team-track {
    display: flex;
    align-items: stretch;
    gap: 18px;
    width: max-content;
    animation: sap-team-slow-slide 90s linear infinite;
    will-change: transform;
}

/* إيقاف الحركة عند مرور الماوس */
.sap-team-slider:hover .sap-team-track {
    animation-play-state: paused;
}

/* حجم البطاقات */
.sap-team-track .sap-team-card {
    flex: 0 0 340px;
    width: 340px;
    min-width: 0;
}

/* بطاقة رئيس الفريق */
.sap-team-track .sap-team-leader {
    border-top: 3px solid var(--sap-gold);
}

.sap-team-track .sap-team-leader .sap-team-avatar {
    color: #a87924;
    background: #fbf4e7;
    border-color: #ead9b5;
}

/* الحفاظ على ألوان الأعضاء */
.sap-team-track .sap-team-member {
    border-top: 3px solid var(--sap-teal);
}



.sap-team-track .sap-team-card:nth-child(5) .sap-team-avatar,
.sap-team-track .sap-team-card:nth-child(6) .sap-team-avatar,
.sap-team-track .sap-team-card:nth-child(11) .sap-team-avatar,
.sap-team-track .sap-team-card:nth-child(12) .sap-team-avatar {
    color: var(--sap-maroon);
    background: #f8eeee;
    border-color: #f0dddd;
}

/* الحركة البطيئة */
@keyframes sap-team-slow-slide {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}

/* الشاشات المتوسطة */
@media (max-width: 900px) {
    .sap-team-track .sap-team-card {
        flex-basis: 290px;
        width: 290px;
    }
}

/* الهواتف */
@media (max-width: 600px) {
    .sap-team-track {
        gap: 12px;
        animation-duration: 75s;
    }

    .sap-team-track .sap-team-card {
        flex-basis: 260px;
        width: 260px;
    }
}

/* احترام إعداد تقليل الحركة */
@media (prefers-reduced-motion: reduce) {
    .sap-team-track {
        animation: none;
    }
}

/* =====================================================
   FINAL TEAM SLIDER — COMPACT PREMIUM
===================================================== */

.sap-team-slider {
    position: relative;
    width: 100%;
    overflow: hidden;
    padding: 10px 2px 20px;
    direction: ltr;
}

.sap-team-track {
    display: flex;
    align-items: stretch;
    width: max-content;
    gap: 0;
    animation: sap-team-final-slide 75s linear infinite;
    will-change: transform;
}

.sap-team-group {
    display: flex;
    flex: 0 0 auto;
    align-items: stretch;
    gap: 13px;
    padding-right: 13px;
}

.sap-team-slider:hover .sap-team-track {
    animation-play-state: paused;
}

/* جميع البطاقات */
.sap-team-slider .sap-team-card {
    flex: 0 0 255px;
    width: 255px;
    min-width: 255px;
    min-height: 175px;
    padding: 20px 13px 17px !important;
    border-radius: 15px;
}

/* الرئيس: الاحتفاظ باللون الذهبي الأصلي */
.sap-team-slider .sap-team-leader {
    border: 1px solid rgba(198,167,107,.45);
    border-top: 4px solid var(--sap-gold);
    background:
        radial-gradient(circle at 50% 0%, rgba(198,167,107,.12), transparent 65%),
        linear-gradient(145deg, #fff, #f8fbfb);
}

/* حجم شارة الرئيس */
.sap-team-slider .sap-team-leader-badge {
    top: 9px;
    inset-inline-end: 9px;
    padding: 5px 9px;
    font-size: 9px;
}

/* حجم أيقونات البطاقات */
.sap-team-slider .sap-team-avatar {
    width: 49px;
    height: 49px;
    min-width: 49px;
    margin-bottom: 10px;
    border-radius: 14px;
    font-size: 19px;
}

/* أيقونة الرئيس */
.sap-team-slider .sap-team-leader .sap-leader-avatar {
    width: 55px;
    height: 55px;
    min-width: 55px;
    color: #fff;
    background: linear-gradient(145deg, #b18b4b, #80602c);
    border: 4px solid #f5ead5;
    font-size: 21px;
}

/* اسم العضو */
.sap-team-slider .sap-team-info h3 {
    margin: 0 0 6px;
    font-size: 13px;
    line-height: 1.8;
}

/* رقم البطاقة */
.sap-team-slider .sap-team-number {
    font-size: 11px;
}

/* المسمى الوظيفي */
.sap-team-slider .sap-team-role {
    padding: 4px 11px;
    font-size: 9px;
}

/* الأعضاء بالتركوازي */
.sap-team-slider .sap-team-tone-teal {
    border: 1px solid #e4edef;
    border-top: 3px solid var(--sap-teal);
}

.sap-team-slider .sap-team-tone-teal .sap-team-avatar {
    color: var(--sap-teal);
    background: #edf5f6;
    border-color: #dcebec;
}

/* الأعضاء بالماروني */
.sap-team-slider .sap-team-tone-maroon {
    border: 1px solid #eee1e1;
    border-top: 3px solid var(--sap-maroon);
}

.sap-team-slider .sap-team-tone-maroon .sap-team-avatar {
    color: var(--sap-maroon);
    background: #f8eeee;
    border-color: #f0dddd;
}

.sap-team-slider .sap-team-tone-maroon .sap-team-role {
    color: var(--sap-maroon);
    background: #f8eeee;
}

/* حركة مستمرة دون فراغ */
@keyframes sap-team-final-slide {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}

/* الشاشات المتوسطة */
@media (max-width: 900px) {
    .sap-team-slider .sap-team-card {
        flex-basis: 235px;
        width: 235px;
        min-width: 235px;
    }
}

/* الهواتف */
@media (max-width: 600px) {
    .sap-team-group {
        gap: 10px;
        padding-right: 10px;
    }

    .sap-team-slider .sap-team-card {
        flex-basis: 220px;
        width: 220px;
        min-width: 220px;
        min-height: 165px;
        padding: 17px 11px 14px !important;
    }

    .sap-team-slider .sap-team-info h3 {
        font-size: 12px;
    }

    .sap-team-track {
        animation-duration: 65s;
    }
}

/* تقليل الحركة حسب إعدادات الجهاز */
@media (prefers-reduced-motion: reduce) {
    .sap-team-track {
        animation: none !important;
    }
}
/* أرقام بطاقات السلايدر في الجهة اليمنى */
.sap-team-slider .sap-team-number {
    position: absolute;
    top: 10px;
    inset-inline-end: 12px;
    inset-inline-start: auto;
    z-index: 2;
    direction: ltr;
}
/* أيقونة رند باللون التركوازي */
.sap-team-slider .sap-team-group .sap-team-card:nth-child(6) .sap-team-avatar {
    color: var(--sap-teal) !important;
    background: #edf5f6 !important;
    border-color: #dcebec !important;
}
/* =====================================================
   VISION & MISSION NUMBERS — LEFT POSITION
===================================================== */

/* وضع الأرقام في الجهة اليسرى */
.sap-purpose-block .sap-purpose-number {
    left: 22px !important;
    right: auto !important;
    inset-inline-start: 22px !important;
    inset-inline-end: auto !important;
    top: 12px;
    direction: ltr;
}

/* رقم الرؤية — تركوازي مثل الأيقونة */
.sap-purpose-block.sap-vision .sap-purpose-number {
    color: var(--sap-teal) !important;
}

/* رقم الرسالة — ماروني مثل الأيقونة */
.sap-purpose-block.sap-mission .sap-purpose-number {
    color: var(--sap-maroon) !important;
}
/* أرقام الرؤية والرسالة حسب اتجاه اللغة */

/* العربية: يسار */
.stu-about-premium[dir="rtl"] .sap-purpose-number {
    left: 22px !important;
    right: auto !important;
    inset-inline-start: 22px !important;
    inset-inline-end: auto !important;
}

/* الإنجليزية: يمين */
.stu-about-premium[dir="ltr"] .sap-purpose-number {
    right: 22px !important;
    left: auto !important;
    inset-inline-end: 22px !important;
    inset-inline-start: auto !important;
}

/* ألوان الأرقام حسب الأيقونات */
.sap-vision .sap-purpose-number {
    color: var(--sap-teal) !important;
}

.sap-mission .sap-purpose-number {
    color: var(--sap-maroon) !important;
}
/* إخفاء شارة رئيس الفريق أعلى البطاقة */
.stu-about-premium .sap-team-leader-badge {
    display: none !important;
}

</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
