<?php
declare(strict_types=1);

$page_title = $page_title ?? 'لوحة الإدارة';
$admin_page = $admin_page ?? '';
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
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="brand sidebar-brand" href="<?= e(url('admin/dashboard.php')) ?>">
            <span class="brand-mark"><img src="<?= e(url('assets/images/nail-mark.svg')) ?>" alt=""></span>
            <span class="brand-text"><strong>Nancy Glow</strong><small>STUDIO CONTROL</small></span>
        </a>
        <nav class="admin-nav">
            <a class="<?= e(active_path('dashboard', $admin_page)) ?>" href="<?= e(url('admin/dashboard.php')) ?>">نظرة عامة</a>
            <a class="<?= e(active_path('services', $admin_page)) ?>" href="<?= e(url('admin/services.php')) ?>">الخدمات</a>
            <a class="<?= e(active_path('employees', $admin_page)) ?>" href="<?= e(url('admin/employees.php')) ?>">الموظفات</a>
            <a class="<?= e(active_path('appointments', $admin_page)) ?>" href="<?= e(url('admin/appointments.php')) ?>">الحجوزات</a>
            <a class="<?= e(active_path('payments', $admin_page)) ?>" href="<?= e(url('admin/payments.php')) ?>">المدفوعات</a>
            <a class="<?= e(active_path('users', $admin_page)) ?>" href="<?= e(url('admin/users.php')) ?>">المستخدمون</a>
        </nav>
        <div class="sidebar-bottom">
            <a href="<?= e(url()) ?>">عرض الموقع</a>
            <a href="<?= e(url('auth/logout.php')) ?>">تسجيل الخروج</a>
        </div>
    </aside>
    <section class="admin-content">
        <header class="admin-topbar">
            <div>
                <span class="eyebrow">NANCY GLOW / ADMIN</span>
                <h1><?= e($page_title) ?></h1>
            </div>
            <div class="admin-profile"><?= e(current_user()['full_name'] ?? '') ?></div>
        </header>
        <?php foreach ($flashes as $flash): ?>
            <div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
