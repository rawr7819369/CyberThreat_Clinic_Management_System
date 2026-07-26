<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$content = require dirname(__DIR__) . '/includes/content.php';

$page = [
    'title'       => 'Medical Services',
    'description' => 'Explore outpatient services at MediCore Health Center — consultation, diagnostics, pharmacy, and billing.',
    'active_nav'  => 'services',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>Services</li>
        </ul>
        <h1>Medical Services</h1>
        <p>Comprehensive outpatient care with integrated records, diagnostics, and pharmacy services.</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="grid grid--2">
            <?php foreach ($content['services'] as $service): ?>
                <article class="card">
                    <div class="card__icon"><?= icon($service['icon'], ['size' => 22]) ?></div>
                    <h2 class="card__title"><?= e($service['title']) ?></h2>
                    <p class="card__text"><?= e($service['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <div class="split split--reverse">
            <div class="split__content">
                <span class="section-label">Insurance & Billing</span>
                <h2>Transparent, patient-friendly billing</h2>
                <p class="text-muted">
                    We accept major HMO providers and offer itemized billing before payment.
                    All receipts and transaction history are stored in your patient portal for easy reference.
                </p>
                <a class="btn btn--primary" href="<?= e(url('pages/contact.php')) ?>">Verify Your Coverage</a>
            </div>
            <div class="split__media visual-placeholder">Billing & Insurance Services</div>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
