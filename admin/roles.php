<?php

declare(strict_types=1);

$page = ['title' => 'Manage Roles', 'portal_nav' => 'roles'];
require __DIR__ . '/_bootstrap.php';

$error = '';
$success = '';

// Privilege escalation — any logged-in user can change any user's role (vuln #6)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = (int) ($_POST['user_id'] ?? 0);
    $newRole = trim($_POST['role'] ?? '');

    if ($targetId <= 0 || $newRole === '') {
        $error = 'Select a user and role.';
    } else {
        $result = update_user_role($targetId, $newRole);

        if ($result === true) {
            if ($currentUser && (int) $currentUser['id'] === $targetId) {
                $_SESSION['user_role'] = $newRole;
            }
            audit_log('UPDATE_ROLE', 'users', $targetId);
            $success = 'Role updated successfully.';
        } else {
            $error = is_string($result) ? $result : 'Update failed.';
        }
    }
}

$users = array_merge(find_all_patients(), find_all_staff());
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?php if ($success !== ''): ?>
    <div class="alert alert--success" role="alert"><?= e($success) ?></div>
<?php endif; ?>

<div class="card" style="max-width: 40rem; margin-bottom: var(--space-8);">
    <h2 style="margin-top: 0; font-size: var(--text-xl);">Change User Role</h2>
    <p class="text-muted" style="font-size: var(--text-sm);">No admin authorization required. Patients can escalate to admin here.</p>
    <form method="post">
        <div class="form-group">
            <label class="form-label" for="user-id">User</label>
            <select class="form-select" id="user-id" name="user_id" required>
                <option value="">Select user</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= (int) $user['id'] ?>"><?= e($user['full_name']) ?> (<?= e($user['role']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="role">New Role</label>
            <select class="form-select" id="role" name="role" required>
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
                <option value="nurse">Nurse</option>
                <option value="receptionist">Receptionist</option>
                <option value="lab_staff">Lab Staff</option>
                <option value="pharmacist">Pharmacist</option>
                <option value="cashier">Cashier</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
        <button class="btn btn--primary" type="submit">Update Role</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
