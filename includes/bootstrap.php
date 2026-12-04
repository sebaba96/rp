<?php

declare(strict_types=1);

require __DIR__ . '/functions.php';

// Times in contact e-mails and stored messages follow Croatian time, whatever the server uses.
date_default_timezone_set('Europe/Zagreb');

/**
 * Starts the session that keeps the contact form's security token and messages.
 * Only the contact page calls it, so other pages set no cookie at all. The cookie
 * lasts until the browser closes and cannot be read by scripts.
 */
function start_contact_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (($_SERVER['HTTPS'] ?? '') !== '' && ($_SERVER['HTTPS'] ?? '') !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Sends baseline response headers.
 */
function bootstrap_request(): void
{
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

bootstrap_request();
