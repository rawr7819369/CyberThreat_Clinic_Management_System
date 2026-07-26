<?php

declare(strict_types=1);

$staffPortal = 'pharmacy';
$staffPortalLabel = 'Pharmacy';
$staffNav = [
    'dashboard'     => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'prescriptions' => ['label' => 'Prescription Queue', 'path' => 'prescriptions.php', 'icon' => 'pill'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
