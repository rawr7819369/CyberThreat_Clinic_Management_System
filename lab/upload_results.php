<?php

declare(strict_types=1);

$page = ['title' => 'Upload Lab Results', 'portal_nav' => 'upload'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$labStaffId = $currentUser ? (int) $currentUser['id'] : 8;

// IDOR: upload for any patient via ?patient_id= (vuln #4)
$patientId = request_entity_id('patient_id');
$labId = request_entity_id('lab_id');
$patient = $patientId ? find_user_by_id($patientId) : null;
$labRecord = $labId ? find_lab_result_by_id($labId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetLabId = (int) ($_POST['lab_id'] ?? 0);
    $result = trim($_POST['result'] ?? '');

    if ($targetLabId <= 0 || $result === '') {
        $error = 'Lab record and result text are required.';
    } else {
        $uploadResult = upload_lab_result($targetLabId, $labStaffId, $result);

        if ($uploadResult === true) {
            audit_log('UPLOAD_LAB_RESULT', 'lab_results', $targetLabId);
            flash_set('success', 'Lab result uploaded.');
            redirect(portal_url('lab', 'requests.php'));
        }
        $error = is_string($uploadResult) ? $uploadResult : 'Upload failed.';
    }
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<div class="card" style="max-width: 40rem;">
    <?php if ($patient): ?>
        <p class="text-muted" style="font-size: var(--text-sm);">Uploading for <strong><?= e($patient['full_name']) ?></strong> (ID #<?= $patientId ?>)</p>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label class="form-label" for="lab-id">Lab Request ID</label>
            <input class="form-input" type="number" id="lab-id" name="lab_id" min="1" required
                   value="<?= $labRecord ? (int) $labRecord['id'] : ($labId ?: '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="result">Result</label>
            <textarea class="form-textarea" id="result" name="result" rows="5" required placeholder="Enter test results..."></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Upload Result</button>
    </form>
    <p class="form-hint" style="margin-top: var(--space-4);">IDOR test: change <code>?patient_id=</code> to upload for another patient.</p>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
