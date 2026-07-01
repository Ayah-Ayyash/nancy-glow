<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = Database::connect();
$services = $pdo->query('SELECT id, name, description, price, duration_minutes FROM services WHERE active = 1 ORDER BY name')->fetchAll();

$page_title = 'دليل الخدمات';
$active_page = 'services';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">NANCY GLOW / SERVICES</span>
        <h1>دليل الخدمات</h1>
        <p>اختاري الخدمة المناسبة، ثم أنشئي حسابًا أو سجّلي الدخول لتحديد الموعد والموظفة.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <?php if ($services): ?>
            <div class="service-ledger">
                <?php foreach ($services as $index => $service): ?>
                    <article class="service-line">
                        <span class="service-number"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                        <h3><?= e($service['name']) ?></h3>
                        <p><?= e($service['description']) ?> · المدة التقريبية <?= e((int) $service['duration_minutes']) ?> دقيقة</p>
                        <span class="service-price"><?= e(money($service['price'])) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="form-actions">
                <?php if (logged_in() && !is_admin()): ?>
                    <a class="button" href="<?= e(url('appointments/create.php')) ?>">إنشاء حجز</a>
                <?php elseif (!logged_in()): ?>
                    <a class="button" href="<?= e(url('auth/login.php')) ?>">تسجيل الدخول للحجز</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">لا توجد خدمات متاحة حاليًا.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
