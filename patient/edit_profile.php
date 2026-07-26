<?php

declare(strict_types=1);

$page = [
    'title'      => 'Edit Profile',
    'portal_nav' => 'profile',
];

require __DIR__ . '/_bootstrap.php';

$error = '';
$patientId = $currentUser ? (int) $currentUser['id'] : 0;
$patient = $patientId ? find_user_by_id($patientId) : null;

if (!$patient || $patient['role'] !== 'patient') {
    $error = 'You must be signed in as a patient to edit your profile.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $patient) {
    $result = update_patient_profile($patientId, [
        'phone'             => trim($_POST['phone'] ?? ''),
        'address'           => $_POST['address'] ?? '',
        'emergency_contact' => trim($_POST['emergency_contact'] ?? ''),
        'emergency_phone'   => trim($_POST['emergency_phone'] ?? ''),
    ]);

    if ($result === true) {
        audit_log('UPDATE_PROFILE', 'users', $patientId);
        flash_set('success', 'Profile updated successfully.');
        redirect(patient_url('profile.php'));
    }

    $error = is_string($result) ? $result : 'Update failed.';
    $patient = find_user_by_id($patientId);
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($patient): ?>
    <div class="card" style="max-width: 40rem;">
        <h2 style="margin-top: 0; font-size: var(--text-xl);">Update Personal Information</h2>
        <p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
            Changes to your address and emergency contacts are saved to your patient record immediately.
        </p>

        <form action="<?= e(patient_url('edit_profile.php')) ?>" method="post">
            <div class="form-group">
                <label class="form-label" for="phone">Mobile Number</label>
                <input class="form-input" type="tel" id="phone" name="phone" required
                       value="<?= e($patient['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Home Address / Personal Notes</label>
                <textarea class="form-textarea" id="address" name="address" rows="4"
                          placeholder="Street address, city, or personal health notes"><?= e($patient['address'] ?? '') ?></textarea>
                <p class="form-hint">This field supports plain text and HTML formatting.</p>
            </div>

            <div class="form-row form-row--2">
                <div class="form-group">
                    <label class="form-label" for="emergency-contact">Emergency Contact Name</label>
                    <input class="form-input" type="text" id="emergency-contact" name="emergency_contact"
                           value="<?= e($patient['emergency_contact'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="emergency-phone">Emergency Contact Phone</label>
                    <input class="form-input" type="tel" id="emergency-phone" name="emergency_phone"
                           value="<?= e($patient['emergency_phone'] ?? '') ?>">
                </div>
            </div>

            <div class="btn-group">
                <button class="btn btn--primary" type="submit">Save Changes</button>
                <a class="btn btn--outline" href="<?= e(patient_url('profile.php')) ?>">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="empty-state card">
        <p><a href="<?= e(url('login.php')) ?>">Sign in</a> to edit your profile.</p>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
