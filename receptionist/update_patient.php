<?php

declare(strict_types=1);

$page = ['title' => 'Update Patient Info', 'portal_nav' => 'search'];
require __DIR__ . '/_bootstrap.php';

// IDOR: any patient via ?id= (vuln #4)
$patientId = request_entity_id('id');
$patient = $patientId ? find_user_by_id($patientId) : null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $patient) {
    $result = update_patient_staff($patientId, [
        'phone'             => trim($_POST['phone'] ?? ''),
        'address'           => $_POST['address'] ?? '',
        'emergency_contact' => trim($_POST['emergency_contact'] ?? ''),
        'emergency_phone'   => trim($_POST['emergency_phone'] ?? ''),
    ]);

    if ($result === true) {
        audit_log('UPDATE_PATIENT', 'users', $patientId);
        flash_set('success', 'Patient information updated.');
        redirect(portal_url('receptionist', 'update_patient.php?id=' . $patientId));
    }
    $error = is_string($result) ? $result : 'Update failed.';
    $patient = find_user_by_id($patientId);
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?= flash_render() ?>

<?php if (!$patient || $patient['role'] !== 'patient'): ?>
    <div class="alert alert--error" role="alert">Patient not found. Use <code>?id=10</code>.</div>
<?php else: ?>
    <div class="card" style="max-width: 40rem;">
        <h2 style="margin-top: 0;"><?= e($patient['full_name']) ?></h2>
        <form method="post">
            <div class="form-group">
                <label class="form-label" for="phone">Phone</label>
                <input class="form-input" type="tel" id="phone" name="phone" value="<?= e($patient['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="address">Address</label>
                <textarea class="form-textarea" id="address" name="address" rows="3"><?= e($patient['address'] ?? '') ?></textarea>
            </div>
            <div class="form-row form-row--2">
                <div class="form-group">
                    <label class="form-label" for="emergency-contact">Emergency Contact</label>
                    <input class="form-input" type="text" id="emergency-contact" name="emergency_contact" value="<?= e($patient['emergency_contact'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="emergency-phone">Emergency Phone</label>
                    <input class="form-input" type="tel" id="emergency-phone" name="emergency_phone" value="<?= e($patient['emergency_phone'] ?? '') ?>">
                </div>
            </div>
            <button class="btn btn--primary" type="submit">Save Changes</button>
        </form>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
