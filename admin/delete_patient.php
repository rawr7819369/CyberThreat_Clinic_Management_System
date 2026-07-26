<?php

declare(strict_types=1);

$page = ['title' => 'Delete Patient', 'portal_nav' => 'patients'];
require __DIR__ . '/_bootstrap.php';

// IDOR + broken access control — no admin check (vuln #4, #5)
$patientId = request_entity_id('id');
$patient = $patientId ? find_user_by_id($patientId) : null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $patientId > 0) {
    if (delete_user($patientId)) {
        audit_log('DELETE_PATIENT', 'users', $patientId);
        flash_set('success', 'Patient record deleted.');
        redirect(portal_url('admin', 'patients.php'));
    }
    $message = 'Delete failed.';
}
?>

<?php if ($message !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($message) ?></div>
<?php endif; ?>

<?php if (!$patient || $patient['role'] !== 'patient'): ?>
    <div class="alert alert--error" role="alert">Patient not found.</div>
<?php else: ?>
    <div class="card" style="max-width: 32rem;">
        <h2 style="margin-top: 0; color: var(--color-destructive);">Delete Patient Record</h2>
        <p>Permanently remove <strong><?= e($patient['full_name']) ?></strong> (ID #<?= (int) $patient['id'] ?>) and all linked data.</p>
        <form method="post">
            <button class="btn btn--primary" type="submit" style="background: var(--color-destructive);">Confirm Delete</button>
            <a class="btn btn--outline" href="<?= e(portal_url('admin', 'patients.php')) ?>">Cancel</a>
        </form>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
