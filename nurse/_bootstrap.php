<?php

declare(strict_types=1);

$staffPortal = 'nurse';
$staffPortalLabel = 'Nurse Portal';
$staffNav = [
    'dashboard' => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'patients'  => ['label' => 'Assigned Patients', 'path' => 'patients.php', 'icon' => 'users'],
    'vitals'    => ['label' => 'Log Vitals', 'path' => 'vitals.php', 'icon' => 'activity'],
    'notes'     => ['label' => 'Treatment Notes', 'path' => 'notes.php', 'icon' => 'clipboard'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
