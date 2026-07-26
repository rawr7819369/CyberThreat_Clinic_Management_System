<?php

declare(strict_types=1);

$page = [
    'title'      => 'My Profile',
    'portal_nav' => 'profile',
];

require __DIR__ . '/_bootstrap.php';

// IDOR: any patient ID can be loaded via ?id= without ownership check (vuln #4)
$patientId = request_patient_id();
$patient = $patientId ? find_user_by_id($patientId) : null;

if (!$patient || $patient['role'] !== 'patient') {
    $patient = null;
}
?>

<?php if (!$patient): ?>
    <div class="alert alert--error" role="alert">Patient profile not found.</div>
<?php else: ?>
    <?php if ($currentUser && (int) $currentUser['id'] !== $patientId): ?>
        <div class="alert alert--error" role="alert">
            Viewing profile for patient ID <?= (int) $patientId ?> — no ownership verification performed.
        </div>
    <?php endif; ?>

    <div class="profile-grid">
        <section class="card">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-4); margin-bottom: var(--space-6);">
                <h2 style="margin: 0; font-size: var(--text-xl);"><?= e($patient['full_name']) ?></h2>
                <?php if ($currentUser && (int) $currentUser['id'] === $patientId): ?>
                    <a class="btn btn--outline btn--sm" href="<?= e(patient_url('edit_profile.php')) ?>">Edit Profile</a>
                <?php endif; ?>
            </div>

            <ul class="detail-list">
                <li><span>Patient ID</span><strong>#<?= (int) $patient['id'] ?></strong></li>
                <li><span>Email</span><strong><?= e($patient['email']) ?></strong></li>
                <li><span>Phone</span><strong><?= e($patient['phone'] ?? '—') ?></strong></li>
                <li><span>Date of Birth</span><strong><?= format_date($patient['date_of_birth']) ?></strong></li>
                <li><span>Emergency Contact</span><strong><?= e($patient['emergency_contact'] ?? '—') ?></strong></li>
                <li><span>Emergency Phone</span><strong><?= e($patient['emergency_phone'] ?? '—') ?></strong></li>
            </ul>

            <div style="margin-top: var(--space-6);">
                <h3 style="font-size: var(--text-base); margin-bottom: var(--space-3);">Address / Notes</h3>
                <!-- VULNERABLE: stored XSS — address rendered without encoding (vuln #3) -->
                <div class="card" style="background: var(--color-muted); padding: var(--space-4);">
                    <?= $patient['address'] ?: '<span class="text-muted">No address on file.</span>' ?>
                </div>
            </div>
        </section>

        <aside class="card">
            <h3 style="font-size: var(--text-base); margin-top: 0;">Account</h3>
            <ul class="detail-list">
                <li><span>Role</span><strong><?= e(format_status($patient['role'])) ?></strong></li>
                <li><span>Status</span><strong><?= $patient['is_active'] ? 'Active' : 'Inactive' ?></strong></li>
                <li><span>Member Since</span><strong><?= format_date(substr((string) $patient['created_at'], 0, 10)) ?></strong></li>
            </ul>
            <p class="form-hint" style="margin-top: var(--space-4);">
                Tip: append <code>?id=10</code> to this URL to view another patient's profile.
            </p>
        </aside>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
