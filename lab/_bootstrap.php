<?php

declare(strict_types=1);

$staffPortal = 'lab';
$staffPortalLabel = 'Laboratory';
$staffNav = [
    'dashboard' => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'requests'  => ['label' => 'Pending Requests', 'path' => 'requests.php', 'icon' => 'flask'],
    'upload'    => ['label' => 'Upload Results', 'path' => 'upload_results.php', 'icon' => 'clipboard'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
