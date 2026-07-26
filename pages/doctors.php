<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$content = require dirname(__DIR__) . '/includes/content.php';

$page = [
    'title'       => 'Our Doctors',
    'description' => 'Meet the specialist physicians and consultants at MediCore Health Center.',
    'active_nav'  => 'doctors',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>Our Doctors</li>
        </ul>
        <h1>Our Medical Team</h1>
        <p>Board-certified physicians across internal medicine, pediatrics, cardiology, and surgical specialties.</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="grid grid--3">
            <?php foreach ($content['doctors'] as $doctor): ?>
                <article class="card doctor-card">
                    <div class="doctor-card__photo"><?= e($doctor['initials']) ?></div>
                    <h2 class="card__title"><?= e($doctor['name']) ?></h2>
                    <p class="doctor-card__specialty"><?= e($doctor['specialty']) ?></p>
                    <p class="doctor-card__bio"><?= e($doctor['bio']) ?></p>
                    <a class="btn btn--outline btn--sm" href="<?= e(url('register.php')) ?>">Book Appointment</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
