<?php

declare(strict_types=1);

$page = ['title' => 'Nurse Dashboard', 'portal_nav' => 'dashboard'];
require __DIR__ . '/_bootstrap.php';

$patients = find_all_patients();
$vitals = find_recent_vitals(5);
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">Direct access — no nurse role verification.</div>
<?php endif; ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Patients</div>
        <div class="dashboard-widget__value"><?= count($patients) ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Recent Vitals</div>
        <div class="dashboard-widget__value"><?= count($vitals) ?></div>
    </article>
</div>

<section style="margin-top: var(--space-8);">
    <h2 style="margin: 0 0 var(--space-4); font-size: var(--text-lg);">Quick Actions</h2>
    <div class="btn-group">
        <a class="btn btn--outline" href="<?= e(portal_url('nurse', 'vitals.php')) ?>">Log Vitals</a>
        <a class="btn btn--outline" href="<?= e(portal_url('nurse', 'notes.php')) ?>">Add Treatment Note</a>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
