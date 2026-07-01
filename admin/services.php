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
            $delete = $pdo->prepare('DELETE FROM services WHERE id = :id');
            $delete->execute(['id' => $id]);
            set_flash('success', 'تم حذف الخدمة.');
        }
        redirect('admin/services.php');
    }
}

$services = $pdo->query('SELECT id, name, description, price, duration_minutes, active FROM services ORDER BY id DESC')->fetchAll();
$page_title = 'الخدمات';
$admin_page = 'services';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-panel">
    <div class="panel-head">
        <div><h2>إدارة الخدمات</h2><p>إضافة الخدمات وتعديل بياناتها أو حذفها.</p></div>
        <a class="button button-small" href="<?= e(url('admin/service_form.php')) ?>">إضافة خدمة</a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>الخدمة</th><th>الوصف</th><th>المدة</th><th>السعر</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><strong><?= e($service['name']) ?></strong></td>
                    <td><?= e($service['description']) ?></td>
                    <td><?= e($service['duration_minutes']) ?> دقيقة</td>
                    <td><?= e(money($service['price'])) ?></td>
                    <td><?= $service['active'] ? 'نشطة' : 'موقوفة' ?></td>
                    <td>
                        <div class="table-actions">
                            <a class="action-link" href="<?= e(url('admin/service_form.php?id=' . $service['id'])) ?>">تعديل</a>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e($service['id']) ?>">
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
