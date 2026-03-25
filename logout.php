<?php
require_once __DIR__ . '/database.php';

// Destroy session
session_unset();
session_destroy();

// Redirect to login
header('Location: login.php');
exit;
