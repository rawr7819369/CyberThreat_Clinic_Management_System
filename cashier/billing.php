<?php

declare(strict_types=1);

$page = ['title' => 'Billing', 'portal_nav' => 'billing'];
require __DIR__ . '/_bootstrap.php';

// IDOR: view any patient's billing via ?patient_id= (vuln #4)
$patientId = request_entity_id('patient_id');
$patient = $patientId ? find_user_by_id($patientId) : null;
$bills = ($patient && $patient['role'] === 'patient') ? find_patient_billing($patientId) : find_unpaid_billing_all();
?>

<p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
    <?php if ($patient): ?>
        Billing for <strong><?= e($patient['full_name']) ?></strong> (ID #<?= $patientId ?>)
    <?php else: ?>
        All unpaid bills. Use <code>?patient_id=10</code> to filter by patient.
    <?php endif; ?>
</p>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Patient</th><th>Amount</th><th>Status</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($bills as $row): ?>
                <?php
                $billPatient = $patient ?? find_user_by_id((int) $row['patient_id']);
                ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($billPatient['full_name'] ?? ($row['patient_name'] ?? 'Unknown')) ?></td>
                    <td><?= format_currency($row['amount']) ?></td>
                    <td><span class="badge <?= status_badge_class($row['status']) ?>"><?= e(format_status($row['status'])) ?></span></td>
                    <td><?= format_date(substr((string) $row['created_at'], 0, 10)) ?></td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('cashier', 'payment.php?billing_id=' . (int) $row['id'])) ?>">Pay</a>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('cashier', 'receipts.php?id=' . (int) $row['id'])) ?>">Receipt</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
