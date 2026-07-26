<?php

declare(strict_types=1);

$page = ['title' => 'Add Diagnosis', 'portal_nav' => 'diagnosis'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$doctorId = $currentUser ? (int) $currentUser['id'] : 2;
$patients = find_all_patients();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $visitDate = trim($_POST['visit_date'] ?? date('Y-m-d'));
    $complaint = trim($_POST['chief_complaint'] ?? '');
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $treatment = trim($_POST['treatment'] ?? '');
    $notes = $_POST['notes'] ?? '';

    if ($patientId <= 0 || $diagnosis === '') {
        $error = 'Patient and diagnosis are required.';
    } else {
        $result = create_medical_record($patientId, $doctorId, $visitDate, $complaint, $diagnosis, $treatment, $notes);

        if ($result === true) {
            audit_log('CREATE_RECORD', 'medical_records', $patientId);
            flash_set('success', 'Diagnosis recorded.');
            redirect(portal_url('doctor', 'patient_history.php?id=' . $patientId));
        }
        $error = is_string($result) ? $result : 'Save failed.';
    }
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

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
            <label class="form-label" for="visit-date">Visit Date</label>
            <input class="form-input" type="date" id="visit-date" name="visit_date" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="chief-complaint">Chief Complaint</label>
            <input class="form-input" type="text" id="chief-complaint" name="chief_complaint">
        </div>
        <div class="form-group">
            <label class="form-label" for="diagnosis">Diagnosis</label>
            <input class="form-input" type="text" id="diagnosis" name="diagnosis" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="treatment">Treatment Plan</label>
            <textarea class="form-textarea" id="treatment" name="treatment" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label class="form-label" for="notes">Clinical Notes (HTML allowed)</label>
            <textarea class="form-textarea" id="notes" name="notes" rows="4"></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Save Diagnosis</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
