<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name(SESSION_NAME);
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        json_response(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    }
}

function current_user_id(): int
{
    require_login();
    return (int)$_SESSION['user_id'];
}
