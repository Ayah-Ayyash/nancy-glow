<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();
$pdo = Database::connect();

if (is_post()) {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($id && $action === 'status') {
        $status = (string) ($_POST['status'] ?? '');
        if (in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $update = $pdo->prepare('UPDATE appointments SET status = :status WHERE id = :id');
            $update->execute(['status' => $status, 'id' => $id]);
            set_flash('success', 'تم تحديث حالة الحجز.');
        }
    }

    if ($id && $action === 'delete') {
        $delete = $pdo->prepare('DELETE FROM appointments WHERE id = :id');
        $delete->execute(['id' => $id]);
        set_flash('success', 'تم حذف الحجز.');
    }

    redirect('admin/appointments.php');
}

$appointments = $pdo->query('SELECT a.id, a.appointment_date, a.appointment_time, a.status, u.full_name AS client_name, u.phone AS client_phone, s.name AS service_name, e.full_name AS employee_name FROM appointments a INNER JOIN users u ON u.id = a.user_id INNER JOIN services s ON s.id = a.service_id INNER JOIN employees e ON e.id = a.employee_id ORDER BY a.appointment_date DESC, a.appointment_time DESC')->fetchAll();
$page_title = 'الحجوزات';
$admin_page = 'appointments';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel">
    <div class="panel-head">
        <div><h2>كل الحجوزات</h2><p>تأكيد المواعيد أو تغيير حالتها أو حذفها.</p></div>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>الموعد</th><th>العميلة</th><th>الخدمة</th><th>الموظفة</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?= e(appointment_date_time($appointment['appointment_date'], $appointment['appointment_time'])) ?></td>
                    <td><strong><?= e($appointment['client_name']) ?></strong><br><?= e($appointment['client_phone']) ?></td>
                    <td><?= e($appointment['service_name']) ?></td>
                    <td><?= e($appointment['employee_name']) ?></td>
                    <td><span class="status <?= e($appointment['status']) ?>"><?= e(appointment_status_label($appointment['status'])) ?></span></td>
                    <td>
                        <div class="table-actions">
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="status">
                                <input type="hidden" name="id" value="<?= e($appointment['id']) ?>">
                                <select name="status">
                                    <?php foreach (['pending' => 'بانتظار التأكيد', 'confirmed' => 'مؤكد', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'] as $value => $label): ?>
                                        <option value="<?= e($value) ?>" <?= $appointment['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="mini-button" type="submit">حفظ</button>
                            </form>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e($appointment['id']) ?>">
                                <button class="action-button" type="submit">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
