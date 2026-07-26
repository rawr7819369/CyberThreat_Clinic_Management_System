<?php

declare(strict_types=1);

$page = ['title' => 'View Patient', 'portal_nav' => 'patients'];
require __DIR__ . '/_bootstrap.php';

// IDOR: any patient ID via ?id= without authorization (vuln #4)
$patientId = request_entity_id('id');
$patient = $patientId ? find_user_by_id($patientId) : null;

if (!$patient || $patient['role'] !== 'patient') {
    $patient = null;
}
?>

<?php if (!$patient): ?>
    <div class="alert alert--error" role="alert">Patient not found. Use <code>?id=10</code> to load a record.</div>
<?php else: ?>
    <article class="card">
        <h2 style="margin-top: 0;"><?= e($patient['full_name']) ?></h2>
        <ul class="detail-list">
            <li><span>Patient ID</span><strong>#<?= (int) $patient['id'] ?></strong></li>
            <li><span>Email</span><strong><?= e($patient['email']) ?></strong></li>
            <li><span>Phone</span><strong><?= e($patient['phone'] ?? '—') ?></strong></li>
            <li><span>Date of Birth</span><strong><?= format_date($patient['date_of_birth']) ?></strong></li>
            <li><span>Address</span><strong><?= e($patient['address'] ?? '—') ?></strong></li>
            <li><span>Emergency Contact</span><strong><?= e($patient['emergency_contact'] ?? '—') ?></strong></li>
        </ul>
    </article>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
