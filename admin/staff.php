<?php

declare(strict_types=1);

$page = ['title' => 'Manage Staff', 'portal_nav' => 'staff'];
require __DIR__ . '/_bootstrap.php';

// Broken access control — any user can view staff list (vuln #5)
$staff = find_all_staff();
?>

<p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
    <?= count($staff) ?> staff accounts. No role verification on this page.
</p>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($staff as $row): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= e(format_status($row['role'])) ?></td>
                    <td><?= $row['is_active'] ? 'Active' : 'Inactive' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
