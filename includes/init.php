<?php

declare(strict_types=1);

/**
 * Application bootstrap and shared configuration.
 */

const APP_NAME = 'MediCore Health Center';
const APP_TAGLINE = 'Complete Care, Seamlessly Connected';
const APP_PHONE = '(02) 8888-2400';
const APP_EMERGENCY = '(02) 8888-9111';
const APP_EMAIL = 'care@medicorehealth.ph';
const APP_ADDRESS = '1247 Ayala Avenue, Makati City, Metro Manila 1226';

/** @var array<string, mixed> */
$page = array_merge([
    'title'       => APP_NAME,
    'description' => 'Integrated clinic management for patients and healthcare teams across the full care journey.',
    'body_class'  => '',
    'active_nav'  => '',
    'layout'      => 'public',
    'portal_nav'  => '',
    'stylesheets' => [],
    'scripts'     => [],
], $page ?? []);

/**
 * Application base path (clinic root URL path).
 */
function app_base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

    foreach (['/patient', '/doctor', '/nurse', '/receptionist', '/lab', '/pharmacy', '/cashier', '/admin', '/pages'] as $segment) {
        if (str_ends_with($dir, $segment)) {
            $dir = substr($dir, 0, -strlen($segment));
            break;
        }
    }

    return rtrim($dir, '/') . '/';
}

/**
 * Resolve an application URL relative to the clinic root.
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');

    return $path === '' ? app_base_path() : app_base_path() . $path;
}

/**
 * Resolve a patient portal URL.
 */
function patient_url(string $path = ''): string
{
    return url('patient/' . ltrim($path, '/'));
}

/**
 * Resolve a staff portal URL.
 */
function portal_url(string $portal, string $path = ''): string
{
    return url($portal . '/' . ltrim($path, '/'));
}

/**
 * Mark navigation item as active.
 */
function nav_is_active(string $slug, string $active): string
{
    return $slug === $active ? ' is-active' : '';
}

/**
 * Escape output for HTML context.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
