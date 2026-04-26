<?php
require_once __DIR__ . '/../includes/db.php';

// Clear admin session
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
session_destroy();

header('Location: login.php');
exit();
?>
