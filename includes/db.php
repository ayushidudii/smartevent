<?php
/**
 * Smart Environment Configuration
 * Auto-detects XAMPP (localhost) vs InfinityFree hosting
 * and sets DB credentials + BASE_URL accordingly.
 */

// Detect environment
$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
$isLocal = (stripos($host, 'localhost') !== false || $host === '127.0.0.1' || stripos($host, '::1') !== false);

// Auto-detect project subfolder path relative to the web root
$currentDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$currentDir = str_replace('\\', '/', $currentDir); // Normalize Windows paths
$baseDir = preg_replace('/\/(admin|includes)$/i', '', $currentDir);
$baseDir = '/' . trim($baseDir, '/') . '/';
if ($baseDir === '//') {
    $baseDir = '/';
}
define('BASE_URL', $baseDir);

if ($isLocal) {
    // ─── XAMPP / Localhost ───
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'smart_event');
} else {
    // ─── InfinityFree / Production ───
    define('DB_HOST', 'sql304.infinityfree.com');
    define('DB_USER', 'if0_42503637');
    define('DB_PASS', 'oyJGFhLE0GkzYI6');
    define('DB_NAME', 'if0_42503637_smartevent');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
