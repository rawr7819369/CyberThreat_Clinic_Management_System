<?php

declare(strict_types=1);

$page = ['title' => 'System Reports', 'portal_nav' => 'reports'];
require __DIR__ . '/_bootstrap.php';

$appointments = find_all_appointments();
$billing = find_unpaid_billing_all();
?>

<div class="grid grid--2" style="gap: var(--space-8);">
    <section class="card">
        <h2 style="margin-top: 0; font-size: var(--text-lg);">Appointment Summary</h2>
        <ul class="detail-list">
            <li><span>Total Appointments</span><strong><?= count($appointments) ?></strong></li>
            <li><span>Pending</span><strong><?= count(array_filter($appointments, fn($a) => $a['status'] === 'pending')) ?></strong></li>
            <li><span>Completed</span><strong><?= count(array_filter($appointments, fn($a) => $a['status'] === 'completed')) ?></strong></li>
        </ul>
    </section>
    <section class="card">
        <h2 style="margin-top: 0; font-size: var(--text-lg);">Billing Summary</h2>
        <ul class="detail-list">
            <li><span>Unpaid Bills</span><strong><?= count($billing) ?></strong></li>
            <li><span>Outstanding Total</span><strong><?= format_currency(array_sum(array_column($billing, 'amount'))) ?></strong></li>
        </ul>
    </section>
</div>

<section class="card" style="margin-top: var(--space-8);">
    <h2 style="margin-top: 0; font-size: var(--text-lg);">Recent Appointments</h2>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Date</th><th>Patient</th><th>Doctor</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($appointments, 0, 10) as $row): ?>
                    <tr>
                        <td><?= format_date($row['scheduled_date']) ?></td>
                        <td><?= e($row['patient_name']) ?></td>
                        <td><?= e($row['doctor_name']) ?></td>
                        <td><?= e(format_status($row['status'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
