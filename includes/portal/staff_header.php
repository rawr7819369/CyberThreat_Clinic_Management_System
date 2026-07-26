<?php

declare(strict_types=1);

/** @var array<string, mixed> $page */
/** @var array<string, array{label: string, href: string, icon: string}> $staffNav */
/** @var array<string, mixed>|null $currentUser */
/** @var string $staffPortalLabel */
/** @var string $staffPortalHome */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($page['description']) ?>">
    <title><?= e($page['title']) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/main.css')) ?>">
    <?php foreach ($page['stylesheets'] as $stylesheet): ?>
        <link rel="stylesheet" href="<?= e($stylesheet) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= e($page['body_class']) ?>">
    <a class="skip-link" href="#portal-content">Skip to main content</a>

    <div class="portal-overlay" data-portal-overlay hidden></div>

    <div class="portal-shell">
        <aside class="portal-sidebar" data-portal-sidebar aria-label="<?= e($staffPortalLabel) ?> navigation">
            <a class="portal-sidebar__brand" href="<?= e($staffPortalHome) ?>">
                <?= icon('heart-pulse', ['size' => 20]) ?>
                <span><?= e($staffPortalLabel) ?></span>
            </a>

            <?php if ($currentUser): ?>
                <div class="portal-sidebar__user">
                    <strong><?= e($currentUser['full_name']) ?></strong>
                    <span><?= e(format_status(session_role() ?: (string) $currentUser['role'])) ?></span>
                </div>
            <?php else: ?>
                <div class="portal-sidebar__user">
                    <strong>Guest Access</strong>
                    <span><a href="<?= e(url('staff_login.php')) ?>">Staff sign in</a></span>
                </div>
            <?php endif; ?>

            <nav>
                <ul class="portal-nav">
                    <?php foreach ($staffNav as $slug => $item): ?>
                        <li>
                            <a class="<?= trim(portal_nav_active($slug, $page['portal_nav'])) ?>"
                               href="<?= e($item['href']) ?>">
                                <?= icon($item['icon'], ['size' => 18]) ?>
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="portal-sidebar__footer">
                <a href="<?= e(url('index.php')) ?>">Back to Website</a>
                <?php if ($currentUser): ?>
                    <a href="<?= e(url('logout.php')) ?>">Sign Out</a>
                <?php else: ?>
                    <a href="<?= e(url('staff_login.php')) ?>">Staff Sign In</a>
                <?php endif; ?>
            </div>
        </aside>

        <div class="portal-main">
            <header class="portal-topbar">
                <div style="display: flex; align-items: center; gap: var(--space-3);">
                    <button class="portal-mobile-toggle" type="button" data-portal-toggle aria-label="Open navigation">
                        <?= icon('menu', ['size' => 20]) ?>
                    </button>
                    <h1><?= e($page['title']) ?></h1>
                </div>
            </header>

            <div class="portal-content" id="portal-content">
