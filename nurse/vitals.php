<?php

declare(strict_types=1);

$page = ['title' => 'Log Vitals', 'portal_nav' => 'vitals'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$nurseId = $currentUser ? (int) $currentUser['id'] : 4;
$patients = find_all_patients();
$selectedPatient = request_entity_id('patient_id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $result = record_vitals($patientId, $nurseId, [
        'blood_pressure' => trim($_POST['blood_pressure'] ?? ''),
        'heart_rate'     => $_POST['heart_rate'] ?? 0,
        'temperature'    => $_POST['temperature'] ?? 0,
        'weight'         => $_POST['weight'] ?? 0,
        'height'         => $_POST['height'] ?? 0,
        'notes'          => $_POST['notes'] ?? '',
    ]);

    if ($result === true) {
        audit_log('RECORD_VITALS', 'vitals', $patientId);
        flash_set('success', 'Vitals recorded.');
        redirect(portal_url('nurse', 'patients.php'));
    }
    $error = is_string($result) ? $result : 'Failed to record vitals.';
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
                    <option value="<?= (int) $p['id'] ?>" <?= $selectedPatient === (int) $p['id'] ? 'selected' : '' ?>>
                        <?= e($p['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row form-row--2">
            <div class="form-group">
                <label class="form-label" for="bp">Blood Pressure</label>
                <input class="form-input" type="text" id="bp" name="blood_pressure" placeholder="120/80">
            </div>
            <div class="form-group">
                <label class="form-label" for="hr">Heart Rate (bpm)</label>
                <input class="form-input" type="number" id="hr" name="heart_rate" min="0">
            </div>
        </div>
        <div class="form-row form-row--2">
            <div class="form-group">
                <label class="form-label" for="temp">Temperature (°C)</label>
                <input class="form-input" type="number" id="temp" name="temperature" step="0.1" min="0">
            </div>
            <div class="form-group">
                <label class="form-label" for="weight">Weight (kg)</label>
                <input class="form-input" type="number" id="weight" name="weight" step="0.1" min="0">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="height">Height (cm)</label>
            <input class="form-input" type="number" id="height" name="height" step="0.1" min="0">
        </div>
        <div class="form-group">
            <label class="form-label" for="notes">Nursing Notes (HTML allowed)</label>
            <textarea class="form-textarea" id="notes" name="notes" rows="4"></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Save Vitals</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
