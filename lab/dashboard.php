<?php

declare(strict_types=1);

$page = ['title' => 'Lab Dashboard', 'portal_nav' => 'dashboard'];
require __DIR__ . '/_bootstrap.php';

$pending = find_pending_lab_requests();
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">Direct access — no lab staff role verification.</div>
<?php endif; ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Pending Tests</div>
        <div class="dashboard-widget__value"><?= count($pending) ?></div>
    </article>
</div>

<section style="margin-top: var(--space-8);">
    <a class="btn btn--primary" href="<?= e(portal_url('lab', 'requests.php')) ?>">View Pending Requests</a>
</section>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
