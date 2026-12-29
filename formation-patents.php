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



/*

|--------------------------------------------------------------------------

| Formation validation

|--------------------------------------------------------------------------

*/

$formationId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);



if (!$formationId || $formationId < 1) {

    http_response_code(400);

    exit($isArabic ? 'رقم التشكيل غير صحيح.' : 'Invalid formation ID.');

}



/*

|--------------------------------------------------------------------------

| Fetch formation (مع صورة / شعار التشكيل)

|--------------------------------------------------------------------------

*/

try {

    $formationStmt = $pdo->prepare("

        SELECT id, name_ar, name_en, image

        FROM formations

        WHERE id = :id

          AND is_active = 1

        LIMIT 1

    ");



    $formationStmt->execute([

        'id' => $formationId

    ]);



} catch (Throwable $e) {

    /*

     * خطة بديلة: إذا لم يكن عمود image موجوداً بعد.

     */

    $formationStmt = $pdo->prepare("

        SELECT id, name_ar, name_en

        FROM formations

        WHERE id = :id

          AND is_active = 1

        LIMIT 1

    ");



    $formationStmt->execute([

        'id' => $formationId

    ]);

}



$formation = $formationStmt->fetch(PDO::FETCH_ASSOC);



if (!$formation) {

    http_response_code(404);

    exit($isArabic ? 'التشكيل غير موجود.' : 'Formation not found.');

}



/*

|--------------------------------------------------------------------------

| Formation name according to selected language

|--------------------------------------------------------------------------

*/

$formationName = $isArabic

    ? trim((string) ($formation['name_ar'] ?? ''))

    : trim((string) ($formation['name_en'] ?? ''));



if ($formationName === '') {

    $formationName = $isArabic

        ? trim((string) ($formation['name_en'] ?? ''))

        : trim((string) ($formation['name_ar'] ?? ''));

}



/*

|--------------------------------------------------------------------------

| Automatic image matching helpers

|--------------------------------------------------------------------------

| نفس الدوال الموجودة في header.php (محمية بـ function_exists

| حتى لا يحدث تعارض عند تضمين الملفين).

|--------------------------------------------------------------------------

*/

if (!function_exists('stuNameTokens')) {

    function stuNameTokens(string $text): array

    {

        $text = mb_strtolower($text, 'UTF-8');



        // إزالة التشكيل والتطويل

        $text = preg_replace('/[\x{064B}-\x{065F}\x{0640}]/u', '', $text);



        // توحيد الحروف

        $text = strtr($text, [

            'أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا',

            'ى' => 'ي', 'ة' => 'ه',

        ]);



        // توحيد كتابة "بولتكنك" بكل صيغها

        $text = preg_replace(

            '/(بوليتكنيك|بوليتكنك|بولتكنيك|بولتكنك|بوتكنك)/u',

            'بولتكنك',

            $text

        );



        $parts  = preg_split('/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);

        $tokens = [];



        foreach ($parts as $part) {



            if (mb_strlen($part) > 5 && mb_substr($part, 0, 3) === 'وال') {

                $part = mb_substr($part, 1);

            }



            if (mb_strlen($part) > 4 && mb_substr($part, 0, 2) === 'ال') {

                $part = mb_substr($part, 2);

            }



            foreach (['يات', 'ات', 'يه', 'ه', 'ي'] as $suffix) {

                $len = mb_strlen($suffix);



                if (

                    mb_strlen($part) - $len >= 3 &&

                    mb_substr($part, -$len) === $suffix

                ) {

                    $part = mb_substr($part, 0, -$len);

                    break;

                }

            }



            $tokens[$part] = true;

        }



        return array_keys($tokens);

    }

}



if (!function_exists('stuFindFormationImage')) {

    function stuFindFormationImage(string $name, array $fileTokens): string

    {

        $nameTokens = stuNameTokens($name);



        if (empty($nameTokens)) {

            return '';

        }



        $bestFile  = '';

        $bestScore = 0.0;



        foreach ($fileTokens as $file => $tokens) {



            $common = count(array_intersect($nameTokens, $tokens));

            $union  = count(array_unique(array_merge($nameTokens, $tokens)));



            if ($union === 0) {

                continue;

            }



            $score = $common / $union;



            if ($score > $bestScore) {

                $bestScore = $score;

                $bestFile  = $file;

            }

        }



        return $bestScore >= 0.5 ? $bestFile : '';

    }

}



/*

|--------------------------------------------------------------------------

| Formation logo

|--------------------------------------------------------------------------

| 1) إذا كان عمود image مملوءاً نستخدمه من assets/images/

| 2) إذا كان فارغاً نطابق الصورة تلقائياً حسب اسم التشكيل

| 3) إذا لم نجد شيئاً نعرض شعار الجامعة

|--------------------------------------------------------------------------

*/

$formationImageFile = trim((string) ($formation['image'] ?? ''));



if ($formationImageFile === '') {



    $formationImagesDir   = __DIR__ . '/assets/images';

    $formationImageTokens = [];



    if (is_dir($formationImagesDir)) {



        foreach (scandir($formationImagesDir) ?: [] as $imageName) {



            if (

                !preg_match('/\\.(png|jpe?g|webp|gif)$/i', $imageName) ||

                $imageName === 'logo-stu.png'

            ) {

                continue;

            }



            $formationImageTokens[$imageName] = stuNameTokens(

                pathinfo($imageName, PATHINFO_FILENAME)

            );

        }

    }



    $formationImageFile = stuFindFormationImage(

        trim((string) ($formation['name_ar'] ?? '')) !== ''

            ? (string) $formation['name_ar']

            : (string) ($formation['name_en'] ?? ''),

        $formationImageTokens

    );

}



/* هل للتشكيل صورة خاصة؟ (وإلا نعرض شعار الجامعة بشكل مناسب) */

$formationHasImage = $formationImageFile !== '';



$formationImageUrl = $formationHasImage

    ? APP_URL . '/assets/images/' . rawurlencode(basename($formationImageFile))

    : APP_URL . '/assets/images/logo-stu.png';



/*

|--------------------------------------------------------------------------

| Search & filters

|--------------------------------------------------------------------------

| البحث: اسم المؤلف / المخترع / عنوان البراءة / رقم البراءة

| الفلترة: صنف البراءة / نوع البراءة / السنة الدراسية

| السنة الدراسية تبدأ 1/9 من السنة السابقة وتنتهي 31/8 من السنة الحالية.

|--------------------------------------------------------------------------

*/

$searchQuery = trim((string) ($_GET['q'] ?? ''));



if (mb_strlen($searchQuery) > 100) {

    $searchQuery = mb_substr($searchQuery, 0, 100);

}



/*

 * فلاتر متعددة الاختيار (علامة صح):

 * - داخل المجموعة الواحدة: أي قيمة محددة (OR)

 * - بين المجموعات: يجب تحقق الكل (AND)

 */

$cleanList = static function ($value): array {

    $list = [];



    foreach ((array) $value as $item) {

        $item = trim((string) $item);



        if ($item !== '' && mb_strlen($item) <= 150) {

            $list[$item] = $item;

        }

    }



    return array_slice(array_values($list), 0, 50);

};



$filterCategories = $cleanList($_GET['category'] ?? []);

$filterTypes      = $cleanList($_GET['type'] ?? []);



$filterYears = [];



foreach ((array) ($_GET['year'] ?? []) as $yearItem) {

    $yearValue = filter_var(

        $yearItem,

        FILTER_VALIDATE_INT,

        ['options' => ['min_range' => 1900, 'max_range' => 2200]]

    );



    if ($yearValue !== false) {

        $filterYears[(int) $yearValue] = (int) $yearValue;

    }

}



$filterYears = array_slice(array_values($filterYears), 0, 30);



$activeFilterCount = count($filterCategories)

    + count($filterTypes)

    + count($filterYears);



$hasFilters = $searchQuery !== '' || $activeFilterCount > 0;



$baseWhere = "formation_id = :formation_id

      AND status IN ('منشورة', 'published')

      AND deleted_at IS NULL";



/* إجمالي براءات التشكيل (بدون فلترة) */

$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM patents WHERE {$baseWhere}");

$totalStmt->execute(['formation_id' => $formationId]);

$totalCount = (int) $totalStmt->fetchColumn();



/* خيارات القوائم المنسدلة */

$categoryOptions = [];

$typeOptions     = [];

$yearOptions     = [];



try {

    $optStmt = $pdo->prepare("

        SELECT DISTINCT category

        FROM patents

        WHERE {$baseWhere}

          AND category IS NOT NULL AND category <> ''

        ORDER BY category ASC

    ");

    $optStmt->execute(['formation_id' => $formationId]);

    $categoryOptions = $optStmt->fetchAll(PDO::FETCH_COLUMN);



    $optStmt = $pdo->prepare("

        SELECT DISTINCT specialization

        FROM patents

        WHERE {$baseWhere}

          AND specialization IS NOT NULL AND specialization <> ''

        ORDER BY specialization ASC

    ");

    $optStmt->execute(['formation_id' => $formationId]);

    $typeOptions = $optStmt->fetchAll(PDO::FETCH_COLUMN);



    $optStmt = $pdo->prepare("

        SELECT DISTINCT

            CASE

                WHEN MONTH(issue_date) >= 9 THEN YEAR(issue_date)

                ELSE YEAR(issue_date) - 1

            END AS academic_start

        FROM patents

        WHERE {$baseWhere}

          AND issue_date IS NOT NULL

        ORDER BY academic_start DESC

    ");

    $optStmt->execute(['formation_id' => $formationId]);

    $yearOptions = array_map('intval', $optStmt->fetchAll(PDO::FETCH_COLUMN));



} catch (Throwable $e) {

    error_log('Formation filters error: ' . $e->getMessage());

}



/* الاستعلام الرئيسي مع الفلاتر */

$conditions = [$baseWhere];

$params     = ['formation_id' => $formationId];



if ($searchQuery !== '') {

    $like = '%' . str_replace(

        ['\\', '%', '_'],

        ['\\\\', '\%', '\_'],

        $searchQuery

    ) . '%';



    $conditions[] = "(

                      COALESCE(NULLIF(applicant_name, ''), inventor_name) LIKE :q1

                      OR title LIKE :q2

                      OR patent_number LIKE :q3)";



    $params['q1'] = $like;

    $params['q2'] = $like;

    $params['q3'] = $like;

}



if (!empty($filterCategories)) {

    $placeholders = [];



    foreach ($filterCategories as $i => $value) {

        $key = 'cat' . $i;

        $placeholders[] = ':' . $key;

        $params[$key] = $value;

    }



    $conditions[] = 'category IN (' . implode(',', $placeholders) . ')';

}



if (!empty($filterTypes)) {

    $placeholders = [];



    foreach ($filterTypes as $i => $value) {

        $key = 'typ' . $i;

        $placeholders[] = ':' . $key;

        $params[$key] = $value;

    }



    $conditions[] = 'specialization IN (' . implode(',', $placeholders) . ')';

}



if (!empty($filterYears)) {

    $yearConditions = [];



    foreach ($filterYears as $i => $yearStart) {

        $yearConditions[] = "(issue_date >= :ys{$i} AND issue_date <= :ye{$i})";

        $params['ys' . $i] = $yearStart . '-09-01';

        $params['ye' . $i] = ($yearStart + 1) . '-08-31';

    }



    $conditions[] = '(' . implode(' OR ', $yearConditions) . ')';

}



$patentsStmt = $pdo->prepare("

    SELECT

        id,

        title,

        patent_number,

        deposit_number,

        applicant_name,

        inventor_name,

        issue_date,

        category,

        specialization,

        description

    FROM patents

    WHERE " . implode(' AND ', $conditions) . "

    ORDER BY published_at DESC, id DESC

");



$patentsStmt->execute($params);



$patents = $patentsStmt->fetchAll(PDO::FETCH_ASSOC);



/*

|--------------------------------------------------------------------------

| Page title

|--------------------------------------------------------------------------

*/

$pageTitle = ($isArabic ? 'براءات التشكيل: ' : 'Formation patents: ')

    . $formationName;



/*

|--------------------------------------------------------------------------

| Preserve current page when switching languages

|--------------------------------------------------------------------------

*/

$currentPageUrl = APP_URL . '/formation-patents.php?id=' . $formationId;



/*

|--------------------------------------------------------------------------

| Header

|--------------------------------------------------------------------------

*/

require_once __DIR__ . '/includes/header.php';

?>



<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">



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

    max-width: 1240px;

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

   HERO CARD  (Formation heading with logo)

\========================================================= */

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



/* خط ذهبي علوي */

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



/* دوائر زخرفية متداخلة في الزاوية */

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



/* شريط سفلي ثلاثي الألوان */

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



/* ---------- Breadcrumb ---------- */

.ph-hero__crumbs {

    position: relative;

    z-index: 1;

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 8px;

    padding: 16px 34px 0;

    color: rgba(255, 255, 255, .7);

    font-size: 12.5px;

    font-weight: 600;

}



.ph-hero__crumbs a {

    color: rgba(255, 255, 255, .85);

    text-decoration: none;

    transition: color .2s ease;

}



.ph-hero__crumbs a:hover {

    color: var(--hero-gold-1);

}



.ph-hero__crumbs-sep {

    color: var(--hero-gold-2);

    font-size: 14px;

    line-height: 1;

}



.ph-hero__crumbs-current {

    max-width: 60ch;

    overflow: hidden;

    color: var(--hero-gold-1);

    text-overflow: ellipsis;

    white-space: nowrap;

}



/* ---------- Layout ---------- */

.ph-hero__inner {

    position: relative;

    z-index: 1;

    display: flex;

    align-items: center;

    gap: 28px;

    padding: 20px 34px 34px;

}



/* ---------- Logo frame ---------- */

.ph-hero__logo-wrap {

    position: relative;

    isolation: isolate;

    flex: 0 0 auto;

    padding: 4px;

    background: linear-gradient(

        135deg,

        var(--hero-gold-1),

        var(--hero-gold-2) 50%,

        var(--hero-gold-3)

    );

    border-radius: 28px;

    box-shadow:

        0 0 0 7px rgba(255, 255, 255, .07),

        0 16px 32px rgba(0, 0, 0, .38);

    transition: transform .35s ease;

}



/* توهج ذهبي خلف الشعار */

.ph-hero__logo-wrap::before {

    position: absolute;

    inset: -16px;

    z-index: -1;

    background: radial-gradient(circle, rgba(251, 227, 168, .38), transparent 70%);

    filter: blur(14px);

    content: "";

}



.ph-hero:hover .ph-hero__logo-wrap {

    transform: translateY(-3px) scale(1.02);

}



.ph-hero__logo {

    display: block;

    width: 116px;

    height: 116px;

    overflow: hidden;

    background: #fff;

    border-radius: 24px;

}



.ph-hero__logo img {

    display: block;

    width: 100%;

    height: 100%;

    object-fit: cover;

    color: #174750;

    font-size: 10px;

    line-height: 1.3;

}



/* شعار الجامعة الاحتياطي: لا نقصّه */

.ph-hero__logo.is-fallback {

    padding: 14px;

}



.ph-hero__logo.is-fallback img {

    object-fit: contain;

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

    font-size: clamp(22px, 3.4vw, 33px);

    font-weight: 900;

    line-height: 1.5;

    overflow-wrap: anywhere;

    text-shadow: 0 2px 10px rgba(0, 0, 0, .3);

}



.ph-patents .ph-hero__desc {

    max-width: 62ch;

    margin: 0;

    color: #cfe8ec;

    font-size: 14.5px;

    font-weight: 600;

    line-height: 1.9;

}



/* ---------- Stat block ---------- */

.ph-hero__stat {

    display: flex;

    flex: 0 0 auto;

    flex-direction: column;

    align-items: center;

    gap: 4px;

    min-width: 156px;

    margin-inline-start: auto;

    padding: 16px 24px 14px;

    text-align: center;

    background: linear-gradient(180deg, rgba(255, 255, 255, .13), rgba(255, 255, 255, .05));

    border: 1px solid rgba(255, 255, 255, .2);

    border-radius: 20px;

    -webkit-backdrop-filter: blur(8px);

    backdrop-filter: blur(8px);

    box-shadow:

        inset 0 1px 0 rgba(255, 255, 255, .22),

        0 12px 26px rgba(0, 0, 0, .22);

}



.ph-hero__stat-icon {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    width: 34px;

    height: 34px;

    color: #4a0000;

    background: linear-gradient(135deg, var(--hero-gold-1), var(--hero-gold-2));

    border-radius: 11px;

    box-shadow: 0 4px 10px rgba(0, 0, 0, .25);

}



.ph-hero__stat-icon svg {

    width: 18px;

    height: 18px;

}



.ph-patents .ph-hero__stat-number {

    margin-top: 4px;

    background: linear-gradient(180deg, #fff 10%, var(--hero-gold-1) 60%, var(--hero-gold-2));

    -webkit-background-clip: text;

    background-clip: text;

    -webkit-text-fill-color: transparent;

    color: var(--hero-gold-1);

    font-size: 42px;

    font-weight: 900;

    line-height: 1.1;

    font-variant-numeric: tabular-nums;

}



.ph-patents .ph-hero__stat-label {

    padding-top: 6px;

    color: #d6edf0;

    border-top: 1px solid rgba(255, 255, 255, .16);

    font-size: 12.5px;

    font-weight: 800;

    line-height: 1.6;

}



@keyframes ph-hero-rise {

    from { opacity: 0; transform: translateY(14px); }

    to   { opacity: 1; transform: translateY(0); }

}



@media (prefers-reduced-motion: reduce) {

    .ph-hero,

    .ph-hero__logo-wrap {

        animation: none;

        transition: none;

    }

}



/* ---------- Search & filters (compact) ---------- */

.ph-filter {

    position: relative;

    z-index: 20;

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 8px;

    margin-bottom: 22px;

    padding: 10px;

    background: #fff;

    border: 1px solid var(--ph-line);

    border-radius: 14px;

    box-shadow: 0 4px 14px rgba(16, 52, 60, .06);

}



.ph-filter__search {

    position: relative;

    display: flex;

    flex: 2 1 280px;

    min-width: 0;

}



.ph-filter__search-icon {

    position: absolute;

    top: 50%;

    <?= $isArabic ? 'right' : 'left' ?>: 14px;

    width: 18px;

    height: 18px;

    color: var(--ph-primary);

    transform: translateY(-50%);

    pointer-events: none;

}



.ph-filter__input {

    width: 100%;

    min-width: 0;

    height: 44px;

    padding: 0 <?= $isArabic ? '42px 0 92px' : '92px 0 42px' ?>;

    color: var(--ph-ink);

    background: var(--ph-soft);

    border: 2px solid transparent;

    border-radius: 10px;

    font-family: inherit;

    font-size: 14px;

    font-weight: 600;

    transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;

}



.ph-filter__input::placeholder {

    color: #7f9398;

    font-size: 13px;

    font-weight: 500;

}



.ph-filter__input:focus {

    outline: none;

    background: #fff;

    border-color: var(--ph-primary);

    box-shadow: 0 0 0 3px rgba(2, 96, 112, .12);

}



.ph-filter__submit {

    position: absolute;

    top: 5px;

    <?= $isArabic ? 'left' : 'right' ?>: 5px;

    height: 34px;

    padding: 0 16px;

    color: #fff;

    background: linear-gradient(135deg, #8d2243, var(--ph-accent));

    border: 0;

    border-radius: 8px;

    font-family: inherit;

    font-size: 13px;

    font-weight: 800;

    cursor: pointer;

    transition: opacity .2s ease;

}



.ph-filter__submit:hover {

    opacity: .9;

}



/* ---------- قائمة التصفية المنسدلة (علامة صح) ---------- */

.ph-dd {

    position: relative;

    flex: 1 1 230px;

    min-width: 0;

}



.ph-dd__toggle {

    display: flex;

    align-items: center;

    gap: 9px;

    height: 44px;

    padding: 0 14px;

    color: var(--ph-ink);

    background: #fff;

    border: 1px solid #d3e1e4;

    border-radius: 10px;

    font-size: 13px;

    font-weight: 700;

    list-style: none;

    cursor: pointer;

    user-select: none;

    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;

}



.ph-dd__toggle::-webkit-details-marker {

    display: none;

}



.ph-dd__toggle:hover,

.ph-dd[open] > .ph-dd__toggle {

    border-color: var(--ph-primary);

}



.ph-dd[open] > .ph-dd__toggle {

    box-shadow: 0 0 0 3px rgba(2, 96, 112, .12);

}



.ph-dd.is-active > .ph-dd__toggle {

    color: var(--ph-primary-dark);

    background: #eaf5f6;

    border-color: var(--ph-primary);

}



.ph-dd__icon {

    width: 17px;

    height: 17px;

    flex: 0 0 17px;

    color: var(--ph-primary);

}



.ph-dd__text {

    flex: 1 1 auto;

    min-width: 0;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}



.ph-dd__count {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 22px;

    height: 22px;

    padding: 0 6px;

    color: #fff;

    background: var(--ph-accent);

    border-radius: 30px;

    font-size: 12px;

    font-weight: 800;

}



.ph-dd__chevron {

    width: 15px;

    height: 15px;

    flex: 0 0 15px;

    color: var(--ph-primary);

    transition: transform .2s ease;

}



.ph-dd[open] .ph-dd__chevron {

    transform: rotate(180deg);

}



.ph-dd__panel {

    position: absolute;

    z-index: 50;

    top: calc(100% + 6px);

    inset-inline-start: 0;

    width: max(100%, 320px);

    max-width: 92vw;

    overflow: hidden;

    background: #fff;

    border: 1px solid #d3e1e4;

    border-top: 3px solid var(--ph-accent);

    border-radius: 12px;

    box-shadow: 0 16px 36px rgba(14, 45, 51, .18);

}



.ph-dd__body {

    max-height: min(55vh, 380px);

    overflow-y: auto;

    padding: 6px 12px 10px;

}



.ph-dd__group + .ph-dd__group {

    border-top: 1px dashed #d3e1e4;

}



.ph-dd__title {

    padding: 10px 0 6px;

    color: var(--ph-accent);

    font-size: 12.5px;

    font-weight: 900;

}



.ph-dd__option {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 7px 8px;

    border-radius: 8px;

    color: var(--ph-ink);

    font-size: 13.5px;

    font-weight: 600;

    line-height: 1.6;

    cursor: pointer;

    transition: background-color .15s ease;

}



.ph-dd__option:hover {

    background: var(--ph-soft);

}



.ph-dd__option input {

    width: 17px;

    height: 17px;

    flex: 0 0 17px;

    margin: 0;

    accent-color: var(--ph-primary);

    cursor: pointer;

}



.ph-dd__option span {

    min-width: 0;

    overflow-wrap: anywhere;

}



.ph-dd__empty {

    padding: 14px 4px;

    color: var(--ph-muted);

    font-size: 13px;

    font-weight: 600;

}



.ph-dd__actions {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    padding: 10px 12px;

    background: #fafcfc;

    border-top: 1px solid var(--ph-line);

}



.ph-dd__apply {

    height: 36px;

    padding: 0 22px;

    color: #fff;

    background: linear-gradient(135deg, #8d2243, var(--ph-accent));

    border: 0;

    border-radius: 8px;

    font-family: inherit;

    font-size: 13px;

    font-weight: 800;

    cursor: pointer;

}



.ph-dd__apply:hover {

    opacity: .9;

}



.ph-dd__clear {

    color: var(--ph-muted);

    font-size: 13px;

    font-weight: 800;

    text-decoration: none;

}



.ph-dd__clear:hover {

    color: var(--ph-accent);

    text-decoration: underline;

}



/* سطر النتائج: يظهر فقط عند وجود بحث أو فلتر */

.ph-filter__status {

    display: flex;

    align-items: center;

    justify-content: space-between;

    flex: 1 1 100%;

    gap: 10px;

    padding: 4px 4px 0;

    color: var(--ph-muted);

    font-size: 13px;

    font-weight: 700;

}



.ph-filter__status strong {

    color: var(--ph-accent);

    font-weight: 900;

}



.ph-filter__reset {

    color: var(--ph-accent);

    font-weight: 800;

    text-decoration: none;

}



.ph-filter__reset:hover {

    text-decoration: underline;

}



/* ---------- Grid ---------- */

.ph-patents__grid {

    display: grid;

    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 16px;

}



/* ---------- Card ---------- */

.ph-patent-card {

    position: relative;

    display: flex;

    flex-direction: column;

    min-width: 0;

    overflow: hidden;

    background: #fff;

    border: 1px solid var(--ph-line);

    border-radius: 14px;

    box-shadow: 0 2px 8px rgba(16, 52, 60, .05);

    text-decoration: none;

    color: inherit;

    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;

}



.ph-patent-card::before {

    content: "";

    display: block;

    height: 3px;

    background: linear-gradient(90deg, var(--ph-accent), #a3304f);

}



.ph-patent-card:hover {

    transform: translateY(-3px);

    border-color: #d9a9b8;

    box-shadow: 0 12px 28px rgba(123, 30, 58, .15);

}



.ph-patent-card:focus-visible {

    outline: 3px solid rgba(2, 96, 112, .35);

    outline-offset: 2px;

}



.ph-patent-card__body {

    flex: 1;

    padding: 14px 16px 4px;

}



.ph-patent-card__top {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 8px;

    margin-bottom: 8px;

}



.ph-patent-card__icon {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

    width: 32px;

    height: 32px;

    border-radius: 9px;

    background: var(--ph-soft);

    color: var(--ph-primary);

}



.ph-patent-card__icon svg {

    width: 18px;

    height: 18px;

}



.ph-patent-card__badge {

    display: inline-block;

    max-width: 75%;

    padding: 2px 10px;

    border-radius: 30px;

    background: #f7e6eb;

    color: #6b1530;

    border: 1px solid #ecc9d3;

    font-size: 12px;

    font-weight: 800;

    line-height: 1.7;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}



.ph-patent-card h2 {

    margin: 0 0 10px;

    color: var(--ph-ink);

    font-size: 17px;

    font-weight: 900;

    line-height: 1.65;

    overflow-wrap: anywhere;

    display: -webkit-box;

    -webkit-line-clamp: 2;

    -webkit-box-orient: vertical;

    overflow: hidden;

}



.ph-patent-card:hover h2 {

    color: var(--ph-accent);

}



/* ---------- Meta rows ---------- */

.ph-patent-card__meta {

    display: grid;

    margin: 0;

    background: var(--ph-soft);

    border-radius: 10px;

    padding: 2px 12px;

}



.ph-patent-card__row {

    display: flex;

    align-items: baseline;

    justify-content: space-between;

    gap: 10px;

    padding: 6px 0;

    font-size: 13.5px;

    line-height: 1.6;

    border-bottom: 1px dashed #d3e1e4;

}



.ph-patent-card__row:last-child {

    border-bottom: 0;

}



.ph-patent-card__label {

    flex-shrink: 0;

    color: var(--ph-muted);

    font-weight: 700;

}



.ph-patent-card__value {

    min-width: 0;

    color: var(--ph-ink);

    font-size: 14px;

    font-weight: 800;

    text-align: <?= $isArabic ? 'left' : 'right' ?>;

    overflow-wrap: anywhere;

}



/* ---------- Description ---------- */

.ph-patent-card__description {

    margin: 10px 0 4px;

    color: var(--ph-muted);

    font-size: 13.5px;

    font-weight: 500;

    line-height: 1.85;

    overflow-wrap: anywhere;

    display: -webkit-box;

    -webkit-line-clamp: 2;

    -webkit-box-orient: vertical;

    overflow: hidden;

}



/* ---------- Footer ---------- */

.ph-patent-card__footer {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 8px;

    margin-top: 10px;

    padding: 9px 16px;

    border-top: 1px solid var(--ph-line);

    background: #fafcfc;

    font-size: 12.5px;

}



.ph-patent-card__date {

    color: var(--ph-muted);

    font-weight: 600;

}



.ph-patent-card__more {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    margin-<?= $isArabic ? 'right' : 'left' ?>: auto;

    color: var(--ph-accent);

    font-weight: 900;

}



.ph-patent-card__more span {

    display: inline-block;

    transition: transform .2s ease;

}



.ph-patent-card:hover .ph-patent-card__more span {

    transform: translateX(<?= $isArabic ? '-4px' : '4px' ?>);

}



/* ---------- Empty ---------- */

.ph-patents__empty {

    padding: 40px 20px;

    text-align: center;

    color: var(--ph-muted);

    font-weight: 700;

    background: var(--ph-soft);

    border: 1px dashed #ccdadd;

    border-radius: 14px;

    line-height: 2;

}



@media (max-width: 1000px) {

    .ph-patents__grid {

        grid-template-columns: repeat(2, minmax(0, 1fr));

    }

}



@media (max-width: 800px) {

    .ph-hero__crumbs {

        padding: 14px 22px 0;

    }



    .ph-hero__inner {

        flex-wrap: wrap;

        gap: 20px;

        padding: 18px 22px 28px;

    }



    .ph-hero__logo {

        width: 92px;

        height: 92px;

        border-radius: 20px;

    }



    .ph-hero__logo-wrap {

        border-radius: 24px;

    }



    /* الإحصائية تصبح شريطاً أفقياً بعرض كامل */

    .ph-hero__stat {

        flex: 1 1 100%;

        flex-direction: row;

        justify-content: space-between;

        gap: 14px;

        min-width: 0;

        margin-inline-start: 0;

        padding: 12px 18px;

        border-radius: 16px;

    }



    .ph-patents .ph-hero__stat-number {

        margin-top: 0;

        font-size: 32px;

    }



    .ph-patents .ph-hero__stat-label {

        padding-top: 0;

        border-top: 0;

    }

}



@media (max-width: 620px) {

    .ph-dd {

        flex-basis: 100%;

    }



    .ph-dd__panel {

        width: 100%;

        max-width: 100%;

    }



    .ph-patents__grid {

        grid-template-columns: 1fr;

    }



    .ph-hero {

        border-radius: 18px;

    }



    .ph-hero__inner {

        gap: 16px;

    }



    .ph-hero__logo {

        width: 74px;

        height: 74px;

        border-radius: 16px;

    }



    .ph-hero__logo.is-fallback {

        padding: 10px;

    }



    .ph-hero__logo-wrap {

        padding: 3px;

        border-radius: 19px;

        box-shadow:

            0 0 0 5px rgba(255, 255, 255, .07),

            0 10px 22px rgba(0, 0, 0, .35);

    }



    .ph-patents .ph-hero__desc {

        font-size: 13px;

        line-height: 1.8;

    }



    .ph-hero__eyebrow {

        font-size: 11.5px;

    }

}
/* =====================================================
   GLOBAL STICKY FOOTER LAYOUT
   جميع صفحات المنصة والتشكيلات
===================================================== */

html {
    min-height: 100%;
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* المحتوى الرئيسي يتمدد لدفع الفوتر للأسفل */
main,
.page-content,
.site-content,
.ph-patents {
    flex-grow: 1;
}

/* الفوتر يبقى بعد المحتوى */
.site-footer,
footer {
    flex-shrink: 0;
    margin-top: auto;
    width: 100%;
    position: relative;
}

/* دعم الموبايل */
@media (max-width: 768px) {
    body {
        min-height: 100vh;
    }

    .site-footer,
    footer {
        margin-top: auto;
    }
}

</style>



<section class="ph-patents">



    <!-- =====================================================

         HERO CARD (FORMATION + LOGO)

    ====================================================== -->



    <header class="ph-hero">



        <nav

            class="ph-hero__crumbs"

            aria-label="<?= e($isArabic ? 'مسار التنقل' : 'Breadcrumb') ?>"

        >

            <a href="<?= e(APP_URL) ?>/index.php?lang=<?= e($lang) ?>">

                <?= $isArabic ? 'الرئيسية' : 'Home' ?>

            </a>



            <span class="ph-hero__crumbs-sep" aria-hidden="true">

                <?= $isArabic ? '‹' : '›' ?>

            </span>



            <span class="ph-hero__crumbs-current" aria-current="page">

                <?= e($formationName) ?>

            </span>

        </nav>



        <div class="ph-hero__inner">



            <span class="ph-hero__logo-wrap">

                <span class="ph-hero__logo<?= $formationHasImage ? '' : ' is-fallback' ?>">

                    <img

                        src="<?= e($formationImageUrl) ?>"

                        alt="<?= e($formationName) ?>"

                    >

                </span>

            </span>



            <div class="ph-hero__text">



                <span class="ph-hero__eyebrow">

                    <?= $isArabic ? 'التشكيل' : 'Formation' ?>

                </span>



                <h1 class="ph-hero__title"><?= e($formationName) ?></h1>



                <p class="ph-hero__desc">

                    <?= $isArabic

                        ? 'براءات الاختراع المنشورة التابعة لهذا التشكيل.'

                        : 'Published patents belonging to this formation.' ?>

                </p>



            </div>



            <div class="ph-hero__stat">



                <span class="ph-hero__stat-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                        <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/>

                        <path d="M14 3v5h5"/>

                        <path d="M9 13h6M9 17h4"/>

                    </svg>

                </span>



                <strong class="ph-hero__stat-number">

                    <?= (int) $totalCount ?>

                </strong>



                <span class="ph-hero__stat-label">

                    <?= $isArabic ? 'عدد البراءات' : 'Patent count' ?>

                </span>



            </div>



        </div>



        <span class="ph-hero__line" aria-hidden="true"></span>



    </header>



    <!-- =====================================================

         SEARCH & FILTERS

    ====================================================== -->



    <form

        class="ph-filter"

        method="get"

        action="<?= e(APP_URL) ?>/formation-patents.php"

        role="search"

    >

        <input type="hidden" name="id" value="<?= (int) $formationId ?>">

        <input type="hidden" name="lang" value="<?= e($lang) ?>">



        <div class="ph-filter__search">



            <svg

                class="ph-filter__search-icon"

                viewBox="0 0 24 24"

                fill="none"

                stroke="currentColor"

                stroke-width="2.2"

                stroke-linecap="round"

                stroke-linejoin="round"

                aria-hidden="true"

            >

                <circle cx="11" cy="11" r="7"/>

                <path d="m20 20-3.5-3.5"/>

            </svg>



            <input

                class="ph-filter__input"

                type="search"

                name="q"

                value="<?= e($searchQuery) ?>"

                maxlength="100"

                placeholder="<?= e($isArabic

                    ? 'ابحث بالمخترع أو العنوان أو رقم البراءة...'

                    : 'Search inventor, title or patent number...') ?>"

                aria-label="<?= e($isArabic ? 'بحث' : 'Search') ?>"

            >



            <button class="ph-filter__submit" type="submit">

                <?= $isArabic ? 'بحث' : 'Search' ?>

            </button>



        </div>



        <details class="ph-dd<?= $activeFilterCount > 0 ? ' is-active' : '' ?>">



            <summary class="ph-dd__toggle">



                <svg

                    class="ph-dd__icon"

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="2.2"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                    aria-hidden="true"

                >

                    <path d="M3 5h18l-7 8v6l-4 2v-8z"/>

                </svg>



                <span class="ph-dd__text">

                    <?= $isArabic ? 'تصفية حسب' : 'Filter by' ?>

                </span>



                <?php if ($activeFilterCount > 0): ?>

                    <span class="ph-dd__count"><?= (int) $activeFilterCount ?></span>

                <?php endif; ?>



                <svg

                    class="ph-dd__chevron"

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="2.5"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                    aria-hidden="true"

                >

                    <path d="m6 9 6 6 6-6"/>

                </svg>



            </summary>



            <div class="ph-dd__panel">



                <div class="ph-dd__body">



                    <?php if (!empty($categoryOptions)): ?>

                        <div class="ph-dd__group">

                            <div class="ph-dd__title">

                                <?= $isArabic ? 'صنف البراءة' : 'Patent category' ?>

                            </div>



                            <?php foreach ($categoryOptions as $option): ?>

                                <label class="ph-dd__option">

                                    <input

                                        type="checkbox"

                                        name="category[]"

                                        value="<?= e($option) ?>"

                                        <?= in_array((string) $option, $filterCategories, true) ? 'checked' : '' ?>

                                    >

                                    <span><?= e($option) ?></span>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>



                    <?php if (!empty($typeOptions)): ?>

                        <div class="ph-dd__group">

                            <div class="ph-dd__title">

                                <?= $isArabic ? 'نوع البراءة' : 'Patent type' ?>

                            </div>



                            <?php foreach ($typeOptions as $option): ?>

                                <label class="ph-dd__option">

                                    <input

                                        type="checkbox"

                                        name="type[]"

                                        value="<?= e($option) ?>"

                                        <?= in_array((string) $option, $filterTypes, true) ? 'checked' : '' ?>

                                    >

                                    <span><?= e($option) ?></span>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>



                    <?php if (!empty($yearOptions)): ?>

                        <div class="ph-dd__group">

                            <div class="ph-dd__title">

                                <?= $isArabic ? 'سنة الإصدار' : 'Issue year' ?>

                            </div>



                            <?php foreach ($yearOptions as $yearStart): ?>

                                <label class="ph-dd__option">

                                    <input

                                        type="checkbox"

                                        name="year[]"

                                        value="<?= (int) $yearStart ?>"

                                        <?= in_array((int) $yearStart, $filterYears, true) ? 'checked' : '' ?>

                                    >

                                    <span><?= (int) $yearStart ?>/<?= (int) $yearStart + 1 ?></span>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>



                    <?php if (empty($categoryOptions) && empty($typeOptions) && empty($yearOptions)): ?>

                        <div class="ph-dd__empty">

                            <?= $isArabic ? 'لا توجد خيارات متاحة.' : 'No options available.' ?>

                        </div>

                    <?php endif; ?>



                </div>



                <div class="ph-dd__actions">



                    <button type="submit" class="ph-dd__apply">

                        <?= $isArabic ? 'تطبيق' : 'Apply' ?>

                    </button>



                    <a

                        class="ph-dd__clear"

                        href="<?= e(APP_URL) ?>/formation-patents.php?id=<?= (int) $formationId ?>&amp;lang=<?= e($lang) ?><?= $searchQuery !== '' ? '&amp;q=' . rawurlencode($searchQuery) : '' ?>"

                    >

                        <?= $isArabic ? 'مسح التحديد' : 'Clear' ?>

                    </a>



                </div>



            </div>



        </details>



        <?php if ($hasFilters): ?>

            <div class="ph-filter__status">



                <span>

                    <?= $isArabic ? 'النتائج:' : 'Results:' ?>

                    <strong><?= count($patents) ?></strong>

                    <?= $isArabic ? 'من' : 'of' ?>

                    <?= (int) $totalCount ?>

                </span>



                <a

                    class="ph-filter__reset"

                    href="<?= e(APP_URL) ?>/formation-patents.php?id=<?= (int) $formationId ?>&amp;lang=<?= e($lang) ?>"

                >

                    ✕ <?= $isArabic ? 'مسح' : 'Clear' ?>

                </a>



            </div>

        <?php endif; ?>



    </form>



    <?php if (empty($patents)): ?>



        <div class="ph-patents__empty">

            <?php if ($hasFilters && $totalCount > 0): ?>

                <?= $isArabic

                    ? 'لا توجد نتائج مطابقة للبحث أو الفلاتر المحددة.'

                    : 'No patents match your search or filters.' ?>

            <?php else: ?>

                <?= $isArabic

                    ? 'لا توجد براءات اختراع منشورة لهذا التشكيل حاليًا.'

                    : 'There are currently no published patents for this formation.' ?>

            <?php endif; ?>

        </div>



    <?php else: ?>



        <div class="ph-patents__grid">



            <?php foreach ($patents as $patent): ?>



                <a

                    class="ph-patent-card"

                    href="<?= e(APP_URL) ?>/patent-details.php?id=<?= (int) $patent['id'] ?>&amp;lang=<?= e($lang) ?>"

                >



                    <div class="ph-patent-card__body">



                        <div class="ph-patent-card__top">



                            <span class="ph-patent-card__icon" aria-hidden="true">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">

                                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/>

                                    <path d="M14 3v5h5"/>

                                    <path d="M9 13h6M9 17h4"/>

                                </svg>

                            </span>



                            <?php if (!empty($patent['category'])): ?>

                                <span class="ph-patent-card__badge">

                                    <?= e($patent['category']) ?>

                                </span>

                            <?php endif; ?>



                        </div>



                        <h2>

                            <?= e($patent['title'] ?? '') ?>

                        </h2>



                        <?php

                        $hasMeta = !empty($patent['deposit_number'])

                            || !empty($patent['patent_number'])

                            || !empty($patent['applicant_name'])
                            || !empty($patent['inventor_name'])

                            || !empty($patent['specialization']);

                        ?>



                        <?php if ($hasMeta): ?>

                            <div class="ph-patent-card__meta">



                                <?php if (!empty($patent['deposit_number'])): ?>

                                    <div class="ph-patent-card__row">

                                        <span class="ph-patent-card__label">

                                            <?= $isArabic ? 'رقم الإيداع' : 'Deposit number' ?>

                                        </span>

                                        <span class="ph-patent-card__value">

                                            <?= e($patent['deposit_number']) ?>

                                        </span>

                                    </div>

                                <?php endif; ?>



                                <?php if (!empty($patent['patent_number'])): ?>

                                    <div class="ph-patent-card__row">

                                        <span class="ph-patent-card__label">

                                            <?= $isArabic ? 'رقم البراءة' : 'Patent number' ?>

                                        </span>

                                        <span class="ph-patent-card__value">

                                            <?= e($patent['patent_number']) ?>

                                        </span>

                                    </div>

                                <?php endif; ?>



                                <?php
                                $applicantDisplayName = trim(
                                    (string) ($patent['applicant_name'] ?? '')
                                );

                                if ($applicantDisplayName === '') {
                                    $applicantDisplayName = trim(
                                        (string) ($patent['inventor_name'] ?? '')
                                    );
                                }
                                ?>

                                <?php if ($applicantDisplayName !== ''): ?>

                                    <div class="ph-patent-card__row">

                                        <span class="ph-patent-card__label">

                                            <?= $isArabic
                                                ? 'اسم المؤلف / المخترع'
                                                : 'Author / Inventor Name' ?>

                                        </span>

                                        <span class="ph-patent-card__value">

                                            <?= e($applicantDisplayName) ?>

                                        </span>

                                    </div>

                                <?php endif; ?>



                                <?php if (!empty($patent['specialization'])): ?>

                                    <div class="ph-patent-card__row">

                                        <span class="ph-patent-card__label">

                                            <?= $isArabic ? 'نوع البراءة' : 'Patent type' ?>

                                        </span>

                                        <span class="ph-patent-card__value">

                                            <?= e($patent['specialization']) ?>

                                        </span>

                                    </div>

                                <?php endif; ?>



                            </div>

                        <?php endif; ?>



                        <?php if (!empty($patent['description'])): ?>

                            <p class="ph-patent-card__description">

                                <?= e($patent['description']) ?>

                            </p>

                        <?php endif; ?>



                    </div>



                    <div class="ph-patent-card__footer">



                        <?php if (!empty($patent['issue_date'])): ?>

                            <span class="ph-patent-card__date">

                                <?= $isArabic ? 'تاريخ الإصدار:' : 'Issued:' ?>

                                <?= e($patent['issue_date']) ?>

                            </span>

                        <?php endif; ?>



                        <span class="ph-patent-card__more">

                            <?= $isArabic ? 'عرض التفاصيل' : 'View details' ?>

                            <span aria-hidden="true"><?= $isArabic ? '←' : '→' ?></span>

                        </span>



                    </div>



                </a>



            <?php endforeach; ?>



        </div>



    <?php endif; ?>



</section>





<script>

(function () {

    'use strict';



    var dropdown = document.querySelector('.ph-dd');



    if (!dropdown) {

        return;

    }



    document.addEventListener('click', function (event) {

        if (dropdown.open && !dropdown.contains(event.target)) {

            dropdown.open = false;

        }

    });



    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && dropdown.open) {

            dropdown.open = false;

            dropdown.querySelector('summary').focus();

        }

    });

})();

</script>



<?php require_once __DIR__ . '/includes/footer.php'; ?>