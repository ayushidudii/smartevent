<?php
// logout.php
session_start();
require_once __DIR__ . '/includes/db.php';
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
setcookie('remember_user', '', time() - 3600, '/');
session_destroy();
header("Location: " . BASE_URL . "login.php");
exit();
?>
