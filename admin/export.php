<?php
// admin/export.php - Export Registrations to CSV
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$filename = "Pravah_Registrations_" . date('Y-m-d_H-i') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// Header Row
fputcsv($output, [
    'Registration ID',
    'Full Name',
    'Email',
    'Mobile',
    'Gender',
    'Age',
    'College/Company',
    'City',
    'Event Category',
    'Status',
    'Registration Date'
]);

// Query Data
$sql = "SELECT r.id as reg_id, r.event_type, r.status, r.registration_date,
               u.fullname, u.email, u.phone, u.gender, u.age, u.college, u.city
        FROM registrations r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.id DESC";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            generateRegId($row['reg_id']),
            $row['fullname'],
            $row['email'],
            $row['phone'],
            $row['gender'],
            $row['age'],
            $row['college'],
            $row['city'],
            $row['event_type'],
            strtoupper($row['status']),
            $row['registration_date']
        ]);
    }
}

fclose($output);
exit();
?>
