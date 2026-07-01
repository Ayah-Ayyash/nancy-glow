<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = Database::connect();
$services = $pdo->query('SELECT id, name, description, price, duration_minutes FROM services WHERE active = 1 ORDER BY id DESC LIMIT 5')->fetchAll();

$page_title = 'الرئيسية';
$active_page = 'home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="home-hero">
    <div class="container">
        <div class="studio-frame">
            <div class="studio-copy">
                <span class="kicker">NANCY GLOW / BOOKING DESK</span>
                <h1>تنظيم مواعيد الصالون بهدوء، من أول حجز حتى آخر لمسة.</h1>
                <p>منصة واحدة تعرض الخدمات، تحفظ مواعيد العميلات، وتمنح الإدارة رؤية أوضح ليوم العمل.</p>
                <div class="hero-actions">
                    <?php if (logged_in() && !is_admin()): ?>
                        <a class="button" href="<?= e(url('appointments/create.php')) ?>">احجزي موعدك</a>
                    <?php elseif (!logged_in()): ?>
                        <a class="button" href="<?= e(url('auth/register.php')) ?>">ابدئي حسابك</a>
                    <?php else: ?>
                        <a class="button" href="<?= e(url('admin/dashboard.php')) ?>">فتح لوحة الإدارة</a>
                    <?php endif; ?>
                    <a class="button button-outline" href="<?= e(url('services.php')) ?>">استعرضي الخدمات</a>
                </div>
            </div>
            <aside class="studio-board">
                <div class="board-heading">
                    <strong>مسار يوم مرتب</strong>
                    <span>STUDIO NOTES</span>
                </div>
                <div class="schedule-lines">
                    <div class="schedule-row"><time>01</time><span>اختيار الخدمة المناسبة قبل إرسال الحجز.</span></div>
                    <div class="schedule-row"><time>02</time><span>تحديد الموظفة واليوم والوقت المتاح.</span></div>
                    <div class="schedule-row"><time>03</time><span>متابعة حالة الموعد من صفحة مواعيدي.</span></div>
                </div>
                <p class="board-caption">المنصة مخصصة لتنظيم الحجوزات وإدارة خدمات Nancy Glow.</p>
            </aside>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">SELECTED SERVICES</span>
                <h2>خدمات مختارة بعناية</h2>
            </div>
            <p>كل خدمة تظهر بمدتها وسعرها بوضوح، لتختاري ما يناسب وقتك قبل إنشاء الحجز.</p>
        </div>
        <?php if ($services): ?>
            <div class="service-ledger">
                <?php foreach ($services as $index => $service): ?>
                    <article class="service-line">
                        <span class="service-number"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                        <h3><?= e($service['name']) ?></h3>
                        <p><?= e($service['description']) ?> · <?= e((int) $service['duration_minutes']) ?> دقيقة</p>
                        <span class="service-price"><?= e(money($service['price'])) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">لم تُضف الخدمات بعد.</div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-soft">
    <div class="container info-grid">
        <article class="info-card">
            <span class="eyebrow">FOR CLIENTS</span>
            <h3>الحجز بخطوات محددة</h3>
            <p>إنشاء الحساب يتيح لك اختيار الخدمة والموظفة والموعد، ثم متابعة تأكيد الحجز أو إلغائه عند الحاجة.</p>
            <?php if (!logged_in()): ?>
                <a class="plain-link" href="<?= e(url('auth/register.php')) ?>">إنشاء حساب</a>
            <?php else: ?>
                <a class="plain-link" href="<?= e(url(is_admin() ? 'admin/dashboard.php' : 'appointments/my_appointments.php')) ?>">الانتقال إلى حسابي</a>
            <?php endif; ?>
        </article>
        <article class="info-card">
            <span class="eyebrow">FOR ADMIN</span>
            <h3>إدارة عملية بلا تشتيت</h3>
            <p>لوحة التحكم تجمع الخدمات والموظفات والحجوزات والمدفوعات في مكان واحد، مع صلاحيات مخصصة للإدارة.</p>
            <a class="plain-link" href="<?= e(url('services.php')) ?>">دليل الخدمات</a>
        </article>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
