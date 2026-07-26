<?php

declare(strict_types=1);

$page = ['title' => 'Appointment Schedule', 'portal_nav' => 'schedule'];
require __DIR__ . '/_bootstrap.php';

$doctorId = $currentUser ? (int) $currentUser['id'] : 2;
$appointments = find_doctor_appointments($doctorId);
?>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>Date</th><th>Time</th><th>Patient</th><th>Reason</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $row): ?>
                <tr>
                    <td><?= format_date($row['scheduled_date']) ?></td>
                    <td><?= format_time($row['scheduled_time']) ?></td>
                    <td><?= e($row['patient_name']) ?></td>
                    <td><?= e($row['reason']) ?></td>
                    <td><span class="badge <?= status_badge_class($row['status']) ?>"><?= e(format_status($row['status'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
