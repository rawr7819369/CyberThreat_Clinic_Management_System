<?php

declare(strict_types=1);

$page = [
    'title'      => 'My Appointments',
    'portal_nav' => 'appointments',
];

require __DIR__ . '/_bootstrap.php';

// IDOR: ?patient_id= loads any patient's appointments without ownership check (vuln #4)
$patientId = request_patient_id();
$patient = $patientId ? find_user_by_id($patientId) : null;
$appointments = ($patient && $patient['role'] === 'patient') ? find_patient_appointments($patientId) : [];
?>

<?php if ($currentUser && $patientId && (int) $currentUser['id'] !== $patientId): ?>
    <div class="alert alert--error" role="alert">
        Viewing appointments for patient #<?= $patientId ?> (<?= e($patient['full_name'] ?? 'Unknown') ?>) — no ownership check.
    </div>
<?php endif; ?>

<?= flash_render() ?>

<div style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-4); margin-bottom: var(--space-6);">
    <div>
        <p class="text-muted" style="margin: 0; font-size: var(--text-sm);">
            <?php if ($patient): ?>
                Appointments for <strong><?= e($patient['full_name']) ?></strong> (ID #<?= $patientId ?>)
            <?php else: ?>
                No patient selected. Append <code>?patient_id=10</code> to view a patient's schedule.
            <?php endif; ?>
        </p>
    </div>
    <a class="btn btn--primary btn--sm" href="<?= e(patient_url('book_appointment.php')) ?>">Book New</a>
</div>

<?php if ($appointments === []): ?>
    <div class="empty-state card">
        <p>No appointments found for this patient.</p>
    </div>
<?php else: ?>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Doctor</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $row): ?>
                    <tr>
                        <td>#<?= (int) $row['id'] ?></td>
                        <td><?= format_date($row['scheduled_date']) ?></td>
                        <td><?= format_time($row['scheduled_time']) ?></td>
                        <td><?= e($row['doctor_name']) ?></td>
                        <td><?= e($row['reason']) ?></td>
                        <td><span class="badge <?= status_badge_class($row['status']) ?>"><?= e(format_status($row['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
