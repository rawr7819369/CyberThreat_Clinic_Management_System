<?php

declare(strict_types=1);

$page = ['title' => 'Process Payment', 'portal_nav' => 'payment'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$cashierId = $currentUser ? (int) $currentUser['id'] : 8;
$billingId = request_entity_id('billing_id');
$bill = $billingId ? find_billing_by_id($billingId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = (int) ($_POST['billing_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'paid');
    $result = process_billing_payment($targetId, $cashierId, $status);

    if ($result === true) {
        audit_log('PROCESS_PAYMENT', 'billing', $targetId);
        flash_set('success', 'Payment processed.');
        redirect(portal_url('cashier', 'receipts.php?id=' . $targetId));
    }
    $error = is_string($result) ? $result : 'Payment failed.';
    $bill = find_billing_by_id($targetId);
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<?php if (!$bill): ?>
    <div class="alert alert--error" role="alert">Bill not found. Use <code>?billing_id=3</code> or select from billing page.</div>
<?php else: ?>
    <div class="card" style="max-width: 32rem;">
        <h2 style="margin-top: 0;">Bill #<?= (int) $bill['id'] ?></h2>
        <ul class="detail-list">
            <li><span>Patient</span><strong><?= e($bill['patient_name']) ?></strong></li>
            <li><span>Amount</span><strong><?= format_currency($bill['amount']) ?></strong></li>
            <li><span>Current Status</span><strong><?= e(format_status($bill['status'])) ?></strong></li>
        </ul>
        <form method="post" style="margin-top: var(--space-6);">
            <input type="hidden" name="billing_id" value="<?= (int) $bill['id'] ?>">
            <div class="form-group">
                <label class="form-label" for="status">Payment Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="paid">Paid in Full</option>
                    <option value="partial">Partial Payment</option>
                </select>
            </div>
            <button class="btn btn--primary" type="submit">Process Payment</button>
        </form>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
