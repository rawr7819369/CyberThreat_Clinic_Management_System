<?php

declare(strict_types=1);

$page = ['title' => 'Assigned Patients', 'portal_nav' => 'patients'];
require __DIR__ . '/_bootstrap.php';

$patients = find_all_patients();
$vitals = find_recent_vitals(20);
$vitalsByPatient = [];

foreach ($vitals as $v) {
    $vitalsByPatient[(int) $v['patient_id']][] = $v;
}
?>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Phone</th><th>Latest Vitals Note</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $row): ?>
                <?php $latest = $vitalsByPatient[(int) $row['id']][0] ?? null; ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e($row['phone'] ?? '—') ?></td>
                    <td>
                        <?php if ($latest): ?>
                            <!-- VULNERABLE: stored XSS in vitals notes (vuln #3) -->
                            <?= $latest['notes'] ?: '—' ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('nurse', 'vitals.php?patient_id=' . (int) $row['id'])) ?>">Log Vitals</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
