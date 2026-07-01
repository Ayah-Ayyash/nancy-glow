<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();
$pdo = Database::connect();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$service = [
    'name' => '',
    'description' => '',
    'price' => '',
    'duration_minutes' => '',
    'active' => 1,
];
$errors = [];

if ($id) {
    $find = $pdo->prepare('SELECT id, name, description, price, duration_minutes, active FROM services WHERE id = :id');
    $find->execute(['id' => $id]);
    $result = $find->fetch();
    if (!$result) {
        set_flash('error', 'الخدمة غير موجودة.');
        redirect('admin/services.php');
    }
    $service = $result;
}

if (is_post()) {
    verify_csrf();

    $service['name'] = trim((string) ($_POST['name'] ?? ''));
    $service['description'] = trim((string) ($_POST['description'] ?? ''));
    $service['price'] = trim((string) ($_POST['price'] ?? ''));
    $service['duration_minutes'] = trim((string) ($_POST['duration_minutes'] ?? ''));
    $service['active'] = isset($_POST['active']) ? 1 : 0;

    if (mb_strlen($service['name']) < 2) {
        $errors[] = 'اسم الخدمة مطلوب.';
    }

    if (mb_strlen($service['description']) < 5) {
        $errors[] = 'اكتبي وصفًا مختصرًا للخدمة.';
    }

    if (!is_numeric($service['price']) || (float) $service['price'] <= 0) {
        $errors[] = 'السعر يجب أن يكون رقمًا أكبر من صفر.';
    }

    if (!filter_var($service['duration_minutes'], FILTER_VALIDATE_INT) || (int) $service['duration_minutes'] < 10) {
        $errors[] = 'المدة يجب أن تكون 10 دقائق على الأقل.';
    }

    if (!$errors) {
        if ($id) {
            $update = $pdo->prepare('UPDATE services SET name = :name, description = :description, price = :price, duration_minutes = :duration_minutes, active = :active WHERE id = :id');
            $update->execute([
                'name' => $service['name'],
                'description' => $service['description'],
                'price' => $service['price'],
                'duration_minutes' => $service['duration_minutes'],
                'active' => $service['active'],
                'id' => $id,
            ]);
            set_flash('success', 'تم تعديل الخدمة.');
        } else {
            $insert = $pdo->prepare('INSERT INTO services (name, description, price, duration_minutes, active) VALUES (:name, :description, :price, :duration_minutes, :active)');
            $insert->execute([
                'name' => $service['name'],
                'description' => $service['description'],
                'price' => $service['price'],
                'duration_minutes' => $service['duration_minutes'],
                'active' => $service['active'],
            ]);
            set_flash('success', 'تمت إضافة الخدمة.');
        }
        redirect('admin/services.php');
    }
}

$page_title = $id ? 'تعديل خدمة' : 'إضافة خدمة';
$admin_page = 'services';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-form-shell">
    <?php if ($errors): ?><div class="notice error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field">
                <label for="name">اسم الخدمة</label>
                <input id="name" name="name" type="text" value="<?= e($service['name']) ?>" required>
            </div>
            <div class="field">
                <label for="price">السعر</label>
                <input id="price" name="price" type="number" min="1" step="0.01" value="<?= e($service['price']) ?>" required>
            </div>
            <div class="field">
                <label for="duration_minutes">المدة بالدقائق</label>
                <input id="duration_minutes" name="duration_minutes" type="number" min="10" value="<?= e($service['duration_minutes']) ?>" required>
            </div>
            <div class="field full">
                <label for="description">الوصف</label>
                <textarea id="description" name="description" required><?= e($service['description']) ?></textarea>
            </div>
            <div class="field full">
                <label class="form-help"><input type="checkbox" name="active" value="1" <?= (int) $service['active'] === 1 ? 'checked' : '' ?>> الخدمة متاحة للحجز</label>
            </div>
        </div>
        <div class="form-actions">
            <button class="button" type="submit"><?= $id ? 'حفظ التعديلات' : 'إضافة الخدمة' ?></button>
            <a class="text-link" href="<?= e(url('admin/services.php')) ?>">إلغاء</a>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
