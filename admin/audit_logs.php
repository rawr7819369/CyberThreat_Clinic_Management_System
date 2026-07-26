<?php

declare(strict_types=1);

$page = ['title' => 'Audit Logs', 'portal_nav' => 'audit'];
require __DIR__ . '/_bootstrap.php';

// Broken access control — audit logs visible without admin role (vuln #5)
$logs = find_audit_logs(100);
?>

<p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
    System activity log — <?= count($logs) ?> recent entries.
</p>

<div class="data-table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Time</th>
                <th>User</th>
                <th>Action</th>
                <th>Table</th>
                <th>Target ID</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $row): ?>
                <tr>
                    <td><?= e((string) $row['created_at']) ?></td>
                    <td><?= e($row['user_name'] ?? 'System') ?></td>
                    <td><?= e($row['action']) ?></td>
                    <td><?= e($row['target_table'] ?? '—') ?></td>
                    <td><?= $row['target_id'] ? (int) $row['target_id'] : '—' ?></td>
                    <td><?= e($row['ip_address'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
