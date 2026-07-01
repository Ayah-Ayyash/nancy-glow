<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_login();

if (is_admin()) {
    redirect('admin/dashboard.php');
}

$pdo = Database::connect();
$statement = $pdo->prepare('SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.notes, s.name AS service_name, s.price, e.full_name AS employee_name FROM appointments a INNER JOIN services s ON s.id = a.service_id INNER JOIN employees e ON e.id = a.employee_id WHERE a.user_id = :user_id ORDER BY a.appointment_date DESC, a.appointment_time DESC');
$statement->execute(['user_id' => current_user()['id']]);
$appointments = $statement->fetchAll();

$page_title = 'مواعيدي';
$active_page = 'appointments';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">MY APPOINTMENTS</span>
        <h1>مواعيدي</h1>
        <p>تابعي تفاصيل الحجوزات وحالتها من مكان واحد.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">BOOKING HISTORY</span>
                <h2>قائمة الحجوزات</h2>
            </div>
            <a class="button" href="<?= e(url('appointments/create.php')) ?>">إنشاء موعد جديد</a>
        </div>
        <?php if ($appointments): ?>
            <div class="appointment-list">
                <?php foreach ($appointments as $appointment): ?>
                    <article class="appointment-card">
                        <div class="appointment-date"><?= e(appointment_date_time($appointment['appointment_date'], $appointment['appointment_time'])) ?></div>
                        <div>
                            <h3><?= e($appointment['service_name']) ?></h3>
                            <p>الموظفة: <?= e($appointment['employee_name']) ?> · <?= e(money($appointment['price'])) ?></p>
                            <?php if ($appointment['notes']): ?><p>ملاحظاتك: <?= e($appointment['notes']) ?></p><?php endif; ?>
                        </div>
                        <div>
                            <span class="status <?= e($appointment['status']) ?>"><?= e(appointment_status_label($appointment['status'])) ?></span>
                            <?php if (in_array($appointment['status'], ['pending', 'confirmed'], true)): ?>
                                <form method="post" action="<?= e(url('appointments/cancel.php')) ?>" style="margin-top:10px">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['id']) ?>">
                                    <button class="action-button" type="submit">إلغاء الحجز</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">لا توجد حجوزات بعد. يمكنك إنشاء أول موعد من الزر بالأعلى.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
