<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

require_login();

if (is_post() && !is_admin()) {
    verify_csrf();
    $appointmentId = filter_var($_POST['appointment_id'] ?? null, FILTER_VALIDATE_INT);

    if ($appointmentId) {
        $pdo = Database::connect();
        $statement = $pdo->prepare('UPDATE appointments SET status = "cancelled" WHERE id = :id AND user_id = :user_id AND status IN ("pending", "confirmed")');
        $statement->execute([
            'id' => $appointmentId,
            'user_id' => current_user()['id'],
        ]);
        set_flash('success', 'تم إلغاء الحجز.');
    }
}

redirect('appointments/my_appointments.php');
