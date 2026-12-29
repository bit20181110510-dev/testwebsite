<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

/*
|--------------------------------------------------------------------------
| منع عرض نسخة قديمة من الصفحة
|--------------------------------------------------------------------------
*/
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

/*
|--------------------------------------------------------------------------
| اللغة
|--------------------------------------------------------------------------
*/
$lang = $_SESSION['lang'] ?? 'ar';
$isArabic = ($lang === 'ar');

$pageTitle = $isArabic
    ? 'التشكيلات | منصة براءات الاختراع'
    : 'Formations | Patents Platform';

/*
|--------------------------------------------------------------------------
| جلب بيانات التشكيلات مباشرة من قاعدة البيانات
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        f.id,
        f.name_ar,
        f.name_en,
        f.sort_order,
        COUNT(DISTINCT p.id) AS published_count
    FROM formations f
    LEFT JOIN patents p
        ON p.formation_id = f.id
        AND p.status IN ('منشورة', 'published')
        AND p.deleted_at IS NULL
    WHERE f.is_active = 1
    GROUP BY
        f.id,
        f.name_ar,
        f.name_en,
        f.sort_order
    ORDER BY
        f.sort_order ASC,
        f.id ASC
";

$stmt = $pdo->query($sql);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| تحديد الاسم حسب اللغة مع إظهار الاسم البديل عند عدم توفره
|--------------------------------------------------------------------------
*/
foreach ($formations as &$formation) {

    $nameAr = trim((string)($formation['name_ar'] ?? ''));
    $nameEn = trim((string)($formation['name_en'] ?? ''));

    if ($isArabic) {
        $formation['display_name'] = $nameAr !== ''
            ? $nameAr
            : $nameEn;
    } else {
        $formation['display_name'] = $nameEn !== ''
            ? $nameEn
            : $nameAr;
    }
}
unset($formation);

require_once __DIR__ . '/includes/header.php';
?>

<style>
.ph-formations {
    padding: 35px 0 50px;
}

.ph-formations *,
.ph-formations *::before,
.ph-formations *::after {
    box-sizing: border-box;
}

.ph-formations__heading {
    text-align: center;
    margin-bottom: 32px;
}

.ph-formations__heading h1 {
    color: #026070;
    font-size: clamp(27px, 4vw, 38px);
    font-weight: 800;
    margin: 0 0 12px;
    line-height: 1.5;
}

.ph-formations__heading p {
    color: #667780;
    font-size: 16px;
    line-height: 1.9;
    margin: 0 auto;
    max-width: 650px;
}

.ph-formations__count {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 20px;
    padding: 9px 16px;
    border-radius: 30px;
    background: #eaf5f6;
    color: #026070;
    font-size: 14px;
    font-weight: 700;
}

.ph-formations__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.ph-formation-card {
    display: flex;
    flex-direction: column;
    min-height: 210px;
    padding: 25px;
    background: #fff;
    border: 1px solid #e5edef;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(18, 60, 70, .05);
    text-decoration: none !important;
    transition: transform .2s ease, box-shadow .2s ease,
                border-color .2s ease;
}

.ph-formation-card:hover {
    transform: translateY(-4px);
    border-color: #8bc7cc;
    box-shadow: 0 12px 28px rgba(18, 60, 70, .11);
}

.ph-formation-card__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    margin-bottom: 18px;
    border-radius: 12px;
    background: #eaf5f6;
    color: #026070;
    font-size: 23px;
    font-weight: 800;
}

.ph-formation-card__title {
    color: #193a42;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.8;
    margin: 0 0 15px;
    overflow-wrap: anywhere;
}

.ph-formation-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: auto;
    padding-top: 14px;
    border-top: 1px solid #edf1f2;
}

.ph-formation-card__number {
    color: #026070;
    font-size: 14px;
    font-weight: 700;
}

.ph-formation-card__arrow {
    color: #800000;
    font-size: 20px;
}

.ph-formations__empty {
    grid-column: 1 / -1;
    padding: 35px 20px;
    text-align: center;
    background: #f7fafb;
    border: 1px dashed #cbdcde;
    border-radius: 14px;
    color: #61747a;
    line-height: 2;
}

@media (max-width: 900px) {
    .ph-formations__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 560px) {
    .ph-formations {
        padding-top: 25px;
    }

    .ph-formations__grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .ph-formation-card {
        min-height: 180px;
        padding: 20px;
    }
}
</style>

<section class="ph-formations">

    <div class="ph-formations__heading">

        <h1>
            <?= $isArabic ? 'تشكيلات الجامعة' : 'University Formations' ?>
        </h1>

        <p>
            <?= $isArabic
                ? 'استعرض التشكيلات الجامعية واكتشف براءات الاختراع المنشورة ضمن كل تشكيل.'
                : 'Browse university formations and explore the patents published by each formation.' ?>
        </p>

        <div class="ph-formations__count">
            <?= $isArabic ? 'عدد التشكيلات:' : 'Total formations:' ?>
            <?= count($formations) ?>
        </div>

    </div>

    <div class="ph-formations__grid">

        <?php if (empty($formations)): ?>

            <div class="ph-formations__empty">
                <?= $isArabic
                    ? 'لا توجد تشكيلات فعّالة لعرضها حاليًا.'
                    : 'There are no active formations to display at the moment.' ?>
            </div>

        <?php else: ?>

            <?php foreach ($formations as $formation): ?>

                <a
                    class="ph-formation-card"
                    href="<?= e(APP_URL) ?>/formation-patents.php?id=<?= (int)$formation['id'] ?>"
                >

                    <div class="ph-formation-card__icon" aria-hidden="true">
                        +
                    </div>

                    <h2 class="ph-formation-card__title">
                        <?= e($formation['display_name']) ?>
                    </h2>

                    <div class="ph-formation-card__footer">

                        <span class="ph-formation-card__number">
                            <?= (int)$formation['published_count'] ?>

                            <?= $isArabic
                                ? 'براءة منشورة'
                                : 'published patents' ?>
                        </span>

                        <span class="ph-formation-card__arrow" aria-hidden="true">
                            <?= $isArabic ? '←' : '→' ?>
                        </span>

                    </div>

                </a>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
