<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');

    return $path === '' ? $base . '/' : $base . '/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function is_post(): bool
{
    return request_method() === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('انتهت صلاحية الطلب. أعيدي المحاولة.');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return is_array($messages) ? $messages : [];
}

function old(string $key, string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

function set_old(array $values): void
{
    $_SESSION['old'] = $values;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!logged_in()) {
        set_flash('error', 'سجّلي الدخول أولاً للوصول إلى هذه الصفحة.');
        redirect('auth/login.php');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        set_flash('error', 'هذه الصفحة متاحة للإدارة فقط.');
        redirect('');
    }
}

function guest_only(): void
{
    if (logged_in()) {
        redirect(is_admin() ? 'admin/dashboard.php' : 'appointments/my_appointments.php');
    }
}

function appointment_status_label(string $status): string
{
    return match ($status) {
        'confirmed' => 'مؤكد',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغي',
        default => 'بانتظار التأكيد',
    };
}

function payment_status_label(string $status): string
{
    return match ($status) {
        'paid' => 'مدفوع',
        'refunded' => 'مسترد',
        default => 'قيد الانتظار',
    };
}

function money(float|int|string|null $amount): string
{
    return number_format((float) $amount, 2) . ' ₪';
}

function appointment_date_time(string $date, string $time): string
{
    $timestamp = strtotime($date . ' ' . $time);

    return $timestamp === false ? '' : date('Y/m/d - h:i A', $timestamp);
}

function active_path(string $path, string $active): string
{
    return $active === $path ? 'is-active' : '';
}
