<?php

declare(strict_types=1);

$page = ['title' => 'Verify Prescription', 'portal_nav' => 'prescriptions'];
require __DIR__ . '/_bootstrap.php';

// IDOR: verify any prescription via ?id= (vuln #4)
$prescriptionId = request_entity_id('id');
$prescription = $prescriptionId ? find_prescription_by_id($prescriptionId) : null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $prescriptionId > 0) {
    $result = verify_prescription($prescriptionId);

    if ($result === true) {
        audit_log('VERIFY_PRESCRIPTION', 'prescriptions', $prescriptionId);
        flash_set('success', 'Prescription verified and marked dispensed.');
        redirect(portal_url('pharmacy', 'prescriptions.php'));
    }
    $message = is_string($result) ? $result : 'Verification failed.';
}
?>

<?php if ($message !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($message) ?></div>
<?php endif; ?>

<?php if (!$prescription): ?>
    <div class="alert alert--error" role="alert">Prescription not found. Use <code>?id=3</code>.</div>
<?php else: ?>
    <article class="card" style="max-width: 32rem;">
        <h2 style="margin-top: 0;">Prescription #<?= (int) $prescription['id'] ?></h2>
        <ul class="detail-list">
            <li><span>Patient</span><strong><?= e($prescription['patient_name']) ?></strong></li>
            <li><span>Medication</span><strong><?= e($prescription['medication']) ?></strong></li>
            <li><span>Dosage</span><strong><?= e($prescription['dosage']) ?></strong></li>
            <li><span>Instructions</span><strong><?= e($prescription['instructions']) ?></strong></li>
            <li><span>Prescribed By</span><strong><?= e($prescription['doctor_name']) ?></strong></li>
            <li><span>Status</span><strong><?= e(format_status($prescription['status'])) ?></strong></li>
        </ul>
        <?php if ($prescription['status'] === 'pending'): ?>
            <form method="post" style="margin-top: var(--space-6);">
                <button class="btn btn--primary" type="submit">Verify &amp; Dispense</button>
            </form>
        <?php endif; ?>
    </article>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
