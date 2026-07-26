<?php

declare(strict_types=1);

$page = [
    'title'      => 'Lab Results',
    'portal_nav' => 'lab',
];

require __DIR__ . '/_bootstrap.php';

// IDOR: ?patient_id= exposes any patient's lab results (vuln #4)
$patientId = request_patient_id();
$patient = $patientId ? find_user_by_id($patientId) : null;
$results = ($patient && $patient['role'] === 'patient') ? find_patient_lab_results($patientId) : [];
?>

<?php if ($currentUser && $patientId && (int) $currentUser['id'] !== $patientId): ?>
    <div class="alert alert--error" role="alert">
        Viewing lab results for patient #<?= $patientId ?> (<?= e($patient['full_name'] ?? 'Unknown') ?>).
    </div>
<?php endif; ?>

<p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
    <?php if ($patient): ?>
        Laboratory results for <strong><?= e($patient['full_name']) ?></strong>
    <?php else: ?>
        Append <code>?patient_id=10</code> to view a patient's lab results.
    <?php endif; ?>
</p>

<?php if ($results === []): ?>
    <div class="empty-state card">
        <p>No lab results on file for this patient.</p>
    </div>
<?php else: ?>
    <div class="grid grid--2" style="gap: var(--space-6);">
        <?php foreach ($results as $row): ?>
            <article class="card">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: var(--space-3); margin-bottom: var(--space-4);">
                    <h3 style="margin: 0; font-size: var(--text-base);"><?= e($row['test_name']) ?></h3>
                    <span class="badge <?= status_badge_class($row['status']) ?>"><?= e(format_status($row['status'])) ?></span>
                </div>
                <p style="font-size: var(--text-sm); margin-bottom: var(--space-4);"><?= e($row['result']) ?></p>
                <ul class="detail-list">
                    <li><span>Requested By</span><strong><?= e($row['requested_by_name']) ?></strong></li>
                    <li><span>Uploaded By</span><strong><?= e($row['uploaded_by_name'] ?? 'Pending') ?></strong></li>
                    <li><span>Date</span><strong><?= format_date(substr((string) $row['created_at'], 0, 10)) ?></strong></li>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
