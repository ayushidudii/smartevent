<?php
// check_email.php - AJAX duplicate email check
require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

$email = sanitize($_GET['email'] ?? '');
$exists = false;

if ($email && validateEmail($email)) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $exists = true;
    }
    $stmt->close();
}

echo json_encode(['exists' => $exists]);
exit();
?>
