<?php

declare(strict_types=1);

$page = ['title' => 'Request Lab Test', 'portal_nav' => 'lab'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$doctorId = $currentUser ? (int) $currentUser['id'] : 2;
$patients = find_all_patients();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $testName = trim($_POST['test_name'] ?? '');

    if ($patientId <= 0 || $testName === '') {
        $error = 'Patient and test name are required.';
    } else {
        $result = create_lab_request($patientId, $doctorId, $testName);

        if ($result === true) {
            audit_log('REQUEST_LAB', 'lab_results', $patientId);
            flash_set('success', 'Lab test requested.');
            redirect(portal_url('doctor', 'request_lab.php'));
        }
        $error = is_string($result) ? $result : 'Request failed.';
    }
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?= flash_render() ?>

<div class="card" style="max-width: 40rem;">
    <form method="post">
        <div class="form-group">
            <label class="form-label" for="patient-id">Patient</label>
            <select class="form-select" id="patient-id" name="patient_id" required>
                <option value="">Select patient</option>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= (int) $p['id'] ?>"><?= e($p['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="test-name">Test Name</label>
            <input class="form-input" type="text" id="test-name" name="test_name" required placeholder="e.g. Complete Blood Count">
        </div>
        <button class="btn btn--primary" type="submit">Submit Lab Request</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
