<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$page = [
    'title'       => 'About MediCore',
    'description' => 'Learn about MediCore Health Center — our mission, values, and commitment to integrated outpatient care.',
    'active_nav'  => 'about',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>About</li>
        </ul>
        <h1>About MediCore Health Center</h1>
        <p>Delivering connected, patient-centered outpatient care since 2008.</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="split">
            <div class="split__content">
                <span class="section-label">Our Mission</span>
                <h2>Healthcare that respects your time and your privacy</h2>
                <p class="text-muted">
                    MediCore Health Center was founded on the belief that outpatient care should be efficient,
                    transparent, and fully connected. We built our clinic management platform so that patients
                    never have to repeat their story, and staff always have the context they need.
                </p>
                <p class="text-muted">
                    Located in the heart of Makati, we serve over 12,000 patients annually with a team of
                    42 physicians and 120 clinical and administrative staff members.
                </p>
            </div>
            <div class="split__media visual-placeholder">MediCore Health Center — Makati</div>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <header class="section-header section-header--center">
            <span class="section-label">Our Values</span>
            <h2>What guides everything we do</h2>
        </header>

        <div class="grid grid--3">
            <article class="card">
                <div class="card__icon"><?= icon('shield', ['size' => 22]) ?></div>
                <h3 class="card__title">Patient Safety First</h3>
                <p class="card__text">Every clinical decision is documented, traceable, and accessible to authorized care team members only.</p>
            </article>
            <article class="card">
                <div class="card__icon"><?= icon('users', ['size' => 22]) ?></div>
                <h3 class="card__title">Coordinated Care</h3>
                <p class="card__text">Departments share one electronic medical record — eliminating gaps between consultation, lab, and pharmacy.</p>
            </article>
            <article class="card">
                <div class="card__icon"><?= icon('star', ['size' => 22]) ?></div>
                <h3 class="card__title">Clinical Excellence</h3>
                <p class="card__text">Board-certified physicians, accredited laboratory services, and licensed pharmacy operations.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--surface">
    <div class="container">
        <div class="split split--reverse">
            <div class="split__content">
                <span class="section-label">Accreditation</span>
                <h2>Recognized standards of care</h2>
                <p class="text-muted">
                    MediCore maintains accreditation with the Department of Health for outpatient services
                    and participates in continuous quality improvement programs. Our laboratory is certified
                    for clinical chemistry and hematology testing.
                </p>
            </div>
            <div class="split__media visual-placeholder">Quality & Accreditation</div>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
