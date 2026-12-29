<?php
require_once __DIR__ . '/db.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect if not logged in (user)
function requireUserLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
        exit();
    }
}

// Redirect if not logged in (admin)
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: " . BASE_URL . "admin/login.php");
        exit();
    }
}

// Get current user info
function getCurrentUser($conn) {
    if (!isLoggedIn()) return null;
    $id = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get user registration
function getUserRegistration($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM registrations WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Handle remember me cookie
function handleRememberMe() {
    if (isset($_COOKIE['remember_user'])) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isLoggedIn()) {
            $_SESSION['user_id'] = (int)$_COOKIE['remember_user'];
        }
    }
}
handleRememberMe();
?>
