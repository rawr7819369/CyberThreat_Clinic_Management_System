<?php

declare(strict_types=1);

$page = ['title' => 'Register Patient', 'portal_nav' => 'register'];
require __DIR__ . '/_bootstrap.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = register_patient_staff([
        'full_name'     => trim($_POST['full_name'] ?? ''),
        'email'         => trim($_POST['email'] ?? ''),
        'password'      => $_POST['password'] ?? 'patient123',
        'phone'         => trim($_POST['phone'] ?? ''),
        'date_of_birth' => trim($_POST['date_of_birth'] ?? ''),
    ]);

    if ($result === true) {
        audit_log('REGISTER_PATIENT', 'users', null);
        flash_set('success', 'Patient registered successfully.');
        redirect(portal_url('receptionist', 'register_patient.php'));
    }
    $error = is_string($result) ? $result : 'Registration failed.';
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?= flash_render() ?>

<div class="card" style="max-width: 40rem;">
    <form method="post">
        <div class="form-group">
            <label class="form-label" for="full-name">Full Name</label>
            <input class="form-input" type="text" id="full-name" name="full_name" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input class="form-input" type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Temporary Password</label>
            <input class="form-input" type="text" id="password" name="password" value="patient123">
        </div>
        <div class="form-row form-row--2">
            <div class="form-group">
                <label class="form-label" for="phone">Phone</label>
                <input class="form-input" type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="dob">Date of Birth</label>
                <input class="form-input" type="date" id="dob" name="date_of_birth" required>
            </div>
        </div>
        <button class="btn btn--primary" type="submit">Register Patient</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
