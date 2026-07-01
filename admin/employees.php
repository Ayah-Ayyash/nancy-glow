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
            $delete = $pdo->prepare('DELETE FROM employees WHERE id = :id');
            $delete->execute(['id' => $id]);
            set_flash('success', 'تم حذف الموظفة.');
        }
        redirect('admin/employees.php');
    }
}

$employees = $pdo->query('SELECT id, full_name, specialty, phone, availability_status FROM employees ORDER BY id DESC')->fetchAll();
$page_title = 'الموظفات';
$admin_page = 'employees';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel">
    <div class="panel-head">
        <div><h2>إدارة الموظفات</h2><p>بيانات الفريق المتاح لتلقي الحجوزات.</p></div>
        <a class="button button-small" href="<?= e(url('admin/employee_form.php')) ?>">إضافة موظفة</a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>الاسم</th><th>التخصص</th><th>الهاتف</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><strong><?= e($employee['full_name']) ?></strong></td>
                    <td><?= e($employee['specialty']) ?></td>
                    <td><?= e($employee['phone']) ?></td>
                    <td><?= $employee['availability_status'] === 'active' ? 'متاحة' : 'غير متاحة' ?></td>
                    <td>
                        <div class="table-actions">
                            <a class="action-link" href="<?= e(url('admin/employee_form.php?id=' . $employee['id'])) ?>">تعديل</a>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e($employee['id']) ?>">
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
