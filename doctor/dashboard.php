<?php

declare(strict_types=1);

$page = ['title' => 'Doctor Dashboard', 'portal_nav' => 'dashboard'];
require __DIR__ . '/_bootstrap.php';

$doctorId = $currentUser ? (int) $currentUser['id'] : 2;
$patients = find_doctor_patients($doctorId);
$appointments = find_doctor_appointments($doctorId);
$upcoming = array_filter($appointments, fn($a) => in_array($a['status'], ['pending', 'confirmed'], true));
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">Direct access — no doctor role verification.</div>
<?php endif; ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">My Patients</div>
        <div class="dashboard-widget__value"><?= count($patients) ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Appointments</div>
        <div class="dashboard-widget__value"><?= count($appointments) ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Upcoming</div>
        <div class="dashboard-widget__value"><?= count($upcoming) ?></div>
    </article>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
