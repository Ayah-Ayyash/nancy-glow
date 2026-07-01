<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();

$pdo = Database::connect();
$stats = [
    'services' => (int) $pdo->query('SELECT COUNT(*) FROM services WHERE active = 1')->fetchColumn(),
    'employees' => (int) $pdo->query('SELECT COUNT(*) FROM employees WHERE availability_status = "active"')->fetchColumn(),
    'pending' => (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE status = "pending"')->fetchColumn(),
    'revenue' => (float) $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = "paid"')->fetchColumn(),
];
$upcoming = $pdo->query('SELECT a.id, a.appointment_date, a.appointment_time, a.status, u.full_name AS client_name, s.name AS service_name, e.full_name AS employee_name FROM appointments a INNER JOIN users u ON u.id = a.user_id INNER JOIN services s ON s.id = a.service_id INNER JOIN employees e ON e.id = a.employee_id WHERE a.status IN ("pending", "confirmed") ORDER BY a.appointment_date ASC, a.appointment_time ASC LIMIT 8')->fetchAll();

$page_title = 'نظرة عامة';
$admin_page = 'dashboard';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="stats-grid">
    <article class="stat-card"><span>الخدمات النشطة</span><strong><?= e($stats['services']) ?></strong></article>
    <article class="stat-card"><span>الموظفات النشطات</span><strong><?= e($stats['employees']) ?></strong></article>
    <article class="stat-card"><span>طلبات بانتظار التأكيد</span><strong><?= e($stats['pending']) ?></strong></article>
    <article class="stat-card"><span>إجمالي المدفوعات</span><strong><?= e(money($stats['revenue'])) ?></strong></article>
</section>
<section class="admin-panel">
    <div class="panel-head">
        <div>
            <h2>المواعيد القادمة</h2>
            <p>مراجعة سريعة للحجوزات غير المكتملة.</p>
        </div>
        <a class="button button-small" href="<?= e(url('admin/appointments.php')) ?>">إدارة الحجوزات</a>
    </div>
    <?php if ($upcoming): ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>التاريخ</th><th>العميلة</th><th>الخدمة</th><th>الموظفة</th><th>الحالة</th></tr></thead>
                <tbody>
                <?php foreach ($upcoming as $appointment): ?>
                    <tr>
                        <td><?= e(appointment_date_time($appointment['appointment_date'], $appointment['appointment_time'])) ?></td>
                        <td><?= e($appointment['client_name']) ?></td>
                        <td><?= e($appointment['service_name']) ?></td>
                        <td><?= e($appointment['employee_name']) ?></td>
                        <td><span class="status <?= e($appointment['status']) ?>"><?= e(appointment_status_label($appointment['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">لا توجد حجوزات قادمة حاليًا.</div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
