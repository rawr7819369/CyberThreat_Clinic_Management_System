<?php

declare(strict_types=1);

$staffPortal = 'admin';
$staffPortalLabel = 'Administration';
$staffNav = [
    'dashboard' => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'patients'  => ['label' => 'Patients', 'path' => 'patients.php', 'icon' => 'users'],
    'staff'     => ['label' => 'Staff', 'path' => 'staff.php', 'icon' => 'clipboard'],
    'roles'     => ['label' => 'Roles', 'path' => 'roles.php', 'icon' => 'shield'],
    'audit'     => ['label' => 'Audit Logs', 'path' => 'audit_logs.php', 'icon' => 'activity'],
    'reports'   => ['label' => 'Reports', 'path' => 'reports.php', 'icon' => 'clipboard'],
    'settings'  => ['label' => 'Settings', 'path' => 'settings.php', 'icon' => 'building'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
