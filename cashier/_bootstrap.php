<?php

declare(strict_types=1);

$staffPortal = 'cashier';
$staffPortalLabel = 'Cashier';
$staffNav = [
    'dashboard' => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'billing'   => ['label' => 'Billing', 'path' => 'billing.php', 'icon' => 'credit-card'],
    'payment'   => ['label' => 'Process Payment', 'path' => 'payment.php', 'icon' => 'clipboard'],
    'receipts'  => ['label' => 'Receipts', 'path' => 'receipts.php', 'icon' => 'activity'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
