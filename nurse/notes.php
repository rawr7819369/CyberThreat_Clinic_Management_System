<?php

declare(strict_types=1);

$page = ['title' => 'Treatment Notes', 'portal_nav' => 'notes'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$patients = find_all_patients();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $note = $_POST['note'] ?? '';

    if ($patientId <= 0 || $note === '') {
        $error = 'Patient and note are required.';
    } else {
        $records = find_patient_medical_records($patientId);

        if ($records === []) {
            $error = 'No medical record found for this patient.';
        } else {
            $recordId = (int) $records[0]['id'];
            $stmt = db()->prepare('UPDATE medical_records SET notes = ? WHERE id = ?');
            $stmt->bind_param('si', $note, $recordId);

            if ($stmt->execute()) {
                audit_log('UPDATE_TREATMENT_NOTE', 'medical_records', $recordId);
                flash_set('success', 'Treatment note saved.');
                redirect(portal_url('nurse', 'notes.php'));
            }
            $error = 'Unable to save note.';
        }
    }
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?= flash_render() ?>

<div class="card" style="max-width: 40rem;">
    <p class="text-muted" style="font-size: var(--text-sm);">Updates the latest medical record notes. HTML is stored without sanitization.</p>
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
            <label class="form-label" for="note">Treatment Note</label>
            <textarea class="form-textarea" id="note" name="note" rows="5" required></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Save Note</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
