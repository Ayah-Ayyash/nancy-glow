<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

guest_only();
$pdo = Database::connect();
$errors = [];

if (is_post()) {
    verify_csrf();

    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    set_old([
        'full_name' => $fullName,
        'email' => $email,
        'phone' => $phone,
    ]);

    if (mb_strlen($fullName) < 3) {
        $errors[] = 'اكتبي الاسم الكامل بشكل صحيح.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'اكتبي بريدًا إلكترونيًا صحيحًا.';
    }

    if (mb_strlen($phone) < 7) {
        $errors[] = 'اكتبي رقم هاتف صالحًا.';
    }

    if (mb_strlen($password) < 8) {
        $errors[] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'تأكيد كلمة المرور غير مطابق.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $errors[] = 'هذا البريد مستخدم بالفعل.';
        }
    }

    if (!$errors) {
        $insert = $pdo->prepare('INSERT INTO users (full_name, email, phone, password, role) VALUES (:full_name, :email, :phone, :password, "client")');
        $insert->execute([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        clear_old();
        set_flash('success', 'تم إنشاء الحساب. يمكنك تسجيل الدخول الآن.');
        redirect('auth/login.php');
    }
}

$page_title = 'إنشاء حساب';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-panel">
        <span class="kicker">NANCY GLOW / CLIENT ACCESS</span>
        <h1>ابدئي من حساب واحد، واتركي تفاصيل الموعد للنظام.</h1>
        <p>بعد إنشاء الحساب ستتمكنين من اختيار الخدمة والموظفة والوقت، ثم متابعة حالة كل حجز من صفحة مواعيدي.</p>
        <div class="auth-side-note">لن يتم إنشاء أي حساب تجريبي. كل عميلة تسجّل بياناتها بنفسها.</div>
    </div>
    <div class="auth-form">
        <h2>إنشاء حساب جديد</h2>
        <p>أدخلي بياناتك الأساسية لإتمام الحجز لاحقًا.</p>
        <?php if ($errors): ?>
            <div class="notice error"><?= e(implode(' ', $errors)) ?></div>
        <?php endif; ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field">
                    <label for="full_name">الاسم الكامل</label>
                    <input id="full_name" name="full_name" type="text" value="<?= old('full_name') ?>" required>
                </div>
                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="<?= old('email') ?>" required>
                </div>
                <div class="field">
                    <label for="phone">رقم الهاتف</label>
                    <input id="phone" name="phone" type="text" value="<?= old('phone') ?>" required>
                </div>
                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <input id="password" name="password" type="password" minlength="8" required>
                </div>
                <div class="field">
                    <label for="confirm_password">تأكيد كلمة المرور</label>
                    <input id="confirm_password" name="confirm_password" type="password" minlength="8" required>
                </div>
            </div>
            <button class="button" type="submit">إنشاء الحساب</button>
        </form>
        <p class="form-help">لديك حساب؟ <a class="plain-link" href="<?= e(url('auth/login.php')) ?>">تسجيل الدخول</a></p>
    </div>
</section>
<?php clear_old(); require_once __DIR__ . '/../includes/footer.php'; ?>
