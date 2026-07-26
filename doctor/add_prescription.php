<?php

declare(strict_types=1);

$page = ['title' => 'Add Prescription', 'portal_nav' => 'prescription'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$doctorId = $currentUser ? (int) $currentUser['id'] : 2;
$patients = find_all_patients();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $recordId = (int) ($_POST['record_id'] ?? 0);
    $medication = trim($_POST['medication'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');

    if ($patientId <= 0 || $recordId <= 0 || $medication === '') {
        $error = 'Patient, record, and medication are required.';
    } else {
        $result = create_prescription($recordId, $patientId, $doctorId, $medication, $dosage, $instructions);

        if ($result === true) {
            audit_log('CREATE_PRESCRIPTION', 'prescriptions', $patientId);
            flash_set('success', 'Prescription created.');
            redirect(portal_url('doctor', 'add_prescription.php'));
        }
        $error = is_string($result) ? $result : 'Failed.';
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
            <label class="form-label" for="record-id">Medical Record ID</label>
            <input class="form-input" type="number" id="record-id" name="record_id" min="1" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="medication">Medication</label>
            <input class="form-input" type="text" id="medication" name="medication" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="dosage">Dosage</label>
            <input class="form-input" type="text" id="dosage" name="dosage">
        </div>
        <div class="form-group">
            <label class="form-label" for="instructions">Instructions</label>
            <textarea class="form-textarea" id="instructions" name="instructions" rows="3"></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Create Prescription</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
