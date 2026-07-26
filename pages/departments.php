<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$content = require dirname(__DIR__) . '/includes/content.php';

$page = [
    'title'       => 'Departments',
    'description' => 'MediCore Health Center departments — outpatient clinic, nursing, laboratory, pharmacy, billing, and administration.',
    'active_nav'  => 'departments',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>Departments</li>
        </ul>
        <h1>Clinical Departments</h1>
        <p>Six integrated departments working together to deliver coordinated outpatient care.</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="grid grid--2">
            <?php foreach ($content['departments'] as $department): ?>
                <article class="card">
                    <div class="card__icon"><?= icon('building', ['size' => 22]) ?></div>
                    <h2 class="card__title"><?= e($department['name']) ?></h2>
                    <p class="card__text"><?= e($department['description']) ?></p>
                    <p style="font-size: var(--text-sm); margin-bottom: var(--space-2);">
                        <strong>Department Head:</strong> <?= e($department['lead']) ?>
                    </p>
                    <span class="badge"><?= icon('clock', ['size' => 14]) ?> <?= e($department['hours']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
