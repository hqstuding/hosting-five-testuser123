<?php
$testCode = 'TestUser123';
$configPath = __DIR__ . '/config.php';
$configError = '';
$notice = '';
$rows = [];

if (!is_file($configPath)) {
    $configError = 'أكمل إعداد اتصال MySQL: أنشئ config.php من config.example.php وضع بيانات قاعدة InfinityFree.';
} else {
    $db = require $configPath;
    try {
        $mysqli = new mysqli($db['host'], $db['database'], $db['username'], $db['password']);
        $mysqli->set_charset('utf8mb4');
        $mysqli->query("CREATE TABLE IF NOT EXISTS demo_entries (
            code VARCHAR(80) NOT NULL PRIMARY KEY,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $submitted = trim((string)($_POST['code'] ?? ''));
            if ($submitted !== $testCode) {
                $notice = 'استخدم قيمة الاختبار المحددة: TestUser123.';
            } else {
                $stmt = $mysqli->prepare('INSERT IGNORE INTO demo_entries (code) VALUES (?)');
                $stmt->bind_param('s', $submitted);
                $stmt->execute();
                $notice = $stmt->affected_rows > 0 ? 'تم حفظ TestUser123 في قاعدة MySQL.' : 'السجل موجود مسبقًا في MySQL.';
                $stmt->close();
            }
        }

        $result = $mysqli->query('SELECT code, created_at FROM demo_entries ORDER BY created_at DESC');
        while ($record = $result->fetch_assoc()) $rows[] = $record;
        $result->free();
        $mysqli->close();
    } catch (Throwable $e) {
        $configError = 'تعذر الاتصال بقاعدة البيانات. تحقق من بيانات config.php واسم الجدول.';
    }
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#f6f0e7"><meta name="description" content="موقع تعريفي عربي متصل بقاعدة MySQL."><title>ملفي التعريفي | MySQL</title><link rel="stylesheet" href="styles.css"></head>
<body>
<header class="topbar"><a class="brand" href="#home"><span class="brand-mark">ت</span><span>ملفي التعريفي</span></a><nav aria-label="التنقل الرئيسي"><a href="#about">نبذة</a><a href="#demo">قيمة الاختبار</a><a href="#platforms">المنصات</a></nav><span class="top-cta"><span class="live-dot"></span> MySQL Live</span></header>
<main id="home">
<section class="hero section-wrap"><div class="hero-copy"><p class="eyebrow"><span class="pulse"></span> مشروع الاستضافة السحابية</p><h1>أهلًا، أنا <span>TestUser123</span><br>وهذا موقعي التعريفي.</h1><p class="lead">مساحة بسيطة للتعريف بي، وتجربة نشر المواقع وربطها بقاعدة بيانات MySQL.</p><div class="hero-actions"><a class="button button-dark" href="#about">تعرّف عليّ <span>←</span></a><a class="text-link" href="#demo">تحقق من السجل <span>↓</span></a></div><div class="hero-note"><span class="note-icon">✳</span><span>PHP + MySQL<br><strong>حفظ مستمر بعد التحديث</strong></span></div></div><div class="hero-art" role="img" aria-label="رسم تجريدي بألوان دافئة"><div class="art-sun"></div><div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div><div class="art-hill hill-back"></div><div class="art-hill hill-front"></div><div class="art-label">MY<br><strong>SQL</strong></div><div class="art-stamp">DATA<br>STORE</div></div></section>
<section class="intro section-wrap" id="about"><div class="section-kicker">01 / نبذة قصيرة</div><div class="intro-grid"><h2>أتعلم كيف تتحول الفكرة<br>إلى موقع متاح للجميع.</h2><p>أنا طالب مهتم بتطوير الويب والخدمات السحابية. هذه النسخة تستخدم PHP لتخزين سجل الاختبار في قاعدة MySQL على InfinityFree.</p></div></section>
<section class="demo-section" id="demo"><div class="section-wrap demo-grid"><div><div class="section-kicker">02 / اختبار قاعدة البيانات</div><h2>احفظ القيمة،<br>ثم حدّث الصفحة.</h2><p>أرسل النموذج لحفظ قيمة الاختبار في جدول MySQL. بعد تحديث الصفحة ستظهر البيانات المقروءة من القاعدة.</p><?php if ($notice !== ''): ?><div class="status-message status-ready" role="status"><?=e($notice)?></div><?php endif; ?><?php if ($configError !== ''): ?><div class="status-message status-warning" role="status"><?=e($configError)?></div><?php endif; ?></div>
<div class="code-card"><div class="card-top"><span class="live-dot"></span><span>جدول MySQL: demo_entries</span><span class="card-tag">MYSQL</span></div><form class="mysql-form" method="post" action="#demo"><label for="code">قيمة الاختبار</label><input id="code" name="code" value="TestUser123" required><button class="save-button" type="submit" <?= $configError !== '' ? 'disabled' : '' ?>>حفظ في MySQL</button></form><div class="record-list"><strong>السجلات المحفوظة</strong><?php if (count($rows) === 0): ?><p class="empty-record">لا توجد سجلات بعد.</p><?php else: foreach ($rows as $record): ?><div class="record-row"><span><?=e($record['code'])?></span><time><?=e($record['created_at'])?></time></div><?php endforeach; endif; ?></div><div class="card-bottom"><span>تُقرأ السجلات من قاعدة البيانات عند كل تحميل</span><span class="check-mark">✓</span></div></div></div></section>
<section class="platform-section section-wrap" id="platforms"><div class="section-kicker">03 / بيانات المشروع</div><div class="platform-heading"><h2>سجل اختبار<br>في قاعدة علائقية.</h2><p>تستخدم هذه النسخة استضافة InfinityFree مع PHP وMySQL. جدول `demo_entries` يحفظ كود الاختبار بشكل دائم.</p></div><div class="platform-list"><div class="platform-row"><span class="platform-num">01</span><span class="platform-name">InfinityFree</span><span class="platform-desc">استضافة PHP</span><span class="platform-type">HOSTING</span></div><div class="platform-row"><span class="platform-num">02</span><span class="platform-name">MySQL</span><span class="platform-desc">الجدول: demo_entries</span><span class="platform-type type-cloud">DATABASE</span></div><div class="platform-row"><span class="platform-num">03</span><span class="platform-name">TestUser123</span><span class="platform-desc">مفتاح فريد للسجل</span><span class="platform-type type-cloud">PERSISTENT</span></div></div></section>
<section class="closing section-wrap"><div class="closing-mark">ت</div><div><p class="eyebrow">شكرًا لزيارتك</p><h2>من هنا تبدأ<br>رحلة النشر.</h2></div><a class="button button-light" href="#home">إلى الأعلى ↑</a></section>
</main><footer class="footer section-wrap"><span>© <?=date('Y')?> — مشروع تعليمي للاستضافة السحابية</span><span>InfinityFree · MySQL · RTL</span></footer>
</body></html>
