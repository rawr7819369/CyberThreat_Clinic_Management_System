<?php

declare(strict_types=1);

$page = ['title' => 'My Patients', 'portal_nav' => 'patients'];
require __DIR__ . '/_bootstrap.php';

$doctorId = $currentUser ? (int) $currentUser['id'] : 2;
$patients = find_doctor_patients($doctorId);
?>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $row): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= e($row['phone'] ?? '—') ?></td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('doctor', 'patient_history.php?id=' . (int) $row['id'])) ?>">History</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
