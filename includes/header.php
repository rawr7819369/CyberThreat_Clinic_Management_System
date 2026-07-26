<?php

declare(strict_types=1);

require_once __DIR__ . '/icons.php';

$navItems = [
    'home'         => ['label' => 'Home', 'href' => url('index.php')],
    'services'     => ['label' => 'Services', 'href' => url('pages/services.php')],
    'how-it-works' => ['label' => 'Patient Journey', 'href' => url('pages/how-it-works.php')],
    'departments'  => ['label' => 'Departments', 'href' => url('pages/departments.php')],
    'doctors'      => ['label' => 'Our Doctors', 'href' => url('pages/doctors.php')],
    'about'        => ['label' => 'About', 'href' => url('pages/about.php')],
    'contact'      => ['label' => 'Contact', 'href' => url('pages/contact.php')],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($page['description']) ?>">
    <title><?= e($page['title']) ?><?= (($page['layout'] ?? 'public') === 'public' && ($page['active_nav'] ?? '') !== 'home') ? ' | ' . e(APP_NAME) : '' ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/main.css')) ?>">
    <?php foreach ($page['stylesheets'] ?? [] as $stylesheet): ?>
        <link rel="stylesheet" href="<?= e($stylesheet) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= e($page['body_class'] ?? '') ?>">
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php if (($page['layout'] ?? 'public') === 'public'): ?>
        <header class="site-header">
            <div class="container site-header__inner">
                <a class="site-logo" href="<?= e(url('index.php')) ?>">
                    <span class="site-logo__mark" aria-hidden="true"><?= icon('heart-pulse', ['size' => 18]) ?></span>
                    <span>MediCore</span>
                </a>

                <nav class="site-nav" aria-label="Primary">
                    <?php foreach ($navItems as $slug => $item): ?>
                        <a class="site-nav__link<?= nav_is_active($slug, $page['active_nav'] ?? '') ?>"
                           href="<?= e($item['href']) ?>">
                            <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="site-header__actions">
                    <a class="btn btn--outline btn--sm" href="<?= e(url('staff_login.php')) ?>">Staff Portal</a>
                    <a class="btn btn--primary btn--sm" href="<?= e(url('login.php')) ?>">Patient Login</a>
                </div>

                <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
                    <?= icon('menu', ['label' => 'Open menu']) ?>
                </button>
            </div>
        </header>

        <div class="mobile-nav" id="mobile-nav" data-mobile-nav hidden>
            <div class="mobile-nav__panel">
                <div class="mobile-nav__header">
                    <a class="site-logo" href="<?= e(url('index.php')) ?>">
                        <span class="site-logo__mark" aria-hidden="true"><?= icon('heart-pulse', ['size' => 18]) ?></span>
                        <span>MediCore</span>
                    </a>
                    <button class="mobile-nav__close" type="button" data-nav-close aria-label="Close menu">
                        <?= icon('x') ?>
                    </button>
                </div>

                <ul class="mobile-nav__links">
                    <?php foreach ($navItems as $slug => $item): ?>
                        <li>
                            <a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="mobile-nav__actions">
                    <a class="btn btn--outline" href="<?= e(url('staff_login.php')) ?>">Staff Portal</a>
                    <a class="btn btn--primary" href="<?= e(url('login.php')) ?>">Patient Login</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (($page['layout'] ?? 'public') === 'public'): ?>
    <main id="main-content">
    <?php else: ?>
    <main id="main-content" class="auth-main">
    <?php endif; ?>
