<?php

declare(strict_types=1);

$page = ['title' => 'Patient History', 'portal_nav' => 'patients'];
require __DIR__ . '/_bootstrap.php';

// IDOR: any patient via ?id= (vuln #4)
$patientId = request_entity_id('id');
$patient = $patientId ? find_user_by_id($patientId) : null;
$records = ($patient && $patient['role'] === 'patient') ? find_patient_medical_records($patientId) : [];
?>

<?php if (!$patient): ?>
    <div class="alert alert--error" role="alert">Patient not found. Use <code>?id=10</code>.</div>
<?php else: ?>
    <h2 style="margin-top: 0;"><?= e($patient['full_name']) ?> — Medical History</h2>

    <?php foreach ($records as $record): ?>
        <article class="card" style="margin-bottom: var(--space-6);">
            <p class="text-muted" style="font-size: var(--text-sm);">
                <?= format_date($record['visit_date']) ?> · Dr. <?= e($record['doctor_name']) ?>
            </p>
            <ul class="detail-list">
                <li><span>Diagnosis</span><strong><?= e($record['diagnosis']) ?></strong></li>
                <li><span>Treatment</span><strong><?= e($record['treatment']) ?></strong></li>
            </ul>
            <!-- VULNERABLE: stored XSS in clinical notes (vuln #3) -->
            <div style="margin-top: var(--space-4); padding: var(--space-4); background: var(--color-muted); border-radius: var(--radius-md);">
                <strong>Notes:</strong> <?= $record['notes'] ?>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
