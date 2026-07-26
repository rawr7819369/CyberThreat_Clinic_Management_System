<?php

declare(strict_types=1);

$staffPortal = 'receptionist';
$staffPortalLabel = 'Reception';
$staffNav = [
    'dashboard'    => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'register'     => ['label' => 'Register Patient', 'path' => 'register_patient.php', 'icon' => 'users'],
    'appointments' => ['label' => 'Appointments', 'path' => 'appointments.php', 'icon' => 'calendar'],
    'search'       => ['label' => 'Search Patient', 'path' => 'search.php', 'icon' => 'activity'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
