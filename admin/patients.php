<?php

declare(strict_types=1);

$page = ['title' => 'Manage Patients', 'portal_nav' => 'patients'];
require __DIR__ . '/_bootstrap.php';

$patients = find_all_patients();
?>

<div style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-4); margin-bottom: var(--space-6);">
    <p class="text-muted" style="margin: 0; font-size: var(--text-sm);"><?= count($patients) ?> patient records on file</p>
</div>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $row): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= e($row['phone'] ?? '—') ?></td>
                    <td><?= $row['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('admin', 'view_patient.php?id=' . (int) $row['id'])) ?>">View</a>
                        <a class="btn btn--outline btn--sm" href="<?= e(portal_url('admin', 'delete_patient.php?id=' . (int) $row['id'])) ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
