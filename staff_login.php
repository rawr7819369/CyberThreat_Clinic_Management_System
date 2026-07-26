<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/includes/icons.php';

start_session();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? '');

    if ($email === '' || $password === '' || $role === '') {
        $error = 'Please enter your credentials and select a role.';
    } elseif (login_staff($email, $password, $role)) {
        redirect(staff_portal_home($role));
    } else {
        $error = 'Invalid staff credentials.';
    }
}

$page = [
    'title'       => APP_NAME . ' — Staff Portal',
    'description' => 'Secure staff login for MediCore clinical and administrative team members.',
    'layout'      => 'auth',
    'body_class'  => 'auth-page',
];

require __DIR__ . '/includes/header.php';
?>

<div class="auth-layout">
    <aside class="auth-panel auth-panel--brand">
        <div style="max-width: 24rem; margin: 0 auto;">
            <a class="site-logo" href="<?= e(url('index.php')) ?>" style="color: inherit; margin-bottom: var(--space-10);">
                <span class="site-logo__mark" style="background: rgba(255,255,255,0.2); color: inherit;">
                    <?= icon('heart-pulse', ['size' => 18]) ?>
                </span>
                <span>MediCore</span>
            </a>
            <h1 style="color: inherit; font-size: var(--text-3xl); margin-bottom: var(--space-4);">
                Clinical &amp; Administrative Portal
            </h1>
            <p style="opacity: 0.9; line-height: var(--leading-relaxed);">
                Authorized access for doctors, nurses, receptionists, laboratory, pharmacy, cashier, and administration staff.
            </p>
            <div style="margin-top: var(--space-8); display: flex; flex-wrap: wrap; gap: var(--space-2);">
                <span class="badge" style="background: rgba(255,255,255,0.15); color: inherit;">Doctor</span>
                <span class="badge" style="background: rgba(255,255,255,0.15); color: inherit;">Nurse</span>
                <span class="badge" style="background: rgba(255,255,255,0.15); color: inherit;">Receptionist</span>
                <span class="badge" style="background: rgba(255,255,255,0.15); color: inherit;">Lab</span>
                <span class="badge" style="background: rgba(255,255,255,0.15); color: inherit;">Pharmacy</span>
                <span class="badge" style="background: rgba(255,255,255,0.15); color: inherit;">Admin</span>
            </div>
        </div>
    </aside>

    <section class="auth-panel auth-panel--form">
        <div class="auth-card">
            <h1>Staff Sign In</h1>
            <p class="auth-card__subtitle">Use your assigned staff credentials to access your department portal.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert--error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <?= flash_render() ?>

            <form action="<?= e(url('staff_login.php')) ?>" method="post">
                <div class="form-group">
                    <label class="form-label" for="staff-email">Staff Email</label>
                    <input class="form-input" type="text" id="staff-email" name="email" required autocomplete="username"
                           value="<?= e($_POST['email'] ?? '') ?>" placeholder="name@medicorehealth.ph">
                </div>

                <div class="form-group">
                    <label class="form-label" for="staff-password">Password</label>
                    <input class="form-input" type="password" id="staff-password" name="password" required autocomplete="current-password">
                </div>

                <div class="form-group">
                    <label class="form-label" for="role">Department / Role</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="">Select your role</option>
                        <?php
                        $roles = [
                            'doctor' => 'Doctor',
                            'nurse' => 'Nurse',
                            'receptionist' => 'Receptionist',
                            'lab_staff' => 'Laboratory',
                            'pharmacist' => 'Pharmacy',
                            'cashier' => 'Cashier',
                            'admin' => 'Administrator',
                        ];
                        $selectedRole = $_POST['role'] ?? '';
                        foreach ($roles as $value => $label):
                        ?>
                            <option value="<?= e($value) ?>" <?= $selectedRole === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn--primary" type="submit" style="width: 100%;">Access Portal</button>
            </form>

            <p class="text-center text-muted" style="font-size: var(--text-sm); margin-top: var(--space-6);">
                Patient looking for your records?
                <a href="<?= e(url('login.php')) ?>">Patient login</a>
            </p>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
