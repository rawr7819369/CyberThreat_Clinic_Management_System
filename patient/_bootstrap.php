<?php

declare(strict_types=1);

/**
 * Shared bootstrap for patient portal pages.
 *
 * Note: Portal pages intentionally omit auth guards (vuln #10 — insecure direct access).
 */

require_once dirname(__DIR__) . '/includes/init.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/flash.php';
require_once dirname(__DIR__) . '/includes/icons.php';

start_session();

/** @var array<string, mixed> $page */
$page = array_merge([
    'title'       => 'Patient Portal',
    'description' => 'MediCore patient portal',
    'layout'      => 'portal',
    'portal_nav'  => '',
    'body_class'  => 'portal-page',
    'stylesheets' => [],
    'scripts'     => [],
], $page ?? []);

$currentUser = current_user();

$patientNav = [
    'dashboard'       => ['label' => 'Dashboard', 'href' => patient_url('dashboard.php'), 'icon' => 'house'],
    'profile'         => ['label' => 'My Profile', 'href' => patient_url('profile.php'), 'icon' => 'users'],
    'book'            => ['label' => 'Book Appointment', 'href' => patient_url('book_appointment.php'), 'icon' => 'calendar'],
    'appointments'    => ['label' => 'Appointments', 'href' => patient_url('appointments.php'), 'icon' => 'clipboard'],
    'records'         => ['label' => 'Medical Records', 'href' => patient_url('medical_records.php'), 'icon' => 'stethoscope'],
    'lab'             => ['label' => 'Lab Results', 'href' => patient_url('lab_results.php'), 'icon' => 'flask'],
    'prescriptions'   => ['label' => 'Prescriptions', 'href' => patient_url('prescriptions.php'), 'icon' => 'pill'],
    'search'          => ['label' => 'Search Records', 'href' => patient_url('search.php'), 'icon' => 'activity'],
];

function portal_nav_active(string $slug, string $active): string
{
    return $slug === $active ? ' is-active' : '';
}

require dirname(__DIR__) . '/includes/portal/header.php';
