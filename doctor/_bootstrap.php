<?php

declare(strict_types=1);

$staffPortal = 'doctor';
$staffPortalLabel = 'Doctor Portal';
$staffNav = [
    'dashboard'    => ['label' => 'Dashboard', 'path' => 'dashboard.php', 'icon' => 'house'],
    'patients'     => ['label' => 'My Patients', 'path' => 'patients.php', 'icon' => 'users'],
    'diagnosis'    => ['label' => 'Add Diagnosis', 'path' => 'add_diagnosis.php', 'icon' => 'stethoscope'],
    'prescription' => ['label' => 'Prescription', 'path' => 'add_prescription.php', 'icon' => 'pill'],
    'lab'          => ['label' => 'Request Lab', 'path' => 'request_lab.php', 'icon' => 'flask'],
    'schedule'     => ['label' => 'Schedule', 'path' => 'schedule.php', 'icon' => 'calendar'],
];

require dirname(__DIR__) . '/includes/staff/bootstrap.php';
