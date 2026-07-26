<?php

declare(strict_types=1);

$page = ['title' => 'Clinic Settings', 'portal_nav' => 'settings'];
require __DIR__ . '/_bootstrap.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    audit_log('UPDATE_SETTINGS', 'settings', null);
    $message = 'Settings saved (demo — not persisted to database).';
}
?>

<?php if ($message !== ''): ?>
    <div class="alert alert--success" role="alert"><?= e($message) ?></div>
<?php endif; ?>

<div class="card" style="max-width: 40rem;">
    <h2 style="margin-top: 0; font-size: var(--text-xl);">Clinic Configuration</h2>
    <form method="post">
        <div class="form-group">
            <label class="form-label" for="clinic-name">Clinic Name</label>
            <input class="form-input" type="text" id="clinic-name" name="clinic_name" value="<?= e(APP_NAME) ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="clinic-phone">Main Phone</label>
            <input class="form-input" type="text" id="clinic-phone" name="clinic_phone" value="<?= e(APP_PHONE) ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="clinic-email">Contact Email</label>
            <input class="form-input" type="email" id="clinic-email" name="clinic_email" value="<?= e(APP_EMAIL) ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="clinic-address">Address</label>
            <textarea class="form-textarea" id="clinic-address" name="clinic_address" rows="3"><?= e(APP_ADDRESS) ?></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Save Settings</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
