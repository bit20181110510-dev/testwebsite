<?php

require_once __DIR__ . '/config/session.php';

require_once __DIR__ . '/config/app.php';

require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/includes/functions.php';

require_once __DIR__ . '/includes/applicant-notify.php';



if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'applicant') {

    redirect('login.php');

    exit;

}



$userId = (int) $_SESSION['user_id'];



/* ------------------------------------------------------------------

   التحقق من المستخدم

------------------------------------------------------------------ */

$stmt = $pdo->prepare("

    SELECT id, full_name, email, is_active, email_verified_at

    FROM users

    WHERE id = :id AND role = 'applicant'

    LIMIT 1

");

$stmt->execute(['id' => $userId]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$user || (int)$user['is_active'] !== 1 || empty($user['email_verified_at'])) {

    $_SESSION = [];

    session_destroy();

    header('Location: ' . rtrim(APP_URL, '/') . '/login.php');

    exit;

}



/* ------------------------------------------------------------------

   التأكد من وجود عمود الإخفاء (يُنشأ تلقائياً إن لم يكن موجوداً)

   إذا لم تتوفر صلاحية التعديل على الجدول، تعمل الصفحة بدون زر الإغلاق

------------------------------------------------------------------ */

$hideEnabled = !empty($_SESSION['hide_col_ok']);

if (!$hideEnabled) {

    try {

        $col = $pdo->query("SHOW COLUMNS FROM patents LIKE 'applicant_hidden_at'")->fetch();

        if (!$col) {

            $pdo->exec("ALTER TABLE patents ADD COLUMN applicant_hidden_at DATETIME NULL DEFAULT NULL");

            $col = $pdo->query("SHOW COLUMNS FROM patents LIKE 'applicant_hidden_at'")->fetch();

        }

        $hideEnabled = (bool) $col;

        if ($hideEnabled) {

            $_SESSION['hide_col_ok'] = true;

        }

    } catch (Throwable $e) {

        error_log('my-patents hide column check failed: ' . $e->getMessage());

        $hideEnabled = false;

    }

}



/* ------------------------------------------------------------------

   توكن الحماية

------------------------------------------------------------------ */

if (empty($_SESSION['hide_csrf'])) {

    $_SESSION['hide_csrf'] = bin2hex(random_bytes(16));

}



/* ------------------------------------------------------------------

   معالجة إخفاء الطلب (زر الإغلاق)

   تتم قبل applicantNotifyHandle حتى لا تعترض طلب POST

   تخفي الطلب عن مقدّم الطلب فقط ولا تحذفه من قاعدة البيانات

------------------------------------------------------------------ */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'hide_patent') {

    while (ob_get_level() > 0) {

        ob_end_clean();

    }

    header('Content-Type: application/json; charset=utf-8');



    if (!$hideEnabled) {

        echo json_encode(['ok' => false, 'error' => 'column_missing']);

        exit;

    }



    if (!hash_equals((string)$_SESSION['hide_csrf'], (string)($_POST['csrf'] ?? ''))) {

        http_response_code(403);

        echo json_encode(['ok' => false, 'error' => 'csrf']);

        exit;

    }



    $patentId = (int)($_POST['patent_id'] ?? 0);



    try {

        // التحقق أن الطلب يخص المستخدم وحالته منشور أو مرفوض

        $stmt = $pdo->prepare("

            SELECT id, applicant_hidden_at

            FROM patents

            WHERE id = :id

              AND user_id = :uid

              AND status IN ('published','rejected')

            LIMIT 1

        ");

        $stmt->execute(['id' => $patentId, 'uid' => $userId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);



        if (!$row) {

            echo json_encode(['ok' => false, 'error' => 'not_allowed']);

            exit;

        }



        if (empty($row['applicant_hidden_at'])) {

            $stmt = $pdo->prepare("

                UPDATE patents

                SET applicant_hidden_at = NOW()

                WHERE id = :id AND user_id = :uid

            ");

            $stmt->execute(['id' => $patentId, 'uid' => $userId]);

        }



        echo json_encode(['ok' => true]);

    } catch (Throwable $e) {

        error_log('my-patents hide failed: ' . $e->getMessage());

        http_response_code(500);

        echo json_encode(['ok' => false, 'error' => 'server']);

    }

    exit;

}



/* ------------------------------------------------------------------

   معالجة الإشعارات

------------------------------------------------------------------ */

applicantNotifyHandle($pdo, $userId);



/* ------------------------------------------------------------------

   جلب الطلبات

------------------------------------------------------------------ */

$hiddenSql = $hideEnabled ? 'AND p.applicant_hidden_at IS NULL' : '';



$stmt = $pdo->prepare("

    SELECT p.*, f.name_ar AS formation_name

    FROM patents p

    LEFT JOIN formations f ON f.id = p.formation_id

    WHERE p.user_id = :user_id

      AND (p.deleted_at IS NULL OR p.status = 'rejected')

      $hiddenSql

    ORDER BY p.created_at DESC, p.id DESC

");

$stmt->execute(['user_id' => $userId]);

$patents = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ------------------------------------------------------------------
   جلب بيانات المؤلفين / المخترعين والمشاركين لكل براءة
------------------------------------------------------------------ */
$participantsByPatent = [];
if (!empty($patents)) {
    try {
        $patentIds = array_values(array_unique(array_map(
            static fn($patent) => (int)$patent['id'],
            $patents
        )));
        $placeholders = implode(',', array_fill(0, count($patentIds), '?'));
        $participantsStmt = $pdo->prepare("
            SELECT patent_id, full_name, participant_order, affiliation, is_account_owner
            FROM patent_participants
            WHERE patent_id IN ($placeholders)
            ORDER BY patent_id ASC, participant_order ASC, id ASC
        ");
        $participantsStmt->execute($patentIds);

        foreach ($participantsStmt->fetchAll(PDO::FETCH_ASSOC) as $participant) {
            $participantsByPatent[(int)$participant['patent_id']][] = $participant;
        }
    } catch (Throwable $e) {
        error_log('my-patents participants query failed: ' . $e->getMessage());
        $participantsByPatent = [];
    }
}

function accountParticipantClassification($value): string
{
    $labels = [
        1 => 'الأول', 2 => 'الثاني', 3 => 'الثالث', 4 => 'الرابع',
        5 => 'الخامس', 6 => 'السادس', 7 => 'السابع', 8 => 'الثامن',
        9 => 'التاسع', 10 => 'العاشر',
    ];
    return $labels[(int)$value] ?? 'غير محدد';
}




// عدد الإشعارات غير المقروءة (القائمة نفسها تظهر داخل الجرس الثابت أعلى الصفحة)

$stmt = $pdo->prepare("SELECT COUNT(*) FROM workflow_notifications WHERE user_id = ? AND is_read = 0");

$stmt->execute([$userId]);

$unreadCount = (int) $stmt->fetchColumn();



// عنوان الصفحة الحالي (يُستخدم في طلبات الإشعارات)

$notifyUrl = strtok((string)($_SERVER['REQUEST_URI'] ?? ''), '?') ?: 'my-patents.php';



function accountStatusLabel(string $status): string

{

    return [

        'pending' => 'بانتظار تدقيق التشكيل',

        'formation_review' => 'قيد تدقيق التشكيل',

        'scientific_review' => 'قيد مراجعة الشؤون العلمية',

        'approved' => 'مقبولة – بانتظار النشر',

        'published' => 'مقبولة ومنشورة',

        'rejected' => 'مرفوضة',

    ][$status] ?? 'الحالة غير محددة';

}

function accountStatusClass(string $status): string

{

    return in_array($status, ['published','approved'], true) ? 'success'

        : ($status === 'rejected' ? 'danger' : 'waiting');

}

function accountDate($value): string

{

    return !empty($value) ? date('Y-m-d H:i', strtotime((string)$value)) : 'لم يحدد بعد';

}



$pageTitle = 'حسابي – متابعة طلبات براءات الاختراع';

require_once __DIR__ . '/includes/header.php';

?>

<style>

.account-page{direction:rtl;text-align:right;max-width:1180px;margin:28px auto 55px;padding:0 16px;font-family:'Cairo',Tahoma,sans-serif;color:#263b42}

.account-page *{box-sizing:border-box}

.account-hero{position:relative;z-index:5;background:linear-gradient(130deg,#034b57,#026070 65%,#7b1e3a);color:#fff;padding:26px 30px;border-radius:16px;margin-bottom:22px;box-shadow:0 8px 24px #003c481c}

.account-hero h1{margin:0 0 8px;font-size:27px}.account-hero p{margin:0;line-height:1.9;opacity:.95}

.account-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin:18px 0 26px}

.account-stat{background:#fff;border:1px solid #e4ebed;border-radius:12px;padding:17px 20px;box-shadow:0 3px 12px #15313a08}

.account-stat span{display:block;color:#718087;font-size:13px}.account-stat strong{display:block;color:#026070;font-size:25px;margin-top:5px}

.account-section{background:#fff;border:1px solid #e3eaec;border-radius:14px;padding:22px;margin:20px 0;box-shadow:0 3px 14px #15313a08}

.account-section h2{margin:0 0 16px;color:#026070;font-size:21px}

.account-notice{padding:13px 15px;border-radius:9px;background:#f1f8f9;border-right:4px solid #026070;line-height:1.8;margin:12px 0}

.account-patent{position:relative;border:1px solid #e3eaec;border-radius:13px;margin:16px 0;overflow:hidden;transition:opacity .3s,transform .3s}

.account-patent.removing{opacity:0;transform:scale(.97)}

.account-patent-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 18px;background:#f6fafb}

.account-patent-head h3{margin:0;color:#034f5b;font-size:18px;line-height:1.7}

.account-head-side{display:flex;align-items:center;gap:10px}

.account-badge{display:inline-block;border-radius:20px;padding:6px 12px;font-size:12px;font-weight:800;white-space:nowrap}

.account-badge.waiting{background:#fff1ce;color:#795600}.account-badge.success{background:#dff3e7;color:#17633b}.account-badge.danger{background:#fbe3e4;color:#922c35}

.account-close{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;border:1px solid #d9e2e5;background:#fff;color:#78868b;border-radius:50%;cursor:pointer;flex-shrink:0;box-shadow:0 1px 3px #15313a14;transition:background .25s,color .25s,border-color .25s,box-shadow .25s,transform .25s}

.account-close svg{width:13px;height:13px;display:block;transition:transform .3s}

.account-close:hover{background:#922c35;border-color:#922c35;color:#fff;box-shadow:0 5px 14px #922c3547;transform:scale(1.08)}

.account-close:hover svg{transform:rotate(90deg)}

.account-close:active{transform:scale(.93)}

.account-close:focus-visible{outline:3px solid #922c3540;outline-offset:2px}

.account-close:disabled{opacity:.5;cursor:wait;transform:none}

.account-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0;padding:8px 18px}

.account-field{padding:11px 5px;border-bottom:1px solid #eff2f3;min-width:0}

.account-field.full{grid-column:1/-1}.account-field label{display:block;color:#78868b;font-size:12px;margin-bottom:4px}.account-field div{font-weight:600;overflow-wrap:anywhere;white-space:pre-wrap;line-height:1.8}

.account-result{margin:0 18px 18px;padding:14px 16px;border-radius:9px;background:#fff8e9;border-right:4px solid #d3a13a;line-height:1.9}

.account-participants{padding:0 18px 18px}
.account-participants h4{margin:8px 0 12px;color:#034f5b;font-size:16px}
.account-participants-wrap{overflow-x:auto;border:1px solid #e5ecee;border-radius:9px}
.account-participants table{width:100%;border-collapse:collapse;min-width:560px}
.account-participants th,.account-participants td{padding:11px 12px;text-align:right;border-bottom:1px solid #edf1f2;line-height:1.7}
.account-participants th{background:#f3f8f9;color:#31545b;font-size:13px}
.account-participants td{font-size:14px}
.account-participants tr:last-child td{border-bottom:0}
.account-owner-tag{display:inline-block;margin-right:6px;padding:2px 8px;border-radius:12px;background:#e4f2f4;color:#035967;font-size:11px;font-weight:700}


.account-actions{display:flex;flex-wrap:wrap;gap:10px;padding:0 18px 18px}

.account-btn{display:inline-block;text-decoration:none;background:#026070;color:#fff!important;padding:10px 17px;border-radius:8px;font-weight:700}

.account-btn.secondary{background:#7b1e3a}.account-empty{text-align:center;padding:28px 15px;background:#f8fafb;border:1px dashed #cbd8dc;border-radius:11px;line-height:1.9}

@media(max-width:650px){.account-summary{grid-template-columns:1fr}.account-fields{grid-template-columns:1fr}.account-field.full{grid-column:auto}.account-patent-head{align-items:flex-start;flex-direction:column}.account-hero{padding:22px}.account-hero h1{font-size:23px}}

</style>



<main class="account-page" data-csrf="<?= e($_SESSION['hide_csrf']) ?>">

    <section class="account-hero">

        <?php /* أيقونة الإشعارات داخل البطاقة الزرقاء */ ?>

        <?php applicantNotifyWidget($notifyUrl, $userId); ?>

        <h1>حسابي – متابعة طلبات براءات الاختراع</h1>

        <p>مرحباً <?= e($user['full_name']) ?>، من هذه الصفحة يمكنك مراجعة بيانات طلباتك ومتابعة مراحل التدقيق والاطلاع على الإشعارات والنتائج.</p>

    </section>



    <?php /* المنطقة التي تتحدث تلقائياً (الإحصائيات + الطلبات) */ ?>

    <div id="accountLive">

    <section class="account-summary">

        <div class="account-stat"><span>إجمالي طلباتك</span><strong><?= count($patents) ?></strong></div>

        <div class="account-stat"><span>الطلبات قيد الإجراء</span><strong><?= count(array_filter($patents, fn($p) => in_array($p['status'], ['pending','formation_review','scientific_review','approved'], true))) ?></strong></div>

        <div class="account-stat"><span>الإشعارات غير المقروءة</span><strong id="accountUnreadCount"><?= $unreadCount ?></strong></div>

    </section>



    <section class="account-section">

        <h2>طلباتي وبيانات الاستمارات</h2>

        <?php if (!$patents): ?>

            <div class="account-empty">

                <strong>لا توجد طلبات مرتبطة بحسابك حتى الآن.</strong>

                <p>يمكنك تقديم طلب براءة اختراع جديد من خلال الاستمارة.</p>

                <a class="account-btn" href="<?= e(rtrim(APP_URL, '/') . '/submit-patent.php') ?>">تقديم براءة اختراع</a>

            </div>

        <?php else: ?>

            <?php foreach ($patents as $p): ?>

                <article class="account-patent">

                    <div class="account-patent-head">

                        <h3><?= e($p['title']) ?> <small>— الطلب رقم #<?= (int)$p['id'] ?></small></h3>

                        <div class="account-head-side">

                            <span class="account-badge <?= e(accountStatusClass((string)$p['status'])) ?>"><?= e(accountStatusLabel((string)$p['status'])) ?></span>

                            <?php if ($hideEnabled && in_array($p['status'], ['published', 'rejected'], true)): ?>

                                <button type="button" class="account-close" data-id="<?= (int)$p['id'] ?>" title="إخفاء هذا الطلب" aria-label="إخفاء هذا الطلب"><svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M2 2l10 10M12 2L2 12"/></svg></button>

                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="account-fields">

                        <?php

                        $fields = [

                            ['اسم مقدم الطلب', $p['applicant_name'] ?? null],

                            ['البريد الإلكتروني', $p['applicant_email'] ?? null],

                            ['رقم الهاتف', $p['applicant_phone'] ?? null],

                            ['رقم براءة الاختراع', $p['patent_number'] ?? null],

                            ['الجهة المانحة', $p['granting_authority'] ?? null],

                            ['الجهة المستفيدة', $p['beneficiary'] ?? null],

                            ['تاريخ الإصدار', $p['issue_date'] ?? null],

                            ['التشكيل', $p['formation_name'] ?? null],

                            ['القسم', $p['department'] ?? null],

                            ['صنف البراءة', $p['category'] ?? null],

                            ['نوع / تخصص البراءة', $p['specialization'] ?? null],

                            ['تاريخ تقديم الطلب', accountDate($p['created_at'] ?? null)],

                            ['تاريخ آخر مراجعة مسجل', accountDate($p['reviewed_at'] ?? null)],

                        ];

                        foreach ($fields as [$label, $value]):

                        ?>

                            <div class="account-field">

                                <label><?= e($label) ?></label>

                                <div><?= e(($value !== null && $value !== '') ? (string)$value : 'لم يحدد') ?></div>

                            </div>

                        <?php endforeach; ?>

                        <div class="account-field">

                            <label>وصف براءة الاختراع</label>

                            <div><?= e((string)($p['description'] ?? '')) ?></div>

                        </div>

                    </div>


                    <?php
                    $patentParticipants = $participantsByPatent[(int)$p['id']] ?? [];
                    if (!empty($patentParticipants)):
                    ?>
                        <section class="account-participants">
                            <h4>المؤلفون / المخترعون والمشاركون</h4>
                            <div class="account-participants-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>الاسم</th>
                                            <th>التصنيف</th>
                                            <th>جهة الانتساب</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($patentParticipants as $participant): ?>
                                            <?php $isAccountOwner = (int)($participant['is_account_owner'] ?? 0) === 1; ?>
                                            <tr>
                                                <td>
                                                    <?= e($participant['full_name'] ?? '') ?>
                                                    <?php if ($isAccountOwner): ?>
                                                        <span class="account-owner-tag">صاحب الحساب</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= e(accountParticipantClassification($participant['participant_order'] ?? 0)) ?></td>
                                                <td><?= $isAccountOwner ? e($p['formation_name'] ?? 'لم يحدد') : e($participant['affiliation'] ?? 'لم يحدد') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php if (!empty($p['admin_notes'])): ?>

                        <div class="account-result">

                            <strong>نتيجة / ملاحظات التدقيق:</strong>

                            <div><?= nl2br(e($p['admin_notes'])) ?></div>

                        </div>

                    <?php elseif ($p['status'] === 'rejected'): ?>

                        <div class="account-result">تم تسجيل حالة الطلب كمرفوض. لا توجد ملاحظات إضافية مسجلة في النظام لهذا الطلب.</div>

                    <?php elseif ($p['status'] === 'published'): ?>

                        <div class="account-notice" style="margin:0 18px 18px">تمت الموافقة على الطلب ونشره.</div>

                    <?php endif; ?>

                    <div class="account-actions">

                        <?php if (!empty($p['file_path'])): ?>

                            <a class="account-btn secondary" href="<?= e(rtrim(APP_URL, '/') . '/patent-file.php?id=' . (int)$p['id']) ?>" target="_blank" rel="noopener">فتح الملف المرفق</a>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    </div>

</main>



<script>

/* تحديث تلقائي مستمر: يجلب الصفحة في الخلفية ويحدّث الإحصائيات وحالة الطلبات بدون إعادة تحميل */

(function(){

    const LIVE_INTERVAL = 10000; // كل 10 ثوانٍ (بالمللي ثانية) – غيّر الرقم لتسريع أو إبطاء التحديث

    let busy = false;

    async function refreshLive(){

        if (busy || document.hidden) return;

        busy = true;

        try {

            const r = await fetch(location.href, {credentials:'same-origin', cache:'no-store'});

            if (!r.ok) return;

            const doc = new DOMParser().parseFromString(await r.text(), 'text/html');

            const fresh = doc.getElementById('accountLive');

            const cur = document.getElementById('accountLive');

            if (!fresh || !cur) return; // مثلاً انتهت الجلسة وتم التحويل لصفحة الدخول

            if (fresh.innerHTML !== cur.innerHTML) cur.innerHTML = fresh.innerHTML;

        } catch (e) {

            console.warn('live refresh failed', e);

        } finally { busy = false; }

    }

    setInterval(refreshLive, LIVE_INTERVAL);

    document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshLive(); });

})();



/* زر الإغلاق (×): يخفي الطلب المنشور أو المرفوض من صفحة مقدّم الطلب فقط.

   يستخدم تفويض الأحداث ليعمل حتى بعد إعادة بناء #accountLive بالتحديث التلقائي */

document.addEventListener('click', async function(e){

    const btn = e.target.closest('.account-close');

    if (!btn) return;



    if (!confirm('هل تريد إخفاء هذا الطلب من صفحتك؟')) return;



    const card = btn.closest('.account-patent');

    const page = document.querySelector('.account-page');

    const body = new URLSearchParams({

        action: 'hide_patent',

        patent_id: btn.dataset.id,

        csrf: page ? page.dataset.csrf : ''

    });



    btn.disabled = true;

    try {

        const r = await fetch(location.pathname, {

            method: 'POST',

            credentials: 'same-origin',

            headers: {'Content-Type': 'application/x-www-form-urlencoded'},

            body: body

        });

        const text = await r.text();

        let data = null;

        try { data = JSON.parse(text); } catch (parseErr) { data = null; }



        if (data && data.ok) {

            if (card) {

                card.classList.add('removing');

                setTimeout(() => card.remove(), 300);

            }

        } else {

            btn.disabled = false;

            console.warn('hide failed', r.status, text);

            alert('تعذر إخفاء الطلب، حاول مرة أخرى.');

        }

    } catch (err) {

        btn.disabled = false;

        alert('حدث خطأ في الاتصال.');

    }

});

</script>



<?php require_once __DIR__ . '/includes/footer.php'; ?>