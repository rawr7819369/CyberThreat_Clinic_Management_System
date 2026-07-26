<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$content = require dirname(__DIR__) . '/includes/content.php';

$page = [
    'title'       => 'Patient Journey',
    'description' => 'Follow the complete MediCore patient journey from online registration through consultation, lab, pharmacy, and discharge.',
    'active_nav'  => 'how-it-works',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>Patient Journey</li>
        </ul>
        <h1>Your Visit, Step by Step</h1>
        <p>See how MediCore coordinates every department to deliver seamless outpatient care from start to finish.</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <header class="section-header section-header--center">
            <span class="section-label">End-to-End Workflow</span>
            <h2>Eight connected stages of care</h2>
            <p>Each step updates your electronic medical record in real time, so every team member has the information they need.</p>
        </header>

        <div class="journey">
            <div class="journey__track">
                <?php foreach ($content['journey'] as $step): ?>
                    <article class="journey-step">
                        <div class="journey-step__number"><?= e($step['step']) ?></div>
                        <span class="journey-step__role"><?= e($step['role']) ?></span>
                        <h3><?= e($step['title']) ?></h3>
                        <p class="text-muted" style="font-size: var(--text-sm);"><?= e($step['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section section--surface">
    <div class="container">
        <div class="split">
            <div class="split__content">
                <span class="section-label">Behind the Scenes</span>
                <h2>Staff portals keep operations in sync</h2>
                <p class="text-muted">
                    While patients use the portal to book and track visits, each clinical role has a dedicated
                    workspace — receptionists manage scheduling, nurses log vitals, doctors enter diagnoses,
                    lab staff upload results, pharmacists verify prescriptions, and cashiers process payments.
                </p>
                <a class="btn btn--primary" href="<?= e(url('staff_login.php')) ?>">Staff Portal Access</a>
            </div>
            <div class="split__media visual-placeholder">Multi-Role Clinic Management System</div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Start your journey today</h2>
            <p>Register online and book your first appointment in under five minutes.</p>
            <a class="btn btn--white btn--lg" href="<?= e(url('register.php')) ?>">Create Patient Account</a>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
