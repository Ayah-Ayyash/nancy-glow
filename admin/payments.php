<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();
$pdo = Database::connect();

if (is_post()) {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id) {
            $delete = $pdo->prepare('DELETE FROM payments WHERE id = :id');
            $delete->execute(['id' => $id]);
            set_flash('success', 'تم حذف سجل الدفع.');
        }
        redirect('admin/payments.php');
    }
}

$payments = $pdo->query('SELECT p.id, p.amount, p.payment_method, p.status, p.paid_at, a.appointment_date, u.full_name AS client_name, s.name AS service_name FROM payments p INNER JOIN appointments a ON a.id = p.appointment_id INNER JOIN users u ON u.id = a.user_id INNER JOIN services s ON s.id = a.service_id ORDER BY p.id DESC')->fetchAll();
$page_title = 'المدفوعات';
$admin_page = 'payments';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel">
    <div class="panel-head">
        <div><h2>سجل المدفوعات</h2><p>إضافة دفعة وربطها بالحجز الخاص بها.</p></div>
        <a class="button button-small" href="<?= e(url('admin/payment_form.php')) ?>">إضافة دفعة</a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>العميلة</th><th>الخدمة</th><th>المبلغ</th><th>الطريقة</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><strong><?= e($payment['client_name']) ?></strong></td>
                    <td><?= e($payment['service_name']) ?></td>
                    <td><?= e(money($payment['amount'])) ?></td>
                    <td><?= e($payment['payment_method']) ?></td>
                    <td><span class="status <?= $payment['status'] === 'pending' ? 'unpaid' : e($payment['status']) ?>"><?= e(payment_status_label($payment['status'])) ?></span></td>
                    <td><?= e($payment['paid_at'] ? date('Y/m/d', strtotime($payment['paid_at'])) : '—') ?></td>
                    <td>
                        <div class="table-actions">
                            <a class="action-link" href="<?= e(url('admin/payment_form.php?id=' . $payment['id'])) ?>">تعديل</a>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e($payment['id']) ?>">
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
