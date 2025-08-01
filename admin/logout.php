<?php
/**
 * Admin Logout
 */

require_once '../config/config.php';
require_once '../config/database.php';
require_once '../classes/Auth.php';

session_start();

$auth = new Auth();
$result = $auth->logout();

// Set flash message
$_SESSION['flash_message'] = $result['message'];
$_SESSION['flash_type'] = $result['success'] ? 'success' : 'error';

// Redirect to login page
header('Location: login.php');
exit;
?>
