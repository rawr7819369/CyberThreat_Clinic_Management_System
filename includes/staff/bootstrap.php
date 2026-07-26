<?php

declare(strict_types=1);

/**
 * Shared bootstrap for staff portal pages.
 *
 * Expects $staffPortal, $staffPortalLabel, and $staffNav before include.
 * Nav items may use 'path' (resolved here) or pre-built 'href'.
 * Intentionally omits role verification (vuln #5, #10).
 */

require_once dirname(__DIR__) . '/init.php';
require_once dirname(__DIR__) . '/database.php';
require_once dirname(__DIR__) . '/auth.php';
require_once dirname(__DIR__) . '/flash.php';
require_once dirname(__DIR__) . '/icons.php';

start_session();

/** @var string $staffPortal */
/** @var string $staffPortalLabel */
/** @var array<string, array{label: string, href?: string, path?: string, icon: string}> $staffNav */

foreach ($staffNav as $slug => $item) {
    if (!isset($item['href']) && isset($item['path'])) {
        $staffNav[$slug]['href'] = portal_url($staffPortal, $item['path']);
    }
}

$staffPortalHome = portal_url($staffPortal, 'dashboard.php');

/** @var array<string, mixed> $page */
$page = array_merge([
    'title'       => $staffPortalLabel,
    'description' => 'MediCore staff portal',
    'layout'      => 'portal',
    'portal_nav'  => '',
    'body_class'  => 'portal-page',
    'stylesheets' => [],
    'scripts'     => [],
], $page ?? []);

$currentUser = current_user();

function portal_nav_active(string $slug, string $active): string
{
    return $slug === $active ? ' is-active' : '';
}

require dirname(__DIR__) . '/portal/staff_header.php';
