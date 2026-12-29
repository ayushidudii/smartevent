<?php
// TEMPORARY DEBUG FILE - DELETE AFTER FIXING
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/db.php';

echo "<h2>Debug: Registration Check</h2>";

// 1. DB Connection
if ($conn->connect_error) {
    echo "<p style='color:red'>❌ DB Connection FAILED: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green'>✅ DB Connected to: " . DB_NAME . "</p>";
}

// 2. Check users table
$result = $conn->query("SHOW COLUMNS FROM users");
if (!$result) {
    echo "<p style='color:red'>❌ 'users' table missing: " . $conn->error . "</p>";
} else {
    echo "<p style='color:green'>✅ users table columns:</p><ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li><b>{$row['Field']}</b> ({$row['Type']}) {$row['Null']} {$row['Key']}</li>";
    }
    echo "</ul>";
}

// 3. Check registrations table
$result2 = $conn->query("SHOW COLUMNS FROM registrations");
if (!$result2) {
    echo "<p style='color:red'>❌ 'registrations' table missing: " . $conn->error . "</p>";
} else {
    echo "<p style='color:green'>✅ registrations table columns:</p><ul>";
    while ($row = $result2->fetch_assoc()) {
        echo "<li><b>{$row['Field']}</b> ({$row['Type']}) {$row['Null']} {$row['Key']}</li>";
    }
    echo "</ul>";
}

// 4. Check uploads folder
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    echo "<p style='color:red'>❌ uploads/ folder does NOT exist</p>";
} elseif (!is_writable($uploadDir)) {
    echo "<p style='color:red'>❌ uploads/ folder is NOT writable</p>";
} else {
    echo "<p style='color:green'>✅ uploads/ folder exists and is writable</p>";
}

// 5. BASE_URL
echo "<p>BASE_URL = <b>" . BASE_URL . "</b></p>";

// 6. Session test
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION['test'] = 'ok';
echo "<p>Session test = <b>" . ($_SESSION['test'] ?? 'FAILED') . "</b></p>";

// 7. Try a test insert (dry run)
echo "<hr><h3>Test prepared statement:</h3>";
$testStmt = $conn->prepare("INSERT INTO users (fullname, email, phone, gender, age, college, city, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
if (!$testStmt) {
    echo "<p style='color:red'>❌ Prepare failed: " . $conn->error . "</p>";
} else {
    echo "<p style='color:green'>✅ Prepared statement OK</p>";
    $testStmt->close();
}

$testStmt2 = $conn->prepare("INSERT INTO registrations (user_id, event_type, id_proof) VALUES (?, ?, ?)");
if (!$testStmt2) {
    echo "<p style='color:red'>❌ Registrations prepare failed: " . $conn->error . "</p>";
} else {
    echo "<p style='color:green'>✅ Registrations prepared statement OK</p>";
    $testStmt2->close();
}

echo "<hr><p style='color:orange'><b>⚠️ DELETE this file after debugging!</b></p>";
?>
