<?php

declare(strict_types=1);

$page = ['title' => 'Pending Lab Requests', 'portal_nav' => 'requests'];
require __DIR__ . '/_bootstrap.php';

$requests = find_pending_lab_requests();
?>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Patient</th><th>Test</th><th>Requested By</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($requests as $row): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['patient_name']) ?></td>
                    <td><?= e($row['test_name']) ?></td>
                    <td><?= e($row['requested_by_name']) ?></td>
                    <td><?= format_date(substr((string) $row['created_at'], 0, 10)) ?></td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('lab', 'upload_results.php?patient_id=' . (int) $row['patient_id'] . '&lab_id=' . (int) $row['id'])) ?>">Upload</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
