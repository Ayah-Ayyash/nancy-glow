<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

guest_only();
$pdo = Database::connect();
$error = '';
$rememberedEmail = (string) ($_COOKIE['nancy_glow_email'] ?? '');

if (is_post()) {
    verify_csrf();

    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    $statement = $pdo->prepare('SELECT id, full_name, email, password, role FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, (string) $user['password'])) {
        $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
    } else {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'full_name' => (string) $user['full_name'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
        ];

        if ($remember) {
            setcookie('nancy_glow_email', (string) $user['email'], [
                'expires' => time() + (60 * 60 * 24 * 30),
                'path' => BASE_URL,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            setcookie('nancy_glow_email', '', [
                'expires' => time() - 3600,
                'path' => BASE_URL,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'appointments/my_appointments.php');
    }
}

$page_title = 'تسجيل الدخول';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-panel">
        <span class="kicker">NANCY GLOW / WELCOME BACK</span>
        <h1>مساحة واضحة لمتابعة الحجوزات وإدارة يوم الصالون.</h1>
        <p>تسجّل العميلة الدخول لمتابعة موعدها، بينما تصل الإدارة إلى لوحة التنظيم والمتابعة.</p>
        <div class="auth-side-note">يتم تذكّر البريد فقط عند اختيار خيار التذكّر. كلمة المرور لا يتم حفظها في ملفات الكوكيز.</div>
    </div>
    <div class="auth-form">
        <h2>تسجيل الدخول</h2>
        <p>استخدمي البريد وكلمة المرور الخاصة بحسابك.</p>
        <?php if ($error): ?>
            <div class="notice error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="<?= e($rememberedEmail) ?>" required>
                </div>
                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <input id="password" name="password" type="password" required>
                </div>
            </div>
            <label class="form-help" style="display:block;margin:16px 0">
                <input type="checkbox" name="remember" value="1"> تذكّر بريدي على هذا الجهاز
            </label>
            <button class="button" type="submit">دخول</button>
        </form>
        <p class="form-help">ليس لديك حساب؟ <a class="plain-link" href="<?= e(url('auth/register.php')) ?>">إنشاء حساب جديد</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
