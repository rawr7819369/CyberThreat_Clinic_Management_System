<?php

declare(strict_types=1);

$page = ['title' => 'Reception Dashboard', 'portal_nav' => 'dashboard'];
require __DIR__ . '/_bootstrap.php';

$appointments = find_all_appointments();
$pending = array_filter($appointments, fn($a) => $a['status'] === 'pending');
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">Direct access — no receptionist role verification.</div>
<?php endif; ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Total Appointments</div>
        <div class="dashboard-widget__value"><?= count($appointments) ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Pending Confirmation</div>
        <div class="dashboard-widget__value"><?= count($pending) ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Registered Patients</div>
        <div class="dashboard-widget__value"><?= count_users_by_role('patient') ?></div>
    </article>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
