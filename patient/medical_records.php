<?php

declare(strict_types=1);

$page = [
    'title'      => 'Medical Records',
    'portal_nav' => 'records',
];

require __DIR__ . '/_bootstrap.php';

$recordId = isset($_GET['record_id']) ? (int) $_GET['record_id'] : 0;
$patientId = request_patient_id();
$singleRecord = null;
$records = [];

// IDOR: ?record_id= exposes any EMR without ownership verification (vuln #4)
if ($recordId > 0) {
    $singleRecord = find_medical_record_by_id($recordId);
} else {
    $patient = $patientId ? find_user_by_id($patientId) : null;
    if ($patient && $patient['role'] === 'patient') {
        $records = find_patient_medical_records($patientId);
    }
}
?>

<?php if ($singleRecord): ?>
    <div style="margin-bottom: var(--space-4);">
        <a class="btn btn--outline btn--sm" href="<?= e(patient_url('medical_records.php?patient_id=' . (int) $singleRecord['patient_id'])) ?>">
            &larr; Back to all records
        </a>
    </div>

    <article class="card">
        <header style="margin-bottom: var(--space-6);">
            <span class="badge badge--accent">Record #<?= (int) $singleRecord['id'] ?></span>
            <h2 style="margin: var(--space-3) 0 var(--space-2); font-size: var(--text-xl);">
                <?= e($singleRecord['diagnosis']) ?>
            </h2>
            <p class="text-muted" style="font-size: var(--text-sm); margin: 0;">
                Patient: <?= e($singleRecord['patient_name']) ?> &middot;
                Dr. <?= e($singleRecord['doctor_name']) ?> &middot;
                <?= format_date($singleRecord['visit_date']) ?>
            </p>
        </header>

        <ul class="detail-list">
            <li><span>Chief Complaint</span><strong><?= e($singleRecord['chief_complaint']) ?></strong></li>
            <li><span>Diagnosis</span><strong><?= e($singleRecord['diagnosis']) ?></strong></li>
            <li><span>Treatment</span><strong><?= e($singleRecord['treatment']) ?></strong></li>
            <li><span>Clinical Notes</span><strong><?= e($singleRecord['notes']) ?></strong></li>
        </ul>
    </article>

    <p class="form-hint" style="margin-top: var(--space-4);">
        IDOR test: change <code>?record_id=</code> to view another patient's EMR (e.g. record_id=1 vs 3).
    </p>
<?php else: ?>
    <?php if ($currentUser && $patientId && (int) $currentUser['id'] !== $patientId): ?>
        <div class="alert alert--error" role="alert">
            Viewing medical records for patient ID #<?= $patientId ?> without authorization check.
        </div>
    <?php endif; ?>

    <p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
        Select a record to view full details, or use <code>?record_id=</code> to open a specific EMR directly.
    </p>

    <?php if ($records === []): ?>
        <div class="empty-state card">
            <p>No medical records found. Use <code>?patient_id=10</code> to load a patient's history.</p>
        </div>
    <?php else: ?>
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Visit Date</th>
                        <th>Doctor</th>
                        <th>Diagnosis</th>
                        <th>Chief Complaint</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $row): ?>
                        <tr>
                            <td><?= format_date($row['visit_date']) ?></td>
                            <td><?= e($row['doctor_name']) ?></td>
                            <td><?= e($row['diagnosis']) ?></td>
                            <td><?= e($row['chief_complaint']) ?></td>
                            <td>
                                <a class="btn btn--outline btn--sm"
                                   href="<?= e(patient_url('medical_records.php?record_id=' . (int) $row['id'])) ?>">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
