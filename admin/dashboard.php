<?php

declare(strict_types=1);

$page = ['title' => 'Admin Dashboard', 'portal_nav' => 'dashboard'];
require __DIR__ . '/_bootstrap.php';

$patientCount = count_users_by_role('patient');
$staffCount = count(find_all_staff());
$appointmentCount = count(find_all_appointments());
$auditCount = count(find_audit_logs(10));
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">
        No login required — direct access enabled. <a href="<?= e(url('staff_login.php')) ?>">Staff sign in</a>
    </div>
<?php endif; ?>

<?= flash_render() ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Registered Patients</div>
        <div class="dashboard-widget__value"><?= $patientCount ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Staff Accounts</div>
        <div class="dashboard-widget__value"><?= $staffCount ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Appointments</div>
        <div class="dashboard-widget__value"><?= $appointmentCount ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Recent Audit Events</div>
        <div class="dashboard-widget__value"><?= $auditCount ?></div>
    </article>
</div>

<section style="margin-top: var(--space-8);">
    <h2 style="margin: 0 0 var(--space-4); font-size: var(--text-lg);">Quick Actions</h2>
    <div class="btn-group">
        <a class="btn btn--outline" href="<?= e(portal_url('admin', 'patients.php')) ?>">Manage Patients</a>
        <a class="btn btn--outline" href="<?= e(portal_url('admin', 'staff.php')) ?>">Manage Staff</a>
        <a class="btn btn--outline" href="<?= e(portal_url('admin', 'audit_logs.php')) ?>">View Audit Logs</a>
        <a class="btn btn--outline" href="<?= e(portal_url('admin', 'roles.php')) ?>">Manage Roles</a>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
