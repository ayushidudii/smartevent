<?php
// reset_admin.php — ONE TIME USE ONLY, DELETE AFTER USE
require_once 'includes/db.php';

$newPassword = 'Admin@123';
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

// Update or insert admin record
$stmt = $conn->prepare("SELECT id FROM admin WHERE username = 'admin'");
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 1) {
    $upd = $conn->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
    $upd->bind_param("s", $hash);
    $upd->execute();
    echo "<h3 style='color:green'>✅ Admin password reset successfully!</h3>";
} else {
    $ins = $conn->prepare("INSERT INTO admin (username, password) VALUES ('admin', ?)");
    $ins->bind_param("s", $hash);
    $ins->execute();
    echo "<h3 style='color:green'>✅ Admin account created successfully!</h3>";
}

echo "<p>Username: <strong>admin</strong></p>";
echo "<p>Password: <strong>Admin@123</strong></p>";
echo "<p style='color:red'><strong>⚠️ DELETE this file (reset_admin.php) after logging in!</strong></p>";
echo "<a href='" . BASE_URL . "admin/login.php'>→ Go to Admin Login</a>";
?>
