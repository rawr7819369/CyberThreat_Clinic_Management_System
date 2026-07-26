<?php

declare(strict_types=1);

/**
 * Inline SVG icon helper.
 *
 * @param array<string, mixed> $attrs
 */
function icon(string $name, array $attrs = []): string
{
    $icons = [
        'heart-pulse' => '<path d="M19.5 13.5 12 21l-7.5-7.5a4.5 4.5 0 0 1 6.364-6.364L12 7.636l1.136-1.136a4.5 4.5 0 0 1 6.364 6.364Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none"/><path d="M12 7.636V3" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/><path d="M9.5 4.5h5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'calendar' => '<rect x="3" y="4.5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="M3 9.5h18M8 3v3M16 3v3" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'users' => '<path d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5H5.5A3.5 3.5 0 0 0 2 17.5V19M11 11.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM22 19v-1.5a3.5 3.5 0 0 0-2.7-3.4M16 4.6a3.5 3.5 0 0 1 0 6.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'shield' => '<path d="M12 3 20 6v6c0 5-3.5 8.5-8 9-4.5-.5-8-4-8-9V6l8-3Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" fill="none"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="M12 8v4l3 2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'phone' => '<path d="M6.5 4h3l1.5 4-2 1.5a11 11 0 0 0 5.5 5.5L15 13l4 1.5v3A2 2 0 0 1 17 19.5 15 15 0 0 1 4.5 7 2 2 0 0 1 6.5 4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" fill="none"/>',
        'mail' => '<rect x="3" y="5.5" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="m3 7.5 9 6 9-6" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" fill="none"/>',
        'map-pin' => '<path d="M12 21s6-5.2 6-10a6 6 0 1 0-12 0c0 4.8 6 10 6 10Z" stroke="currentColor" stroke-width="1.75" fill="none"/><circle cx="12" cy="11" r="2.25" stroke="currentColor" stroke-width="1.75" fill="none"/>',
        'stethoscope' => '<path d="M6.5 4v4.5a5.5 5.5 0 0 0 11 0V4M12 14.5v3M8.5 21h7" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" fill="none"/><circle cx="18.5" cy="7.5" r="2" stroke="currentColor" stroke-width="1.75" fill="none"/>',
        'flask' => '<path d="M10 3h4l1 7.5-4.5 10.5L6 10.5 7 3Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" fill="none"/><path d="M8.5 11h7" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'pill' => '<path d="m10.5 13.5-3-3a2.12 2.12 0 0 1 3-3l3 3a2.12 2.12 0 0 1-3 3ZM14 10l6-6M16 8l2 2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" fill="none"/>',
        'credit-card' => '<rect x="3" y="6" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="M3 10h18M7 14h3" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="M9 4.5h6a1 1 0 0 1 1 1V6H8V5.5a1 1 0 0 1 1-1ZM9 11h6M9 15h4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'activity' => '<path d="M4 12h3l2-6 4 12 2-6h5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'check-circle' => '<circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'x' => '<path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'building' => '<rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="1.75" fill="none"/><path d="M9 7h1M9 11h1M9 15h1M14 7h1M14 11h1M14 15h1M8 21v-4h8v4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>',
        'house' => '<path d="M4 10.5 12 4l8 6.5V19a1.5 1.5 0 0 1-1.5 1.5H15v-5.5H9V20.5H5.5A1.5 1.5 0 0 1 4 19v-8.5Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" fill="none"/>',
        'star' => '<path d="m12 3 2.2 4.5 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5L4.8 8.2l5-.7L12 3Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" fill="none"/>',
    ];

    if (!isset($icons[$name])) {
        return '';
    }

    $size = (int) ($attrs['size'] ?? 20);
    $class = e((string) ($attrs['class'] ?? ''));
    $ariaHidden = ($attrs['aria-hidden'] ?? true) ? 'true' : 'false';
    $label = isset($attrs['label']) ? ' aria-label="' . e((string) $attrs['label']) . '"' : ' aria-hidden="' . $ariaHidden . '"';

    return sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 24 24" class="%s" fill="none"%s>%s</svg>',
        $size,
        $size,
        $class,
        $label,
        $icons[$name]
    );
}
