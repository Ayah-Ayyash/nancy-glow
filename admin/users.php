<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();
$pdo = Database::connect();

if (is_post()) {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($id && $action === 'role' && $id !== (int) current_user()['id']) {
        $role = (string) ($_POST['role'] ?? '');
        if (in_array($role, ['admin', 'client'], true)) {
            $update = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
            $update->execute(['role' => $role, 'id' => $id]);
            set_flash('success', 'تم تحديث صلاحية المستخدم.');
        }
    }

    if ($id && $action === 'delete' && $id !== (int) current_user()['id']) {
        $delete = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $delete->execute(['id' => $id]);
        set_flash('success', 'تم حذف المستخدم.');
    }

    redirect('admin/users.php');
}

$users = $pdo->query('SELECT id, full_name, email, phone, role, created_at FROM users ORDER BY id DESC')->fetchAll();
$page_title = 'المستخدمون';
$admin_page = 'users';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel">
    <div class="panel-head">
        <div><h2>حسابات المستخدمين</h2><p>متابعة العميلات وتحديد مستوى الصلاحية.</p></div>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>الاسم</th><th>البريد</th><th>الهاتف</th><th>الصلاحية</th><th>تاريخ الإنشاء</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><strong><?= e($user['full_name']) ?></strong></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['phone']) ?></td>
                    <td><?= $user['role'] === 'admin' ? 'مدير' : 'عميلة' ?></td>
                    <td><?= e(date('Y/m/d', strtotime($user['created_at']))) ?></td>
                    <td>
                        <?php if ((int) $user['id'] !== (int) current_user()['id']): ?>
                            <div class="table-actions">
                                <form method="post" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="role">
                                    <input type="hidden" name="id" value="<?= e($user['id']) ?>">
                                    <select name="role">
                                        <option value="client" <?= $user['role'] === 'client' ? 'selected' : '' ?>>عميلة</option>
                                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>مدير</option>
                                    </select>
                                    <button class="mini-button" type="submit">حفظ</button>
                                </form>
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($user['id']) ?>">
                                    <button class="action-button" type="submit">حذف</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="form-help">الحساب الحالي</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
