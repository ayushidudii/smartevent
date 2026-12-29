<?php
// admin/logout.php
require_once '../includes/db.php';
session_start();
unset($_SESSION['admin_id']);
unset($_SESSION['admin_user']);
header("Location: " . BASE_URL . "admin/login.php");
exit();
?>
