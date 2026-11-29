<?php
require_once __DIR__ . '/config.php';

$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

if ($userId) {
    log_activity($userId, 'logout', 'User signed out');
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();
session_start();
flash('success', 'You have been signed out.');
redirect('login.php');
