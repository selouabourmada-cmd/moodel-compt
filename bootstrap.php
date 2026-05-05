<?php

declare(strict_types=1);

require dirname(__DIR__) . '/config/admin.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function admin_logged_in(): bool
{
    return !empty($_SESSION[MOODLE_COMPTE_ADMIN_SESSION_KEY]);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
