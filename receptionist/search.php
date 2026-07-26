<?php

declare(strict_types=1);

$page = ['title' => 'Search Patient', 'portal_nav' => 'search'];
require __DIR__ . '/_bootstrap.php';

$query = trim($_GET['q'] ?? '');
$results = $query !== '' ? search_patients($query) : [];
?>

<div class="card" style="max-width: 40rem; margin-bottom: var(--space-8);">
    <form action="<?= e(portal_url('receptionist', 'search.php')) ?>" method="get">
        <div class="form-group">
            <label class="form-label" for="search-query">Search by name, email, or phone</label>
            <input class="form-input" type="text" id="search-query" name="q" value="<?= e($query) ?>">
        </div>
        <button class="btn btn--primary" type="submit">Search</button>
    </form>
</div>

<?php if ($query !== ''): ?>
    <!-- VULNERABLE: reflected XSS (vuln #2) -->
    <p class="search-results-meta">Results for: <strong><?= $query ?></strong></p>

    <?php if ($results === []): ?>
        <div class="empty-state card"><p>No patients matched your search.</p></div>
    <?php else: ?>
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td>#<?= (int) $row['id'] ?></td>
                            <td><?= e($row['full_name']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['phone'] ?? '—') ?></td>
                            <td>
                                <a class="btn btn--outline btn--sm" href="<?= e(portal_url('receptionist', 'update_patient.php?id=' . (int) $row['id'])) ?>">Update</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
