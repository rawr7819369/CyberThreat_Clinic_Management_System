<?php

declare(strict_types=1);

$page = ['title' => 'Prescription Queue', 'portal_nav' => 'prescriptions'];
require __DIR__ . '/_bootstrap.php';

$prescriptions = find_pending_prescriptions_queue();
?>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Patient</th><th>Medication</th><th>Dosage</th><th>Doctor</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($prescriptions as $row): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['patient_name']) ?></td>
                    <td><?= e($row['medication']) ?></td>
                    <td><?= e($row['dosage']) ?></td>
                    <td><?= e($row['doctor_name']) ?></td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('pharmacy', 'verify.php?id=' . (int) $row['id'])) ?>">Verify</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
