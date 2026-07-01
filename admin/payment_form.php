<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();
$pdo = Database::connect();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$appointments = $pdo->query('SELECT a.id, a.appointment_date, a.appointment_time, u.full_name AS client_name, s.name AS service_name, s.price FROM appointments a INNER JOIN users u ON u.id = a.user_id INNER JOIN services s ON s.id = a.service_id ORDER BY a.appointment_date DESC, a.appointment_time DESC')->fetchAll();
$payment = [
    'appointment_id' => '',
    'amount' => '',
    'payment_method' => 'نقدي',
    'status' => 'pending',
];
$errors = [];

if ($id) {
    $find = $pdo->prepare('SELECT id, appointment_id, amount, payment_method, status FROM payments WHERE id = :id');
    $find->execute(['id' => $id]);
    $result = $find->fetch();
    if (!$result) {
        set_flash('error', 'سجل الدفع غير موجود.');
        redirect('admin/payments.php');
    }
    $payment = $result;
}

if (is_post()) {
    verify_csrf();

    $payment['appointment_id'] = filter_var($_POST['appointment_id'] ?? null, FILTER_VALIDATE_INT);
    $payment['amount'] = trim((string) ($_POST['amount'] ?? ''));
    $payment['payment_method'] = trim((string) ($_POST['payment_method'] ?? ''));
    $payment['status'] = in_array($_POST['status'] ?? '', ['pending', 'paid', 'refunded'], true) ? (string) $_POST['status'] : 'pending';

    $appointmentIds = array_column($appointments, 'id');

    if (!$payment['appointment_id'] || !in_array($payment['appointment_id'], $appointmentIds, true)) {
        $errors[] = 'اختاري حجزًا صحيحًا.';
    }

    if (!is_numeric($payment['amount']) || (float) $payment['amount'] <= 0) {
        $errors[] = 'المبلغ يجب أن يكون أكبر من صفر.';
    }

    if (mb_strlen($payment['payment_method']) < 2) {
        $errors[] = 'حددي طريقة الدفع.';
    }

    if (!$errors) {
        $paidAt = $payment['status'] === 'paid' ? date('Y-m-d H:i:s') : null;

        if ($id) {
            $update = $pdo->prepare('UPDATE payments SET appointment_id = :appointment_id, amount = :amount, payment_method = :payment_method, status = :status, paid_at = :paid_at WHERE id = :id');
            $update->execute([
                'appointment_id' => $payment['appointment_id'],
                'amount' => $payment['amount'],
                'payment_method' => $payment['payment_method'],
                'status' => $payment['status'],
                'paid_at' => $paidAt,
                'id' => $id,
            ]);
            set_flash('success', 'تم تعديل سجل الدفع.');
        } else {
            $insert = $pdo->prepare('INSERT INTO payments (appointment_id, amount, payment_method, status, paid_at) VALUES (:appointment_id, :amount, :payment_method, :status, :paid_at)');
            $insert->execute([
                'appointment_id' => $payment['appointment_id'],
                'amount' => $payment['amount'],
                'payment_method' => $payment['payment_method'],
                'status' => $payment['status'],
                'paid_at' => $paidAt,
            ]);
            set_flash('success', 'تمت إضافة الدفعة.');
        }
        redirect('admin/payments.php');
    }
}

$page_title = $id ? 'تعديل دفعة' : 'إضافة دفعة';
$admin_page = 'payments';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-form-shell">
    <?php if ($errors): ?><div class="notice error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field full">
                <label for="appointment_id">الحجز</label>
                <select id="appointment_id" name="appointment_id" required>
                    <option value="">اختاري الحجز</option>
                    <?php foreach ($appointments as $appointment): ?>
                        <option value="<?= e($appointment['id']) ?>" <?= (string) $payment['appointment_id'] === (string) $appointment['id'] ? 'selected' : '' ?>>
                            <?= e($appointment['client_name']) ?> — <?= e($appointment['service_name']) ?> — <?= e($appointment['appointment_date']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="amount">المبلغ</label>
                <input id="amount" name="amount" type="number" min="1" step="0.01" value="<?= e($payment['amount']) ?>" required>
            </div>
            <div class="field">
                <label for="payment_method">طريقة الدفع</label>
                <input id="payment_method" name="payment_method" type="text" value="<?= e($payment['payment_method']) ?>" required>
            </div>
            <div class="field">
                <label for="status">الحالة</label>
                <select id="status" name="status">
                    <option value="pending" <?= $payment['status'] === 'pending' ? 'selected' : '' ?>>قيد الانتظار</option>
                    <option value="paid" <?= $payment['status'] === 'paid' ? 'selected' : '' ?>>مدفوع</option>
                    <option value="refunded" <?= $payment['status'] === 'refunded' ? 'selected' : '' ?>>مسترد</option>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button class="button" type="submit"><?= $id ? 'حفظ التعديلات' : 'إضافة الدفعة' ?></button>
            <a class="text-link" href="<?= e(url('admin/payments.php')) ?>">إلغاء</a>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
