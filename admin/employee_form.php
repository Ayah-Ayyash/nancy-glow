<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();
$pdo = Database::connect();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$employee = [
    'full_name' => '',
    'specialty' => '',
    'phone' => '',
    'availability_status' => 'active',
];
$errors = [];

if ($id) {
    $find = $pdo->prepare('SELECT id, full_name, specialty, phone, availability_status FROM employees WHERE id = :id');
    $find->execute(['id' => $id]);
    $result = $find->fetch();
    if (!$result) {
        set_flash('error', 'الموظفة غير موجودة.');
        redirect('admin/employees.php');
    }
    $employee = $result;
}

if (is_post()) {
    verify_csrf();

    $employee['full_name'] = trim((string) ($_POST['full_name'] ?? ''));
    $employee['specialty'] = trim((string) ($_POST['specialty'] ?? ''));
    $employee['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $employee['availability_status'] = in_array($_POST['availability_status'] ?? '', ['active', 'inactive'], true) ? (string) $_POST['availability_status'] : 'active';

    if (mb_strlen($employee['full_name']) < 3) {
        $errors[] = 'اسم الموظفة مطلوب.';
    }

    if (mb_strlen($employee['specialty']) < 3) {
        $errors[] = 'التخصص مطلوب.';
    }

    if (mb_strlen($employee['phone']) < 7) {
        $errors[] = 'رقم الهاتف غير صحيح.';
    }

    if (!$errors) {
        if ($id) {
            $update = $pdo->prepare('UPDATE employees SET full_name = :full_name, specialty = :specialty, phone = :phone, availability_status = :availability_status WHERE id = :id');
            $update->execute([
                'full_name' => $employee['full_name'],
                'specialty' => $employee['specialty'],
                'phone' => $employee['phone'],
                'availability_status' => $employee['availability_status'],
                'id' => $id,
            ]);
            set_flash('success', 'تم تعديل بيانات الموظفة.');
        } else {
            $insert = $pdo->prepare('INSERT INTO employees (full_name, specialty, phone, availability_status) VALUES (:full_name, :specialty, :phone, :availability_status)');
            $insert->execute([
                'full_name' => $employee['full_name'],
                'specialty' => $employee['specialty'],
                'phone' => $employee['phone'],
                'availability_status' => $employee['availability_status'],
            ]);
            set_flash('success', 'تمت إضافة الموظفة.');
        }
        redirect('admin/employees.php');
    }
}

$page_title = $id ? 'تعديل موظفة' : 'إضافة موظفة';
$admin_page = 'employees';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-form-shell">
    <?php if ($errors): ?><div class="notice error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field">
                <label for="full_name">الاسم الكامل</label>
                <input id="full_name" name="full_name" type="text" value="<?= e($employee['full_name']) ?>" required>
            </div>
            <div class="field">
                <label for="specialty">التخصص</label>
                <input id="specialty" name="specialty" type="text" value="<?= e($employee['specialty']) ?>" required>
            </div>
            <div class="field">
                <label for="phone">رقم الهاتف</label>
                <input id="phone" name="phone" type="text" value="<?= e($employee['phone']) ?>" required>
            </div>
            <div class="field">
                <label for="availability_status">حالة التوفر</label>
                <select id="availability_status" name="availability_status">
                    <option value="active" <?= $employee['availability_status'] === 'active' ? 'selected' : '' ?>>متاحة</option>
                    <option value="inactive" <?= $employee['availability_status'] === 'inactive' ? 'selected' : '' ?>>غير متاحة</option>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button class="button" type="submit"><?= $id ? 'حفظ التعديلات' : 'إضافة الموظفة' ?></button>
            <a class="text-link" href="<?= e(url('admin/employees.php')) ?>">إلغاء</a>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
