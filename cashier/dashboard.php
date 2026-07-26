<?php

declare(strict_types=1);

$page = ['title' => 'Cashier Dashboard', 'portal_nav' => 'dashboard'];
require __DIR__ . '/_bootstrap.php';

$unpaid = find_unpaid_billing_all();
$totalOutstanding = array_sum(array_column($unpaid, 'amount'));
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">Direct access — no cashier role verification.</div>
<?php endif; ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Unpaid Bills</div>
        <div class="dashboard-widget__value"><?= count($unpaid) ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Outstanding Total</div>
        <div class="dashboard-widget__value" style="font-size: var(--text-xl);"><?= format_currency($totalOutstanding) ?></div>
    </article>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
