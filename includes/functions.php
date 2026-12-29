<?php
// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone (10 digits)
function validatePhone($phone) {
    return preg_match('/^[6-9][0-9]{9}$/', $phone);
}

// Generate registration ID
function generateRegId($id) {
    return 'PRAVAH-' . date('Y') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT);
}

// Generate status badge HTML
function statusBadge($status) {
    $map = [
        'pending'  => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
    ];
    $color = $map[$status] ?? 'secondary';
    return "<span class='badge bg-{$color} text-uppercase'>{$status}</span>";
}

// Flash message setter
function setFlash($type, $message) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Flash message getter (and clear)
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Password strength score (0-4)
function passwordStrength($password) {
    $score = 0;
    if (strlen($password) >= 8) $score++;
    if (preg_match('/[A-Z]/', $password)) $score++;
    if (preg_match('/[0-9]/', $password)) $score++;
    if (preg_match('/[^a-zA-Z0-9]/', $password)) $score++;
    return $score;
}

// Format date nicely
function formatDate($date) {
    return date('d M Y, h:i A', strtotime($date));
}

// Get event types
function getEventTypes() {
    return [
        'Technical Workshop',
        'Cultural Performance',
        'Sports Event',
        'Seminar / Talk',
        'Hackathon',
        'Quiz Competition',
        'Art & Photography',
        'Dance & Music',
    ];
}
?>
