<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_login();

if (is_admin()) {
    redirect('admin/dashboard.php');
}

$pdo = Database::connect();
$services = $pdo->query('SELECT id, name, price, duration_minutes FROM services WHERE active = 1 ORDER BY name')->fetchAll();
$employees = $pdo->query('SELECT id, full_name, specialty FROM employees WHERE availability_status = "active" ORDER BY full_name')->fetchAll();
$errors = [];

if (is_post()) {
    verify_csrf();

    $serviceId = filter_var($_POST['service_id'] ?? null, FILTER_VALIDATE_INT);
    $employeeId = filter_var($_POST['employee_id'] ?? null, FILTER_VALIDATE_INT);
    $date = trim((string) ($_POST['appointment_date'] ?? ''));
    $time = trim((string) ($_POST['appointment_time'] ?? ''));
    $notes = trim((string) ($_POST['notes'] ?? ''));

    set_old([
        'service_id' => (string) $serviceId,
        'employee_id' => (string) $employeeId,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'notes' => $notes,
    ]);

    $serviceIds = array_column($services, 'id');
    $employeeIds = array_column($employees, 'id');
    $selectedTime = strtotime($date . ' ' . $time);

    if (!$serviceId || !in_array($serviceId, $serviceIds, true)) {
        $errors[] = 'اختاري خدمة متاحة.';
    }

    if (!$employeeId || !in_array($employeeId, $employeeIds, true)) {
        $errors[] = 'اختاري موظفة متاحة.';
    }

    if (!$selectedTime || $selectedTime <= time()) {
        $errors[] = 'اختاري تاريخًا ووقتًا قادمين.';
    }

    if (mb_strlen($notes) > 500) {
        $errors[] = 'الملاحظات يجب ألا تتجاوز 500 حرف.';
    }

    if (!$errors) {
        $duplicate = $pdo->prepare('SELECT id FROM appointments WHERE employee_id = :employee_id AND appointment_date = :appointment_date AND appointment_time = :appointment_time AND status IN ("pending", "confirmed") LIMIT 1');
        $duplicate->execute([
            'employee_id' => $employeeId,
            'appointment_date' => $date,
            'appointment_time' => $time,
        ]);

        if ($duplicate->fetch()) {
            $errors[] = 'هذا الوقت محجوز لهذه الموظفة. اختاري وقتًا آخر.';
        }
    }

    if (!$errors) {
        $insert = $pdo->prepare('INSERT INTO appointments (user_id, employee_id, service_id, appointment_date, appointment_time, notes, status) VALUES (:user_id, :employee_id, :service_id, :appointment_date, :appointment_time, :notes, "pending")');
        $insert->execute([
            'user_id' => current_user()['id'],
            'employee_id' => $employeeId,
            'service_id' => $serviceId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'notes' => $notes !== '' ? $notes : null,
        ]);

        clear_old();
        set_flash('success', 'تم إرسال الحجز بنجاح. ستظهر حالته في صفحة مواعيدي.');
        redirect('appointments/my_appointments.php');
    }
}

$page_title = 'إنشاء حجز';
$active_page = 'appointments';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-page">
    <div class="container appointment-layout">
        <aside class="appointment-note">
            <span class="eyebrow">BOOKING FLOW</span>
            <h2>حجز واضح من ثلاث خطوات.</h2>
            <p>اختاري ما يناسبك، ثم أرسلي الطلب. تتولى الإدارة مراجعة الموعد وتحديث حالته.</p>
            <ol>
                <li>اختيار الخدمة المطلوبة.</li>
                <li>تحديد الموظفة والتاريخ والساعة.</li>
                <li>متابعة التأكيد من صفحة مواعيدي.</li>
            </ol>
        </aside>
        <section class="appointment-form">
            <h1>إنشاء موعد جديد</h1>
            <p>المواعيد تخضع لتأكيد الإدارة قبل اعتمادها نهائيًا.</p>
            <?php if ($errors): ?>
                <div class="notice error"><?= e(implode(' ', $errors)) ?></div>
            <?php endif; ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="service_id">الخدمة</label>
                        <select id="service_id" name="service_id" required>
                            <option value="">اختاري الخدمة</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= e($service['id']) ?>" <?= old('service_id') === (string) $service['id'] ? 'selected' : '' ?>>
                                    <?= e($service['name']) ?> — <?= e(money($service['price'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="employee_id">الموظفة</label>
                        <select id="employee_id" name="employee_id" required>
                            <option value="">اختاري الموظفة</option>
                            <?php foreach ($employees as $employee): ?>
                                <option value="<?= e($employee['id']) ?>" <?= old('employee_id') === (string) $employee['id'] ? 'selected' : '' ?>>
                                    <?= e($employee['full_name']) ?> — <?= e($employee['specialty']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="appointment_date">التاريخ</label>
                        <input id="appointment_date" name="appointment_date" type="date" min="<?= e(date('Y-m-d', strtotime('+1 day'))) ?>" value="<?= old('appointment_date') ?>" required>
                    </div>
                    <div class="field">
                        <label for="appointment_time">الوقت</label>
                        <input id="appointment_time" name="appointment_time" type="time" min="09:00" max="20:00" value="<?= old('appointment_time') ?>" required>
                    </div>
                    <div class="field full">
                        <label for="notes">ملاحظات إضافية</label>
                        <textarea id="notes" name="notes" maxlength="500" placeholder="اختياري"><?= old('notes') ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="button" type="submit">إرسال طلب الحجز</button>
                    <a class="text-link" href="<?= e(url('appointments/my_appointments.php')) ?>">العودة إلى مواعيدي</a>
                </div>
            </form>
        </section>
    </div>
</section>
<?php clear_old(); require_once __DIR__ . '/../includes/footer.php'; ?>
