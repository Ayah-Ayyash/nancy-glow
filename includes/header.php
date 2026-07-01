<?php
declare(strict_types=1);

$page_title = $page_title ?? APP_NAME;
$active_page = $active_page ?? '';
$user = current_user();
$flashes = pull_flash();
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="container shell-header">
        <a class="brand" href="<?= e(url()) ?>" aria-label="Nancy Glow">
            <span class="brand-mark"><img src="<?= e(url('assets/images/nail-mark.svg')) ?>" alt=""></span>
            <span class="brand-text"><strong>Nancy Glow</strong><small>NAIL ATELIER</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="فتح القائمة" data-menu-toggle>القائمة</button>
        <nav class="primary-nav" data-menu>
            <a class="<?= e(active_path('home', $active_page)) ?>" href="<?= e(url()) ?>">الرئيسية</a>
            <a class="<?= e(active_path('services', $active_page)) ?>" href="<?= e(url('services.php')) ?>">الخدمات</a>
            <?php if ($user && $user['role'] === 'client'): ?>
                <a class="<?= e(active_path('appointments', $active_page)) ?>" href="<?= e(url('appointments/my_appointments.php')) ?>">مواعيدي</a>
            <?php endif; ?>
            <?php if ($user && $user['role'] === 'admin'): ?>
                <a href="<?= e(url('admin/dashboard.php')) ?>">لوحة الإدارة</a>
            <?php endif; ?>
        </nav>
        <div class="header-actions">
            <?php if ($user): ?>
                <span class="user-name"><?= e($user['full_name']) ?></span>
                <a class="text-link" href="<?= e(url('auth/logout.php')) ?>">خروج</a>
            <?php else: ?>
                <a class="text-link" href="<?= e(url('auth/login.php')) ?>">دخول</a>
                <a class="button button-small" href="<?= e(url('auth/register.php')) ?>">إنشاء حساب</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main>
<?php foreach ($flashes as $flash): ?>
    <div class="container notice-wrap">
        <div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    </div>
<?php endforeach; ?>
