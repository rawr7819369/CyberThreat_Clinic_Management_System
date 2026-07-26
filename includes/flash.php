<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

/**
 * Write an audit log entry.
 */
function audit_log(string $action, ?string $table = null, ?int $targetId = null): void
{
    start_session();

    $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

    $stmt = db()->prepare(
        'INSERT INTO audit_logs (user_id, action, target_table, target_id, ip_address) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('issis', $userId, $action, $table, $targetId, $ip);
    $stmt->execute();
}

/**
 * Store a one-time flash message.
 */
function flash_set(string $type, string $message): void
{
    start_session();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * @return array{type: string, message: string}|null
 */
function flash_get(): ?array
{
    start_session();

    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Render flash alert markup.
 */
function flash_render(): string
{
    $flash = flash_get();

    if (!$flash) {
        return '';
    }

    $class = $flash['type'] === 'error' ? 'alert alert--error' : 'alert alert--success';

    return '<div class="' . $class . '" role="alert">' . e($flash['message']) . '</div>';
}
