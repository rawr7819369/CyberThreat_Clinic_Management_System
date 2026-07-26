<?php

declare(strict_types=1);

$page = [
    'title'      => 'Dashboard',
    'portal_nav' => 'dashboard',
];

require __DIR__ . '/_bootstrap.php';

$patientId = $currentUser ? (int) $currentUser['id'] : 0;

$appointmentCount = $patientId ? count_patient_appointments($patientId) : 0;
$pendingRx = $patientId ? count_pending_prescriptions($patientId) : 0;
$unpaidBills = $patientId ? count_unpaid_bills($patientId) : 0;
$recordCount = $patientId ? count(find_patient_medical_records($patientId)) : 0;
$upcoming = $patientId ? find_upcoming_appointments($patientId) : [];
?>

<?php if (!$currentUser): ?>
    <div class="alert alert--error" role="alert">
        You are viewing the patient dashboard without signing in.
        <a href="<?= e(url('login.php')) ?>">Sign in</a> for a personalized view.
    </div>
<?php endif; ?>

<?= flash_render() ?>

<div class="dashboard-grid">
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Total Appointments</div>
        <div class="dashboard-widget__value"><?= $appointmentCount ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Medical Records</div>
        <div class="dashboard-widget__value"><?= $recordCount ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Pending Prescriptions</div>
        <div class="dashboard-widget__value"><?= $pendingRx ?></div>
    </article>
    <article class="dashboard-widget">
        <div class="dashboard-widget__label">Unpaid Bills</div>
        <div class="dashboard-widget__value"><?= $unpaidBills ?></div>
    </article>
</div>

<section style="margin-top: var(--space-8);">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-4); margin-bottom: var(--space-4);">
        <h2 style="margin: 0; font-size: var(--text-lg);">Upcoming Appointments</h2>
        <a class="btn btn--outline btn--sm" href="<?= e(patient_url('book_appointment.php')) ?>">Book New</a>
    </div>

    <?php if ($upcoming === []): ?>
        <div class="empty-state card">
            <p>No upcoming appointments scheduled.</p>
            <?php if ($currentUser): ?>
                <a class="btn btn--primary" href="<?= e(patient_url('book_appointment.php')) ?>">Book an Appointment</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($upcoming as $row): ?>
                        <tr>
                            <td><?= format_date($row['scheduled_date']) ?></td>
                            <td><?= format_time($row['scheduled_time']) ?></td>
                            <td><?= e($row['doctor_name']) ?></td>
                            <td><?= e($row['reason']) ?></td>
                            <td><span class="badge <?= status_badge_class($row['status']) ?>"><?= e(format_status($row['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section style="margin-top: var(--space-8);">
    <h2 style="margin: 0 0 var(--space-4); font-size: var(--text-lg);">Quick Access</h2>
    <div class="btn-group">
        <a class="btn btn--outline" href="<?= e(patient_url('medical_records.php')) ?>">Medical Records</a>
        <a class="btn btn--outline" href="<?= e(patient_url('lab_results.php')) ?>">Lab Results</a>
        <a class="btn btn--outline" href="<?= e(patient_url('prescriptions.php')) ?>">Prescriptions</a>
        <a class="btn btn--outline" href="<?= e(patient_url('profile.php')) ?>">My Profile</a>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
