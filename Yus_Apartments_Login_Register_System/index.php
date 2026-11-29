<?php
require_once __DIR__ . '/config.php';
is_logged_in() ? redirect('dashboard.php') : redirect('login.php');
