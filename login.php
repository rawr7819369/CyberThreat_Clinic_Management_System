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

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $user = authenticate_patient($email, $password);

        if ($user) {
            login_user($user);
            audit_log('LOGIN', 'users', (int) $user['id']);
            redirect(patient_url('dashboard.php'));
        }

        $error = 'Invalid email or password.';
    }
}

$page = [
    'title'       => APP_NAME . ' — Patient Login',
    'description' => 'Sign in to your MediCore patient portal to manage appointments, records, and billing.',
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
                Your health records, always within reach
            </h1>
            <p style="opacity: 0.9; line-height: var(--leading-relaxed);">
                Access appointments, lab results, prescriptions, and billing from your secure patient portal.
            </p>
        </div>
    </aside>

    <section class="auth-panel auth-panel--form">
        <div class="auth-card">
            <h1>Patient Sign In</h1>
            <p class="auth-card__subtitle">Enter your credentials to access your patient portal.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert--error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <?= flash_render() ?>

            <form action="<?= e(url('login.php')) ?>" method="post">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-input" type="text" id="email" name="email" required autocomplete="email"
                           value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@email.com">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-input" type="password" id="password" name="password" required autocomplete="current-password">
                </div>

                <button class="btn btn--primary" type="submit" style="width: 100%;">Sign In</button>
            </form>

            <div class="auth-divider">or</div>

            <p class="text-center text-muted" style="font-size: var(--text-sm);">
                New patient?
                <a href="<?= e(url('register.php')) ?>">Create an account</a>
            </p>

            <p class="text-center text-muted" style="font-size: var(--text-sm); margin-top: var(--space-4);">
                Clinical staff?
                <a href="<?= e(url('staff_login.php')) ?>">Staff portal login</a>
            </p>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
