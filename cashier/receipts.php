<?php

declare(strict_types=1);

$page = ['title' => 'Receipt', 'portal_nav' => 'receipts'];
require __DIR__ . '/_bootstrap.php';

// IDOR: view any receipt via ?id= (vuln #4)
$billingId = request_entity_id('id');
$bill = $billingId ? find_billing_by_id($billingId) : null;
?>

<?php if (!$bill): ?>
    <div class="alert alert--error" role="alert">Receipt not found. Use <code>?id=1</code>.</div>
<?php else: ?>
    <article class="card" style="max-width: 28rem; margin: 0 auto;">
        <header style="text-align: center; margin-bottom: var(--space-6);">
            <h2 style="margin: 0;"><?= e(APP_NAME) ?></h2>
            <p class="text-muted" style="font-size: var(--text-sm); margin: var(--space-2) 0 0;">Official Receipt</p>
        </header>
        <ul class="detail-list">
            <li><span>Receipt #</span><strong>BILL-<?= str_pad((string) $bill['id'], 5, '0', STR_PAD_LEFT) ?></strong></li>
            <li><span>Patient</span><strong><?= e($bill['patient_name']) ?></strong></li>
            <li><span>Amount</span><strong><?= format_currency($bill['amount']) ?></strong></li>
            <li><span>Status</span><strong><?= e(format_status($bill['status'])) ?></strong></li>
            <li><span>Date</span><strong><?= format_date(substr((string) $bill['created_at'], 0, 10)) ?></strong></li>
            <?php if ($bill['scheduled_date']): ?>
                <li><span>Appointment</span><strong><?= format_date($bill['scheduled_date']) ?></strong></li>
            <?php endif; ?>
        </ul>
        <p class="text-muted" style="font-size: var(--text-xs); text-align: center; margin-top: var(--space-8);">
            Thank you for choosing MediCore Health Center.
        </p>
    </article>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
