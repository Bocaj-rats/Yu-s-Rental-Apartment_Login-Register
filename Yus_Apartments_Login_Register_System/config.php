<?php
declare(strict_types=1);

const APP_NAME = "Yu's Apartments";
const APP_URL = 'http://localhost/Yus_Apartments_Login_Register_System';

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'yus_apartments_auth';
const DB_USER = 'root';
const DB_PASS = '';

/* Local password recovery. Disable when email delivery is configured. */
const DISPLAY_RESET_LINK = true;

date_default_timezone_set('Asia/Manila');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/ui.php';
