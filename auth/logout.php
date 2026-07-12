<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

// Destroy session
session_destroy();
redirect(BASE_URL . '/auth/login.php');
