<?php

declare(strict_types=1);

$page = ['title' => 'Manage Appointments', 'portal_nav' => 'appointments'];
require __DIR__ . '/_bootstrap.php';

$appointments = find_all_appointments();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    if ($appointmentId > 0 && $status !== '') {
        $stmt = db()->prepare('UPDATE appointments SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $status, $appointmentId);

        if ($stmt->execute()) {
            audit_log('UPDATE_APPOINTMENT', 'appointments', $appointmentId);
            $message = 'Appointment updated.';
            $appointments = find_all_appointments();
        }
    }
}
?>

<?php if ($message !== ''): ?>
    <div class="alert alert--success" role="alert"><?= e($message) ?></div>
<?php endif; ?>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Date</th><th>Patient</th><th>Doctor</th><th>Reason</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $row): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= format_date($row['scheduled_date']) ?> <?= format_time($row['scheduled_time']) ?></td>
                    <td><?= e($row['patient_name']) ?></td>
                    <td><?= e($row['doctor_name']) ?></td>
                    <td><?= e($row['reason']) ?></td>
                    <td><?= e(format_status($row['status'])) ?></td>
                    <td>
                        <form method="post" style="display: flex; gap: var(--space-2); align-items: center;">
                            <input type="hidden" name="appointment_id" value="<?= (int) $row['id'] ?>">
                            <select class="form-select" name="status" style="min-width: 8rem;">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button class="btn btn--outline btn--sm" type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
