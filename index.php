<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$content = require __DIR__ . '/includes/content.php';

$page = [
    'title'       => APP_NAME,
    'description' => 'MediCore Health Center — complete clinic management from appointment booking through consultation, diagnostics, pharmacy, and billing.',
    'active_nav'  => 'home',
];

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero__grid">
        <div class="hero__content">
            <span class="hero__badge">
                <?= icon('shield', ['size' => 16]) ?>
                Accredited Outpatient Care Facility
            </span>
            <h1 class="hero__title">Healthcare that moves with you — from booking to recovery</h1>
            <p class="hero__subtitle">
                MediCore connects every step of your clinic visit into one seamless experience.
                Book appointments, track results, manage prescriptions, and settle billing — all in one place.
            </p>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="<?= e(url('register.php')) ?>">
                    Book Your Visit
                    <?= icon('arrow-right', ['size' => 18]) ?>
                </a>
                <a class="btn btn--outline btn--lg" href="<?= e(url('pages/how-it-works.php')) ?>">See Patient Journey</a>
            </div>
            <div class="hero__trust">
                <span class="hero__trust-item"><?= icon('check-circle', ['size' => 18]) ?> Same-day lab results</span>
                <span class="hero__trust-item"><?= icon('check-circle', ['size' => 18]) ?> HMO accredited</span>
                <span class="hero__trust-item"><?= icon('check-circle', ['size' => 18]) ?> 42 specialists on staff</span>
            </div>
        </div>

        <div class="hero__visual">
            <div class="hero__image-frame visual-placeholder visual-placeholder--hero">
                MediCore Clinical Operations Center
            </div>
            <div class="hero__floating-card">
                <?= icon('calendar', ['size' => 24]) ?>
                <div>
                    <strong>Next available slot</strong>
                    <div class="text-muted" style="font-size: var(--text-sm);">Today, 2:30 PM — Internal Medicine</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--surface">
    <div class="container">
        <div class="stat-grid">
            <?php foreach ($content['stats'] as $stat): ?>
                <article class="stat">
                    <div class="stat__value"><?= e($stat['value']) ?></div>
                    <div class="stat__label"><?= e($stat['label']) ?></div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <header class="section-header section-header--center">
            <span class="section-label">Our Services</span>
            <h2>Complete outpatient care under one roof</h2>
            <p>From preventive checkups to diagnostics and pharmacy — every service is integrated into your patient record.</p>
        </header>

        <div class="grid grid--3">
            <?php foreach ($content['services'] as $service): ?>
                <article class="card card--interactive">
                    <div class="card__icon"><?= icon($service['icon'], ['size' => 22]) ?></div>
                    <h3 class="card__title"><?= e($service['title']) ?></h3>
                    <p class="card__text"><?= e($service['description']) ?></p>
                    <a class="card__link" href="<?= e(url('pages/services.php')) ?>">
                        Learn more <?= icon('arrow-right', ['size' => 16]) ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <header class="section-header section-header--center">
            <span class="section-label">Patient Journey</span>
            <h2>How your visit works, step by step</h2>
            <p>Every department is connected — so your care team always knows where you are in the process.</p>
        </header>

        <div class="journey">
            <div class="journey__track">
                <?php foreach (array_slice($content['journey'], 0, 4) as $step): ?>
                    <article class="journey-step">
                        <div class="journey-step__number"><?= e($step['step']) ?></div>
                        <span class="journey-step__role"><?= e($step['role']) ?></span>
                        <h3><?= e($step['title']) ?></h3>
                        <p class="text-muted" style="font-size: var(--text-sm);"><?= e($step['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="text-center" style="margin-top: var(--space-10);">
                <a class="btn btn--primary" href="<?= e(url('pages/how-it-works.php')) ?>">
                    View Full Patient Journey
                    <?= icon('arrow-right', ['size' => 18]) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section section--surface">
    <div class="container">
        <div class="split">
            <div class="split__content">
                <span class="section-label">Why MediCore</span>
                <h2>Built for real clinic operations</h2>
                <p class="text-muted">
                    MediCore is designed around how outpatient clinics actually run — with dedicated workflows
                    for reception, nursing, physicians, laboratory, pharmacy, billing, and administration.
                </p>
                <ul style="color: var(--color-foreground-muted); font-size: var(--text-sm);">
                    <li>Unified electronic medical records across all departments</li>
                    <li>Real-time appointment scheduling with doctor availability</li>
                    <li>Automated audit trails for every record change</li>
                    <li>Secure patient portal for records, results, and billing</li>
                </ul>
                <div class="btn-group" style="margin-top: var(--space-6);">
                    <a class="btn btn--primary" href="<?= e(url('pages/about.php')) ?>">About Our Clinic</a>
                    <a class="btn btn--outline" href="<?= e(url('pages/departments.php')) ?>">View Departments</a>
                </div>
            </div>
            <div class="split__media visual-placeholder">
                Integrated Clinic Workflow Dashboard
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <header class="section-header section-header--center">
            <span class="section-label">Patient Stories</span>
            <h2>Trusted by thousands of families</h2>
        </header>

        <div class="grid grid--3">
            <?php foreach ($content['testimonials'] as $testimonial): ?>
                <blockquote class="testimonial">
                    <p class="testimonial__quote">&ldquo;<?= e($testimonial['quote']) ?>&rdquo;</p>
                    <footer class="testimonial__author">
                        <span class="testimonial__avatar"><?= e($testimonial['initials']) ?></span>
                        <div>
                            <div class="testimonial__name"><?= e($testimonial['name']) ?></div>
                            <div class="testimonial__role"><?= e($testimonial['role']) ?></div>
                        </div>
                    </footer>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--lg">
    <div class="container">
        <div class="cta-banner">
            <h2>Ready to schedule your visit?</h2>
            <p>Create your patient account in minutes and book with any of our 42 specialists across six departments.</p>
            <div class="btn-group" style="justify-content: center;">
                <a class="btn btn--white btn--lg" href="<?= e(url('register.php')) ?>">Create Patient Account</a>
                <a class="btn btn--ghost btn--lg" href="<?= e(url('pages/contact.php')) ?>">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
