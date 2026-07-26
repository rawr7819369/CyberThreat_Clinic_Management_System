<?php

declare(strict_types=1);

$page = [
    'title'      => 'Prescriptions',
    'portal_nav' => 'prescriptions',
];

require __DIR__ . '/_bootstrap.php';

// IDOR: ?patient_id= exposes any patient's prescriptions (vuln #4)
$patientId = request_patient_id();
$patient = $patientId ? find_user_by_id($patientId) : null;
$prescriptions = ($patient && $patient['role'] === 'patient') ? find_patient_prescriptions($patientId) : [];
?>

<?php if ($currentUser && $patientId && (int) $currentUser['id'] !== $patientId): ?>
    <div class="alert alert--error" role="alert">
        Viewing prescriptions for patient #<?= $patientId ?> (<?= e($patient['full_name'] ?? 'Unknown') ?>).
    </div>
<?php endif; ?>

<p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
    <?php if ($patient): ?>
        Active and past prescriptions for <strong><?= e($patient['full_name']) ?></strong>
    <?php else: ?>
        Append <code>?patient_id=10</code> to view a patient's prescriptions.
    <?php endif; ?>
</p>

<?php if ($prescriptions === []): ?>
    <div class="empty-state card">
        <p>No prescriptions found for this patient.</p>
    </div>
<?php else: ?>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Medication</th>
                    <th>Dosage</th>
                    <th>Instructions</th>
                    <th>Prescribed By</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prescriptions as $row): ?>
                    <tr>
                        <td><strong><?= e($row['medication']) ?></strong></td>
                        <td><?= e($row['dosage']) ?></td>
                        <td><?= e($row['instructions']) ?></td>
                        <td><?= e($row['doctor_name']) ?></td>
                        <td><span class="badge <?= status_badge_class($row['status']) ?>"><?= e(format_status($row['status'])) ?></span></td>
                        <td><?= format_date(substr((string) $row['created_at'], 0, 10)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
