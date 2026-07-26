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
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $dob = trim($_POST['date_of_birth'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($firstName === '' || $lastName === '' || $email === '' || $phone === '' || $dob === '') {
        $error = 'Please complete all required fields.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $result = register_patient([
            'first_name'     => $firstName,
            'last_name'      => $lastName,
            'email'          => $email,
            'phone'          => $phone,
            'date_of_birth'  => $dob,
            'password'       => $password,
        ]);

        if ($result === true) {
            flash_set('success', 'Account created successfully. You can now sign in.');
            redirect(url('login.php'));
        }

        $error = is_string($result) ? $result : 'Registration failed.';
    }
}

$page = [
    'title'       => APP_NAME . ' — Patient Registration',
    'description' => 'Create your MediCore patient account to book appointments and access your health records.',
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
                Join thousands of patients who manage care online
            </h1>
            <p style="opacity: 0.9; line-height: var(--leading-relaxed);">
                Registration takes less than five minutes. You'll need a valid email and government-issued ID for your first visit.
            </p>
        </div>
    </aside>

    <section class="auth-panel auth-panel--form">
        <div class="auth-card" style="max-width: 32rem;">
            <h1>Create Patient Account</h1>
            <p class="auth-card__subtitle">Fill in your details to register with MediCore Health Center.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert--error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form action="<?= e(url('register.php')) ?>" method="post">
                <div class="form-row form-row--2">
                    <div class="form-group">
                        <label class="form-label" for="first-name">First Name</label>
                        <input class="form-input" type="text" id="first-name" name="first_name" required autocomplete="given-name"
                               value="<?= e($_POST['first_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last-name">Last Name</label>
                        <input class="form-input" type="text" id="last-name" name="last_name" required autocomplete="family-name"
                               value="<?= e($_POST['last_name'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-input" type="email" id="email" name="email" required autocomplete="email"
                           value="<?= e($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Mobile Number</label>
                    <input class="form-input" type="tel" id="phone" name="phone" required autocomplete="tel"
                           value="<?= e($_POST['phone'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="dob">Date of Birth</label>
                    <input class="form-input" type="date" id="dob" name="date_of_birth" required
                           value="<?= e($_POST['date_of_birth'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-input" type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm-password">Confirm Password</label>
                    <input class="form-input" type="password" id="confirm-password" name="confirm_password" required autocomplete="new-password">
                </div>

                <button class="btn btn--primary" type="submit" style="width: 100%;">Create Account</button>
            </form>

            <p class="text-center text-muted" style="font-size: var(--text-sm); margin-top: var(--space-6);">
                Already registered?
                <a href="<?= e(url('login.php')) ?>">Sign in</a>
            </p>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
