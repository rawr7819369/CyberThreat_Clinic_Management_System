<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$content = require dirname(__DIR__) . '/includes/content.php';

$page = [
    'title'       => 'FAQ',
    'description' => 'Frequently asked questions about appointments, lab results, billing, and patient portal access at MediCore.',
    'active_nav'  => '',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header page-header--compact">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>FAQ</li>
        </ul>
        <h1>Frequently Asked Questions</h1>
        <p>Answers to common questions about visiting MediCore Health Center.</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="faq-list">
            <?php foreach ($content['faqs'] as $index => $faq): ?>
                <article class="faq-item">
                    <button class="faq-item__question"
                            type="button"
                            data-faq-toggle
                            aria-expanded="false"
                            aria-controls="faq-answer-<?= $index ?>">
                        <?= e($faq['question']) ?>
                        <span class="faq-item__icon"><?= icon('chevron-down', ['size' => 20]) ?></span>
                    </button>
                    <div class="faq-item__answer" id="faq-answer-<?= $index ?>" hidden>
                        <?= e($faq['answer']) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top: var(--space-12);">
            <p class="text-muted">Still have questions?</p>
            <a class="btn btn--primary" href="<?= e(url('pages/contact.php')) ?>" style="margin-top: var(--space-4);">Contact Our Team</a>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
