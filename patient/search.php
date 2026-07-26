<?php

declare(strict_types=1);

$page = [
    'title'      => 'Search Records',
    'portal_nav' => 'search',
];

require __DIR__ . '/_bootstrap.php';

$query = trim($_GET['q'] ?? '');
$patientId = $currentUser ? (int) $currentUser['id'] : request_patient_id();
$results = ($query !== '' && $patientId > 0) ? search_patient_records($patientId, $query) : [];
?>

<div class="card" style="max-width: 40rem; margin-bottom: var(--space-8);">
    <h2 style="margin-top: 0; font-size: var(--text-xl);">Search Your Health Records</h2>
    <form action="<?= e(patient_url('search.php')) ?>" method="get">
        <div class="form-group">
            <label class="form-label" for="search-query">Search terms</label>
            <input class="form-input" type="text" id="search-query" name="q"
                   value="<?= e($query) ?>"
                   placeholder="Diagnosis, medication, lab test, symptoms...">
        </div>
        <button class="btn btn--primary" type="submit">Search</button>
    </form>
</div>

<?php if ($query !== ''): ?>
    <!-- VULNERABLE: reflected XSS — query echoed without encoding (vuln #2) -->
    <p class="search-results-meta">
        Showing results for: <strong><?= $query ?></strong>
        <?php if ($patientId): ?>
            (Patient ID #<?= $patientId ?>)
        <?php endif; ?>
    </p>

    <?php if (!$patientId): ?>
        <div class="alert alert--error" role="alert">
            Sign in to search your records, or use another portal page with a patient ID parameter.
        </div>
    <?php elseif ($results === []): ?>
        <div class="empty-state card">
            <p>No records matched your search.</p>
        </div>
    <?php else: ?>
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Summary</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?= e(format_status(str_replace('_', ' ', $row['result_type']))) ?></td>
                            <td><?= e($row['title']) ?></td>
                            <td><?= e($row['summary']) ?></td>
                            <td><?= format_date($row['sort_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
