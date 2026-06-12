<?php
/**
 * Culers World - Logout Handler
 */
require_once 'config.php';

$userObj = new User();
$userObj->logout();

// Redirect back to home page after secure logout
header("Location: index.php");
exit;
